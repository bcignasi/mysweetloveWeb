{* El módulo reemplaza .blockcart cuando se modifica la cesta por AJAX. *}
<div class="ps-shoppingcart">
  <div class="blockcart cart-preview" data-refresh-url="{$refresh_url}">
    <a class="msl-tool" href="{$cart_url}" rel="nofollow" aria-label="Carrito ({$cart.products_count})">
      <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M3 6h19l-3 10H6L3 6zm0 0-.75-2.5m8.75 16a1.5 1.5 0 0 1-3 0m9 0a1.5 1.5 0 0 1-3 0"/></svg>
      {if $cart.products_count > 0}<span class="msl-count">{$cart.products_count}</span>{/if}
    </a>
  </div>
</div>
