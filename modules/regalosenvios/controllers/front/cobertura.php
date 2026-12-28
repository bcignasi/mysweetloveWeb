<?php
/**
 * Comprobación orientativa de la zona de envío. No crea una dirección ni altera el carrito.
 */
class RegalosenviosCoberturaModuleFrontController extends ModuleFrontController
{
    // Prefijo provincial del CP -> sufijo de state.iso_code de PrestaShop para España.
    private const PROVINCES = [
        1 => 'VI', 'AB', 'A', 'AL', 'AV', 'BA', 'PM', 'B', 'BU', 'CC',
        'CA', 'CS', 'CR', 'CO', 'C', 'CU', 'GI', 'GR', 'GU', 'SS',
        'H', 'HU', 'J', 'LE', 'L', 'LO', 'LU', 'M', 'MA', 'MU',
        'NA', 'OR', 'O', 'P', 'GC', 'PO', 'SA', 'TF', 'S', 'SG',
        'SE', 'SO', 'T', 'TE', 'TO', 'V', 'VA', 'BI', 'ZA', 'Z',
        'CE', 'ML',
    ];
    // Límite del simulador 2.0. No sustituye a las reglas de los transportistas.
    private const OUTSIDE_DEMO = [7, 35, 38, 51, 52];

    public function postProcess()
    {
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        try {
            $result = $this->check($_POST['cp'] ?? null);
        } catch (Throwable $e) {
            http_response_code(503);
            $result = ['status' => 'unknown'];
        }
        if ($result['status'] === 'available') {
            require_once dirname(__DIR__, 2) . '/src/DeliveryCalendar.php';
            $result['dates'] = (new RegalosDeliveryCalendar())->availableDates();
            $result['state'] = (int) $result['state'];
        }
        $this->ajaxRender(json_encode($result, JSON_UNESCAPED_UNICODE));
        exit;
    }

    private function check($postcode): array
    {
        if (!is_string($postcode) || !preg_match('/^[0-9]{5}$/D', $postcode)) {
            return ['status' => 'invalid'];
        }

        $prefix = (int) substr($postcode, 0, 2);
        if (!isset(self::PROVINCES[$prefix])) {
            return ['status' => 'invalid'];
        }
        if (in_array($prefix, self::OUTSIDE_DEMO, true)) {
            return ['status' => 'outside'];
        }

        $country = new Country((int) Country::getByIso('ES'));
        if (!Validate::isLoadedObject($country) || !$country->active || !$country->isAssociatedToShop()) {
            return ['status' => 'unavailable'];
        }
        $state = Db::getInstance()->getRow(
            'SELECT id_state, name, active, id_zone FROM `' . _DB_PREFIX_ . 'state`
             WHERE id_country = ' . (int) $country->id . " AND iso_code = 'ES-" . self::PROVINCES[$prefix] . "'"
        );
        if (!$state) {
            return ['status' => 'unknown'];
        }
        if (!$state['active'] || !(int) $state['id_zone']) {
            return ['status' => 'unavailable'];
        }

        $groups = $this->context->customer->isLogged(true)
            ? $this->context->customer->getGroups()
            : [(int) Configuration::get('PS_UNIDENTIFIED_GROUP')];
        $services = [
            (int) Configuration::get('REGALOS_CARRIER_STANDARD_REFERENCE'),
            (int) Configuration::get('REGALOS_CARRIER_SCHEDULED_REFERENCE'),
        ];
        $carriers = Carrier::getCarriers((int) $this->context->language->id, true, false,
            (int) $state['id_zone'], $groups, Carrier::ALL_CARRIERS);
        foreach ($carriers as $carrier) {
            if ((int) $carrier['id_reference'] > 0 && in_array((int) $carrier['id_reference'], $services, true)) {
                return ['status' => 'available', 'province' => $state['name'], 'state' => $state['id_state']];
            }
        }

        return ['status' => 'unavailable'];
    }
}
