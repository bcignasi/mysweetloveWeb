<div class="msl-feedback">
<div class="msl-retomar">
  <p>¿Qué escribirías tú?</p>
  <a class="msl-avanzar" href="#top-ventas">Elegir mi caja</a>
</div>
<section class="msl-preguntas" id="preguntas" aria-labelledby="titulo-preguntas">
  <h2 id="titulo-preguntas">Preguntas frecuentes</h2>
  <div class="msl-dudas">
    <details name="duda4">
      <summary>¿Puedo elegir el día de entrega?</summary>
      <p>Sí. Introduce el código postal de quien recibirá el regalo y elige un día en el calendario. Podrás revisarlo en el carrito. La fecha se confirma al elegir el transporte.</p>
      <button type="button" class="msl-ver-fechas" aria-haspopup="dialog" aria-controls="e4">Consultar fechas</button>
      <p class="msl-respuesta-fecha" role="status" hidden></p>
    </details>
    <details name="duda4">
      <summary>¿Dónde enviáis y cuánto cuesta el envío?</summary>
      <p>Consulta la cobertura con el código postal. El importe depende de la dirección y el transporte. La tienda de pruebas admite entregas en la Península.</p>
    </details>
    <details name="duda4">
      <summary>¿Cómo añado una foto y una dedicatoria?</summary>
      <p>Elige una caja y añádela al carrito. Allí podrás escribir la dedicatoria, firmarla y subir una foto si quieres.</p>
      <a href="#top-ventas" data-photo-link>Ver la caja con foto</a>
    </details>
    <details name="duda4">
      <summary>¿Puedo cambiar el mensaje o la foto?</summary>
      <p>Sí. Puedes cambiar la dedicatoria y la fotografía en el carrito antes de continuar con el pedido.</p>
    </details>
    <details name="duda4">
      <summary>¿Aparecerá el precio en el paquete?</summary>
      <p>En la tarjeta de ejemplo solo aparece tu mensaje. Aún estamos confirmando si el paquete llevará algún documento con el importe.</p>
    </details>
    <details name="duda4">
      <summary>¿Puedo enviar el regalo de forma anónima?</summary>
      <p>La firma es obligatoria. Todavía no podemos garantizar que el nombre de quien envía el regalo quede oculto en la etiqueta o en los avisos de entrega.</p>
    </details>
    <details name="duda4">
      <summary>¿Qué pasa si no hay nadie en casa?</summary>
      <p>Elige una fecha en la que alguien pueda recibir la caja. Las opciones de recogida o de segundo intento de entrega están pendientes de confirmación con la empresa de transporte.</p>
    </details>
    <details name="duda4">
      <summary>¿Cómo se conservan los chocolates y las golosinas?</summary>
      <p>Guarda la caja en un lugar fresco y seco, lejos del sol y de fuentes de calor. Sigue las indicaciones de conservación y consumo de cada producto.</p>
    </details>
  </div>
</section>
</div>
<dialog id="e4" aria-labelledby="e4titulo">
  <button class="e4-close" aria-label="Cerrar sin guardar" type="button">×</button>
  <h2 id="e4titulo">Entrega de tu regalo</h2>
  <form id="e4-form" novalidate>
    <label for="e4-cp">Código postal de entrega</label>
    <div class="e4-control"><svg viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.8"/></svg><input id="e4-cp" type="text" inputmode="numeric" autocomplete="shipping postal-code" aria-describedby="e4-error" placeholder="5 cifras" maxlength="5" required><button>Consultar</button></div>
    <div id="e4-error" role="alert"></div>
  </form>
  <div id="e4-picker" hidden>
    <div id="e4-first"></div>
    <div class="e4-month"><button type="button" aria-label="Mes anterior" id="e4-prev">‹</button><strong id="e4-title" aria-live="polite"></strong><button type="button" id="e4-next" aria-label="Mes siguiente">›</button></div>
    <div class="e4-days" aria-hidden="true"><span>L</span><span>M</span><span>X</span><span>J</span><span>V</span><span>S</span><span>D</span></div>
    <div class="e4-days" id="e4-grid" role="group" aria-labelledby="e4-title"></div>
    <div class="e4-choice" aria-live="polite"><strong id="e4-when"></strong><span id="e4-fee"></span></div>
    <button type="button" id="e4-save">Guardar entrega</button>
  </div>
  <p class="e4-hint">Fechas orientativas. Confirma la entrega al elegir el transporte.</p>
</dialog>
