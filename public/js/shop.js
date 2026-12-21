{
const $=(s,r=document)=>r.querySelector(s),$$=(s,r=document)=>[...r.querySelectorAll(s)];
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const fmt=n=>Number(n).toLocaleString('uk-UA').replace(/ /g,' ')+' грн';
const load=(k,d)=>{try{return JSON.parse(localStorage.getItem(k))??d}catch(e){return d}};
const save=(k,v)=>{try{localStorage.setItem(k,JSON.stringify(v))}catch(e){}};
const inv=(f,names)=>{$$('[aria-invalid]',f).forEach(i=>i.removeAttribute('aria-invalid'));let first=null;for(const n of names){const el=f.elements[n];if(el){el.setAttribute('aria-invalid','true');first??=el}}first?.focus();return names.length>0};
const busy=(b,on)=>{b.disabled=on;b.setAttribute('aria-busy',on)};
document.addEventListener('input',e=>{if(e.target.getAttribute?.('aria-invalid')&&String(e.target.value).trim())e.target.removeAttribute('aria-invalid')});
let cart=load('il-cart',[]),favs=load('il-favs',[]);
function badges(){const c=cart.reduce((s,i)=>s+i.qty,0);$('#cartN').textContent=c||'';$('#cartN').dataset.n=c;$('#favN').textContent=favs.length||'';$('#favN').dataset.n=favs.length;
 $$('[data-fav]').forEach(b=>b.setAttribute('aria-pressed',favs.includes(b.dataset.fav)))}
let tt;function toast(t){$('#toastT').textContent=t;$('#toast a').hidden=!t.startsWith('Додано');$('#toast').classList.add('on');clearTimeout(tt);tt=setTimeout(()=>$('#toast').classList.remove('on'),3500)}
document.addEventListener('click',e=>{const b=e.target.closest('[data-fav]');if(!b)return;e.preventDefault();const s=b.dataset.fav;favs=favs.includes(s)?favs.filter(x=>x!==s):[...favs,s];save('il-favs',favs);badges();if(window.FAVPAGE)window.renderFavs()});
$('#mf')?.addEventListener('click',()=>$('#filters').classList.toggle('open'));

/* ---------- сторінка товару ---------- */
const P=window.PRODUCT,O=window.OPTIONS||[];
if(P){
 const okF=f=>P.any?(Number.isInteger(f)&&f>=P.fmin&&f<=P.fmax):P.freqs.includes(f);const qf=+new URLSearchParams(location.search).get('f');
 const st={f:okF(qf)?qf:(P.any?null:P.freqs[0]),o:{},q:1};
 const qs=new URLSearchParams(location.search);
 for(const g of O){const want=qs.get(g.k);st.o[g.k]=(g.v.find(v=>v.c===want)||g.v.find(v=>v.def)||g.v[0]).c}
 const blocked=()=>{const sel=Object.values(st.o),x=new Set();for(const g of O)for(const v of g.v)if(sel.includes(v.c))(v.x||[]).forEach(c=>x.add(c));return x};
 const grp=(t,name,vals,cur)=>`<fieldset><legend>${esc(t)}</legend><div class="opts">${vals.map(([v,l,d,dis])=>`<label><input type="radio" name="${esc(name)}" value="${esc(v)}" ${String(v)===String(cur)?'checked':''} ${dis?'disabled':''}><span>${esc(l)}${d?`<small>${d>0?'+':''}${esc(d)} грн</small>`:''}</span></label>`).join('')}</div></fieldset>`;
 function draw(){
  for(let i=0;i<2;i++){const x=blocked();for(const g of O)if(x.has(st.o[g.k])){const a=g.v.find(v=>!x.has(v.c));if(a)st.o[g.k]=a.c}}
  const x=blocked();
  $('#opts').innerHTML=(P.any?`<fieldset><legend>Центральна частота, МГц</legend><input class="fin" type="number" name="__fa" inputmode="numeric" min="${P.fmin}" max="${P.fmax}" step="1" placeholder="від ${P.fmin} до ${P.fmax}" value="${st.f??''}"><small class="fhint" id="fhint">Виготовимо під будь-яку центральну частоту від ${P.fmin} до ${P.fmax} МГц</small></fieldset>`:P.freqs.length>1?grp('Частота, МГц','__f',P.freqs.map(f=>[f,f,0]),st.f):'')+O.map(g=>{const cur=g.v.find(v=>v.c===st.o[g.k]);return grp(g.t,g.k,g.v.map(v=>[v.c,v.l,v.d,x.has(v.c)]),st.o[g.k]).replace(/<\/fieldset>$/,cur&&cur.i?`<figure class="optimg"><img src="${esc(cur.i)}" alt="${esc(cur.l)}" loading="lazy"><figcaption>${esc(cur.l)}</figcaption></figure></fieldset>`:'</fieldset>')}).join('');
  const vals=O.map(g=>g.v.find(v=>v.c===st.o[g.k]));
  st.price=P.price+vals.reduce((s,v)=>s+(v?.d||0),0);
  st.sku=('IL-'+P.slug+(st.f?'-'+st.f:'')+(vals.length?'-'+vals.map(v=>v.c).join('-'):'')).toUpperCase();
  st.label=vals.map((v,i)=>`${O[i].t}: ${v.l}`).join(', ');
  $('#price').textContent=fmt(st.price*st.q);$('#sku').textContent=st.sku;$('#qv').textContent=st.q;
  const u=new URLSearchParams({...(st.f?{f:st.f}:{}),...st.o});history.replaceState(null,'','?'+u+location.hash)}
 $('#opts').addEventListener('change',e=>{const n=e.target.name;if(n==='__fa'){const v=Math.round(+e.target.value);st.f=okF(v)?v:null;if(e.target.value!==''&&!st.f)toast(`Частота має бути від ${P.fmin} до ${P.fmax} МГц`)}else if(n==='__f')st.f=+e.target.value;else st.o[n]=e.target.value;draw()});
 $('#qm').onclick=()=>{st.q=Math.max(1,st.q-1);draw()};$('#qp').onclick=()=>{st.q=Math.min(50,st.q+1);draw()};
 $('#buy').onclick=()=>{if(!st.f){toast(`Вкажіть частоту від ${P.fmin} до ${P.fmax} МГц`);const fi=$('#opts input[name=__fa]');if(fi){fi.setAttribute('aria-invalid','true');fi.focus()}return}const same=cart.find(c=>c.sku===st.sku);if(same)same.qty=Math.min(50,same.qty+st.q);else cart.push({product:P.id,slug:P.slug,freq:st.f,opts:{...st.o},qty:st.q,name:`${P.name}, ${st.f} МГц`,opt:st.label,sku:st.sku,price:st.price,img:P.img});save('il-cart',cart);badges();toast('Додано в кошик: '+P.name)};
 $$('.thumbs button').forEach(b=>b.onclick=()=>{$('#gmain').src=b.dataset.src;$$('.thumbs button').forEach(x=>x.setAttribute('aria-current',x===b))});
 const tab=t=>{$$('.tabbar button').forEach(b=>{b.setAttribute('aria-selected',b.dataset.t===t);b.tabIndex=b.dataset.t===t?0:-1});$$('.tabpanel').forEach(p=>p.hidden=p.dataset.p!==t)};
 $$('.tabbar button').forEach(b=>{b.onclick=()=>tab(b.dataset.t);b.tabIndex=b.getAttribute('aria-selected')==='true'?0:-1});
 $('.tabbar')?.addEventListener('keydown',e=>{const bs=$$('.tabbar button'),i=bs.indexOf(document.activeElement);if(i<0)return;const j={ArrowRight:(i+1)%bs.length,ArrowLeft:(i-1+bs.length)%bs.length,Home:0,End:bs.length-1}[e.key];if(j===undefined)return;e.preventDefault();bs[j].focus();tab(bs[j].dataset.t)});
 $$('[data-tab=reviews]').forEach(a=>a.addEventListener('click',()=>tab('rev')));
 if(location.hash==='#reviews')tab('rev');
 draw();
}

/* ---------- кошик ---------- */
const C=window.CATALOG;
if(C&&$('#items')){
 const known=new Set(C.map(p=>p.id));
 function rc(){
  cart=cart.filter(c=>known.has(c.product));save('il-cart',cart);badges();
  if(!cart.length){$('#items').innerHTML=`<div class="empty"><h3>Кошик порожній</h3><p>Оберіть антену в каталозі.</p><a class="btn" href="/antenny">До каталогу</a></div>`;$('#ord').hidden=true;return}
  $('#ord').hidden=false;
  $('#items').innerHTML=cart.map((c,i)=>`<div class="ci">${c.img?`<img src="${esc(c.img)}" alt="">`:'<span></span>'}<div><a class="nm" href="/antenny/${esc(c.slug)}">${esc(c.name)}</a><div class="op">${esc(c.opt||'')}</div><div class="op">Арт. ${esc(c.sku)}</div></div><div class="rt"><b>${fmt(c.price*c.qty)}</b><div class="qty"><button type="button" data-q="${i}" data-d="-1" aria-label="Менше">−</button><output>${c.qty}</output><button type="button" data-q="${i}" data-d="1" aria-label="Більше">+</button></div><button class="rm" type="button" data-rm="${i}">Видалити</button></div></div>`).join('');
  $('#sum').textContent=fmt(cart.reduce((s,c)=>s+c.price*c.qty,0))}
 $('#items').addEventListener('click',e=>{const q=e.target.closest('[data-q]'),r=e.target.closest('[data-rm]');if(q){const c=cart[+q.dataset.q];c.qty=Math.max(1,Math.min(50,c.qty+ +q.dataset.d))}else if(r)cart.splice(+r.dataset.rm,1);else return;save('il-cart',cart);rc()});
 $('#ord').addEventListener('submit',async e=>{e.preventDefault();const body=Object.fromEntries(new FormData(e.target));
  if(inv(e.target,['name','phone','city','delivery_point'].filter(k=>!String(body[k]||'').trim()))){$('#err').textContent='Заповніть ім’я, телефон, місто та відділення.';return}
  body.items=cart.map(({product,freq,opts,qty})=>({product,freq,opts,qty}));busy($('#send'),true);$('#err').textContent='';
  try{const r=await fetch('/order',{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':$('meta[name=csrf-token]').content},body:JSON.stringify(body)});const j=await r.json().catch(()=>({}));
   if(r.ok){cart=[];save('il-cart',cart);badges();$('#cartg').hidden=true;$('#done').hidden=false;$('#doneT').textContent=`${j.message||''} Номер замовлення: ${j.number||''}`;scrollTo(0,0)}
   else if(r.status===429)$('#err').textContent='Забагато спроб. Зачекайте хвилину.';
   else if(r.status===419)$('#err').textContent='Сторінка застаріла. Оновіть її та спробуйте ще раз.';
   else $('#err').textContent=Object.values(j.errors||{}).flat()[0]||'Не вдалося надіслати замовлення.'}
  catch(_){$('#err').textContent='Немає зв’язку. Спробуйте ще раз.'}
  busy($('#send'),false)});
 rc();
}

/* ---------- обране ---------- */
if(C&&$('#favs')){
 window.FAVPAGE=true;
 window.renderFavs=function(){const list=C.filter(p=>favs.includes(p.slug));$('#favEmpty').hidden=!!list.length;
  $('#favs').innerHTML=list.map(p=>`<article class="pc"><button class="fav" type="button" data-fav="${esc(p.slug)}" aria-pressed="true" aria-label="Прибрати з обраного"><svg class="i" viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/></svg></button><a class="ph" href="/antenny/${esc(p.slug)}">${p.img?`<img src="${esc(p.img)}" alt="${esc(p.name)}">`:''}</a><div class="bd"><h3><a href="/antenny/${esc(p.slug)}">${esc(p.name)}</a></h3><div class="buy"><div class="price"><small>від</small>${fmt(p.p)}</div><a class="btn" href="/antenny/${esc(p.slug)}">Обрати</a></div></div></article>`).join('')};
 var renderFavs=window.renderFavs;renderFavs();
}
/* ---------- каталог: фільтри, сортування, вигляд без перезавантаження ---------- */
const FF=$('#filters'),CG=$('#cgrid');
if(FF&&CG){
 document.documentElement.classList.add('js');
 const pmin=+FF.dataset.min||0,pmax=+FF.dataset.max||0,cards=$$('.pc',CG);
 const st={sort:FF.sort.value||'popular',view:FF.view.value||'grid'};
 const clampIn=i=>{if(i.value==='')return;let v=Math.round(+i.value);if(!isFinite(v))v=pmin;i.value=Math.max(pmin,Math.min(pmax,v))};
 function apply(push=true){
  const types=$$('input[name="type[]"]:checked',FF).map(i=>i.value),stock=FF.stock.checked,fr=FF.freq.value;
  let mn=FF.min.value===''?null:Math.max(pmin,+FF.min.value),mx=FF.max.value===''?null:Math.min(pmax,+FF.max.value);
  if(mn!==null&&mx!==null&&mn>mx)[mn,mx]=[mx,mn];
  let n=0;
  for(const c of cards){const d=c.dataset,ok=(!types.length||types.includes(d.type))&&(!stock||d.stock==='1')&&(!fr||(d.fmin?(+fr>=+d.fmin&&+fr<=+d.fmax):d.freqs.split(',').includes(fr)))&&(mn===null||+d.price>=mn)&&(mx===null||+d.price<=mx);c.hidden=!ok;if(ok)n++}
  const cmp={cheap:(a,b)=>a.dataset.price-b.dataset.price,expensive:(a,b)=>b.dataset.price-a.dataset.price,name:(a,b)=>a.dataset.name.localeCompare(b.dataset.name,'uk'),popular:(a,b)=>a.dataset.sort-b.dataset.sort}[st.sort]||(()=>0);
  [...cards].sort(cmp).forEach(c=>CG.appendChild(c));
  CG.classList.toggle('list',st.view==='list');$('#cempty').hidden=n>0;
  $$('[data-sort-k]').forEach(a=>a.classList.toggle('on',a.dataset.sortK===st.sort));
  $$('[data-view-k]').forEach(a=>a.classList.toggle('on',a.dataset.viewK===st.view));
  FF.sort.value=st.sort;FF.view.value=st.view;
  if(push){const u=new URLSearchParams();types.forEach(t=>u.append('type[]',t));if(mn!==null)u.set('min',mn);if(mx!==null)u.set('max',mx);if(stock)u.set('stock',1);if(fr)u.set('freq',fr);if(st.sort!=='popular')u.set('sort',st.sort);if(st.view!=='grid')u.set('view',st.view);
   try{history.replaceState(null,'',location.pathname+(u.toString()?'?'+u:''))}catch(e){}}
 }
 FF.addEventListener('submit',e=>{e.preventDefault();apply()});
 FF.addEventListener('change',e=>{if(e.target.type==='number')clampIn(e.target);apply()});
 let ti;FF.addEventListener('input',e=>{if(e.target.type!=='number')return;clearTimeout(ti);ti=setTimeout(()=>apply(),500)});
 $$('[data-sort-k]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();st.sort=a.dataset.sortK;apply();$('#sortdd')?.removeAttribute('open')}));
 document.addEventListener('click',e=>{const d=$('#sortdd');if(d&&d.open&&!d.contains(e.target))d.removeAttribute('open')});
 $$('[data-view-k]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();st.view=a.dataset.viewK;apply()}));
 $$('#freset,[data-reset]').forEach(a=>a.addEventListener('click',e=>{e.preventDefault();$$('input[type=checkbox]',FF).forEach(i=>i.checked=false);FF.min.value='';FF.max.value='';FF.freq.value='';apply()}));
 const qs=new URLSearchParams(location.search);
 if([...qs.keys()].length){const t=qs.getAll('type[]');$$('input[name="type[]"]',FF).forEach(i=>i.checked=t.includes(i.value));if(qs.has('stock'))FF.stock.checked=true;if(qs.has('freq'))FF.freq.value=qs.get('freq');if(qs.has('min')){FF.min.value=qs.get('min');clampIn(FF.min)}if(qs.has('max')){FF.max.value=qs.get('max');clampIn(FF.max)}if(qs.get('sort'))st.sort=qs.get('sort');if(qs.get('view'))st.view=qs.get('view')}
 apply(false);
}
/* ---------- заявка на кастомну антену ---------- */
const CF=$('#cform');
if(CF)CF.addEventListener('submit',async e=>{e.preventDefault();const body=Object.fromEntries(new FormData(CF));
 if(inv(CF,[...(!String(body.name||'').trim()?['name']:[]),...(!String(body.phone||'').trim()?['phone']:[]),...(String(body.task||'').trim().length<10?['task']:[])])){$('#cerr').textContent='Вкажіть ім’я, телефон і опишіть задачу (хоча б кілька слів).';return}
 busy($('#csend'),true);$('#cerr').textContent='';
 try{const r=await fetch(CF.action,{method:'POST',headers:{'Content-Type':'application/json',Accept:'application/json','X-CSRF-TOKEN':$('meta[name=csrf-token]').content},body:JSON.stringify(body)});const j=await r.json().catch(()=>({}));
  if(r.ok){CF.hidden=true;$('#cdone').hidden=false;$('#cdoneT').textContent=j.message||'Дякуємо! Зв’яжемося з вами.'}
  else if(r.status===429)$('#cerr').textContent='Забагато спроб. Спробуйте пізніше.';
  else if(r.status===419)$('#cerr').textContent='Сторінка застаріла. Оновіть її та спробуйте ще раз.';
  else $('#cerr').textContent=Object.values(j.errors||{}).flat()[0]||'Не вдалося надіслати заявку.'}
 catch(_){$('#cerr').textContent='Немає зв’язку. Спробуйте ще раз.'}
 busy($('#csend'),false)});
const SG=$('#stage');if(SG&&'IntersectionObserver'in window){new IntersectionObserver(([e])=>SG.classList.toggle('paused',!e.isIntersecting)).observe(SG);document.addEventListener('visibilitychange',()=>SG.classList.toggle('paused',document.hidden))}
badges();
}
