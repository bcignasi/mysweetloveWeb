<footer id="footer" class="msl-foot">
  <div class="msl-foot-inner">
    <div class="msl-foot-logo">
      <a href="{$urls.pages.index}" aria-label="My Sweet Love, inicio"><img src="{$urls.child_img_url}logo.png" width="228" height="61" alt="My Sweet Love" loading="lazy"></a>
    </div>
    <div class="msl-foot-grid">
      <section>
        <h2>Sobre My Sweet Love</h2>
        <p>En My Sweet Love preparamos cajas de golosinas y chocolates en forma de corazón. Tú eliges los dulces, la foto y esas palabras que solo entendéis los dos.</p>
      </section>
      <nav aria-label="Explora">
        <h2>Explora</h2>
        <a href="{$urls.pages.index}#top-ventas">Nuestras cajas</a>
        <a href="{$urls.pages.index}#destino">¿Para quién es el regalo?</a>
        <button type="button" aria-haspopup="dialog" data-msl-open="all">Personalizar mi caja</button>
        <button type="button" aria-haspopup="dialog" data-msl-open="how">¿Cómo comprar?</button>
        <a href="{$urls.pages.index}#opiniones">Mensajes de clientes</a>
      </nav>
      <section class="msl-news" aria-describedby="msl-news-note">
        <h2>Suscríbete para más</h2>
        <p>Recibe novedades, promociones y descuentos de My Sweet Love.</p>
        <div>
          <input type="email" placeholder="Tu correo" aria-label="Tu correo" disabled>
          <button type="button" disabled>Suscribirme →</button>
        </div>
        <small id="msl-news-note">Vista previa. La suscripción está desactivada.</small>
      </section>
    </div>
    <div class="msl-foot-base">
      <span>© My Sweet Love {$smarty.now|date_format:'%Y'}</span>
      <span>Tienda de demostración · Sin pagos ni envíos</span>
    </div>
  </div>
</footer>
