(() => {
  // Destino de la tarjeta con foto. El tema padre genera el formulario sin id.
  const personalization = document.querySelector('.js-product-customization');
  if (personalization && !personalization.id) {
    personalization.id = 'product-customization';
    if (location.hash === '#product-customization') personalization.scrollIntoView({block:'center'});
  }
  const root = document.querySelector('.msl-mast');
  if (!root) return;

  const menu = root.querySelector('.msl-disclosure');
  const toggle = menu.querySelector('button');
  const categories = root.querySelector('#msl-categories');
  const dialog = root.querySelector('#msl-panel');
  const title = dialog.querySelector('h2');
  const search = dialog.querySelector('input[type="search"]');
  const options = dialog.querySelector('.msl-options');
  const notice = options.querySelector('.msl-status');
  const boxes = Array.from(options.querySelectorAll('[data-box]'));
  const all = options.querySelector('.msl-view-all');
  const count = root.querySelector('.msl-favorites .msl-count');
  const storageKey = 'msl.favorites.v1';
  const names = {menu:'Menú', how:'¿Cómo comprar?', saved:'Favoritos', search:'Buscar'};
  // Agrupaciones del prototipo aplicadas a las referencias del catálogo de ensayo.
  const groups = {
    amor: ['RGL-LAB-01','RGL-LAB-02','RGL-LAB-03'],
    cumple: ['RGL-LAB-01','RGL-LAB-03','RGL-LAB-02'],
    amistad: ['RGL-LAB-01','RGL-LAB-03'],
    foto: ['RGL-LAB-01','RGL-LAB-02','RGL-LAB-03']
  };
  let favorites = new Set();
  try {
    const ids = JSON.parse(localStorage.getItem(storageKey) || '[]');
    if (Array.isArray(ids)) favorites = new Set(ids);
  } catch { /* En navegación restringida se mantiene la selección en memoria. */ }

  function expand(open) {
    toggle.setAttribute('aria-expanded', String(open));
    categories.hidden = !open;
  }
  let openedByHover = false;
  menu.addEventListener('pointerenter', event => {
    if (event.pointerType === 'mouse') {
      openedByHover = categories.hidden;
      expand(true);
    }
  });
  menu.addEventListener('pointerleave', () => {
    openedByHover = false;
    if (!categories.contains(document.activeElement)) expand(false);
  });
  toggle.addEventListener('click', event => {
    expand((event.detail && openedByHover) || categories.hidden);
    openedByHover = false;
  });
  menu.addEventListener('keydown', event => {
    if (event.key === 'Escape') {
      expand(false);
      toggle.focus();
    }
    if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
      event.preventDefault();
      expand(true);
      const buttons = Array.from(categories.querySelectorAll('button'));
      const i = buttons.indexOf(document.activeElement);
      const next = event.key === 'ArrowDown' ? i + 1 : (i < 0 ? buttons.length : i) - 1;
      buttons[(next + buttons.length) % buttons.length].focus();
    }
  });
  document.addEventListener('pointerdown', e => { if (!menu.contains(e.target)) expand(false); });
  document.addEventListener('focusin', e => { if (!menu.contains(e.target)) expand(false); });

  function refresh() {
    const mode = dialog.dataset.mode;
    const saved = mode === 'saved';
    const group = groups[mode];
    let visible = 0;
    let total = 0;
    for (const box of boxes) {
      const active = favorites.has(box.dataset.box);
      const save = box.querySelector('[data-save]');
      const label = box.querySelector('a span').textContent;
      save.setAttribute('aria-label', (active ? 'Quitar de favoritos: ' : 'Guardar en favoritos: ') + label);
      save.setAttribute('aria-pressed',String(active));
      if (active) total++;
      box.hidden = (saved && !active) || (group && !group.includes(box.dataset.ref)) || false;
      box.style.order = group ? group.indexOf(box.dataset.ref) : 0;
      if (!box.hidden) visible++;
    }
    count.hidden = !total;
    count.textContent = total || '';
    all.hidden = mode === 'all';
    notice.textContent = !visible ? (saved ? 'Todavía no tienes favoritos. Pulsa el corazón de una caja para guardarla.' : 'No hay cajas disponibles en esta selección.') :
      mode === 'foto' ? 'Puedes añadir la foto en el carrito.' : '';
  }
  refresh();

  function show(mode, heading) {
    expand(false);
    dialog.dataset.mode = mode;
    title.textContent = heading || names[mode];
    for (const view of dialog.querySelectorAll('[data-view]')) view.hidden = view.dataset.view !== mode;
    options.hidden = ['how','menu','search'].includes(mode);
    if (mode === 'menu') dialog.querySelector('details').open = false;
    if (mode === 'search') search.value = '';
    refresh();
    if (!dialog.open) dialog.showModal();
    dialog.scrollTop = 0;
    (mode === 'search' ? search : title).focus({preventScroll:true});
  }
  root.addEventListener('click', event => {
    const btn = event.target.closest('button');
    if (!btn) return;
    if (btn.hasAttribute('data-close')) dialog.close();
    if (btn.dataset.panel) show(btn.dataset.panel);
    if (btn.dataset.group) {
      if (categories.contains(btn)) toggle.focus({preventScroll:true});
      show(btn.dataset.group,btn.dataset.group === 'all' ? 'Todas las cajas' : btn.textContent.trim());
    }
    if (btn.hasAttribute('data-save')) {
      const id = btn.closest('[data-box]').dataset.box;
      if (favorites.has(id)) favorites.delete(id); else favorites.add(id);
      try { localStorage.setItem(storageKey,JSON.stringify([...favorites])); } catch {}
      refresh();
      if (dialog.dataset.mode === 'saved') (options.querySelector('[data-box]:not([hidden]) [data-save]') || all).focus();
    }
  });
  dialog.addEventListener('click', event => {
    if (event.target.closest('a')) dialog.close();
    if (event.target !== dialog) return;
    const rect = dialog.getBoundingClientRect();
    if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
  });
  for (const trigger of document.querySelectorAll('[data-msl-open]')) {
    trigger.addEventListener('click', event => {
      event.preventDefault();
      const mode = trigger.dataset.mslOpen || 'all';
      show(mode, trigger.dataset.heading || names[mode] || 'Personalizar mi caja');
    });
  }
  root.addEventListener('click', event => {
    const link = event.target.closest('a[href$="#top-ventas"],a[href$="#todas-las-cajitas"]');
    const section = link && document.getElementById(link.hash.slice(1));
    if (link && section) {
      event.preventDefault();
      expand(false);
      section.focus({preventScroll:true});
      section.scrollIntoView({block:'start'});
    }
  });
})();
