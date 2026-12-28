<?php
if (!defined('_PS_VERSION_')) { exit; }

/** Cada caja añadida crea una personalización nativa independiente, incluso antes de la firma. */
final class RegalosCart
{
    public static function fields(Product $product, Cart $cart): array
    {
        $fields = $product->getCustomizationFields((int) Configuration::get('PS_LANG_DEFAULT'), (int) $cart->id_shop);
        $text = [];
        $photo = null;
        foreach ($fields ?: [] as $field) {
            $id = (int) $field['id_customization_field'];
            if ((int) $field['type'] === Product::CUSTOMIZE_FILE) {
                $photo = $id;
            } else {
                $text[] = $id;
            }
        }
        sort($text);
        if (count($text) !== 2 || !$photo) {
            throw new RuntimeException('Unexpected gift fields');
        }
        return ['sender' => $text[0], 'note' => $text[1], 'photo' => $photo];
    }

    public static function rows(Cart $cart): array
    {
        $rows = [];
        foreach ($cart->getProducts(true) as $line) {
            $pid = (int) $line['id_product'];
            $cid = (int) $line['id_customization'];
            $product = new Product($pid);
            if (!Regalos::isGiftProduct($product) || !$cid || (int) $line['id_product_attribute']) {
                return [];
            }
            $fields = self::fields($product, $cart);
            $entries = Db::getInstance()->executeS('SELECT cd.`index`, cd.`value` FROM `' . _DB_PREFIX_ . 'customized_data` cd
                INNER JOIN `' . _DB_PREFIX_ . 'customization` c USING (id_customization)
                WHERE c.id_cart=' . (int) $cart->id . ' AND c.id_product=' . $pid . ' AND c.in_cart=1 AND c.id_customization=' . $cid, true, false);
            if (!$entries) {
                return [];
            }
            $values = array_column($entries, 'value', 'index');
            $photo = $values[$fields['photo']] ?? '';
            $rows[$cid] = [
                'cid' => $cid, 'pid' => $pid, 'name' => $line['name'], 'ref' => $product->reference,
                'qty' => (int) $line['cart_quantity'], 'price' => (float) $line['total_wt'],
                'sender' => $values[$fields['sender']] ?? '', 'note' => $values[$fields['note']] ?? '',
                'photo' => $photo, 'thumb' => preg_match('/^[a-f0-9]{32}$/D', $photo) && is_file(_PS_UPLOAD_DIR_.$photo.'_small') ? base64_encode(file_get_contents(_PS_UPLOAD_DIR_.$photo.'_small')) : '', 'fields' => $fields,
            ];
        }
        return $rows;
    }

    public static function add(Context $ctx, int $pid): void
    {
        $cart = $ctx->cart;
        $product = new Product($pid, false, (int) $ctx->language->id, (int) $ctx->shop->id);
        if (!Validate::isLoadedObject($product) || !$product->active || !$product->available_for_order
            || !$product->isAssociatedToShop() || !$product->checkAccess((int) $ctx->customer->id)
            || !Regalos::isGiftProduct($product) || Configuration::get('PS_CATALOG_MODE')) {
            throw new DomainException('Esta caja no está disponible.');
        }
        $ids = self::fields($product, $cart);
        $db = Db::getInstance();
        if (!$db->insert('customization', ['id_cart' => (int) $cart->id, 'id_product' => $pid, 'id_product_attribute' => 0])) {
            throw new RuntimeException('Draft creation failed');
        }
        $cid = (int) $db->Insert_ID();
        foreach (['sender','note'] as $name) {
            self::put($cid, $ids[$name], Product::CUSTOMIZE_TEXTFIELD, '', 0);
        }
        if ($cart->updateQty(1, $pid, 0, $cid) !== true) {
            throw new DomainException('No quedan suficientes unidades de esta caja.');
        }
    }

    private static function put(int $cid, int $field, int $type, string $value, float $price): void
    {
        if (!Db::getInstance()->insert('customized_data', [
            'id_customization' => $cid, 'index' => $field, 'type' => $type,
            'value' => pSQL($value), 'price' => $price,
        ], false, true, Db::REPLACE)) {
            throw new RuntimeException('Writing customization failed');
        }
    }

    public static function saveText(array $row, array $data, bool $complete): void
    {
        foreach (['sender','note'] as $name) {
            $value = $data[$name] ?? null;
            if (!is_string($value) || Tools::strlen($value) > 250 || ($value !== '' && !Validate::isMessage($value))) {
                throw new DomainException('Revisa tu mensaje y tu firma. Usa hasta 250 caracteres sin etiquetas.');
            }
            if ($complete && trim($value) === '') {
                throw new DomainException('Completa la firma y la dedicatoria de cada caja.');
            }
            self::put($row['cid'], $row['fields'][$name], Product::CUSTOMIZE_TEXTFIELD, trim($value), 0);
        }
    }

    public static function savePhoto(array $row, ?array $upload, bool $remove, array &$created): void
    {
        if ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE) {
            if ($upload['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($upload['tmp_name'])
                || ImageManager::validateUpload($upload, (int) Configuration::get('PS_PRODUCT_PICTURE_MAX_SIZE'))
                || !in_array((@getimagesize($upload['tmp_name']))[2] ?? 0, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_GIF], true)
                || !ImageManager::checkImageMemoryLimit($upload['tmp_name'])) {
                throw new DomainException('Elige una imagen JPG, PNG o GIF válida dentro del límite indicado.');
            }
            $file = bin2hex(random_bytes(16));
            $dest = _PS_UPLOAD_DIR_ . $file;
            $created[] = $file;
            if (!ImageManager::resize($upload['tmp_name'], $dest)
                || !ImageManager::resize($upload['tmp_name'], $dest . '_small',
                    (int) Configuration::get('PS_PRODUCT_PICTURE_WIDTH'), (int) Configuration::get('PS_PRODUCT_PICTURE_HEIGHT'))) {
                throw new DomainException('No se pudo procesar la foto. Prueba con otra imagen.');
            }
            self::put($row['cid'], $row['fields']['photo'], Product::CUSTOMIZE_FILE, $file, Regalos::PHOTO_SURCHARGE);
        } elseif ($remove && !Db::getInstance()->delete('customized_data',
            'id_customization=' . $row['cid'] . ' AND type=' . Product::CUSTOMIZE_FILE . ' AND `index`=' . $row['fields']['photo'])) {
            throw new RuntimeException('Cannot remove photo');
        }
    }

    public static function clean(array $files): void
    {
        foreach ($files as $file) {
            if (preg_match('/^[a-f0-9]{32}$/D', $file)
                && (int) Db::getInstance()->getValue('SELECT COUNT(*) FROM `' . _DB_PREFIX_ . 'customized_data`
                    WHERE type=' . Product::CUSTOMIZE_FILE . " AND value='" . pSQL($file) . "'", false) === 0) {
                @unlink(_PS_UPLOAD_DIR_ . $file);
                @unlink(_PS_UPLOAD_DIR_ . $file . '_small');
            }
        }
    }
}
