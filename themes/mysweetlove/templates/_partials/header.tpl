{* Cabecera del tema hijo. La cesta se sigue actualizando desde ps_shoppingcart. *}
{capture name='msl_banner'}{hook h='displayBanner'}{/capture}
{$smarty.capture.msl_banner nofilter}
<div class="msl-mast">
  <div class="msl-notice"><span>♡ Personaliza tu caja con una foto y una dedicatoria</span></div>
  <div class="msl-row">
    <button class="msl-tool msl-burger" type="button" aria-label="Abrir menú" aria-haspopup="dialog" data-panel="menu">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 5h18M3 12h18M3 19h18"/></svg>
    </button>
    <div class="msl-logo">
      {if $page.page_name == 'index'}<h1>{renderLogo}</h1>{else}{renderLogo}{/if}
    </div>
    <nav class="msl-links" aria-label="Navegación principal">
      <a href="{$urls.pages.index}#top-ventas"><span>Top ventas</span></a>
      <div class="msl-disclosure">
        <button type="button" aria-expanded="false" aria-controls="msl-categories">
          <span>Categorías</span>
          <svg aria-hidden="true" viewBox="0 0 16 16" width="14" height="14"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div id="msl-categories" hidden>
          {include file='_partials/msl-categories.tpl'}
        </div>
      </div>
      <button type="button" data-panel="how" aria-haspopup="dialog"><span>¿Cómo comprar?</span></button>
    </nav>
    <button class="msl-tool msl-favorites" type="button" aria-label="Favoritos" aria-haspopup="dialog" data-panel="saved">
      <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M12 21 3.5 12.5C-2 6.5 6 0 12 6.5 18 0 26 6.5 20.5 12.5Z" stroke-width="1.25"/></svg>
      <span class="msl-count" hidden></span>
    </button>
    <button class="msl-tool msl-find" type="button" aria-label="Buscar" aria-haspopup="dialog" data-panel="search">
      <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10.85 2c2.444 0 4.657.99 6.258 2.592A8.85 8.85 0 1 1 10.85 2ZM17.122 17.122 22 22"/></svg>
    </button>
    {if !$configuration.is_catalog}
      <div class="msl-cart">{widget name='ps_shoppingcart' hook='displayNav2'}</div>
    {/if}
  </div>
  {include file='_partials/msl-dialogs.tpl'}
</div>
