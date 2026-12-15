{
const {products:M,options:O,types:T,ok:OK}=window.SHOP;
const $=s=>document.querySelector(s);
const esc=v=>String(v??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const fmt=n=>Number(n).toLocaleString('ru-RU')+' грн';
let cart=[];try{cart=JSON.parse(localStorage.getItem('il-cart2'))||[]}catch(e){}
const st={m:M[0]?.id,f:null,o:{}};
for(const g of O){st.o[g.k]=(g.v.find(v=>v.def)||g.v[0]).c}
let fl='all';
const used=[...new Set(M.map(m=>m.type))];
function cat(){
 $('#flt').innerHTML=used.length>1?[['all','Все'],...used.map(t=>[t,T[t]||t])].map(([k,t])=>`<button class="chip" aria-pressed="${fl==k}" data-f="${esc(k)}">${esc(t)}</button>`).join(''):'';
 $('#list').innerHTML=M.filter(m=>fl=='all'||m.type==fl).map(m=>`<div class="card">${m.img?`<img src="${esc(m.img)}" alt="${esc(m.name)}" loading="lazy" data-m="${m.id}">`:''}<h3>${esc(m.name)}</h3><div class="spec">${m.el&&m.type=='yagi'?`<span>${esc(m.el)} элементов</span>`:''}${m.g?`<span>${esc(m.g)} дБи</span>`:''}${m.b?`<span>луч ${esc(m.b)}</span>`:''}${m.f.length?`<span>${esc(Math.min(...m.f))}–${esc(Math.max(...m.f))} МГц</span>`:''}</div><div class="pr"><small>от</small> ${fmt(m.p)}</div><button class="ghost" data-m="${m.id}">Настроить</button></div>`).join('')}
function blocked(){const sel=Object.values(st.o);const x=new Set();for(const g of O)for(const v of g.v)if(sel.includes(v.c))(v.x||[]).forEach(c=>x.add(c));return x}
function cfg(){
 const m=M.find(x=>x.id==st.m);if(!m){$('#config').hidden=true;return}
 if(!m.f.includes(st.f))st.f=m.f[0];
 // если выбранное стало несовместимым — переключить на первый доступный
 for(let i=0;i<2;i++){const x=blocked();for(const g of O)if(x.has(st.o[g.k])){const a=g.v.find(v=>!x.has(v.c));if(a)st.o[g.k]=a.c}}
 const x=blocked();
 const grp=(t,name,vals,cur)=>`<fieldset><legend>${esc(t)}</legend><div class="opts">${vals.map(([v,l,d,dis])=>`<label><input type="radio" name="${esc(name)}" value="${esc(v)}" ${v==cur?'checked':''} ${dis?'disabled':''}><span>${esc(l)}${d?` <small>&nbsp;${d>0?'+':''}${esc(d)}</small>`:''}</span></label>`).join('')}</div></fieldset>`;
 let h=grp('Модель','__m',M.map(p=>[p.id,p.name,0]),st.m)+grp('Частота, МГц','__f',m.f.map(f=>[f,f,0]),st.f);
 for(const g of O)h+=grp(g.t,g.k,g.v.map(v=>[v.c,v.l,v.d,x.has(v.c)]),st.o[g.k]);
 $('#opts').innerHTML=h;
 const vals=O.map(g=>g.v.find(v=>v.c==st.o[g.k]));
 st.price=m.p+vals.reduce((s,v)=>s+(v?.d||0),0);
 st.sku=('IL-'+m.slug+'-'+st.f+(vals.length?'-'+vals.map(v=>v.c).join('-'):'')).toUpperCase();
 st.name=`${m.name}, ${st.f} МГц`;
 $('#sName').textContent=st.name;$('#sPr').textContent=fmt(st.price);$('#sSku').textContent='Артикул '+st.sku;
 $('#sList').innerHTML=O.map((g,i)=>`<li>${esc(g.t)}: ${esc(vals[i]?.l)}</li>`).join('');
 $('#pDesc').textContent=m.d||''}
function save(){try{localStorage.setItem('il-cart2',JSON.stringify(cart))}catch(e){}}
function cartR(){
 cart=cart.filter(c=>M.some(m=>m.id==c.product));
 $('#cc').textContent=cart.reduce((s,c)=>s+c.qty,0);save();
 $('#cl').innerHTML=cart.length?cart.map((c,i)=>`<div class="line"><span>${esc(c.name)}<br><small class="note">${esc(c.sku)}</small></span><span><span class="qty"><button class="ghost" data-q="${i}" data-d="-1" aria-label="Меньше">−</button>${c.qty}<button class="ghost" data-q="${i}" data-d="1" aria-label="Больше">+</button></span> ${fmt(c.price*c.qty)}</span></div>`).join(''):'<p class="note">Пока пусто.</p>';
 $('#tot').textContent=cart.length?'Итого: '+fmt(cart.reduce((s,c)=>s+c.price*c.qty,0)):'';
 $('#ord').hidden=!cart.length}
$('#flt').addEventListener('click',e=>{const b=e.target.closest('[data-f]');if(b){fl=b.dataset.f;cat()}});
$('#list').addEventListener('click',e=>{const b=e.target.closest('[data-m]');if(b){st.m=+b.dataset.m;cfg();$('#config').scrollIntoView({behavior:'smooth'})}});
$('#opts').addEventListener('change',e=>{const n=e.target.name,v=e.target.value;if(n=='__m')st.m=+v;else if(n=='__f')st.f=+v;else st.o[n]=v;cfg()});
$('#add').addEventListener('click',()=>{const same=cart.find(c=>c.sku==st.sku);if(same)same.qty++;else cart.push({product:st.m,freq:st.f,opts:{...st.o},qty:1,name:st.name,sku:st.sku,price:st.price});cartR();$('#add').textContent='Добавлено ✓';setTimeout(()=>$('#add').textContent='В корзину',1200)});
$('#cartBtn').addEventListener('click',()=>{$('#ok').textContent='';$('#err').textContent='';cartR();$('#dlg').showModal()});
$('#close').addEventListener('click',()=>$('#dlg').close());
$('#cl').addEventListener('click',e=>{const b=e.target.closest('[data-q]');if(b){const c=cart[+b.dataset.q];c.qty+=+b.dataset.d;if(c.qty<1)cart.splice(+b.dataset.q,1);cartR()}});
$('#ord').addEventListener('submit',async e=>{e.preventDefault();const f=new FormData(e.target);const body=Object.fromEntries(f);
 for(const k of['name','phone','city','delivery_point'])if(!String(body[k]||'').trim()){$('#err').textContent='Заполните имя, телефон, город и отделение.';return}
 body.items=cart.map(({product,freq,opts,qty})=>({product,freq,opts,qty}));
 $('#send').disabled=true;$('#err').textContent='';
 try{const r=await fetch('/order',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},body:JSON.stringify(body)});
  const j=await r.json().catch(()=>({}));
  if(r.ok){cart=[];cartR();e.target.reset();$('#ok').textContent=`${OK} Номер заказа: ${j.number||''}`}
  else if(r.status==429)$('#err').textContent='Слишком много попыток. Подождите минуту.';
  else if(r.status==419)$('#err').textContent='Страница устарела. Обновите её и попробуйте снова.';
  else $('#err').textContent=Object.values(j.errors||{}).flat()[0]||'Не удалось отправить заказ. Попробуйте ещё раз.';
 }catch(_){$('#err').textContent='Нет связи. Попробуйте ещё раз.'}
 $('#send').disabled=false});
cat();cfg();cartR();
}
