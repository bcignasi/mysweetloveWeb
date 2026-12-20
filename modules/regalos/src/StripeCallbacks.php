<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

/** Serialize the Stripe hosted checkout callbacks for each local cart. */
final class RegalosStripeCallbacks
{
    public static function guardWebhook(): void
    {
        if (!self::usesHostedCheckout()) {
            return;
        }

        $secret = (string) Configuration::get('STRIPE_WEBHOOK_SIGNATURE');
        $signature = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        if ($secret === '' || $signature === '') {
            return; // The official module handles malformed or unsigned requests.
        }

        try {
            $event = \Stripe\Webhook::constructEvent(file_get_contents('php://input'), $signature, $secret);
        } catch (\Stripe\Exception\SignatureVerificationException | \UnexpectedValueException $exception) {
            return;
        }

        try {
            if ($event->type === 'checkout.session.expired') {
                self::guardExpiredSession($event->data->object);
                return;
            }
            if (!in_array($event->type, WebhookEventHandler::SUPPORTED_EVENTS, true)) {
                return;
            }

            $object = $event->data->object;
            $paymentIntent = $object->payment_intent ?? $object->id ?? '';
            $cartId = self::findLocalCart((string) $paymentIntent);
            if ($cartId <= 0) {
                // Stripe accounts can be shared in the laboratory. Only exact local payment IDs qualify.
                PrestaShopLogger::addLog('Stripe: evento firmado sin pago asociado a esta tienda.', 1, null, 'RegalosStripeCallbacks');
                http_response_code(200);
                exit('Event does not belong to this shop.');
            }
            $intent = null;
            self::lockCart($cartId, static function () use ($cartId, &$intent) {
                if ($intent) {
                    self::reconcilePayment($cartId, $intent);
                }
            });
            if (in_array($event->type, [
                'charge.failed', 'charge.succeeded', 'charge.captured',
                'payment_intent.payment_failed', 'payment_intent.succeeded', 'payment_intent.canceled',
            ], true)) {
                $client = new \Stripe\StripeClient(Stripe_official::getSecretKey());
                $intent = $client->paymentIntents->retrieve((string) $paymentIntent);
                self::reconcilePayment($cartId, $intent);
                if (in_array($event->type, ['charge.failed', 'payment_intent.payment_failed'], true)
                    && self::isRetryableCheckoutFailure($client, $cartId, $intent)
                ) {
                    // The customer can still pay this session. Keep the pending order's stock reserved.
                    http_response_code(200);
                    exit('Payment can be retried on the open checkout session.');
                }
            }
        } catch (Throwable $exception) {
            self::retry();
        }
    }

    public static function guardReturn(): void
    {
        if (!self::usesHostedCheckout()) {
            return;
        }

        $cartId = (int) Tools::getValue('cartId');
        if ($cartId <= 0) {
            return;
        }

        try {
            $record = (new StripeIdempotencyKey())->getByIdCart($cartId);
            if (!$record->id || !PrestashopCartService::validateCartUniqueKey($cartId, Tools::getValue('key'))) {
                return; // Let the official controller reject the invalid return.
            }
            $intent = null;
            self::lockCart($cartId, static function () use ($cartId, &$intent) {
                if ($intent) {
                    self::reconcilePayment($cartId, $intent);
                }
            });
            $client = new \Stripe\StripeClient(Stripe_official::getSecretKey());
            $session = self::getSession($client, (string) $record->id_payment_intent);
            if ($session && $session->payment_intent) {
                $intent = $client->paymentIntents->retrieve($session->payment_intent);
                self::reconcilePayment($cartId, $intent);
            }
        } catch (Throwable $exception) {
            self::retry();
        }
    }

    public static function guardFailure(ModuleFrontController $controller): void
    {
        if (!self::usesHostedCheckout()) {
            return;
        }

        $cartId = (int) Tools::getValue('cartId');
        $key = (string) Tools::getValue('key');
        if ($cartId <= 0 || $key === '') {
            return;
        }

        try {
            $record = (new StripeIdempotencyKey())->getByIdCart($cartId);
            if (!$record->id || !PrestashopCartService::validateCartUniqueKey($cartId, $key)) {
                return;
            }

            self::lockCart($cartId);
            $client = new \Stripe\StripeClient(Stripe_official::getSecretKey());
            $session = self::getSession($client, (string) $record->id_payment_intent);
            $order = new Order((int) Order::getIdByCartId($cartId));
            if (!$session || !Validate::isLoadedObject($order) || $order->module !== 'stripe_official'
                || (int) ($session->metadata->id_cart ?? 0) !== $cartId
            ) {
                return;
            }

            if ($session->payment_status !== 'paid' && (new OrderState((int) $order->current_state))->paid) {
                self::retry();
            }

            if ($session->status === 'open' && $session->payment_status === 'unpaid') {
                try {
                    // Closing the Checkout Session prevents a late payment on released stock.
                    $session = $client->checkout->sessions->expire($session->id);
                } catch (\Stripe\Exception\InvalidRequestException $exception) {
                    $session = $client->checkout->sessions->retrieve($session->id);
                }
            }

            if ($session->payment_status === 'paid') {
                Tools::redirect(Context::getContext()->link->getModuleLink('stripe_official', 'orderConfirmationReturn', [
                    'cartId' => $cartId,
                    'key' => $key,
                    'session_id' => $session->id,
                ], true));
            }

            self::cancelExpiredOrder($client, $session, $cartId);

            $controller->success[] = 'El intento de pago se ha cancelado.';
            $controller->redirectWithNotifications(Context::getContext()->link->getPageLink('history', true));
        } catch (Throwable $exception) {
            self::retry();
        }
    }

    private static function guardExpiredSession(\Stripe\Checkout\Session $eventSession): void
    {
        // A shared Stripe account can emit sessions from other shops. Match the exact local ID.
        $record = (new StripeIdempotencyKey())->getByIdPaymentIntent($eventSession->id);
        if (!$record->id && $eventSession->payment_intent) {
            $record = (new StripeIdempotencyKey())->getByIdPaymentIntent($eventSession->payment_intent);
        }
        if (!$record->id) {
            http_response_code(200);
            exit('Checkout session does not belong to this shop.');
        }

        $cartId = (int) $record->id_cart;
        self::lockCart($cartId);
        $record = (new StripeIdempotencyKey())->getByIdCart($cartId);
        $client = new \Stripe\StripeClient(Stripe_official::getSecretKey());
        $session = self::getSession($client, (string) $record->id_payment_intent);
        if (!$session || $session->id !== $eventSession->id) {
            http_response_code(200);
            exit('Checkout session is no longer associated with this cart.');
        }

        self::cancelExpiredOrder($client, $session, $cartId);
        http_response_code(200);
        exit('Expired checkout session handled.');
    }

    private static function cancelExpiredOrder(\Stripe\StripeClient $client, \Stripe\Checkout\Session $session, int $cartId): void
    {
        $order = new Order((int) Order::getIdByCartId($cartId));
        if ($session->status !== 'expired' || $session->payment_status !== 'unpaid'
            || $session->mode !== 'payment'
            || (bool) $session->livemode !== ((int) Configuration::get('STRIPE_MODE') !== 1)
            || (int) ($session->metadata->id_cart ?? 0) !== $cartId
            || !Validate::isLoadedObject($order) || $order->module !== 'stripe_official'
            || (new OrderState((int) $order->current_state))->paid
        ) {
            self::retry();
        }

        $intent = $session->payment_intent ? $client->paymentIntents->retrieve($session->payment_intent) : null;
        if ($intent && ((int) $intent->amount_received !== 0 || $intent->status === 'requires_capture')) {
            self::retry();
        }

        $canceled = (int) Configuration::get('PS_OS_CANCELED');
        if ((int) $order->current_state !== $canceled) {
            $order->setCurrentState($canceled);
        }
        self::setRecordedAmount($cartId, 0.0, null);
    }

    private static function usesHostedCheckout(): bool
    {
        return (int) Configuration::get('STRIPE_ENABLE_PAYMENT_ELEMENTS') === 0
            && (int) Configuration::get('STRIPE_ORDER_FLOW') === 0;
    }

    private static function findLocalCart(string $paymentIntent): int
    {
        if (!preg_match('/^pi_[A-Za-z0-9_]+$/D', $paymentIntent)) {
            return 0;
        }

        $record = (new StripeIdempotencyKey())->getByIdPaymentIntent($paymentIntent);
        if ($record->id) {
            return (int) $record->id_cart;
        }

        // Hosted checkout initially stores cs_...; find it from the real PaymentIntent in Stripe.
        $client = new \Stripe\StripeClient(Stripe_official::getSecretKey());
        $sessions = $client->checkout->sessions->all(['payment_intent' => $paymentIntent, 'limit' => 1]);
        if (!$sessions->data) {
            return 0;
        }

        $record = (new StripeIdempotencyKey())->getByIdPaymentIntent($sessions->data[0]->id);
        return $record->id ? (int) $record->id_cart : 0;
    }

    private static function getSession(\Stripe\StripeClient $client, string $paymentId): ?\Stripe\Checkout\Session
    {
        if (strpos($paymentId, 'cs_') === 0) {
            return $client->checkout->sessions->retrieve($paymentId);
        }
        if (strpos($paymentId, 'pi_') === 0) {
            return $client->checkout->sessions->all(['payment_intent' => $paymentId, 'limit' => 1])->data[0] ?? null;
        }
        return null;
    }

    private static function isRetryableCheckoutFailure(\Stripe\StripeClient $client, int $cartId, \Stripe\PaymentIntent $intent): bool
    {
        if ($intent->status !== 'requires_payment_method' || (int) $intent->amount_received !== 0) {
            return false;
        }

        $order = new Order((int) Order::getIdByCartId($cartId));
        if (!Validate::isLoadedObject($order) || $order->module !== 'stripe_official'
            || (int) $order->current_state !== (int) Configuration::get(Stripe_official::PAYMENT_WAITING)
        ) {
            return false;
        }

        $record = (new StripeIdempotencyKey())->getByIdCart($cartId);
        $session = self::getSession($client, (string) $record->id_payment_intent);

        return $session && $session->payment_intent === $intent->id
            && (int) ($session->metadata->id_cart ?? 0) === $cartId
            && $session->status === 'open' && $session->payment_status === 'unpaid';
    }

    private static function reconcilePayment(int $cartId, \Stripe\PaymentIntent $intent): void
    {
        $received = (int) $intent->amount_received;
        if ($received === 0 && in_array($intent->status, ['requires_payment_method', 'canceled'], true)) {
            self::setRecordedAmount($cartId, 0.0, null);
            return;
        }

        // The current gift shop uses euros and a single native payment per order.
        if ($intent->status === 'succeeded' && $intent->currency === 'eur') {
            self::setRecordedAmount($cartId, $received / 100, $intent->latest_charge);
        }
    }

    private static function setRecordedAmount(int $cartId, float $amount, ?string $chargeId): void
    {
        $db = Db::getInstance();
        $orders = $db->executeS('SELECT id_order, reference, total_paid_tax_incl, total_paid_real, id_currency, module FROM '
            . _DB_PREFIX_ . 'orders WHERE id_cart = ' . $cartId, true, false);
        if (count($orders) !== 1 || $orders[0]['module'] !== 'stripe_official') {
            return;
        }
        $order = $orders[0];
        $currency = new Currency((int) $order['id_currency']);
        if ($currency->iso_code !== 'EUR' || ($amount !== 0.0 && abs((float) $order['total_paid_tax_incl'] - $amount) > 0.001)) {
            return;
        }

        $payments = $db->executeS('SELECT id_order_payment, amount, transaction_id FROM '
            . _DB_PREFIX_ . "order_payment WHERE order_reference = '" . pSQL($order['reference']) . "'", true, false);
        if (count($payments) !== 1) {
            return;
        }
        if (abs((float) $order['total_paid_real'] - $amount) < 0.001
            && abs((float) $payments[0]['amount'] - $amount) < 0.001
            && ($chargeId === null || $payments[0]['transaction_id'] === $chargeId)
        ) {
            return;
        }

        // PrestaShop creates a placeholder for the full order before payment. Reconcile it before the native state transition.
        $values = ['amount' => $amount];
        if ($chargeId !== null) {
            $values['transaction_id'] = pSQL($chargeId);
        }
        if (!$db->execute('START TRANSACTION')) {
            throw new RuntimeException('Unable to start the payment reconciliation transaction.');
        }
        try {
            if (!$db->update('order_payment', $values, 'id_order_payment = ' . (int) $payments[0]['id_order_payment'])
                || !$db->update('orders', ['total_paid_real' => $amount], 'id_order = ' . (int) $order['id_order'])
            ) {
                throw new RuntimeException('Unable to reconcile the Stripe payment amount.');
            }
            if (!$db->execute('COMMIT')) {
                throw new RuntimeException('Unable to commit the Stripe payment amount.');
            }
        } catch (Throwable $exception) {
            $db->execute('ROLLBACK');
            throw $exception;
        }
    }

    private static function lockCart(int $cartId, ?callable $after = null): void
    {
        // Keep the advisory lock on its own connection across native Stripe reconnects.
        $db = new DbPDO(_DB_SERVER_, _DB_USER_, _DB_PASSWD_, _DB_NAME_);
        $name = 'regalos-stripe-callback-' . $cartId;
        if ((int) $db->getValue("SELECT GET_LOCK('" . pSQL($name) . "', 15)", false) !== 1) {
            self::retry();
        }

        register_shutdown_function(static function () use ($db, $name, $after) {
            try {
                if ($after) {
                    $after();
                }
            } catch (Throwable $exception) {
                PrestaShopLogger::addLog('Stripe: no se pudo conciliar el importe del pago.', 3, null, 'RegalosStripeCallbacks');
            } finally {
                $db->getValue("SELECT RELEASE_LOCK('" . pSQL($name) . "')", false);
            }
        });
    }

    private static function retry(): void
    {
        PrestaShopLogger::addLog('Stripe: no se pudo serializar la confirmación del pago; reintentar.', 3, null, 'RegalosStripeCallbacks');
        http_response_code(503);
        exit('Temporary payment confirmation error. Retry later.');
    }
}
