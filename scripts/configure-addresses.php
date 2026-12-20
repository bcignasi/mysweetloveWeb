<?php

/** Configure the Spanish address form in the local gift-shop laboratory. */

require '/var/www/html/config/config.inc.php';

if (getenv('PS_DOMAIN') !== '127.0.0.1:8081') {
    throw new RuntimeException('Este script solo se puede ejecutar en el laboratorio local previsto.');
}

$countryId = (int) Country::getByIso('ES');
$country = new Country($countryId);
if (!Validate::isLoadedObject($country)) {
    throw new RuntimeException('No se encontró el país España.');
}

// Los pedidos ficticios no necesitan el documento de identidad del destinatario.
// La configuración fiscal de producción se definirá posteriormente.
$country->need_identification_number = false;
if (!$country->update()) {
    throw new RuntimeException('No se pudo actualizar la configuración del país.');
}

$addressFormat = new AddressFormat($countryId);
$addressFormat->format = implode("\n", [
    'firstname lastname',
    'company',
    'vat_number',
    'address1',
    'address2',
    'postcode city',
    'State:name',
    'Country:name',
    'phone',
]);
if (!$addressFormat->update()) {
    throw new RuntimeException('No se pudo actualizar el formulario de direcciones.');
}

// Preserve the previously configured required fields when adding the telephone.
$customerAddress = new CustomerAddress();
$requiredFields = $customerAddress->getFieldsRequiredDB();
if (!in_array('phone', $requiredFields, true)) {
    $requiredFields[] = 'phone';
    if (!$customerAddress->addFieldsRequiredDatabase($requiredFields)) {
        throw new RuntimeException('No se pudo exigir el teléfono en el formulario.');
    }
}

echo 'Configuración de direcciones de España aplicada.' . PHP_EOL;
