<?php

use PrestaShop\PrestaShop\Core\Module\Exception\ModuleErrorException;

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/src/DeliveryCalendar.php';

class RegalosEnvios extends Module
{
    private const CARRIER_REFERENCE = 'REGALOS_CARRIER_SCHEDULED_REFERENCE';
    private const TABLE = 'regalos_delivery_date';
    private const ORDER_TABLE = 'regalos_order_delivery';

    private array $pendingOrderDates = [];
    private static bool $checkoutStockLocked = false;

    public function __construct()
    {
        $this->name = 'regalosenvios';
        $this->tab = 'shipping_logistics';
        $this->version = '0.2.1';
        $this->author = 'Proyecto Regalos';
        $this->ps_versions_compliancy = ['min' => '9.1.3', 'max' => '9.1.3'];

        parent::__construct();

        $this->displayName = $this->l('Calendario de entrega de regalos');
        $this->description = $this->l('Permite elegir y validar una fecha de entrega programada.');
    }

    public function install()
    {
        $carrier = $this->scheduledCarrier();
        if (!$carrier || ($carrier->is_module && $carrier->external_module_name !== $this->name)) {
            $this->_errors[] = 'Configura primero el transportista de entrega programada del laboratorio.';
            return false;
        }

        if (!parent::install()) {
            return false;
        }

        $created = Db::getInstance()->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . self::TABLE . '` (
            `id_cart` INT UNSIGNED NOT NULL,
            `id_address_delivery` INT UNSIGNED NOT NULL,
            `id_carrier_reference` INT UNSIGNED NOT NULL,
            `delivery_date` DATE NOT NULL,
            `date_upd` DATETIME NOT NULL,
            PRIMARY KEY (`id_cart`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4');

        if (!$created || !$this->registerHook([
            'displayCarrierExtraContent',
            'actionValidateStepComplete',
            'actionCarrierProcess',
            'actionFrontControllerSetMedia',
            'actionObjectAddressUpdateAfter',
        ]) || !$this->installOrderDelivery()) {
            parent::uninstall();
            return false;
        }

        // The native carrier keeps calculating its established price from the tariff.
        $carrier->is_module = true;
        $carrier->external_module_name = $this->name;
        $carrier->shipping_external = false;
        $carrier->need_range = true;
        $carrier->active = true;
        if (!$carrier->update()) {
            parent::uninstall();
            return false;
        }

        return true;
    }

    public function installOrderDelivery(): bool
    {
        return Db::getInstance()->execute('CREATE TABLE IF NOT EXISTS `' . _DB_PREFIX_ . self::ORDER_TABLE . '` (
            `id_order` INT UNSIGNED NOT NULL,
            `id_cart` INT UNSIGNED NOT NULL,
            `id_address_delivery` INT UNSIGNED NOT NULL,
            `id_carrier_reference` INT UNSIGNED NOT NULL,
            `delivery_date` DATE NOT NULL,
            `date_add` DATETIME NOT NULL,
            PRIMARY KEY (`id_order`),
            KEY `id_cart` (`id_cart`)
        ) ENGINE=' . _MYSQL_ENGINE_ . ' DEFAULT CHARSET=utf8mb4') && $this->registerHook([
            'actionFrontControllerInitAfter',
            'actionValidateOrderBefore',
            'actionValidateOrder',
            'displayAdminOrderSide',
        ]);
    }

    public function hookActionFrontControllerInitAfter($params): void
    {
        $controller = $params['controller'];
        if (!$controller instanceof stripe_officialHandleOrderActionModuleFrontController) {
            return;
        }

        $cart = $this->context->cart;
        if (!Validate::isLoadedObject($cart)) {
            return;
        }

        try {
            self::lockCheckoutStock();
            // Una sesión existente ya tiene un pedido asociado y su propia reserva.
            if ($cart->orderExists()) {
                return;
            }
            $this->validatePaymentCart(new Cart((int) $cart->id));
        } catch (Throwable $exception) {
            $controller->errors[] = $exception instanceof ModuleErrorException
                ? $exception->getMessage()
                : 'No se pudo verificar el pedido. Inténtalo de nuevo.';
            $controller->redirectWithNotifications($this->context->link->getPageLink('order', true));
        }
    }

    public function validatePaymentCart(Cart $cart): ?array
    {
        if (!Validate::isLoadedObject($cart) || !$cart->id_customer || !$cart->getProducts() || !$cart->checkQuantities()) {
            throw new ModuleErrorException('Revisa los productos y las existencias de tu carrito.');
        }

        foreach ([$cart->id_address_delivery, $cart->id_address_invoice] as $addressId) {
            $address = new Address((int) $addressId);
            if (!Validate::isLoadedObject($address) || $address->deleted || (int) $address->id_customer !== (int) $cart->id_customer) {
                throw new ModuleErrorException('Revisa las direcciones de entrega y facturación.');
            }
        }

        $carrier = new Carrier((int) $cart->id_carrier);
        $deliveryOption = $cart->getDeliveryOption(null, true, false);
        if (!Validate::isLoadedObject($carrier) || !$carrier->active || $carrier->deleted
            || ($deliveryOption[$cart->id_address_delivery] ?? null) !== ((int) $carrier->id . ',')
        ) {
            throw new ModuleErrorException('Selecciona de nuevo un transportista disponible.');
        }

        $personalization = Module::getInstanceByName('regalos');
        if (!$personalization instanceof Regalos || !$personalization->active) {
            throw new ModuleErrorException('No se puede verificar la personalización del regalo.');
        }
        $personalization->assertValidGiftCart($cart);

        if (!$this->isScheduledCart($cart)) {
            return null;
        }

        $storedDate = $this->storedDate($cart);
        if (!$this->isValidStoredDate($cart, $storedDate, new RegalosDeliveryCalendar())) {
            throw new ModuleErrorException('Selecciona una fecha de entrega disponible antes de pagar.');
        }

        return $storedDate;
    }

    public function hookActionValidateOrderBefore($params): void
    {
        $cart = $params['cart'];
        if (!$cart instanceof Cart || !Validate::isLoadedObject($cart) || $cart->orderExists()) {
            return;
        }

        try {
            self::lockCheckoutStock();
            $this->pendingOrderDates[(int) $cart->id] = $this->validatePaymentCart(new Cart((int) $cart->id));
        } catch (ModuleErrorException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new ModuleErrorException('No se pudo verificar la entrega del pedido.', 0, $exception);
        }
    }

    private static function lockCheckoutStock(): void
    {
        if (self::$checkoutStockLocked) {
            return;
        }

        // The small catalogue uses one lock for order creation, shared by every cart.
        // Stripe reconnects the shared Db instance during order creation. Keep the lock
        // on its own connection so that reconnecting cannot release it prematurely.
        $db = new DbPDO(_DB_SERVER_, _DB_USER_, _DB_PASSWD_, _DB_NAME_);
        $name = 'regalos-checkout-stock';
        if ((int) $db->getValue("SELECT GET_LOCK('" . pSQL($name) . "', 15)", false) !== 1) {
            throw new ModuleErrorException('El inventario se está actualizando. Inténtalo de nuevo.');
        }

        self::$checkoutStockLocked = true;
        // A request waiting for the lock may already have read the previous stock quantity.
        Cache::clean('StockAvailable::getQuantityAvailableByProduct_*');
        Db::getInstance()->disableCache();
        register_shutdown_function(static function () use ($db, $name) {
            $db->getValue("SELECT RELEASE_LOCK('" . pSQL($name) . "')", false);
        });
    }

    public function hookActionValidateOrder($params): void
    {
        $order = $params['order'];
        $carrier = new Carrier((int) $order->id_carrier);
        if ((int) $carrier->id_reference !== (int) Configuration::get(self::CARRIER_REFERENCE)) {
            return;
        }

        try {
            // Una vez asociada al pedido, la fecha no cambia por reintentos o cambios de carrito.
            if ($this->orderDate((int) $order->id)) {
                return;
            }

            $cart = $params['cart'];
            $saved = $this->pendingOrderDates[(int) $cart->id] ?? $this->storedDate($cart);
            if (!$saved || (int) $saved['id_address_delivery'] !== (int) $order->id_address_delivery
                || (int) $saved['id_carrier_reference'] !== (int) $carrier->id_reference
            ) {
                throw new ModuleErrorException('La fecha de entrega no corresponde al pedido generado.');
            }

            $inserted = Db::getInstance()->insert(self::ORDER_TABLE, [
                'id_order' => (int) $order->id,
                'id_cart' => (int) $cart->id,
                'id_address_delivery' => (int) $order->id_address_delivery,
                'id_carrier_reference' => (int) $carrier->id_reference,
                'delivery_date' => pSQL($saved['delivery_date']),
                'date_add' => date('Y-m-d H:i:s'),
            ], false, true, Db::INSERT_IGNORE);
            if (!$inserted || !$this->orderDate((int) $order->id)) {
                throw new ModuleErrorException('No se pudo conservar la fecha de entrega del pedido.');
            }
        } catch (ModuleErrorException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new ModuleErrorException('No se pudo conservar la fecha de entrega del pedido.', 0, $exception);
        }
    }

    private function orderDate(int $orderId): ?array
    {
        $row = Db::getInstance()->getRow('SELECT `delivery_date` FROM `' . _DB_PREFIX_ . self::ORDER_TABLE
            . '` WHERE `id_order` = ' . $orderId);
        return $row ?: null;
    }

    public function hookDisplayAdminOrderSide($params): string
    {
        $row = $this->orderDate((int) $params['id_order']);
        if (!$row) {
            return '';
        }

        $this->context->smarty->assign('regalos_order_delivery_date', (new DateTimeImmutable($row['delivery_date']))->format('d/m/Y'));
        return $this->fetch('module:regalosenvios/views/templates/hook/order-delivery.tpl');
    }

    public function disable($force_all = false)
    {
        $carrier = $this->scheduledCarrier();
        if ($carrier && $carrier->external_module_name === $this->name) {
            $carrier->active = false;
            if (!$carrier->update()) {
                return false;
            }
        }

        return parent::disable($force_all);
    }

    public function enable($force_all = false)
    {
        if (!parent::enable($force_all)) {
            return false;
        }

        $carrier = $this->scheduledCarrier();
        if ($carrier && $carrier->external_module_name === $this->name) {
            $carrier->active = true;
            return $carrier->update();
        }

        return true;
    }

    public function hookActionFrontControllerSetMedia($params): void
    {
        if ($this->context->controller instanceof OrderController) {
            $this->context->controller->registerStylesheet(
                'module-regalosenvios-calendar',
                'modules/regalosenvios/views/css/calendar.css',
                ['media' => 'all', 'priority' => 150]
            );
            $this->context->controller->registerJavascript(
                'module-regalosenvios-calendar',
                'modules/regalosenvios/views/js/calendar.js',
                ['position' => 'bottom', 'priority' => 150]
            );
        }
    }

    public function hookDisplayCarrierExtraContent($params): string
    {
        $carrier = $params['carrier'];
        if (is_array($carrier)) {
            $carrier = new Carrier((int) ($carrier['id'] ?? $carrier['id_carrier'] ?? 0));
        }
        if (!$carrier instanceof Carrier || (int) $carrier->id_reference !== (int) Configuration::get(self::CARRIER_REFERENCE)) {
            return '';
        }

        $calendar = new RegalosDeliveryCalendar();
        $this->context->smarty->assign([
            'regalos_calendar_months' => $calendar->months(),
            'regalos_calendar_carrier_id' => (int) $carrier->id,
            'regalos_selected_date' => $this->savedDate($this->context->cart, $calendar),
        ]);

        return $this->fetch('module:regalosenvios/views/templates/hook/calendar.tpl');
    }

    public function hookActionValidateStepComplete($params): void
    {
        if ($params['step_name'] !== 'delivery' || !$params['completed']) {
            return;
        }

        $cart = $this->context->cart;
        $calendar = new RegalosDeliveryCalendar();
        $date = $params['request_params']['regalos_delivery_date'] ?? null;

        if (!$this->isScheduledCart($cart) || !$cart->id_address_delivery || !$calendar->isAvailable($date)) {
            $this->rejectDate($params, 'Selecciona una fecha de entrega disponible antes de continuar.');
            $this->clearDate($cart);
            return;
        }

        try {
            $saved = Db::getInstance()->insert(self::TABLE, [
                'id_cart' => (int) $cart->id,
                'id_address_delivery' => (int) $cart->id_address_delivery,
                'id_carrier_reference' => (int) Configuration::get(self::CARRIER_REFERENCE),
                'delivery_date' => pSQL($date),
                'date_upd' => date('Y-m-d H:i:s'),
            ], false, true, Db::ON_DUPLICATE_KEY);
        } catch (Exception $exception) {
            $saved = false;
        }
        if (!$saved) {
            $this->rejectDate($params, 'No se pudo guardar la fecha de entrega. Inténtalo de nuevo.');
        }
    }

    public function hookActionCarrierProcess($params): void
    {
        $cart = $params['cart'];
        if (!$cart->id || $cart->orderExists()) {
            return;
        }

        if (!$this->isScheduledCart($cart)) {
            // Una entrega estándar no conserva una reserva de fecha programada.
            $this->clearDate($cart);
            return;
        }

        try {
            $storedDate = $this->storedDate($cart);
            if ($this->isValidStoredDate($cart, $storedDate, new RegalosDeliveryCalendar())) {
                return;
            }
            if ($storedDate) {
                // Una fecha para otra dirección o caducada nunca debe reaparecer.
                $this->deleteStoredDate($cart, $storedDate);
            }
        } catch (Exception $exception) {
            // Si no podemos verificar la fecha, mantenemos el paso incompleto.
        }

        $this->markDeliveryIncomplete();
    }

    public function hookActionObjectAddressUpdateAfter($params): void
    {
        $address = $params['object'];
        if (!$address instanceof Address || !$address->id) {
            return;
        }

        // Al editar la entrega se vuelve a confirmar la fecha. Las fechas de pedidos se conservan.
        Db::getInstance()->delete(self::TABLE, '`id_address_delivery` = ' . (int) $address->id
            . ' AND NOT EXISTS (SELECT 1 FROM `' . _DB_PREFIX_ . 'orders` o WHERE o.`id_cart` = `'
            . _DB_PREFIX_ . self::TABLE . '`.`id_cart`)');
    }

    private function scheduledCarrier()
    {
        $reference = (int) Configuration::get(self::CARRIER_REFERENCE);
        return $reference ? Carrier::getCarrierByReference($reference) : false;
    }

    private function isScheduledCart(Cart $cart): bool
    {
        $carrier = new Carrier((int) $cart->id_carrier);
        return (int) $carrier->id_reference === (int) Configuration::get(self::CARRIER_REFERENCE)
            && (int) $carrier->id_reference > 0;
    }

    private function savedDate(Cart $cart, RegalosDeliveryCalendar $calendar): ?string
    {
        if (!$cart->id || !$cart->id_address_delivery || !$this->isScheduledCart($cart)) {
            return null;
        }
        $storedDate = $this->storedDate($cart);
        return $this->isValidStoredDate($cart, $storedDate, $calendar) ? $storedDate['delivery_date'] : null;
    }

    private function storedDate(Cart $cart): ?array
    {
        $row = Db::getInstance()->getRow('SELECT `id_address_delivery`, `id_carrier_reference`, `delivery_date`'
            . ' FROM `' . _DB_PREFIX_ . self::TABLE . '` WHERE `id_cart` = ' . (int) $cart->id);
        return $row ?: null;
    }

    private function isValidStoredDate(Cart $cart, ?array $storedDate, RegalosDeliveryCalendar $calendar): bool
    {
        return $storedDate !== null
            && (int) $storedDate['id_address_delivery'] === (int) $cart->id_address_delivery
            && (int) $storedDate['id_carrier_reference'] === (int) Configuration::get(self::CARRIER_REFERENCE)
            && $calendar->isAvailable($storedDate['delivery_date']);
    }

    private function clearDate(Cart $cart): void
    {
        if ($cart->id) {
            $storedDate = $this->storedDate($cart);
            if ($storedDate) {
                $this->deleteStoredDate($cart, $storedDate);
            }
        }
    }

    private function deleteStoredDate(Cart $cart, array $storedDate): void
    {
        // No borrar una elección distinta que otra petición haya guardado entretanto.
        Db::getInstance()->delete(self::TABLE, '`id_cart` = ' . (int) $cart->id
            . ' AND `id_address_delivery` = ' . (int) $storedDate['id_address_delivery']
            . ' AND `id_carrier_reference` = ' . (int) $storedDate['id_carrier_reference']
            . ' AND `delivery_date` = \'' . pSQL($storedDate['delivery_date']) . '\'');
    }

    private function rejectDate(array $params, string $message): void
    {
        $params['completed'] = false;
        $controller = $this->context->controller;
        $controller->errors[] = $message;
        $controller->getCheckoutProcess()->setHasErrors(true);
        $this->markDeliveryIncomplete();
    }

    private function markDeliveryIncomplete(): void
    {
        $controller = $this->context->controller;
        if (!$controller instanceof OrderController) {
            return;
        }

        $previousStepsComplete = true;
        $afterDelivery = false;
        foreach ($controller->getCheckoutProcess()->getSteps() as $step) {
            if ($afterDelivery) {
                $step->setComplete(false)->setReachable(false)->setCurrent(false);
            } elseif ($step instanceof CheckoutDeliveryStep) {
                $step->setComplete(false);
                if ($previousStepsComplete && $step->isReachable()) {
                    $step->setCurrent(true);
                }
                $afterDelivery = true;
            } else {
                $previousStepsComplete = $previousStepsComplete && $step->isComplete() && !$step->isCurrent();
            }
        }
    }
}
