<!doctype html>
<html lang="id">
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>SawitNusa · ${estateName}</title>
<link rel="icon" type="image/svg+xml" href="/sawitnusa-icon.svg">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
<link rel="stylesheet" href="/app.css">
<meta name="csrf-token" content="{{ csrf_token() }}">
@if ($errors->any())<p role="alert" class="red">{{ $errors->first() }}</p>@endif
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
const members={{ Js::from($members) }};
const state={rows:{{ Js::from($rows) }},tasks:{{ Js::from($tasks) }}};
const today="{{ now('Asia/Jakarta')->toDateString() }}";
const month=today.slice(0,7);
const monthly=state.rows.filter(r=>r.date.startsWith(month));
const tasks=state.tasks.map(t=>t.title);
const escapeText=value=>{const node=document.createElement("span");node.textContent=value;return node.innerHTML};
const estateName=escapeText({{ Js::from($estate->name) }});
const memberName=escapeText({{ Js::from($user->name) }});
const pages={home:"Ringkasan Kebun",map:"Peta & Blok Tanam",harvest:"Panen TBS & Rotasi",fleet:"Armada & PKS",audit:"Kepatuhan ISPO/RSPO",reports:"Laporan Agronomi",tasks:"Tugas Lapangan",history:"Riwayat Tiket",profile:"Profil Mandor",input:"Input Panen TBS",ticket:"Tiket Panen",block:"Detail Blok",more:"Menu"};
const key="sawitnusa-demo-v2";
const fmt=n=>n.toLocaleString("id-ID",{maximumFractionDigits:2});
const app=document.getElementById("app");
const total=rows=>rows.reduce((sum,r)=>sum+r.kg,0)/1000;
const meter=n=>'<div class="track"><i style="width:'+Math.min(n,100)+'%"></i></div>';
const badge=(s,c="")=>`<span class="tag ${c}">${s}</span>`;
const action=(url,title,style="")=>`<a class="btn ${style}" href="#${url}">${title}</a>`;
const links=(ids,current)=>ids.map(id=>`<a class="${current===id?"active":""}" href="#${id}">${pages[id]}</a>`).join("");
function amount(i){return total(monthly.filter(r=>r.block===i))}
function blockList(ids){
 return ids.map(i=>{
 const b=blocks[i];
 return `<a class="item" href="#block/${i}"><div class="row"><strong>Blok ${b[0]} · ${b[1]}</strong>${badge(b[5],i===3?"red":i===4?"amber":"")}</div><p>${b[6]} ha · BJR ${fmt(b[3])} kg · ${fmt(amount(i))} ton</p></a>`
 }).join("")
}
function chart(){
 const values=Array.from({length:12},(_,i)=>total(state.rows.filter(r=>r.date.slice(0,7)===today.slice(0,5)+String(i+1).padStart(2,"0"))));
 return `<article><h2>Produksi TBS · ${today.slice(0,4)} (ton)</h2><div class="chart">${values.map((v,i)=>`<div class="bar">${fmt(v)}<i style="height:${v/Math.max(...values,1)*76}%"></i>${"Jan Feb Mar Apr Mei Jun Jul Agu Sep Okt Nov Des".split(" ")[i]}</div>`).join("")}</div></article>`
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
 const day=state.rows.filter(r=>r.date===today);
 return `<article><small>PANEN HARI INI</small><b class="big">${fmt(total(day))} ton TBS</b><p>${day.reduce((s,r)=>s+r.ripe,0)} janjang matang · ${day.length} tiket</p></article>`
}
function home(){
 const stats=[["Produksi bulan ini",fmt(total(monthly))+" ton",month,"reports"],["Tiket panen",state.rows.length,"Semua periode","history"],["Blok kebun",blocks.length,"Daftar blok","map"],["Tugas tersisa",state.tasks.filter(t=>!t.done).length,"Tugas bersama","tasks"]];
 return `<div class="desktop"><div class="stats">${stats.map(([name,value,note,url])=>`<a class="card" href="#${url}"><div class="row"><span class="icon">❧</span>${badge("Lihat →")}</div><p>${name}</p><b class="big">${value}</b><small>${note}</small></a>`).join("")}</div>
 <div class="grid">${chart()}${mapCard()}${table()}${fleet()}</div></div>
 <div class="mobile">${progress()}<br><div class="actions">${action("input","+ Input Panen","primary")}${action("map","Peta Blok")}</div><br><h2>Daftar Blok Tugas Hari Ini</h2>${blockList([1,4,5])}<br>${action("tasks","Tugas lapangan · "+tasks.filter((_,i)=>!state.tasks[i].done).length+" tersisa")}</div>`
}
function history(rows){
 return rows.length?rows.map(r=>`<a class="item" href="#ticket/${r.id}"><div class="row"><strong>Tiket #${r.id} · ${blocks[r.block][0]}</strong>${badge(fmt(r.kg/1000)+" ton")}</div><p>${r.date} · TPH ${r.tph} · ${trucks[r.truck][0]} · ${r.ripe} janjang matang</p></a>`).join(""):"<p>Belum ada tiket baru.</p>"
}
function input(i){
 return `<form id="entry" action="/harvests" method="post" class="pair stack">@csrf <input type="hidden" name="submission" value="${crypto.randomUUID()}"><article><img class="photo" src="assets/sawit-tbs.png" alt="Contoh tumpukan tandan buah sawit"><p>Foto contoh · ${estateName}</p><br>
 <label>Blok kebun<select name="block">${blocks.map((b,j)=>`<option value="${j}" ${i===j?"selected":""}>${b[0]} · ${b[1]}</option>`).join("")}</select></label>
 <label>Titik pengumpulan hasil (TPH)<input name="tph" type="number" required min="1" max="99" value="12"></label>
 <label>Armada tujuan<select name="truck">${trucks.map((t,j)=>`<option value="${j}">${t[0]} · ${t[1]}</option>`).join("")}</select></label></article>
 <article><h2>Jumlah & kualitas buah</h2><br>${[["ripe","Janjang matang",148],["loose","Brondolan segar (kg)",42],["raw","Buah mentah",2]].map(([key,title,value])=>`<label>${title}<input name="${key}" type="number" min="${key==="ripe"?1:0}" max="9999" required value="${value}"></label>`).join("")}
 <div id="estimate" class="soft"></div><p>Tiket akan dibagikan kepada anggota kebun.</p><br><button class="primary">Simpan tiket PKS</button></article></form>`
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
 form.onsubmit=()=>{form.querySelector("button").disabled=true};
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
 case "profile":return `<div class="hero"><small>${estateName}</small><b class="big">${memberName}</b><p>{{ $user->id === $estate->owner_id ? 'Pemilik kebun' : 'Anggota tim' }}</p></div><article><h2>Anggota kebun</h2><p>${members.map(escapeText).join(" · ")}</p>
 @if($user->id === $estate->owner_id)
 <div class="soft">Kode undangan untuk pendaftaran anggota baru<br><strong>{{ $estate->invite }}</strong></div>
 <form method="post" action="/invite">@csrf <button>Ganti kode undangan</button></form>
 @endif
 </article><br>${progress()}`;
 case "tasks":return `<article><h2>Tugas bersama</h2><form method="post" action="/tasks">@csrf <input name="title" required maxlength="100" placeholder="Tugas baru"><button class="primary">Tambah tugas</button></form>${state.tasks.map(t=>`<label class="item"><input type="checkbox" data-task="${t.id}" ${t.done?"checked":""}>${escapeText(t.title)}</label>`).join("")}</article>`;
 case "reports":return `<div class="row"><h2>${month} · ${fmt(total(monthly))} ton</h2><button id="csv">Unduh CSV</button></div><br>${chart()}<br>${table()}<br>${history(state.rows)}`;
 case "audit":return `<div class="pair stack"><article><h2>Kesiapan audit RSPO</h2><b class="big">94%</b>${meter(94)}<p>Audit kuartal IV · ${estateName}</p></article><article><h2>Ketertelusuran ISPO</h2><b class="big">98,2%</b>${meter(98.2)}<p>Verifikasi batas lahan C-02 masih diperlukan.</p></article></div>${action("tasks","Periksa tugas lapangan","primary")}`;
 default:return Object.keys(pages).slice(0,10).map(k=>`<a class="item" href="#${k}">${pages[k]} →</a>`).join("")
 }
}
function download(){
 const rows=[["Blok","Nama","Produksi bulan ini (kg)","BJR (kg)"],...blocks.map((b,i)=>[b[0],b[1],Math.round(amount(i)*1000),b[3]]),[],["Tiket","Blok","TPH","Janjang matang","Buah mentah","Brondolan (kg)","Estimasi (kg)","Armada"],...state.rows.map(r=>[r.id,blocks[r.block][0],r.tph,r.ripe,r.raw,r.loose,r.kg,trucks[r.truck][0]])];
 const a=document.createElement("a");
 a.href=URL.createObjectURL(new Blob([rows.map(row=>row.join(",")).join("\r\n")],{type:"text/csv"}));
 a.download="SawitNusa-laporan.csv";
 a.click();
 setTimeout(()=>URL.revokeObjectURL(a.href),1000)
}
function render(){

 const [route,index]=location.hash.slice(1).split("/");
 const id=Object.hasOwn(pages,route)?route:"home";
 document.getElementById("side").innerHTML=`<a class="logo" href="#home"><img src="/sawitnusa.svg" alt="" width="36" height="36" style="flex:none"><span>SawitNusa<small>AGRI-OS · PALM ANALYTICS</small></span></a><div class="unit"><small>UNIT KEBUN AKTIF</small><br>${estateName}<br>${memberName}</div>${links(Object.keys(pages).slice(0,9),id)}<div style="margin-top:auto"></div><a href="https://porto-bagas-delta.vercel.app/#karya">Portofolio Bagas</a>`;
 document.getElementById("bottom").innerHTML=links(["home","input","fleet","profile","more"],id).replace("Ringkasan Kebun","Beranda").replace("Input Panen TBS","Input Panen").replace("Armada & PKS","Armada").replace("Profil Mandor","Profil");
 const heading=id==="home"?'<span class="desktop">Monitoring Operasional Perkebunan</span><span class="mobile">Halo, '+memberName+'</span>':'<a href="#home">← '+pages[id]+'</a>';
 app.innerHTML=`<header class="${id}"><div><div class="mobile" style="margin-bottom:12px"><a href="#home" style="display:inline-flex;align-items:center;gap:9px;font-weight:800"><img src="/sawitnusa.svg" alt="" width="36" height="36" style="flex:none">SawitNusa</a></div><h1>${heading}</h1><p>${estateName} · ${today}</p></div>${id==="home"?'<div class="desktop">'+action("reports","Ekspor laporan")+" "+action("input","+ Catat Panen TBS","primary")+'</div>':""}</header>${screen(id,index)}<footer class="row">Blok, armada, cuaca dan audit memakai data contoh.<form method="post" action="/logout">@csrf <button>Keluar</button></form><a href="https://porto-bagas-delta.vercel.app/#karya">Kembali ke portofolio</a></footer>`;
 if(id==="input")bindForm();
 if(id==="reports")document.getElementById("csv").onclick=download;
 if(id==="map")document.getElementById("search").oninput=e=>{
 const ids=blocks.map((_,j)=>j).filter(j=>blocks[j].slice(0,2).join(" ").toLowerCase().includes(e.target.value.toLowerCase()));
 document.getElementById("results").innerHTML=blockList(ids)||"Blok tidak ditemukan."
 };
 document.querySelectorAll("[data-task]").forEach(box=>box.onchange=async()=>{
 box.disabled=true;
 try{
 const res=await fetch("/tasks/"+box.dataset.task,{method:"POST",headers:{"X-CSRF-TOKEN":document.querySelector("meta[name=csrf-token]").content,"Content-Type":"application/json","Accept":"application/json"},body:JSON.stringify({done:box.checked})});
 if(res.status!==204)throw Error();
 state.tasks.find(t=>t.id===Number(box.dataset.task)).done=box.checked;
 }catch{box.checked=!box.checked;alert("Gagal menyimpan tugas. Muat ulang halaman.")}
 finally{box.disabled=false}
 });
 window.scrollTo(0,0)
}
window.onhashchange=render;
window.onpageshow=e=>{if(e.persisted)location.reload()};
render();
</script>
</html>