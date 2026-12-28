<?php
if (!defined('_PS_VERSION_')) { exit; }

class RegalosCajaModuleFrontController extends ModuleFrontController
{
    public function postProcess()
    {
        $ctx = $this->context;
        $cart = $ctx->cart;
        $db = Db::getInstance();
        $redirect = $ctx->link->getPageLink('cart', true, null, ['action' => 'show']);
        $created = $obsolete = [];
        $isAjax = isset($_POST['ajax']);
        $error = '';
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($_POST['token'] ?? null)
                || !hash_equals(Tools::getToken(false), $_POST['token'])) {
                throw new DomainException('Recarga la página para volver a intentarlo.');
            }
            $op = $_POST['operation'] ?? '';
            if ($cart->id && ($cart->orderExists() || (int) $cart->id_shop !== (int) $ctx->shop->id)) {
                throw new DomainException('Este carrito ya no está disponible.');
            }
            if ($op === 'add' && !$cart->id) {
                if (!$cart->add()) { throw new RuntimeException('Cart creation failed'); }
                $ctx->cookie->id_cart = (int) $cart->id;
            }
            if (!$cart->id || !$db->execute('START TRANSACTION')) {
                throw new DomainException('No hay una cesta activa.');
            }
            $locked = $db->executeS('SELECT id_cart FROM `' . _DB_PREFIX_ . 'cart` WHERE id_cart=' . (int) $cart->id . ' FOR UPDATE', true, false);
            if (!$locked || $cart->orderExists()) { throw new DomainException('Revisa la cesta antes de continuar.'); }

            if ($op === 'add') {
                RegalosCart::add($ctx, (int) ($_POST['pid'] ?? 0));
                if (!empty($_POST['withPhoto'])) { $redirect .= '#foto'; }
            } else {
                if ((int) ($_POST['cartId'] ?? 0) !== (int) $cart->id) {
                    throw new DomainException('La cesta ha cambiado. Recarga la página.');
                }
                $rows = RegalosCart::rows($cart);
                if (!$rows || !in_array($op, ['next','save','plus','minus','remove'], true)) {
                    throw new DomainException('Revisa la cesta antes de continuar.');
                }
                $target = (int) ($_POST['line'] ?? 0);
                if (!isset($rows[$target]) && !in_array($op, ['next','save'], true)) {
                    throw new DomainException('La caja ya no está en el carrito.');
                }
                foreach ($rows as $cid => $row) {
                    if ($op === 'remove' && $cid === $target) { continue; }
                    RegalosCart::saveText($row, $_POST['gift'][$cid] ?? [], $op === 'next');
                    $upload = $_FILES['picture'.$cid] ?? null;
                    $remove = !empty($_POST['removePhoto'][$cid]);
                    if ($remove || ($upload && $upload['error'] !== UPLOAD_ERR_NO_FILE)) {
                        RegalosCart::savePhoto($row, $upload, $remove, $created);
                        $obsolete[] = $row['photo'];
                    }
                }
                if ($op === 'next') {
                    $this->module->assertValidGiftCart(new Cart((int) $cart->id));
                    $redirect = $ctx->link->getPageLink('order', true);
                } elseif ($op !== 'save') {
                    $row = $rows[$target];
                    $ok = $op === 'remove' ? $cart->deleteProduct($row['pid'], 0, $target)
                        : $cart->updateQty(1, $row['pid'], 0, $target, $op === 'plus' ? 'up' : 'down');
                    if ($ok !== true) { throw new DomainException('Comprueba las existencias antes de añadir otra unidad.'); }
                }
                $cart->update();
            }
            if (!$db->execute('COMMIT')) { throw new RuntimeException('Commit failed'); }
        } catch (Throwable $e) {
            $db->execute('ROLLBACK');
            $error = $e instanceof DomainException ? $e->getMessage() : 'No se pudo guardar la caja. Vuelve a intentarlo.';
            if (!($e instanceof DomainException)) {
                error_log('My Sweet Love: '.get_class($e).' in '.basename($e->getFile()).':'.$e->getLine());
            }
        }
        RegalosCart::clean($error === '' ? $obsolete : $created);
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            header('Cache-Control: no-store');
            $this->ajaxRender(json_encode(['error' => $error, 'url' => $redirect]));
            exit;
        }
        if ($error !== '') {
            $this->errors[] = $error;
            $this->redirectWithNotifications($redirect);
        }
        Tools::redirect($redirect);
    }
}
