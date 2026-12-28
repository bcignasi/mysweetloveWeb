(() => {
  const root = document.querySelector('.msl-shop');
  const get = id => document.getElementById(id);
  const deliveryKey = 'msl-entrega-5';
  const delivery = key => { try { return JSON.parse(sessionStorage.getItem(key)) || {}; } catch { return {}; } };
  const keep = (key,data) => { try { sessionStorage.setItem(key,JSON.stringify(data)); } catch {} };
  const detail = document.querySelector('.msl-detail form');
  if (detail) {
    detail.elements.withPhoto.value = location.hash === '#con-foto' ? '1' : '0';
    detail.addEventListener('submit',()=>detail.querySelector('button').disabled=true);
    window.addEventListener('pageshow',()=>detail.querySelector('button').disabled=false);
  }
  if (document.body.id==='order-confirmation'){
    try{sessionStorage.removeItem('msl-destino-'+delivery('msl-checkout-ref'));sessionStorage.removeItem('msl-checkout-ref');sessionStorage.removeItem(deliveryKey)}catch{}
  }
  if(['order','checkout'].includes(document.body.id)){
    const cartId = document.querySelector('meta[name=msl-cart]')?.content;
    if(cartId && delivery('msl-checkout-ref')===cartId) {
      const data=delivery('msl-destino-'+cartId);
      if(data.recipient) populateCheckout(data);
    }
  }
  function populateCheckout(data) {
    // Solo se propone la dirección para un formulario de entrega nuevo.
    const name=data.recipient.trim().split(/\s+/);
    const address=document.querySelector('input[name=address1]')?.closest('form');
    if(address && !Number(address.querySelector('[name=id_address]')?.value) && !address.closest('#invoice-address')){
      const set = (key,value)=>{
        const field=address.querySelector('[name="'+key+'"]');
        if(field && (!field.value || ['firstname','lastname','id_state'].includes(key)))field.value=value;
      };
      if(!address.querySelector('[name=address1]')?.value){
        set('firstname',name.shift());set('lastname',name.join(' '));set('address1',data.street);
        set('city',data.town);set('postcode',data.cp);set('phone',data.to);set('id_state',String(data.state));
      }
    }
    const note=get('delivery_message');
    if(note&&!note.value)note.value=['Franja preferida: '+data.slot,'Teléfono de quien envía: '+data.from,data.note].filter(Boolean).join(' · ');
    const cal=document.querySelector('.regalos-calendar');
    if(!cal||cal.querySelector('input:checked'))return;
    const date=Array.from(cal.querySelectorAll('input')).find(el=>el.value===data.day);
    if(date){
      const option=get('delivery_option_'+cal.dataset.regalosCarrierId);
      if(option&&!option.checked)option.click();
      date.checked=true;
    }
  }
  if (!root) return;

  const form = root.querySelector('form');
  const key = 'msl-destino-' + root.dataset.cart;
  const previous = delivery(key), calendar = delivery(deliveryKey);
  const contact = ['recipient','street','town','to','from'];
  const values = [...contact,'note','cp','day','slot'];
  const rows = [...root.querySelectorAll('.line')];
  const euros = amount => amount.toLocaleString('es-ES',{style:'currency',currency:'EUR'});
  const valid = f => f.type==='tel' ? /^\+?[0-9]{9,15}$/.test(f.value.replace(/[ ().-]/g,'')) : !!f.value.trim();
  const validCP = () => /^(0[1-9]|[1-4][0-9]|5[0-2])[0-9]{3}$/.test(get('cp').value);
  let pending=false, request, state, total;
  function remember(){
    const data={state};
    for (const id of values) data[id]=get(id).value;
    keep(key,data);
    if(data.day) keep(deliveryKey,{cp:data.cp,dia:data.day});
  }
  function update(){
    let subtotal=0, complete=true;
    for(const row of rows){
      const id=row.dataset.cid, note=get('message'+id), signature=get('signature'+id);
      const group=note.closest('.message');
      const hasPhoto=get('picture'+id).files.length || (row.dataset.attached==='1' && group.querySelector('.preview input').value!=='1');
      const price=Number(row.dataset.price)+Number(root.dataset.photo)*row.dataset.qty*(Number(!!hasPhoto)-Number(row.dataset.attached));
      row.querySelector('.amount').textContent=euros(price);
      subtotal+=price;
      group.querySelector('.count').textContent=note.value.length+'/250';
      if(!valid(note)||!valid(signature))complete=false;
    }
    get('subtotal').textContent=euros(subtotal)+' EUR';
    const chosen=validCP()&&state&&get('day').value&&get('slot').value;
    const fee=root.dataset.fee;
    get('shipping').textContent=chosen?(fee!==''?euros(Number(fee)):'Al confirmar dirección'):'Pendiente de CP y franja';
    get('total').hidden=!chosen||fee==='';
    total=subtotal+Number(fee);
    get('sum').textContent=euros(total);
    const address=contact.every(k=>valid(get(k))) && get('recipient').value.trim().split(/\s+/).length>1;
    get('hint').hidden=!!(chosen&&address&&complete);
    get('hint').textContent=!address?'Completa los datos de entrega para poder pagar.':!chosen?'Elige día y franja de entrega.':'Escribe la dedicatoria y la firma de cada caja.';
    get('pay').disabled=pending||!chosen||!address||!complete;
  }
  async function checkCP(day='',slot=''){
    request?.abort();
    const ctrl=new AbortController();request=ctrl;
    const cp=get('cp').value;
    state=null;
    get('zip').value=cp;
    get('choices').hidden=true;
    get('day').length=1;get('slot').value='';get('slot').disabled=true;
    const err=get('cpError');err.hidden=true;
    update();
    if(!validCP()){
      if(cp.length===5){err.textContent='Introduce un código postal válido.';err.hidden=false}
      return;
    }
    err.textContent='Consultando fechas…';err.hidden=false;
    try{
      const data=await fetch(root.dataset.coverage,{method:'POST',body:new URLSearchParams({cp}),signal:ctrl.signal}).then(r=>r.json());
      if(request!==ctrl)return;
      if(!data.dates?.length){err.textContent='No hay entregas disponibles en esta zona.';return}
      err.hidden=true;state=data.state;
      for(const date of data.dates) get('day').add(new Option(new Date(date+'T12:00:00').toLocaleDateString('es-ES',{weekday:'long',day:'numeric',month:'long'}),date));
      if(data.dates.includes(day)){get('day').value=day;get('slot').disabled=false;get('slot').value=slot}
      get('choices').hidden=false;update();
    }catch{if(!ctrl.signal.aborted)err.textContent='No se pudo consultar la entrega. Introduce de nuevo el código postal.'}
  }
  for(const id of [...contact,'note'])get(id).value=previous[id]||'';
  get('cp').value=calendar.cp||previous.cp||'';
  checkCP(calendar.dia||previous.day,previous.slot);
  form.addEventListener('input',e=>{
    if(e.target.id==='cp')checkCP();
    if(e.target.id==='day')get('slot').disabled=!e.target.value;
    if(e.target.hasAttribute('aria-invalid'))validate(e.target);
    update();
  });
  function validate(f){
    if(!contact.includes(f.id))return;
    let err=get(f.id+'-error');
    if(!err){err=document.createElement('p');err.id=f.id+'-error';err.className='fieldError';f.after(err);f.setAttribute('aria-describedby',err.id)}
    err.hidden=valid(f)&&(f.id!=='recipient'||f.value.trim().split(/\s+/).length>1);
    f.setAttribute('aria-invalid',String(!err.hidden));
    err.textContent=f.type==='tel'?'Introduce de 9 a 15 cifras.':f.id==='recipient'?'Indica nombre y apellidos.':'Completa este campo.';
  }
  form.addEventListener('focusout',e=>validate(e.target));
  for(const block of root.querySelectorAll('.message')){
    const file=block.querySelector('[type=file]'), pic=block.querySelector('img'), remove=block.querySelector('.removePhoto');
    const clear=block.querySelector('.preview input');
    file.onchange=()=>{
      const img=file.files[0];if(!img)return;
      if(img.size>Number(root.dataset.max)||!['image/jpeg','image/png','image/gif'].includes(img.type)){
        file.value='';file.setCustomValidity('Comprueba el tamaño y el formato de la foto.');file.reportValidity();file.setCustomValidity('');
        pic.hidden=remove.hidden=clear.value==='1'||!pic.dataset.saved;
        if(pic.dataset.saved)pic.src=pic.dataset.saved;update();return;
      }
      if(pic.src.startsWith('blob:')) URL.revokeObjectURL(pic.src);
      pic.src=URL.createObjectURL(img);pic.hidden=remove.hidden=false;clear.value='0';update();
    };
    if(!pic.hidden)pic.dataset.saved=pic.src;
    remove.onclick=()=>{if(pic.src.startsWith('blob:'))URL.revokeObjectURL(pic.src);file.value='';clear.value='1';pic.hidden=remove.hidden=true;update()};
  }
  async function send(operation,line,after){
    if(pending)return;
    const data=new FormData(form);
    data.set('ajax','1');data.set('operation',operation);data.set('line',line||'');
    const errors=root.querySelectorAll('.msl-error');
    errors.forEach(el=>el.textContent='');
    pending=true;update();remember();
    root.setAttribute('inert','');root.setAttribute('aria-busy','true');
    try{
      const res=await fetch(form.action,{method:'POST',body:data});
      const result=await res.json();
      if(result.error){errors.forEach(el=>el.textContent=result.error);return}
      if(operation==='next')keep('msl-checkout-ref',root.dataset.cart);
      location.assign(after||result.url);
    }catch{errors.forEach(el=>el.textContent='No se ha podido confirmar el cambio. Revisa la cesta antes de reintentar.')}
    finally{if([...errors].some(el=>el.textContent)){root.removeAttribute('inert');root.removeAttribute('aria-busy');pending=false;update()}}
  }
  const more=root.querySelector('.listTitle a');
  more.addEventListener('click',e=>{
    if(e.ctrlKey||e.metaKey||e.shiftKey||e.altKey)return;
    e.preventDefault();send('save',null,more.href);
  });
  root.querySelectorAll('[data-action]').forEach(b=>b.onclick=()=>send(b.dataset.action,b.closest('.line')?.dataset.cid));
  form.onsubmit=e=>{e.preventDefault();if(!get('pay').disabled)send('next')};
  if(location.hash==='#foto')Array.from(root.querySelectorAll('.message input[type=file]')).at(-1)?.scrollIntoView({block:'center'});
  window.addEventListener('pageshow',e=>{if(e.persisted)location.reload()});
})();
