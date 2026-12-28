// Comprueba la zona sin crear direcciones ni transmitir el código a terceros.
(() => {
  const form = document.getElementById('zona-envio');
  if (!form) return;
  const input = form.elements.cp;
  const status = document.getElementById('respuesta-cp');
  const submit = form.querySelector('button');
  let pending;

  function reset() {
    pending?.abort();
    pending = null;
    input.removeAttribute('aria-invalid');
    form.removeAttribute('aria-busy');
    submit.disabled = false;
    status.textContent = '';
  }
  function invalid() {
    input.setAttribute('aria-invalid', 'true');
    status.textContent = 'Introduce un código postal español de cinco cifras.';
    input.focus();
  }
  input.addEventListener('input', reset);
  window.addEventListener('pageshow', reset);
  form.addEventListener('submit', async event => {
    event.preventDefault();
    reset();
    const cp = input.value.trim();
    if (!/^[0-9]{5}$/.test(cp) || +cp.slice(0, 2) < 1 || +cp.slice(0, 2) > 52) {
      invalid();
      return;
    }
    const controller = new AbortController();
    pending = controller;
    const timeout = setTimeout(() => controller.abort(), 15000);
    form.setAttribute('aria-busy', 'true');
    submit.disabled = true;
    status.textContent = 'Comprobando la zona de envío…';
    const fallback = 'No hemos podido comprobar la zona. Inténtalo de nuevo.';
    try {
      const response = await fetch(form.action, {
        method: 'POST', body: new URLSearchParams({cp}),
        signal: controller.signal, credentials: 'same-origin',
        headers: {'Accept': 'application/json'}
      });
      if (!response.ok) throw new Error('Error de cobertura');
      const data = await response.json();
      if (pending !== controller) return;
      switch (data.status) {
        case 'invalid': invalid(); break;
        case 'outside':
          status.textContent = 'Esta demo solo incluye envíos a la Península.';
          break;
        case 'available':
          status.textContent = 'Hay envío de prueba para la zona de ' + data.province + ' (' + cp + '). La cobertura exacta depende de la dirección.';
          break;
        case 'unavailable':
          status.textContent = 'Por ahora no hay envíos de prueba para esta zona.';
          break;
        default: status.textContent = fallback;
      }
    } catch {
      if (pending === controller) status.textContent = fallback;
    } finally {
      clearTimeout(timeout);
      if (pending === controller) {
        pending = null;
        submit.disabled = false;
        form.removeAttribute('aria-busy');
      }
    }
  });
})();
