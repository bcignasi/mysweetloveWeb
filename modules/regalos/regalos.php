<?php

use PrestaShop\PrestaShop\Core\Module\Exception\ModuleErrorException;

if (!defined('_PS_VERSION_')) {
    exit;
}

require_once __DIR__ . '/src/StripeCallbacks.php';

require_once __DIR__ . '/src/GiftCart.php';

class Regalos extends Module
{
    public const PHOTO_SURCHARGE = 3.50;
    private const GIFT_REFERENCES = ['RGL-LAB-01', 'RGL-LAB-02', 'RGL-LAB-03'];

    public function __construct()
    {
        $this->name = 'regalos';
        $this->tab = 'pricing_promotion';
        $this->version = '0.2.5';
        $this->author = 'Proyecto Regalos';
        $this->ps_versions_compliancy = ['min' => '9.1.3', 'max' => '9.1.3'];

        parent::__construct();

        $this->displayName = $this->l('Personalización de regalos');
        $this->description = $this->l('Reglas de personalización de las cajas de regalo.');
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook(['actionCartUpdateQuantityBefore', 'actionFrontControllerInitAfter']);
    }

    public function hookActionFrontControllerInitAfter($params): void
    {
        $controller = $params['controller'];
        if ($controller instanceof ProductController) {
            $this->context->smarty->assign('msl_product_photo', self::PHOTO_SURCHARGE);
        }
        if ($controller instanceof CartController && !Tools::isSubmit('ajax')) {
            $cart = $this->context->cart;
            $rows = $cart->id ? RegalosCart::rows($cart) : [];
            $carrier = Carrier::getCarrierByReference((int) Configuration::get('REGALOS_CARRIER_SCHEDULED_REFERENCE'));
            $fee = $rows && $carrier && $carrier->active ? $cart->getPackageShippingCost((int) $carrier->id, true) : false;
            $this->context->smarty->assign([
                'msl_rows' => $rows, 'msl_cart_id' => (int) $cart->id,
                'msl_photo_fee' => self::PHOTO_SURCHARGE,
                'msl_photo_max' => (int) Configuration::get('PS_PRODUCT_PICTURE_MAX_SIZE'),
                'msl_delivery_fee' => $fee === false ? '' : (string) $fee,
            ]);
        }
        // La cuarta tarjeta muestra la misma caja con la opción de foto del carrito.
        if ($controller instanceof IndexController) {
            $this->context->smarty->assign([
                'msl_photo_fee' => Tools::convertPrice(self::PHOTO_SURCHARGE),
                'msl_price_formatter' => $this->context->getCurrentLocale(),
            ]);
            return;
        }

        if ($controller instanceof stripe_officialWebhookModuleFrontController) {
            RegalosStripeCallbacks::guardWebhook();
            return;
        }
        if ($controller instanceof stripe_officialOrderConfirmationReturnModuleFrontController) {
            RegalosStripeCallbacks::guardReturn();
            return;
        }
        if ($controller instanceof stripe_officialOrderFailureModuleFrontController) {
            RegalosStripeCallbacks::guardFailure($controller);
            return;
        }

        if ($controller instanceof OrderController && !Tools::isSubmit('submitReorder')) {
            $this->context->smarty->assign('msl_checkout_cart', (int) $this->context->cart->id);
            $this->validateCheckout($controller);
            return;
        }

        if (!$controller instanceof CartController
            || (!Tools::getIsset('add') && !Tools::getIsset('update') && !Tools::getIsset('delete'))
        ) {
            return;
        }

        $productId = (int) Tools::getValue('id_product');
        $customizationId = (int) Tools::getValue('id_customization');
        $combinationId = (int) Tools::getValue('id_product_attribute', Tools::getValue('ipa'));

        try {
            if ($customizationId > 0) {
                $this->getOwnedCustomization($this->context->cart, $productId, $customizationId, $combinationId);
            }

            if (Tools::getIsset('delete') || Tools::getValue('op', 'up') !== 'up') {
                return;
            }

            $product = new Product($productId);
            if ($this->isGiftProduct($product)) {
                $this->getPhotoField($this->context->cart, $product, $customizationId, $combinationId, true);
            }
        } catch (ModuleErrorException $exception) {
            // CartController devolverá el error en su respuesta habitual y no tocará el carrito.
            $controller->errors[] = $exception->getMessage();
        } catch (Exception $exception) {
            $controller->errors[] = 'No se pudo verificar la personalización del regalo. Inténtalo de nuevo.';
        }
    }

    public function hookActionCartUpdateQuantityBefore($params): void
    {
        if (!$this->isGiftProduct($params['product']) || $params['operator'] !== 'up' || $params['quantity'] <= 0) {
            return;
        }

        try {
            $photoField = $this->getPhotoField(
                $params['cart'], $params['product'], (int) $params['id_customization'], (int) $params['id_product_attribute'], true
            );
            if ($photoField === null) {
                return;
            }

            // El precio es unitario: asignarlo evita acumular el suplemento al cambiar la cantidad.
            $updated = Db::getInstance()->update(
                'customized_data',
                ['price' => self::PHOTO_SURCHARGE],
                '`id_customization` = ' . (int) $params['id_customization']
                . ' AND `type` = ' . Product::CUSTOMIZE_FILE
                . ' AND `index` = ' . $photoField
            );
            if (!$updated) {
                throw new ModuleErrorException('No se pudo calcular el precio de la fotografía. Inténtalo de nuevo.');
            }
        } catch (ModuleErrorException $exception) {
            throw $exception;
        } catch (Exception $exception) {
            // PrestaShop puede ignorar las excepciones ordinarias de los hooks en modo producción.
            throw new ModuleErrorException('No se pudo calcular la personalización. Inténtalo de nuevo.', 0, $exception);
        }
    }

    public static function isGiftProduct(Product $product): bool
    {
        return in_array($product->reference, self::GIFT_REFERENCES, true);
    }

    private function getOwnedCustomization(Cart $cart, int $productId, int $customizationId, int $combinationId): Customization
    {
        $customization = new Customization($customizationId);
        if (!Validate::isLoadedObject($customization)
            || (int) $customization->id_cart !== (int) $cart->id
            || (int) $customization->id_product !== $productId
            || ($customization->in_cart && (int) $customization->id_product_attribute !== $combinationId)
        ) {
            throw new ModuleErrorException('Personaliza el regalo antes de añadirlo al carrito.');
        }

        return $customization;
    }

    /** Devuelve el identificador de la fotografía válida, o null si se eligió un regalo sin foto. */
    private function getPhotoField(Cart $cart, Product $product, int $customizationId, int $combinationId, bool $draft = false): ?int
    {
        $this->getOwnedCustomization($cart, (int) $product->id, $customizationId, $combinationId);

        $fields = $product->getCustomizationFields((int) Configuration::get('PS_LANG_DEFAULT'), (int) $cart->id_shop);
        $values = Db::getInstance()->executeS(
            'SELECT `index`, `type`, `value` FROM `' . _DB_PREFIX_ . 'customized_data`'
            . ' WHERE `id_customization` = ' . $customizationId
        );

        if (!$fields || $values === false) {
            throw new ModuleErrorException('No se pudo verificar la personalización del regalo.');
        }

        $savedValues = [];
        foreach ($values as $value) {
            $savedValues[(int) $value['type']][(int) $value['index']] = $value['value'];
        }

        $photoField = null;
        foreach ($fields as $field) {
            $fieldId = (int) $field['id_customization_field'];
            $type = (int) $field['type'];
            $value = $savedValues[$type][$fieldId] ?? '';

            if (!$draft && $field['required'] && trim($value) === '') {
                throw new ModuleErrorException('Completa tu firma y la dedicatoria en el carrito.');
            }

            if ($type === Product::CUSTOMIZE_FILE && $value !== '') {
                if (!preg_match('/^[a-f0-9]{32}$/D', $value)
                    || !is_file(_PS_UPLOAD_DIR_ . $value)
                    || !is_file(_PS_UPLOAD_DIR_ . $value . '_small')
                ) {
                    throw new ModuleErrorException('La fotografía no está disponible. Vuelve a subirla.');
                }

                $photoField = $fieldId;
            }
        }

        return $photoField;
    }

    public function assertValidGiftCart(Cart $cart): void
    {
        foreach ($cart->getProducts() as $line) {
            $product = new Product((int) $line['id_product']);
            if (!$this->isGiftProduct($product)) {
                continue;
            }

            $customizationId = (int) $line['id_customization'];
            $photoField = $this->getPhotoField($cart, $product, $customizationId, (int) $line['id_product_attribute']);
            $price = Db::getInstance()->getValue('SELECT COALESCE(SUM(`price`), 0) FROM `'
                . _DB_PREFIX_ . 'customized_data` WHERE `id_customization` = ' . $customizationId);
            $expected = $photoField === null ? 0.0 : self::PHOTO_SURCHARGE;
            if ($price === false || abs((float) $price - $expected) > 0.00001) {
                throw new ModuleErrorException('El suplemento de la fotografía no es correcto. Revisa la personalización del regalo.');
            }
        }
    }

    private function validateCheckout(OrderController $controller): void
    {
        $cart = $this->context->cart;
        try {
            $this->assertValidGiftCart($cart);
        } catch (Exception $exception) {
            $controller->errors[] = 'Revisa la dedicatoria, la firma y la foto de cada caja en tu carrito.';
            $controller->redirectWithNotifications($this->context->link->getPageLink('cart', true, null, ['action' => 'show']));
        }
    }
}
