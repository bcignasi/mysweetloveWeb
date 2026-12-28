{extends file='parent:checkout/cart.tpl'}
{block name='content'}
{if !empty($msl_rows)}
<div class="msl-shop" data-cart="{$msl_cart_id}" data-fee="{$msl_delivery_fee}" data-photo="{$msl_photo_fee}" data-max="{$msl_photo_max}" data-coverage="{url entity='module' name='regalosenvios' controller='cobertura'}">
  <section class="basket">
    <div class="listTitle"><h1>Carrito<span class="cartSuffix"> de compras</span> ({$cart.products_count})</h1>
      <a class="outline" href="{$urls.pages.index}#top-ventas">Continúa comprando</a>
    </div>
    {foreach $msl_rows as $row}
      <article class="line" data-cid="{$row.cid}" data-qty="{$row.qty}" data-price="{$row.price}" data-attached="{if $row.photo}1{else}0{/if}">
        <div class="image {if $row.ref == 'RGL-LAB-02'}i1{elseif $row.ref == 'RGL-LAB-03'}i2{/if}"></div>
        <div>
          <a class="link productName" href="#message{$row.cid}">{$row.name|escape:'html':'UTF-8'} con tarjeta personalizada</a>
          <a class="cardInfo link" href="#message{$row.cid}"><span class="paper"><img alt="" src="{$urls.child_img_url}logo.png"></span><span><small>Tarjeta de la caja</small>My Sweet Love</span></a>
        </div>
        <span class="amount">{$row.price|string_format:"%.2f"|replace:".":","} €</span>
        <div class="modify"><div class="qty">
          <button type="button" data-action="minus" aria-label="Restar una unidad" {if $row.qty <= 1}disabled{/if}>−</button>
          <span>{$row.qty}</span><button type="button" data-action="plus" aria-label="Sumar una unidad">+</button>
        </div><button type="button" class="remove" data-action="remove">Quitar</button></div>
      </article>
    {/foreach}
    <p class="msl-error" role="alert"></p>
  </section>
  <form id="checkout" method="post" enctype="multipart/form-data" action="{url entity='module' name='regalos' controller='caja'}" autocomplete="off">
    <input type="hidden" name="token" value="{$static_token}">
    <input type="hidden" name="cartId" value="{$msl_cart_id}">
    <input type="hidden" name="operation" value="next">

<div class="totals" aria-live="polite">
<div class="cost"><span>Subtotal productos</span><span id="subtotal"></span></div>
<div class="cost"><span>Envío</span><span class="pending" id="shipping">Pendiente de CP y franja</span></div>
</div>
<div class="panel"><h2>ELIGE DÍA Y FRANJA DE ENTREGA</h2>
<div class="postcode"><label for="cp">Código postal de entrega</label><input id="cp" name="postalCode" inputmode="numeric" maxlength="5" required pattern="[0-9]{ldelim}5{rdelim}" placeholder="08001" aria-describedby="cpError"></div>
<p id="cpError" role="alert" hidden>Introduce un código postal español de cinco cifras.</p>
<div id="choices" hidden><label class="field" for="day">Día de entrega *</label><select required id="day"><option value="">Elige un día</option></select>
<label class="field" for="slot">Franja horaria *</label><select required id="slot" disabled><option value="">Elige una franja</option><option value="Mañana (9–14 h)">Mañana (9–14 h)</option><option value="Tarde (15–20 h)">Tarde (15–20 h)</option></select>
<p class="demo">Franja preferida, sujeta a confirmación del transportista.</p></div></div>
<div class="panel address"><h2>¿A quién se lo enviamos?</h2><h3>Indícanos los datos de entrega</h3>
<label class="field" for="recipient">¿Quién lo recibe? *</label><input id="recipient" placeholder="Nombre y apellidos del destinatario" required maxlength="120">
<label class="field" for="street">Dirección de entrega *</label><input id="street" placeholder="Calle, número, piso y puerta" required maxlength="150">
<div class="fields">
<div><label class="field" for="town">Población *</label><input id="town" required placeholder="Ej.: Barcelona" maxlength="100"></div>
<div><label class="field" for="zip">Código postal *</label><input readonly id="zip" placeholder="Se copia de arriba"></div>
<div><label class="field" for="to">Teléfono de quien lo recibe *</label><input id="to" type="tel" placeholder="Para coordinar la entrega" required maxlength="22"></div>
<div><label class="field" for="from">Tu teléfono *</label><input id="from" type="tel" placeholder="Para contactarte" required maxlength="22"></div></div>
<label class="field" for="note">Aviso para la entrega <span>(opcional)</span></label><input id="note" placeholder="Ej.: picar al timbre, llamar antes de subir…" maxlength="200">
<p class="discreet">✓ La dedicatoria se imprime sin precios.</p>
<div class="hint" id="hint" role="status">Completa los datos de entrega para poder pagar.</div></div>

    {foreach $msl_rows as $row}
      <div class="message" data-id="{$row.cid}">
        <h2><label for="message{$row.cid}">Tu mensaje{if count($msl_rows)>1} · {$row.name|escape:'html':'UTF-8'} ({$row@iteration}){/if}</label></h2>
        <textarea name="gift[{$row.cid}][note]" id="message{$row.cid}" placeholder="Escribe aquí tu mensaje…" maxlength="250" required>{$row.note|escape:'html':'UTF-8'}</textarea>
        <span class="count"></span>
        <label class="field" for="signature{$row.cid}">¿Quién firma? *</label>
        <input id="signature{$row.cid}" name="gift[{$row.cid}][sender]" placeholder="Tu nombre o apodo" required maxlength="250" value="{$row.sender|escape:'html':'UTF-8'}">
        <label class="field" for="picture{$row.cid}">Añade una foto <span>(opcional, +{$msl_photo_fee|string_format:"%.2f"|replace:".":","} €)</span></label>
        <input type="file" id="picture{$row.cid}" name="picture{$row.cid}" accept="image/jpeg,image/png,image/gif">
        <small>JPG, PNG o GIF · Hasta {($msl_photo_max / 1048576)|round:1} MB</small>
        <div class="preview">
          <img alt="Tu foto" {if $row.photo}src="data:image/jpeg;base64,{$row.thumb|escape:'html':'UTF-8'}"{else}hidden{/if}>
          <input type="hidden" name="removePhoto[{$row.cid}]" value="0">
          <button type="button" class="removePhoto" {if !$row.photo}hidden{/if}>Quitar foto</button>
        </div>
        {if $row.qty>1}<small>Las {$row.qty} unidades llevan el mismo mensaje. Añade otra caja por separado si quieres otra dedicatoria.</small>{/if}
      </div>
    {/foreach}
    <p class="info">Cada caja incluye una tarjeta My Sweet Love con tu dedicatoria impresa.</p>
    <button class="link save" type="button" data-action="save">Guardar personalización</button>
    <p class="msl-error" role="alert"></p>
    <div class="cost final" id="total" hidden><strong>Total estimado</strong><strong id="sum"></strong></div>
    <button class="primary" type="submit" id="pay" disabled>Finalizar compra</button>
    {* El JS de stripe_official espera este contenedor también antes del pago. *}
    <div id="payment-method-messaging-element"></div>
    <p class="demo">Revisa la dirección, el transporte y el importe final antes del pago.</p>
  </form>
</div>
{else}
  {$smarty.block.parent}
{/if}
{/block}

{block name='footer'}
  {include file='_partials/home/pie.tpl'}
{/block}
