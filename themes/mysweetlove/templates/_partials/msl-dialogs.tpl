<dialog class="msl-panel" id="msl-panel" aria-labelledby="msl-panel-title">
  <div class="msl-panel-head">
    <a class="msl-panel-brand" href="{$urls.pages.index}"><img src="{$urls.child_img_url}logo.png" width="156" height="42" alt="My Sweet Love"></a>
    <h2 tabindex="-1" id="msl-panel-title">Menú</h2>
    <button class="msl-tool" type="button" aria-label="Cerrar" data-close>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7l10 10M17 7 7 17"/></svg>
    </button>
  </div>
  <nav data-view="menu" aria-label="Menú móvil" hidden>
    <a href="{$urls.pages.index}#top-ventas">Top ventas</a>
    <details>
      <summary>Categorías</summary>
      {include file='_partials/msl-categories.tpl'}
    </details>
    <button type="button" data-panel="how">¿Cómo comprar?</button>
  </nav>
  <div data-view="how" hidden>
    <ol>
      <li>Elige una caja de golosinas, chocolates o una mezcla.</li>
      <li>Abre su ficha, escribe tu dedicatoria y añade una foto si quieres. Guarda la personalización.</li>
      <li>Añade la caja al carrito, revisa el pedido y elige los detalles de entrega.</li>
    </ol>
    <a class="msl-panel-cta" href="{$urls.pages.index}#top-ventas">Ver las cajas</a>
  </div>
  <form role="search" data-view="search" action="{$urls.pages.search}" method="get" hidden>
    <label for="msl-keywords">¿Qué caja buscas?</label>
    <div class="msl-search-line">
      <input id="msl-keywords" type="search" name="s" placeholder="Golosinas, chocolates…" required>
      <button type="submit" class="msl-panel-cta">Buscar</button>
    </div>
  </form>
  <section class="msl-options" aria-label="Cajas" hidden>
    <p class="msl-status" role="status"></p>
    {widget_block name='ps_featuredproducts' hook='displayHome'}
      {foreach from=$products item=box}
        <div class="msl-option" data-box="{$box.id_product}" data-ref="{$box.reference|escape:'html':'UTF-8'}">
          <a href="{$box.url}">
            <span>{$box.name|escape:'html':'UTF-8'}</span>
            {if $box.show_price}<small>{$box.price}</small>{/if}
          </a>
          <button type="button" class="msl-tool" aria-pressed="false" data-save>
            <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21 3.5 12.5C-2 6.5 6 0 12 6.5 18 0 26 6.5 20.5 12.5Z" stroke-width="1.25"/></svg>
          </button>
        </div>
      {/foreach}
    {/widget_block}
    <button class="msl-view-all" type="button" data-group="all">Ver todas las cajas</button>
  </section>
  <div class="msl-extra">
    <a href="{$urls.pages.my_account}">Mi cuenta</a>
    <a href="{$urls.pages.contact}">Contacto</a>
  </div>
</dialog>
