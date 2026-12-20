<?php

/** Configure the provisional shipping options in the local gift-shop laboratory. */

require '/var/www/html/config/config.inc.php';

if (getenv('PS_DOMAIN') !== '127.0.0.1:8081') {
    throw new RuntimeException('Este script solo se puede ejecutar en el laboratorio local previsto.');
}

$shopId = (int) Configuration::get('PS_SHOP_DEFAULT');
$languageId = (int) Configuration::get('PS_LANG_DEFAULT');
Shop::setContext(Shop::CONTEXT_SHOP, $shopId);
Context::getContext()->shop = new Shop($shopId);
Context::getContext()->language = new Language($languageId);

// España es el único país activo del laboratorio y sus provincias usan esta zona.
$country = new Country((int) Country::getByIso('ES'));
$zoneId = (int) $country->id_zone;
$groups = array_column(Group::getGroups($languageId), 'id_group');
$db = Db::getInstance();

$services = [
    [
        'key' => 'REGALOS_CARRIER_STANDARD_REFERENCE',
        'name' => 'Envío estándar',
        'delay' => '2-4 días laborables (prueba)',
        'price' => 3.90,
    ],
    [
        'key' => 'REGALOS_CARRIER_SCHEDULED_REFERENCE',
        'name' => 'Entrega en fecha seleccionada',
        'delay' => 'Servicio de fecha programada (prueba)',
        'price' => 6.90,
    ],
];

$standardCarrierId = null;
foreach ($services as $service) {
    $reference = (int) Configuration::get($service['key']);
    $carrier = $reference ? Carrier::getCarrierByReference($reference) : false;
    if (!$carrier) {
        // Allow retrying an interrupted setup before its reference was saved.
        $existingId = (int) $db->getValue('SELECT id_carrier FROM `' . _DB_PREFIX_ . 'carrier`'
            . ' WHERE deleted = 0 AND name = \'' . pSQL($service['name']) . '\'');
        $carrier = new Carrier($existingId ?: null);
    }

    $carrier->name = $service['name'];
    $carrier->shipping_method = Carrier::SHIPPING_METHOD_PRICE;
    $carrier->shipping_handling = false;
    $carrier->is_free = false;
    $carrier->range_behavior = 0;
    foreach (Language::getLanguages(false, $shopId) as $language) {
        $carrier->delay[(int) $language['id_lang']] = $service['delay'];
    }

    if (Validate::isLoadedObject($carrier)) {
        if (!$carrier->update()) {
            throw new RuntimeException('No se pudo actualizar ' . $service['name']);
        }
    } else {
        $carrier->active = false;
        $carrier->is_module = false;
        $carrier->shipping_external = false;
        if (!$carrier->add()) {
            throw new RuntimeException('No se pudo crear ' . $service['name']);
        }
        // PrestaShop registra la referencia al insertar el transportista.
        $carrier = new Carrier((int) $carrier->id);
    }

    if (!$carrier->associateTo([$shopId]) || !$carrier->setGroups($groups)
        || !$carrier->setTaxRulesGroup(0)) {
        throw new RuntimeException('No se pudieron configurar las asociaciones de ' . $service['name']);
    }
    if (!$carrier->getZone($zoneId) && !$carrier->addZone($zoneId)) {
        throw new RuntimeException('No se pudo asociar la zona de entrega.');
    }

    // Un rango amplio, con tarifa constante por envío, no por caja.
    $ranges = RangePrice::getRanges($carrier->id);
    if ($ranges === false || count($ranges) > 1) {
        throw new RuntimeException('Rangos inesperados en ' . $service['name']);
    }
    $range = new RangePrice($ranges ? (int) $ranges[0]['id_range_price'] : null);
    $range->id_carrier = (int) $carrier->id;
    $range->delimiter1 = 0;
    $range->delimiter2 = 100000;
    if (!(Validate::isLoadedObject($range) ? $range->update() : $range->add())) {
        throw new RuntimeException('No se pudo guardar el rango del transportista.');
    }

    // RangePrice creates a zero-price row when inserted. Replace its price for this shop.
    if (!$carrier->addDeliveryPrice([[
        'id_carrier' => (int) $carrier->id,
        'id_range_price' => (int) $range->id,
        'id_range_weight' => null,
        'id_zone' => $zoneId,
        'price' => $service['price'],
    ]], true)) {
        throw new RuntimeException('No se pudo guardar la tarifa de ' . $service['name']);
    }

    $carrier->active = !$carrier->is_module || Module::isEnabled($carrier->external_module_name);
    if (!$carrier->update() || !Configuration::updateValue($service['key'], (int) $carrier->id_reference)) {
        throw new RuntimeException('No se pudo activar ' . $service['name']);
    }

    $standardCarrierId ??= (int) $carrier->id;
    echo $service['name'] . ': referencia=' . $carrier->id_reference
        . '; id=' . $carrier->id . '; tarifa=' . number_format($service['price'], 2) . ' EUR' . PHP_EOL;
}

// Retire the installer-provided collection option from the mock checkout.
$defaultPickupId = (int) $db->getValue('SELECT id_carrier FROM `' . _DB_PREFIX_ . 'carrier`'
    . ' WHERE name = \'Click and collect\' AND deleted = 0');
if ($defaultPickupId) {
    $pickup = new Carrier($defaultPickupId);
    $pickup->active = false;
    if (!$pickup->update()) {
        throw new RuntimeException('No se pudo desactivar la recogida de ejemplo.');
    }
}

if (!Configuration::updateValue('PS_CARRIER_DEFAULT', $standardCarrierId)) {
    throw new RuntimeException('No se pudo establecer el transportista estándar por defecto.');
}

Carrier::resetStaticCache();
