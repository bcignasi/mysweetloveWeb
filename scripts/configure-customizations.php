<?php

/** Configure native gift fields using the same command as the PrestaShop back office. */

use PrestaShop\PrestaShop\Core\Domain\Product\Customization\Command\SetProductCustomizationFieldsCommand;
use PrestaShop\PrestaShop\Core\Domain\Shop\ValueObject\ShopConstraint;
use Symfony\Component\Dotenv\Dotenv;

require '/var/www/html/autoload.php';
(new Dotenv())->usePutenv(false)->loadEnv('/var/www/html/.env');
require '/var/www/html/config/config.inc.php';

if (getenv('PS_DOMAIN') !== '127.0.0.1:8081') {
    throw new RuntimeException('Este script solo se puede ejecutar en el laboratorio local previsto.');
}

$shopId = (int) Configuration::get('PS_SHOP_DEFAULT');
$languageId = (int) Configuration::get('PS_LANG_DEFAULT');
Shop::setContext(Shop::CONTEXT_SHOP, $shopId);
Context::getContext()->shop = new Shop($shopId);
Context::getContext()->language = new Language($languageId);

$kernel = new AdminKernel('prod', false);
$kernel->boot();
$commandBus = $kernel->getContainer()->get('prestashop.core.command_bus');

$giftFields = [
    ['name' => '¿Quién lo envía?', 'type' => Product::CUSTOMIZE_TEXTFIELD, 'required' => true],
    ['name' => '¿Qué quieres decirle?', 'type' => Product::CUSTOMIZE_TEXTFIELD, 'required' => true],
    ['name' => 'Fotografía (opcional, +3,50 €)', 'previous_name' => 'Fotografía (opcional)', 'type' => Product::CUSTOMIZE_FILE, 'required' => false],
];

foreach (['RGL-LAB-01', 'RGL-LAB-02', 'RGL-LAB-03'] as $reference) {
    $productId = (int) Product::getIdByReference($reference);
    if (!$productId) {
        throw new RuntimeException('No existe el producto ' . $reference);
    }

    $product = new Product($productId);
    $fields = [];
    $existingNames = [];
    foreach ($product->getNonDeletedCustomizationFieldIds() as $fieldId) {
        $field = new CustomizationField($fieldId, null, $shopId);
        $name = $field->name[$languageId] ?? '';
        $existingNames[$name] = $fieldId;
        $fields[$fieldId] = [
            'id' => $fieldId,
            'type' => (int) $field->type,
            'localized_names' => $field->name,
            'is_required' => (bool) $field->required,
            'added_by_module' => (bool) $field->is_module,
        ];
    }

    foreach ($giftFields as $giftField) {
        $previousName = $giftField['previous_name'] ?? $giftField['name'];
        $fieldId = $existingNames[$giftField['name']] ?? $existingNames[$previousName] ?? null;
        $localizedNames = $fieldId ? $fields[$fieldId]['localized_names'] : [];
        foreach (Language::getLanguages(false, $shopId) as $language) {
            $langId = (int) $language['id_lang'];
            if (!isset($localizedNames[$langId]) || $localizedNames[$langId] === $previousName) {
                $localizedNames[$langId] = $giftField['name'];
            }
        }
        $definition = [
            'type' => $giftField['type'],
            'localized_names' => $localizedNames,
            'is_required' => $giftField['required'],
            'added_by_module' => false,
        ];
        if ($fieldId) {
            $definition['id'] = $fieldId;
            $fields[$fieldId] = $definition;
        } else {
            $fields[] = $definition;
        }
    }

    $commandBus->handle(new SetProductCustomizationFieldsCommand(
        $productId,
        array_values($fields),
        ShopConstraint::shop($shopId)
    ));

    $savedProduct = new Product($productId);
    echo $reference . ' | texto: ' . $savedProduct->text_fields
        . ' | imagen: ' . $savedProduct->uploadable_files
        . ' | personalización requerida: ' . $savedProduct->customizable . PHP_EOL;
}
