(() => {
  const people = document.querySelectorAll('#destino [data-person]');
  const suggestion = document.querySelector('#sugerencia');
  const sugerencias = [
  {para:'tu novio', id:3, motivo:'Elige una foto de vuestra primera cita y cuéntale qué recuerdas de ese día.'},
  {para:'tu novia', id:1, motivo:'Un bombón para cada uno y una nota para invitarla a vuestra próxima cita.'},
  {para:'tu amigo', id:2, motivo:'Golosinas y bombones para compartir. Reserva la nota para esa broma que solo entendéis vosotros.'},
  {para:'tu amiga', id:3, motivo:'Añade esa foto que siempre os hace reír y ponle un título en la dedicatoria.'},
  {para:'los peques', id:0, motivo:'Con los aros y corazones de colores puedes inventar un juego de pistas en la dedicatoria.'},
  {para:'tu abuelo', id:1, motivo:'Invítalo a una tarde de café y bombones. En la nota, dile qué día pasas a verlo.'},
  {para:'tu abuela', id:3, motivo:'Acompaña las golosinas con una foto de los dos y un recuerdo de cuando eras peque.'},
  {para:'alguien especial', id:2, motivo:'Si dudas entre golosinas y chocolate, esta caja lleva un poco de cada uno.'}
];
  const card = i => document.querySelector('#top-ventas [data-kind="'+['candies','chocolate','mix','photo'][i]+'"]');
  if (card(3)) document.querySelector('[data-photo-link]').href = card(3).querySelector('a').href;
  people.forEach((person, i) => person.addEventListener('click', () => {
    const active = person.getAttribute('aria-pressed') !== 'true';
    people.forEach(el => el.setAttribute('aria-pressed', String(active && el === person)));
    const {id,para,motivo} = sugerencias[i], box = card(id);
    suggestion.hidden = !active || !box;
    if (suggestion.hidden) return;
    const find = name => suggestion.querySelector('.msl-'+name);
    find('vista').replaceChildren(box.querySelector('.msl-box').cloneNode(true));
    find('para').textContent = 'Para '+para;
    find('nombre-caja').textContent = box.querySelector('.msl-box-title').textContent;
    find('importe').textContent = box.querySelector('.msl-box-price')?.textContent || '';
    find('motivo').textContent = motivo;
    find('avanzar').href = box.querySelector('a').href;
    suggestion.scrollIntoView({block:'nearest'});
  }));
  // El carrusel admite deslizamiento, flechas y navegación por puntos.
  const mensajes = document.getElementById('msl-mensajes');
  const puntos = document.querySelector('#opiniones .msl-puntos');
  const paso = () => mensajes.children[1].offsetLeft - mensajes.children[0].offsetLeft;
  const posicion = () => Math.round(mensajes.scrollLeft / paso());
  function irAMensaje(indice) {
    const total = puntos.childElementCount;
    const destino = (indice + total) % total;
    mensajes.scrollTo({left: destino * paso(), behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
  }
  function marcarPunto() {
    const actual = posicion();
    Array.from(puntos.children).forEach((boton, i) => boton.setAttribute('aria-pressed', String(i === actual)));
  }
  function ajustarPuntos() {
    const total = 1 + Math.round((mensajes.scrollWidth - mensajes.clientWidth) / paso());
    if (total !== puntos.childElementCount) {
      puntos.replaceChildren();
      for (let i = 0; i < total; i++) {
        const boton = document.createElement('button');
        boton.type = 'button';
        boton.setAttribute('aria-label', 'Mostrar desde el mensaje ' + (i + 1));
        boton.setAttribute('aria-controls', mensajes.id);
        boton.addEventListener('click', () => irAMensaje(i));
        puntos.append(boton);
      }
    }
    marcarPunto();
  }
  for (const boton of document.querySelectorAll('#opiniones [data-step]')) {
    boton.addEventListener('click', () => irAMensaje(posicion() + Number(boton.dataset.step)));
  }
  mensajes.addEventListener('scroll', marcarPunto, {passive:true});
  new ResizeObserver(ajustarPuntos).observe(mensajes);
  ajustarPuntos();
  
  // Desplazamiento por parejas en el catálogo móvil.
  {
    const rail = document.querySelector('#top-ventas .msl-products');
    const [previa, siguiente] = document.querySelectorAll('.msl-paginas button');
    function actualizarFlechas() {
      previa.parentElement.hidden = rail.scrollWidth <= rail.clientWidth + 1;
      previa.disabled = rail.scrollLeft <= 1;
      siguiente.disabled = rail.scrollLeft + rail.clientWidth >= rail.scrollWidth - 1;
    }
    function desplazar(sentido) {
      rail.scrollBy({left: sentido * (rail.clientWidth + parseFloat(getComputedStyle(rail).columnGap)),
        behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth'});
    }
    previa.onclick = () => desplazar(-1);
    siguiente.onclick = () => desplazar(1);
    rail.addEventListener('scroll', actualizarFlechas, {passive: true});
    new ResizeObserver(actualizarFlechas).observe(rail);
    actualizarFlechas();
  }
})();
