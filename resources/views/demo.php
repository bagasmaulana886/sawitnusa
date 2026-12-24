<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SawitNusa · Kebun Sei Rokan</title>
<link rel="icon" type="image/svg+xml" href="/sawitnusa-icon.svg">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<style>
:root{color-scheme:dark}
*{box-sizing:border-box}
:root{--deep:#101b28;--green:#375c79;--light:#2b4054;--gold:#c39a5a;--line:#37485a}
body{margin:0;background:#162332;color:#e1e7ed;font:14px/1.5 'Plus Jakarta Sans',Arial,sans-serif}
a{color:inherit;text-decoration:none}
aside{position:fixed;inset:0 auto 0 0;width:232px;background:var(--deep);color:white;padding:28px 17px;display:flex;flex-direction:column;gap:9px;overflow:auto}
.logo{font-weight:800;font-size:19px;display:flex;align-items:center;gap:11px;margin:0 6px 16px}
.logo i,.icon{display:grid;place-items:center;background:#375874;border-radius:9px;width:35px;height:35px;font-style:normal}
.logo small{font-size:10px;color:#a5b6c6;display:block;letter-spacing:.8px}
.unit{background:#203246;padding:15px;border-radius:12px;margin-bottom:12px}
.unit small{color:#d4b27b}
aside a:not(.logo){padding:12px;color:#c9d4de;border-radius:11px;font-weight:600;font-size:13px}
aside a:not(.logo):before{content:"";display:inline-block;background:#91a8bc;width:7px;height:7px;margin-right:12px;border-radius:2px}
aside a.active,aside a:hover{background:#334e66;color:white}
aside a.active:before{background:var(--gold)}
main{margin-left:232px;padding:30px clamp(18px,2.3vw,42px);max-width:1700px}
header,.row,.actions{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
header{margin-bottom:22px}
h1,h2,p{margin:0}
h1{font-size:clamp(20px,1.75vw,29px);letter-spacing:-.8px}
h2{font-size:17px;letter-spacing:-.4px}
small,p{color:#afbecb;font-weight:500}
small{font-size:12px}
p{font-size:13px;margin-top:4px}
button,.btn,input,select{background:#202f40;border:1px solid var(--line);color:inherit;border-radius:11px;font-size:13px;font-family:inherit;font-weight:600;padding:12px 15px;cursor:pointer}
button:hover,.btn:hover{border-color:#819fbb;box-shadow:0 3px 9px #050a1212}
.primary{background:var(--green);color:white;border-color:transparent}
.grid,.stats,.pair{display:grid;gap:18px;grid-template-columns:minmax(0,1.65fr) minmax(300px,1fr);margin-bottom:18px;align-items:start}
.stats{grid-template-columns:repeat(4,1fr);align-items:stretch}
.pair{grid-template-columns:1fr 1fr}
article,.card{display:block;background:#202f40;padding:20px;border:1px solid var(--line);border-radius:16px;box-shadow:0 5px 14px #050a1209;min-width:0}
.card:hover{border-color:#7799b9}
.icon{background:var(--light);color:#c2d4e5}
.tag{display:inline-block;border-radius:30px;background:#2a4257;color:#c1d7e9;padding:4px 10px;font-size:11px;font-weight:700}
.amber{color:#edc489;background:#483829}
.red{background:#512e33;color:#f2b4ac}
b.big{display:block;font-size:clamp(21px,2vw,32px);letter-spacing:-1px;margin:5px 0}
.stats p{margin-top:12px;color:#dae4ec}
.chart{display:flex;gap:2%;height:222px;align-items:end;margin-top:16px}
.bar{flex:1;text-align:center;font-size:11px;display:flex;flex-direction:column;justify-content:end;height:100%;gap:6px;color:#b2c2d1}
.bar i{background:#7291ab;border-radius:6px 6px 0 0}
.bar:last-child i{background:var(--gold)}
.map{display:block;aspect-ratio:212/87;background:url(assets/sawit-kebun.png) 92.6% 38.95% / 405.66% auto;border-radius:12px;margin:17px 0 12px}
.soft,.item{background:#293b4c;padding:14px;border-radius:11px;margin-top:12px;display:block}
.soft{background:var(--light)}
.item.row{display:flex;gap:7px}
.item:hover{background:#344b60}
.track{height:7px;background:#3a5065;border-radius:8px;overflow:hidden;margin-top:9px}
.track i{display:block;background:#86a2bb;height:100%;border-radius:8px}
.table{overflow:auto}
table{width:100%;border-collapse:collapse;text-align:left;font-size:12px;margin-top:16px;white-space:nowrap}
td,th{padding:13px 8px}
th{background:#293b4c;color:#c2d1df;font-weight:500}
td a{font-weight:700;text-decoration:underline;text-underline-offset:4px}
label{display:block;font-weight:600}
input,select{width:100%;font-size:16px;margin:7px 0 12px;min-width:0}
input[type=checkbox]{width:20px;vertical-align:middle;margin:0 10px 0 0;accent-color:var(--green)}
.photo{width:100%;height:210px;object-fit:cover;border-radius:12px}
footer{margin:28px 0;color:#afbfcd;font-size:12px}
footer a{text-decoration:underline}
.mobile,nav{display:none}
.hero{background:#304961;padding:24px;border-radius:16px;color:white;margin-bottom:20px}
.hero small{color:#e8c68a}
.hero p{color:#d3dee9}
@media(max-width:1150px){.grid{grid-template-columns:1fr}.stats{grid-template-columns:1fr 1fr}.map{max-width:530px}}
@media(max-width:850px){
aside,.desktop{display:none}
.mobile{display:block}
main{margin:0;padding:20px 17px 95px}
header{background:#202f40;margin:-20px -17px 18px;padding:20px}
header.home{background:var(--deep);color:white;padding:26px 20px}
header.home p{color:#cfdbe6}
nav{position:fixed;display:flex;bottom:0;left:0;right:0;justify-content:space-around;background:#202f40;border-top:1px solid var(--line);padding-bottom:env(safe-area-inset-bottom);z-index:2}
nav a{padding:19px 2px;font-size:12px;color:#b3c4d4}
nav a.active{color:#e0bd86;font-weight:800}
article,.card{padding:15px}
.pair{gap:10px}
.grid,.pair,.stats{margin-bottom:14px}
.photo{height:160px}
h2{font-size:16px}
.actions>*{flex:auto;text-align:center}
.tag{font-size:10px}
}
@media(max-width:560px){.pair.stack{grid-template-columns:1fr}.chart{gap:1%;height:160px}.bar{font-size:9px}.stats{gap:8px}.stats .card{padding:10px}}
@media print{aside,nav,button,footer,.btn{display:none}main{margin:0;padding:0}}
</style>
<aside id="side"></aside><main id="app"></main><nav id="bottom"></nav>
<script>
const blocks=[
 ["A-01","Sungai Rokan",1420,24.2,96,"Panen optimal",340],
 ["B-04","Bukit Harapan",1580,22.8,88,"Aktif panen",410],
 ["C-02","Lembah Sawit",910,19.4,72,"Rotasi H+2",295],
 ["D-07","Tanjung Sari",910,21,64,"Butuh pupuk",320],
 ["B-07","Muara Tiga",0,22,0,"Menunggu truk",250],
 ["A-11","Sei Rokan Barat",0,23,100,"Selesai",220]
];
const trucks=[["BK 8421 XA","Menuju PKS 1","11,4 ton"],["BK 9104 YM","Timbang Ramp B","10,8 ton"],["BK 7210 RS","Siap muat","0 ton"]];
const tasks=["Periksa kematangan buah B-04","Koordinasikan truk B-07","Catat pemupukan D-07","Verifikasi batas lahan C-02"];
const pages={home:"Ringkasan Kebun",map:"Peta & Blok Tanam",harvest:"Panen TBS & Rotasi",fleet:"Armada & PKS",audit:"Kepatuhan ISPO/RSPO",reports:"Laporan Agronomi",tasks:"Tugas Lapangan",history:"Riwayat Tiket",profile:"Profil Mandor",input:"Input Panen TBS",ticket:"Tiket Panen",block:"Detail Blok",more:"Menu"};
const key="sawitnusa-demo-v2";
const fmt=n=>n.toLocaleString("id-ID",{maximumFractionDigits:2});
const app=document.getElementById("app");
const total=rows=>rows.reduce((sum,r)=>sum+r.kg,0)/1000;
const meter=n=>'<div class="track"><i style="width:'+Math.min(n,100)+'%"></i></div>';
const badge=(s,c="")=>`<span class="tag ${c}">${s}</span>`;
const action=(url,title,style="")=>`<a class="btn ${style}" href="#${url}">${title}</a>`;
const links=(ids,current)=>ids.map(id=>`<a class="${current===id?"active":""}" href="#${id}">${pages[id]}</a>`).join("");
let state;
function read(){
 try{return JSON.parse(sessionStorage.getItem(key))||{rows:[],done:{}}}
 catch{return {rows:[],done:{}}}
}
function save(next){
 try{sessionStorage.setItem(key,JSON.stringify(next));state=next;return true}
 catch{alert("Penyimpanan browser tidak tersedia. Data belum disimpan.");return false}
}
function amount(i){return blocks[i][2]+total(state.rows.filter(r=>r.block===i))}
function blockList(ids){
 return ids.map(i=>{
 const b=blocks[i];
 return `<a class="item" href="#block/${i}"><div class="row"><strong>Blok ${b[0]} · ${b[1]}</strong>${badge(b[5],i===3?"red":i===4?"amber":"")}</div><p>${b[6]} ha · BJR ${fmt(b[3])} kg · ${fmt(amount(i))} ton</p></a>`
 }).join("")
}
function chart(){
 const values=[3100,2900,3500,3700,3900,3400,4100,4300,4500,4600,4820+total(state.rows)];
 return `<article><div class="row"><h2>Tren Produksi TBS Bulanan (Ton)</h2><small>🟢 Realisasi　🟠 Bulan berjalan</small></div><p>Januari – November 2026</p><div class="chart">${values.map((v,i)=>`<div class="bar" title="${fmt(v)} ton">${fmt(v/1000)}k<i style="height:${v/Math.max(...values)*80}%"></i>${"Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov".split(" ")[i]}</div>`).join("")}</div></article>`
}
function mapCard(){
 return `<article><div class="row"><h2>Peta Blok Kebun</h2>${badge("NDVI sehat")}</div><a class="map" href="#map" aria-label="Lihat daftar blok"></a><div class="item row"><small>Suhu 29°C</small><small>Hujan 14 mm</small><small>Kelembapan 78%</small></div></article>`
}
function table(){
 return `<article><h2>Status Blok Tanam & Realisasi Panen</h2><div class="table"><table><thead><tr><th>Blok kebun</th><th>Realisasi</th><th>BJR</th><th>Capaian</th><th>Status</th></tr></thead><tbody>${blocks.slice(0,4).map((b,i)=>`<tr><td><a href="#block/${i}">${b[0]} · ${b[1]}</a><br><small>${b[6]} ha</small></td><td>${fmt(amount(i))} ton</td><td>${fmt(b[3])} kg</td><td>${b[4]}%${meter(b[4])}</td><td>${badge(b[5],["","","amber","red"][i])}</td></tr>`).join("")}</tbody></table></div></article>`
}
function fleet(full=false){
 return `<article><div class="row"><h2>Armada Angkut & Pelacakan</h2><a href="#fleet">Armada →</a></div>${trucks.slice(0,full?3:2).map(([plate,status,weight],i)=>`<div class="item"><strong>${plate} · Dump Truck 12T</strong><p>${status} · ${weight}</p>${full?history(state.rows.filter(r=>r.truck===i)):""}</div>`).join("")}<a href="#audit" class="soft">Ketertelusuran tandan · 98,2% ${meter(98.2)}</a></article>`
}
function progress(){
 const weight=32.5+total(state.rows);
 return `<article><div class="row"><small>TARGET PANEN HARI INI</small>${badge(Math.round(weight/40*100)+"% tercapai")}</div><b class="big">${fmt(weight)} / 40 ton TBS</b><p>${482+state.rows.reduce((s,r)=>s+r.ripe,0)} janjang matang · ${state.rows.length} tiket baru</p>${meter(weight/40*100)}</article>`
}
function home(){
 const stats=[["Total Produksi TBS",fmt(4820+total(state.rows))+" ton","Target bulanan 4.500 ton","reports"],["Rendemen CPO","23,8%","Rata-rata PKS 1 & 2","reports"],["Luas Area Produktif","11.840 ha","Dari 12.450 ha konsesi","map"],["Antrean Truk PKS","14 unit","Ramp timbang normal","fleet"]];
 return `<div class="desktop"><div class="stats">${stats.map(([name,value,note,url])=>`<a class="card" href="#${url}"><div class="row"><span class="icon">❧</span>${badge("Lihat →")}</div><p>${name}</p><b class="big">${value}</b><small>${note}</small></a>`).join("")}</div>
 <div class="grid">${chart()}${mapCard()}${table()}${fleet()}</div></div>
 <div class="mobile">${progress()}<br><div class="actions">${action("input","+ Input Panen","primary")}${action("map","Peta Blok")}</div><br><h2>Daftar Blok Tugas Hari Ini</h2>${blockList([1,4,5])}<br>${action("tasks","Tugas lapangan · "+tasks.filter((_,i)=>!state.done[i]).length+" tersisa")}</div>`
}
function history(rows){
 return rows.length?rows.map(r=>`<a class="item" href="#ticket/${r.id}"><div class="row"><strong>Tiket #${r.id} · ${blocks[r.block][0]}</strong>${badge(fmt(r.kg/1000)+" ton")}</div><p>TPH ${r.tph} · ${trucks[r.truck][0]} · ${r.ripe} janjang matang</p></a>`).join(""):"<p>Belum ada tiket baru.</p>"
}
function input(i){
 return `<form id="entry" class="pair stack"><article><img class="photo" src="assets/sawit-tbs.png" alt="Contoh tumpukan tandan buah sawit"><p>Foto contoh · Kebun Sei Rokan</p><br>
 <label>Blok kebun<select name="block">${blocks.map((b,j)=>`<option value="${j}" ${i===j?"selected":""}>${b[0]} · ${b[1]}</option>`).join("")}</select></label>
 <label>Titik pengumpulan hasil (TPH)<input name="tph" type="number" required min="1" max="99" value="12"></label>
 <label>Armada tujuan<select name="truck">${trucks.map((t,j)=>`<option value="${j}">${t[0]} · ${t[1]}</option>`).join("")}</select></label></article>
 <article><h2>Jumlah & kualitas buah</h2><br>${[["ripe","Janjang matang",148],["loose","Brondolan segar (kg)",42],["raw","Buah mentah",2]].map(([key,title,value])=>`<label>${title}<input name="${key}" type="number" min="${key==="ripe"?1:0}" max="9999" required value="${value}"></label>`).join("")}
 <div id="estimate" class="soft"></div><p>Tiket simulasi disimpan di perangkat ini.</p><br><button class="primary">Simpan tiket PKS</button></article></form>`
}
function bindForm(){
 const form=document.querySelector("#entry");
 function calculate(){
 const values=Object.fromEntries([...new FormData(form)].map(([k,v])=>[k,Number(v)]));
 values.kg=Math.round(values.ripe*blocks[values.block][3]);
 const ratio=values.raw/Math.max(1,values.ripe+values.raw)*100;
 document.querySelector("#estimate").innerHTML=`Estimasi tonase · BJR ${fmt(blocks[values.block][3])} kg<b class="big">${fmt(values.kg/1000)} ton</b>Buah mentah ${fmt(ratio)}% · ${ratio>=2?"Periksa kembali kualitas":"Di bawah batas 2%"}<p>Brondolan dicatat terpisah.</p>`;
 return values
 }
 form.oninput=calculate;
 calculate();
 form.onsubmit=e=>{
 e.preventDefault();
 const row=calculate();
 row.id=String(Date.now());
 if(save({...state,rows:[row,...state.rows]}))location.hash="ticket/"+row.id
 }
}
function screen(id,index){
 const i=/^[0-5]$/.test(index)?Number(index):1;
 const b=blocks[i];
 switch(id){
 case "home":return home();
 case "input":return input(i);
 case "map":return `<div class="pair stack">${mapCard()}<article><label>Cari blok<input id="search" placeholder="Kode atau nama blok"></label><div id="results">${blockList(blocks.map((_,j)=>j))}</div></article></div>`;
 case "block":return `<div class="hero"><small>BLOK ${b[0]} · ${b[1]}</small><b class="big">${fmt(amount(i))} ton</b><p>${b[6]} ha · BJR ${fmt(b[3])} kg · ${b[5]}</p></div><article><div class="row"><h2>Panen per blok</h2>${action("input/"+i,"+ Catat panen","primary")}</div>${i===1?"<div class='item'>TPH 08–11 · Selesai</div><div class='soft'>TPH 12 · Aktif</div><div class='item'>TPH 13–14 · Menunggu pemanen</div>":""}<br>${history(state.rows.filter(r=>r.block===i))}</article>`;
 case "harvest":return progress()+"<br>"+table()+"<br>"+action("input","Catat panen","primary");
 case "history":return `<article><div class="row"><h2>${state.rows.length} tiket · ${fmt(total(state.rows))} ton</h2>${action("input","+ Input panen","primary")}</div>${history(state.rows)}</article>`;
 case "ticket":{
 const r=state.rows.find(x=>x.id===index);
 if(!r)return action("history","Kembali ke riwayat");
 return `<div class="hero"><small>TIKET PKS · #${r.id}</small><b class="big">${fmt(r.kg/1000)} ton</b><p>Blok ${blocks[r.block][0]} · TPH ${r.tph} · ${trucks[r.truck][0]}</p></div><article><h2>Rincian hasil panen</h2><div class="item">Janjang matang · ${r.ripe}</div><div class="item">Brondolan segar · ${r.loose} kg</div><div class="item">Buah mentah · ${r.raw}</div><br><div class="actions">${action("fleet","Lihat armada","primary")}${action("history","Riwayat tiket")}<button onclick="print()">Cetak</button></div></article>`
 }
 case "fleet":return fleet(true);
 case "profile":return `<div class="hero"><small>DIVISI II · KEBUN SEI ROKAN</small><b class="big">Hendra</b><p>Mandor panen lapangan</p></div>${progress()}<br><div class="actions">${action("tasks","Tugas lapangan")}${action("history","Tiket saya")}</div>`;
 case "tasks":return `<article><h2>Tugas mandor · Divisi II</h2>${tasks.map((t,j)=>`<label class="item"><input type="checkbox" data-task="${j}" ${state.done[j]?"checked":""}>${t}</label>`).join("")}</article>`;
 case "reports":return `<div class="row"><h2>November 2026 · ${fmt(4820+total(state.rows))} ton</h2><button id="csv">Unduh CSV</button></div><br>${chart()}<br>${table()}<br>${history(state.rows)}`;
 case "audit":return `<div class="pair stack"><article><h2>Kesiapan audit RSPO</h2><b class="big">94%</b>${meter(94)}<p>Audit kuartal IV · Kebun Sei Rokan</p></article><article><h2>Ketertelusuran ISPO</h2><b class="big">98,2%</b>${meter(98.2)}<p>Verifikasi batas lahan C-02 masih diperlukan.</p></article></div>${action("tasks","Periksa tugas lapangan","primary")}`;
 default:return Object.keys(pages).slice(0,10).map(k=>`<a class="item" href="#${k}">${pages[k]} →</a>`).join("")
 }
}
function download(){
 const rows=[["Blok","Nama","Produksi November (kg)","BJR (kg)"],...blocks.map((b,i)=>[b[0],b[1],Math.round(amount(i)*1000),b[3]]),[],["Tiket","Blok","TPH","Janjang matang","Buah mentah","Brondolan (kg)","Estimasi (kg)","Armada"],...state.rows.map(r=>[r.id,blocks[r.block][0],r.tph,r.ripe,r.raw,r.loose,r.kg,trucks[r.truck][0]])];
 const a=document.createElement("a");
 a.href=URL.createObjectURL(new Blob([rows.map(row=>row.join(",")).join("\r\n")],{type:"text/csv"}));
 a.download="SawitNusa-November-2026.csv";
 a.click();
 setTimeout(()=>URL.revokeObjectURL(a.href),1000)
}
function render(){
 state=read();
 const [route,index]=location.hash.slice(1).split("/");
 const id=Object.hasOwn(pages,route)?route:"home";
 document.getElementById("side").innerHTML=`<a class="logo" href="#home"><img src="/sawitnusa.svg" alt="" width="36" height="36" style="flex:none"><span>SawitNusa<small>AGRI-OS · PALM ANALYTICS</small></span></a><div class="unit"><small>UNIT KEBUN AKTIF</small><br>Kebun Sei Rokan<br>Riau · 12.450 ha</div>${links(Object.keys(pages).slice(0,9),id)}<div style="margin-top:auto"></div><a href="https://porto-bagas-delta.vercel.app/#karya">Portofolio Bagas</a>`;
 document.getElementById("bottom").innerHTML=links(["home","input","fleet","profile","more"],id).replace("Ringkasan Kebun","Beranda").replace("Input Panen TBS","Input Panen").replace("Armada & PKS","Armada").replace("Profil Mandor","Profil");
 const heading=id==="home"?'<span class="desktop">Monitoring Operasional Perkebunan</span><span class="mobile">Selamat pagi, Hendra</span>':'<a href="#home">← '+pages[id]+'</a>';
 app.innerHTML=`<header class="${id}"><div><div class="mobile" style="margin-bottom:12px"><a href="#home" style="display:inline-flex;align-items:center;gap:9px;font-weight:800"><img src="/sawitnusa.svg" alt="" width="36" height="36" style="flex:none">SawitNusa</a></div><h1>${heading}</h1><p>Kebun Sei Rokan · Data simulasi</p></div>${id==="home"?'<div class="desktop">'+action("reports","Ekspor laporan")+" "+action("input","+ Catat Panen TBS","primary")+'</div>':""}<a class="btn" style="color:#c0d5e9" href="<?= auth()->check() ? '/' : '/login' ?>"><?= auth()->check() ? 'Kebun saya' : 'Masuk' ?></a></header>${screen(id,index)}<footer class="row">Data simulasi · Perubahan disimpan selama tab ini terbuka.<a href="https://porto-bagas-delta.vercel.app/#karya">Kembali ke portofolio</a></footer>`;
 if(id==="input")bindForm();
 if(id==="reports")document.getElementById("csv").onclick=download;
 if(id==="map")document.getElementById("search").oninput=e=>{
 const ids=blocks.map((_,j)=>j).filter(j=>blocks[j].slice(0,2).join(" ").toLowerCase().includes(e.target.value.toLowerCase()));
 document.getElementById("results").innerHTML=blockList(ids)||"Blok tidak ditemukan."
 };
 document.querySelectorAll("[data-task]").forEach(box=>box.onchange=()=>{
 if(!save({...state,done:{...state.done,[box.dataset.task]:box.checked}}))box.checked=!box.checked
 });
 window.scrollTo(0,0)
}
window.onhashchange=render;
window.onstorage=render;
render();
</script>
</html>