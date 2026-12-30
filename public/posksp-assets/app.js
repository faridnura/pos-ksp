const ch=document.getElementById('ch'),pr=document.getElementById('pr');
if(ch){
const a=[1410,1175,1020,1165,1310,1755,1760,1520,1535,1440,1340,1620],b=[1215,1765,1500,930,1365,980,970,1065,1515,1440,1135,1605];
const bar=v=>`<i style="height:${v/8}px;--h:${v/8}px" title="${v}"></i>`;
"Jan Feb Mar Apr Mei Jun Jul Agt Sep Okt Nov Des".split(" ").forEach((m,i)=>ch.innerHTML+=`<div class="m"><div class="p">${bar(a[i])}${bar(b[i])}</div>${m}</div>`);
["🥇","🥈","🥉","4️⃣","5️⃣"].forEach((e,i)=>pr.innerHTML+=`<div class="t"><span>${e} [Nama produk ${i+1}]</span><b>[nilai]</b></div>`);
}
const calm=matchMedia('(prefers-reduced-motion: reduce)').matches;
function count(el){const n=+el.dataset.n;let s;requestAnimationFrame(function f(x){s??=x;const k=Math.min((x-s)/1100,1);el.textContent=Math.round(n*(1-(1-k)**3)).toLocaleString('id-ID');if(k<1)requestAnimationFrame(f)})}
if('IntersectionObserver'in window&&!calm){
document.documentElement.classList.add('js');
const o=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('on');e.target.querySelectorAll('[data-n]').forEach(count);o.unobserve(e.target)}}),{threshold:.15});
document.querySelectorAll('.c').forEach(s=>o.observe(s))}
if(document.getElementById('go'))go.onclick=()=>{if(calm)return;for(let i=0;i<70;i++){const d=document.createElement('div');d.className='b';d.style.cssText=`left:${Math.random()*100}vw;top:-20px;background:${['#ff8a1f','#c8ff3d','#ff7ac6','#6ee7ff'][i%4]}`;document.body.append(d);d.animate([{},{transform:`translateY(105vh) rotate(${Math.random()*900}deg)`}],{duration:1400+Math.random()*1400,easing:'ease-in'}).onfinish=()=>d.remove()}};
const soon=document.querySelector('main h1');
const link=[...document.querySelectorAll('aside a')].find(a=>a.href===location.href);
if(link&&soon&&document.title.startsWith('Halaman belum'))soon.textContent=link.textContent;
function tab(p){pass.hidden=!p;info.hidden=p;t1.setAttribute('aria-pressed',!p);t2.setAttribute('aria-pressed',p);if(p)pass.classList.add('on');else info.classList.add('on')}
if(document.getElementById('t1'))t1.onclick=()=>tab(false);if(document.getElementById('t2'))t2.onclick=()=>tab(true);
if(document.getElementById('save'))save.onclick=()=>msg.textContent='Belum tersambung ke sistem, password tidak diubah.';
if(document.getElementById('foto'))foto.onchange=()=>{const r=new FileReader();r.onload=()=>{ava.style.backgroundImage=`url(${r.result})`;ava.textContent=''};if(foto.files[0])r.readAsDataURL(foto.files[0])};
document.querySelectorAll('[data-t]').forEach(q=>q.oninput=()=>document.querySelectorAll('#'+q.dataset.t+' tbody tr').forEach(r=>r.hidden=!r.textContent.toLowerCase().includes(q.value.toLowerCase())));
document.querySelectorAll('.act').forEach(b=>b.onclick=()=>b.parentNode.querySelector('.note').textContent='Belum tersambung ke database.');

const root=document.documentElement,tombol=document.getElementById('tema');
const gelap=()=>root.dataset.theme?root.dataset.theme==='dark':matchMedia('(prefers-color-scheme: dark)').matches;
const label=()=>tombol.textContent=gelap()?'☀️ Terang':'🌙 Gelap';
tombol.onclick=()=>{root.dataset.theme=gelap()?'light':'dark';try{localStorage.setItem('tema',root.dataset.theme)}catch(e){}label()};
label();

const wadah=document.createElement('div');
wadah.id='notif';wadah.setAttribute('role','status');document.body.append(wadah);
function beritahu(teks){
const t=document.createElement('button');t.type='button';t.textContent='🔔 '+teks;t.title='Tutup';
t.onclick=()=>t.remove();wadah.append(t);setTimeout(()=>t.remove(),6000)}
const pesan=document.querySelector('.full.t[role=status]');
if(pesan){beritahu(pesan.textContent);pesan.remove()}
if(document.getElementById('ch'))setTimeout(()=>beritahu('Halo! Selamat bekerja hari ini.'),600);
