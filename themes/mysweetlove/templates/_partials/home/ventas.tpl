<section id="top-ventas" tabindex="-1" aria-labelledby="msl-ventas-title">
  <div class="msl-sales-head">
    <h2 id="msl-ventas-title">Top ventas</h2>
    <a href="#top-ventas" data-msl-open="all" aria-haspopup="dialog">Ver todas <span aria-hidden="true">→</span></a>
  </div>
  <ul class="msl-products" role="list">
    {widget_block name='ps_featuredproducts' hook='displayHome'}
      {include file='_partials/home/tarjetas.tpl' boxes=$products best=false}
    {/widget_block}
  </ul>
  <div class="msl-paginas" role="group" aria-label="Desplazar las cajas"><button type="button" aria-label="Cajas anteriores" disabled><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button><button type="button" aria-label="Cajas siguientes"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button></div>
</section>
