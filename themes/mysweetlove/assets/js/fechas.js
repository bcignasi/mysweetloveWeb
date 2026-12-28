(() => {
  const id = key => document.getElementById(key);
  const form=id('zona4'), panel=id('e4'), input=id('e4-cp'), inicio=id('cp4');
  const storageKey='msl-entrega-5';
  const largo = new Intl.DateTimeFormat('es-ES',{weekday:'long', day:'numeric', month:'long'});
  const mes = new Intl.DateTimeFormat('es-ES',{month:'long',year:'numeric'});
  const formato = date => [date.getFullYear(),date.getMonth()+1,date.getDate()].map(n=>String(n).padStart(2,'0')).join('-');
  const fecha = key => new Date(key+'T12:00:00');
  const titulo = str => str[0].toUpperCase()+str.slice(1);
  const fechaVisible = dia => largo.format(fecha(dia));
  let days=[],cursor,seleccion={},request;
  function accion(text,fn,c) {
    const b=document.createElement('button');b.type='button';b.className=c;b.textContent=text;b.onclick=fn;return b;
  }
  function pintarMes(enfocar=false){
    const min=days[0]; id('e4-next').disabled=formato(cursor).slice(0,7)>=days.at(-1).slice(0,7);
    id('e4-title').textContent=titulo(mes.format(cursor));
    id('e4-prev').disabled=formato(cursor).slice(0,7)<=min.slice(0,7);
    const dias=id('e4-grid');
    dias.replaceChildren();
    const y=cursor.getFullYear(),m=cursor.getMonth();
    const fin=new Date(y,m+1,0).getDate();
    let primero;
    for(let i=1;i<=fin;i++){
      const d=new Date(y,m,i,12),key=formato(d);
      const b=accion(String(i),()=>{
        seleccion.dia=key;
        pintarMes(true);
      },'e4-dia');
      if(i===1)b.style.gridColumnStart=(d.getDay()+6)%7+1;
      b.disabled=!days.includes(key);
      b.setAttribute('aria-label',largo.format(d)+' de '+y);
      b.setAttribute('aria-pressed',String(seleccion.dia===key));
      if(!b.disabled&&!primero)primero=b;
      dias.append(b);
    }
    const marcado=dias.querySelector('[aria-pressed=true]');
    if(enfocar) (marcado||primero)?.focus({preventScroll:true});
    id('e4-when').textContent=marcado?titulo(fechaVisible(seleccion.dia)):'Selecciona una fecha';
    id('e4-fee').textContent='';
    id('e4-save').disabled=!marcado;
    id('e4-save').textContent=marcado?'Guardar entrega':'Elige un día';
  }

  function reset(){
    request?.abort();id('e4-picker').hidden=true;id('e4-error').textContent='';
  }
  async function check(cp){
    reset();const controller=new AbortController();request=controller;
    const target=id('e4-error');
    target.textContent='Consultando fechas…';
    try{
      const response=await fetch(form.action,{method:'POST',body:new URLSearchParams({cp}),signal:controller.signal});
      const data=await response.json();
      if(request!==controller)return;
      if (!data.dates?.length){
        target.textContent=data.status==='invalid'?'Introduce un código postal español de cinco cifras.':'No hay fechas disponibles para esta zona.';return;
      }
      days=data.dates;
      target.textContent='';
      if(seleccion.cp!==cp||!days.includes(seleccion.dia))seleccion={cp,dia:days[0]};
      cursor=fecha(seleccion.dia);cursor.setDate(1);
      id('e4-first').textContent=data.province+' · Desde el '+fechaVisible(days[0]);
      id('e4-picker').hidden=false;pintarMes();
    }catch(e){if(!controller.signal.aborted)target.textContent='No hemos podido consultar la entrega. Inténtalo otra vez.'}
  }
  function open(){
    input.value=inicio.value.trim();reset();panel.showModal();
    if(input.value)check(input.value);else input.focus();
  }
  function summary(){
    id('confirmado4').hidden=false;form.hidden=true;inicio.value=seleccion.cp;
    id('fecha4').textContent=titulo(fechaVisible(seleccion.dia));
    id('detalle4').textContent='CP '+seleccion.cp+' · Fecha orientativa';
  }
  form.onsubmit=e=>{e.preventDefault();open()};
  id('e4-form').onsubmit=e=>{e.preventDefault();check(input.value.trim())};
  input.oninput=reset;
  panel.querySelector('.e4-close').onclick=()=>panel.close();
  document.querySelectorAll('.e4-edit,.msl-ver-fechas').forEach(el=>el.onclick=open);
  for(const [key,n] of [['prev',-1],['next',1]])id('e4-'+key).onclick=()=>{cursor.setMonth(cursor.getMonth()+n);pintarMes()};
  id('e4-save').onclick=()=>{
    if(!days.includes(seleccion.dia))return;
    try{sessionStorage.setItem(storageKey,JSON.stringify(seleccion))}catch{}
    summary();panel.close();
  };
  try{
    const previous=JSON.parse(sessionStorage.getItem(storageKey));
    if(previous?.dia>formato(new Date())&&/^\d{5}$/.test(previous.cp)){seleccion=previous;summary()}
  }catch{}
})();
