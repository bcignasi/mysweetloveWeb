{extends file='parent:index.tpl'}

{block name='page_content_top'}
  <div class="msl-front">
    <div class="msl-review-line">
      <a href="#opiniones">
        <span aria-hidden="true">★</span> {l s='Mensajes de nuestros clientes' d='Shop.Theme.Global'}
      </a>
    </div>
    <section class="msl-hero mbd-hp__hero" aria-labelledby="msl-title">
      <img class="msl-hero__photo" src="{$urls.child_img_url}portada.webp"
           fetchpriority="high" alt="{l s='Caja roja de corazón con golosinas y bombones' d='Shop.Theme.Global'}">
      <div class="msl-hero__copy">
        <p class="msl-kicker">My Sweet Love</p>
        <h2 id="msl-title">{l s='¿A quién quieres alegrar el día?' d='Shop.Theme.Global'}</h2>
        <p class="msl-intro">{l s='Elige tu cajita, escribe tu nota y envíasela a la persona que más quieres' d='Shop.Theme.Global'}</p>
        <div class="mbd-hp__cta">
        <a href="#top-ventas">Ver las cajas</a>
        <button type="button" class="msl-guia" aria-haspopup="dialog" data-msl-open="how">
          Cómo funciona
          <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2.5 10h15m-6-6 6 6-6 6"/></svg>
        </button>
      </div>
      </div>
    </section>
  <section id="envio4" aria-label="Consulta de entrega">
    <form id="zona4" method="post" action="{url entity='module' name='regalosenvios' controller='cobertura'}" novalidate>
      <label for="cp4"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/></svg><span>¿Cuándo llega tu regalo?</span></label>
      <div class="e4-control"><input type="text" id="cp4" name="cp" aria-label="Código postal de entrega" aria-describedby="respuesta4" placeholder="CP de entrega" autocomplete="shipping postal-code" inputmode="numeric" maxlength="5" required>
      <button type="submit">Ver fechas</button></div>
    </form>
    <div id="confirmado4" hidden>
      <svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/></svg><div><strong id="fecha4"></strong><small id="detalle4"></small></div>
      <button type="button" class="e4-edit" aria-haspopup="dialog">Cambiar</button>
    </div>
    <p id="respuesta4" role="status"></p>
  </section>
  </div>
{/block}

{block name='hook_home'}
  <div class="msl-home">
    {include file='_partials/home/ventas.tpl'}
    <section class="beneficios4" aria-label="Ventajas de tu regalo">
    <div><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 17V6a1 1 0 0 1 1-1h11v12H7m7-9h4l4 5v4h-1m-4 0h-3M2 17h1m19-4h-5V8"/><circle cx="5" cy="17.5" r="2.3"/><circle cx="19" cy="17.5" r="2.3"/></svg><span>Envíos a la Península</span></div>
    <div><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9.5"/><path d="M12 7v5l3 2"/></svg><span>Entrega programada</span></div>
    <div><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M7 3v4m10-4v4M3 10h18m-12 5 2 2 4-4"/></svg><span>Tú eliges el día</span></div>
    <div><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="15" rx="2.4"/><path d="M3 7l7 5m11-5-7 5M3 19l6-6m12 6-6-6"/><path fill="#fff6f3" d="M12 16c-7-5-3-9 0-6 3-3 7 1 0 6Z"/></svg><span>Dedicatoria personal</span></div>
  </section>
    {include file='_partials/home/destino.tpl'}
    {include file='_partials/home/ideas.tpl'}
  </div>
  {include file='_partials/home/mensajes.tpl'}
  {include file='_partials/home/preguntas.tpl'}
{/block}

{block name='footer'}
  {include file='_partials/home/pie.tpl'}
{/block}
