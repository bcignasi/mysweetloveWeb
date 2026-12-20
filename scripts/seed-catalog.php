<?php

/**
 * Creates the three provisional products in the local development shop.
 * Execute inside the regalos-lab PrestaShop container as www-data.
 */

require '/var/www/html/config/config.inc.php';

$context = Context::getContext();
$shopId = (int) Configuration::get('PS_SHOP_DEFAULT');
$languageId = (int) Configuration::get('PS_LANG_DEFAULT');
$homeCategoryId = (int) Configuration::get('PS_HOME_CATEGORY', null, null, $shopId);
Shop::setContext(Shop::CONTEXT_SHOP, $shopId);
$context->shop = new Shop($shopId);
$context->language = new Language($languageId);

if (getenv('PS_DOMAIN') !== '127.0.0.1:8081') {
    throw new RuntimeException('Este script solo se puede ejecutar en el laboratorio local previsto.');
}

$settings = [
    'PS_SHOP_NAME' => 'Regalos romanticos - laboratorio',
    'PS_SHOP_EMAIL' => 'tienda@regalos.test',
    'PS_MAIL_METHOD' => Mail::METHOD_SMTP,
    'PS_MAIL_SERVER' => 'mailpit',
    'PS_MAIL_SMTP_PORT' => 1025,
    'PS_MAIL_SMTP_ENCRYPTION' => 'off',
    'PS_MAIL_USER' => '',
    'PS_MAIL_PASSWD' => '',
    'PS_STOCK_MANAGEMENT' => 1,
    'PS_ORDER_OUT_OF_STOCK' => 0,
    'PS_CART_FOLLOWING' => 1,
];

foreach ($settings as $key => $value) {
    if (!Configuration::updateValue($key, $value)) {
        throw new RuntimeException('No se pudo guardar la configuración ' . $key);
    }
}

$categorySlug = 'cajas-de-regalo';
$categoryId = (int) Db::getInstance()->getValue(
    'SELECT c.id_category FROM `' . _DB_PREFIX_ . 'category` c '
    . 'JOIN `' . _DB_PREFIX_ . 'category_lang` cl ON cl.id_category = c.id_category '
    . 'WHERE c.id_parent = ' . $homeCategoryId . ' AND cl.id_lang = ' . $languageId
    . ' AND cl.id_shop = ' . $shopId . " AND cl.link_rewrite = '" . pSQL($categorySlug) . "'"
);

$category = new Category($categoryId ?: null);
$category->id_parent = $homeCategoryId;
$category->id_shop_default = $shopId;
$category->active = true;
$category->name = [$languageId => 'Cajas de regalo'];
$category->link_rewrite = [$languageId => $categorySlug];
$category->groupBox = array_column(Group::getGroups($languageId), 'id_group');

if (!$category->save()) {
    throw new RuntimeException('No se pudo guardar la categoría del laboratorio.');
}

$products = [
    [
        'name' => 'Caja de golosinas',
        'reference' => 'RGL-LAB-01',
        'slug' => 'caja-golosinas',
        'price' => '19.90',
        'description' => 'Selección ficticia de golosinas para probar la tienda.',
        'color' => [208, 104, 119],
    ],
    [
        'name' => 'Caja de chocolates',
        'reference' => 'RGL-LAB-02',
        'slug' => 'caja-chocolates',
        'price' => '24.90',
        'description' => 'Selección ficticia de chocolates para probar la tienda.',
        'color' => [111, 73, 62],
    ],
    [
        'name' => 'Caja mixta',
        'reference' => 'RGL-LAB-03',
        'slug' => 'caja-mixta',
        'price' => '29.90',
        'description' => 'Selección ficticia de golosinas y chocolates para probar la tienda.',
        'color' => [123, 108, 167],
    ],
];

function addPlaceholderImage(Product $product, array $data, int $shopId, int $languageId): void
{
    if (Image::getCover($product->id)) {
        return;
    }

    // These are intentionally neutral placeholders for testing the product image pipeline.
    $canvas = imagecreatetruecolor(450, 300);
    $background = imagecolorallocate($canvas, 248, 246, 242);
    $box = imagecolorallocate($canvas, ...$data['color']);
    $ink = imagecolorallocate($canvas, 45, 37, 36);
    $ribbon = imagecolorallocate($canvas, 255, 246, 226);

    imagefill($canvas, 0, 0, $background);
    imagefilledrectangle($canvas, 90, 95, 360, 221, $box);
    imagefilledrectangle($canvas, 75, 74, 375, 111, $box);
    imagefilledrectangle($canvas, 210, 74, 240, 221, $ribbon);
    imagefilledrectangle($canvas, 75, 143, 375, 165, $ribbon);
    imagestring($canvas, 5, 151, 247, 'IMAGEN DE PRUEBA', $ink);

    $source = tempnam(sys_get_temp_dir(), 'regalos-image-');
    imagejpeg($canvas, $source, 90);

    $image = new Image();
    $image->id_product = (int) $product->id;
    $image->position = 1;
    $image->cover = true;
    $image->legend = [$languageId => $data['name'] . ' - imagen provisional'];

    try {
        if (!$image->add()) {
            throw new RuntimeException('No se pudo registrar la imagen.');
        }

        $image->associateTo($shopId);
        $path = $image->getPathForCreation();
        if (!$path || !ImageManager::resize($source, $path . '.jpg')) {
            throw new RuntimeException('No se pudo guardar la imagen original.');
        }

        foreach (ImageType::getImagesTypes('products') as $type) {
            $destination = $path . '-' . $type['name'] . '.jpg';
            if (!ImageManager::resize($source, $destination, (int) $type['width'], (int) $type['height'])) {
                throw new RuntimeException('No se pudo generar la miniatura ' . $type['name']);
            }
        }
    } catch (Throwable $exception) {
        if ($image->id) {
            $image->delete();
        }
        throw $exception;
    } finally {
        unlink($source);
    }
}

foreach ($products as $data) {
    $productId = (int) Product::getIdByReference($data['reference']);
    $product = new Product($productId ?: null);
    $product->id_shop_default = $shopId;
    $product->id_category_default = (int) $category->id;
    $product->reference = $data['reference'];
    $product->name = [$languageId => $data['name']];
    $product->link_rewrite = [$languageId => $data['slug']];
    $product->description_short = [$languageId => $data['description']];
    $product->price = $data['price'];
    // No tax classification is implied by these fictitious prices.
    $product->id_tax_rules_group = 0;
    $product->active = true;
    $product->available_for_order = true;
    $product->show_price = true;
    $product->visibility = 'both';
    $product->minimal_quantity = 1;
    $product->condition = 'new';

    if (!$product->save()) {
        throw new RuntimeException('No se pudo guardar ' . $data['reference']);
    }

    $product->addToCategories([$homeCategoryId, (int) $category->id]);
    StockAvailable::setQuantity((int) $product->id, 0, 10, $shopId);
    StockAvailable::setProductOutOfStock((int) $product->id, 0, $shopId);
    addPlaceholderImage($product, $data, $shopId, $languageId);

    echo $product->id . ' | ' . $data['name'] . ' | ' . $data['price'] . ' EUR | stock: '
        . StockAvailable::getQuantityAvailableByProduct($product->id, 0, $shopId) . PHP_EOL;
}
