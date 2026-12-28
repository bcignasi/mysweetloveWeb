{extends file='parent:catalog/product.tpl'}
{block name='content'}
{if in_array($product.reference, ['RGL-LAB-01','RGL-LAB-02','RGL-LAB-03'])}
  <section class="msl-detail">
    <div role="img" aria-label="{$product.name|escape:'html':'UTF-8'}" class="image {if $product.reference=='RGL-LAB-02'}i1{elseif $product.reference=='RGL-LAB-03'}i2{/if}"></div>
    <div>
      <h1>{$product.name|escape:'html':'UTF-8'}</h1>
      {if $product.show_price}<p class="detail-price">{$product.price}</p>{/if}
      <p>{if $product.reference=='RGL-LAB-01'}Corazones de azúcar, aros, fresas y nubes.{elseif $product.reference=='RGL-LAB-02'}Surtido de bombones de tres chocolates.{else}Bombones, aros de melocotón y nubes.{/if}</p>
      <p>La dedicatoria la escribes en el carrito. Tu caja incluye una tarjeta y puedes añadir una foto por {$msl_product_photo|string_format:"%.2f"|replace:".":","} €.</p>
      {if $product.add_to_cart_url || ($product.available_for_order && $product.quantity > 0 && !$configuration.is_catalog)}
        <form method="post" action="{url entity='module' name='regalos' controller='caja'}">
          <input type="hidden" name="token" value="{$static_token}">
          <input type="hidden" name="pid" value="{$product.id_product|intval}">
          <input type="hidden" name="operation" value="add">
          <input type="hidden" name="withPhoto" value="0">
          <button type="submit" class="primary">Añadir al carrito{if $product.show_price} · {$product.price}{/if}</button>
        </form>
      {else}
        <p>Esta caja no está disponible ahora.</p>
      {/if}
      <p><a class="link" href="{$urls.pages.index}#top-ventas">← Ver todas las cajas</a></p>
    </div>
  </section>
{else}
  {$smarty.block.parent}
{/if}
{/block}

{block name='footer'}
  {include file='_partials/home/pie.tpl'}
{/block}
