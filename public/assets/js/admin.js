document.addEventListener('DOMContentLoaded',()=>{const root=document.querySelector('[data-admin]');if(!root)return;const csrf=root.dataset.csrf,labels={name:'Nombre completo',email:'Correo electrónico',phone:'Número de celular',ci:'Carnet de identidad',birthdate:'Fecha de nacimiento',address:'Dirección'};let filter='all',sound=false,lastCount=0,revealed=!!document.querySelector('#revealOverlay:not([hidden])');const rows=document.querySelector('#activityRows');function safe(text){const span=document.createElement('span');span.textContent=text;return span.innerHTML}
function practiceDetail(event, categories) {
  if (event.activity !== 'face') return safe(categories);
  if (!event.demoHash) return 'Sin cuenta de ejemplo';
  return '<div class="demo-hash">Hash de clave ficticia<code>' + safe(event.demoHash) + '</code></div>';
}
function render(events){const filtered=events.map((e,i)=>({...e,number:i+1})).filter(e=>filter==='all'||e.activity===filter);if(!filtered.length){rows.innerHTML='<tr><td class="admin-empty" colspan="6">Aún no hay participaciones en esta pestaña.</td></tr>';return}rows.innerHTML=filtered.slice().reverse().map(e=>{const cats=(e.categories||[]).map(c=>labels[c]||'').filter(Boolean).join(', ')||'Sin categorías';return `<tr><td>${String(e.number).padStart(3,'0')}</td><td>${e.demoAlias ? safe(e.demoAlias) : 'Participante '+String(e.number).padStart(2,'0')}</td><td>${safe(e.at||'')}</td><td>${e.activity==='face'?'Práctica de red social':'Formulario laboral'}</td><td>${practiceDetail(e,cats)}</td><td><span class="pill">${safe(e.status || "Completada")}</span></td></tr>`}).join('')}async function poll(){try{const r=await fetch('../api/state.php',{cache:'no-store',credentials:'same-origin'});if(!r.ok)return;const d=await r.json(),events=d.events||[];
const visits=d.visits;
if(visits){renderSummary(visits);
  document.querySelector('#visitDate').textContent=visits.day.split('-').reverse().join('/');
  for(const key of ['Sessions','Home','Face','Forms']){
    document.getElementById('visit'+key).textContent=visits[key.toLowerCase()];
  }
}
document.querySelector('#totalParticipants').textContent=d.participantCount ?? d.participants?.length ?? 0;document.querySelector('#faceCount').textContent=events.filter(e=>e.activity==='face').length;document.querySelector('#formsCount').textContent=events.filter(e=>e.activity==='forms').length;document.querySelector('#ciCount').textContent=events.filter(e=>(e.categories||[]).includes('ci')).length;document.querySelector('#activityCount').textContent=events.length;if(sound&&events.length>lastCount){try{const a=new AudioContext(),o=a.createOscillator(),g=a.createGain();o.connect(g);g.connect(a.destination);o.frequency.value=740;g.gain.value=.04;o.start();o.stop(a.currentTime+.13)}catch{}}lastCount=events.length;render(events);document.querySelector('#updatedAt').textContent='Actualizado '+new Date().toLocaleTimeString('es-BO',{timeZone:'America/La_Paz'});const overlay=document.querySelector('#revealOverlay');if(overlay&&d.reveal!==revealed){revealed=d.reveal;overlay.hidden=!revealed}}catch{document.querySelector('#updatedAt').textContent='Esperando conexión'}}function send(action){const body=new URLSearchParams({action,csrf});return fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body,credentials:'same-origin'}).then(r=>r.json())}document.querySelectorAll('[data-filter]').forEach(b=>b.addEventListener('click',()=>{filter=b.dataset.filter;document.querySelectorAll('[data-filter]').forEach(x=>x.classList.toggle('active',x===b));poll()}));document.querySelector('#clearButton').addEventListener('click',async()=>{const result=window.Swal?await Swal.fire({icon:'warning',title:'¿Limpiar registros?',text:'Se eliminarán las actividades, los participantes y la bitácora de accesos.',showCancelButton:true,confirmButtonText:'Limpiar registros',cancelButtonText:'Cancelar',confirmButtonColor:'#d34b58'}):{isConfirmed:confirm('¿Limpiar los registros?')};if(result.isConfirmed){await send('clear');lastCount=0;poll()}});document.querySelector('#revealButton').addEventListener('click',async()=>{await send('reveal');revealed=true;document.querySelector('#revealOverlay').hidden=false});document.querySelector('#hideRevealButton').addEventListener('click',async()=>{await send('hide_reveal');revealed=false;document.querySelector('#revealOverlay').hidden=true});document.querySelector('#soundButton').addEventListener('click',e=>{sound=!sound;e.currentTarget.innerHTML=sound?'<i class="bi bi-volume-up"></i> Sonido activado':'<i class="bi bi-volume-mute"></i> Sonido'});document.querySelector('#fullscreenButton').addEventListener('click',()=>document.fullscreenElement?document.exitFullscreen():document.documentElement.requestFullscreen?.());poll();setInterval(poll,2000)});

function renderSummary(data) {
  if (!data.hours) return;
  const show = (id, value) => { document.getElementById(id).textContent = value; };
  show('dailyViews', data.views);
  const seconds = Math.round(data.seconds / Math.max(1, data.measured));
  show('meanTime', data.measured ? Math.floor(seconds / 60) + ' min ' + seconds % 60 + ' s' : '—');
  show('sampleNote', 'Estimaciones sobre ' + data.measured + ' sesiones. El tiempo visible se mide cada 10 segundos.');
  for (const key of ['hours', 'device', 'browser', 'os']) {
    const chart = document.getElementById(key + 'Chart');
    const entries = Object.entries(data[key]).filter(([, count]) => count > 0);
    if (key !== 'hours') entries.sort((a, b) => b[1] - a[1]);
    const signature = JSON.stringify(entries);
    if (chart.dataset.series === signature) continue;
    chart.dataset.series = signature;
    chart.replaceChildren();
    if (!entries.length) chart.textContent = 'Sin visitas todavía';
    for (const [name, count] of entries) {
      const row = document.createElement('div');
      const label = document.createElement('span');
      const meter = document.createElement('progress');
      const number = document.createElement('strong');
      label.textContent = key === 'hours' ? name.padStart(2, '0') + ':00' : name;
      meter.max = key === 'hours' ? data.views : data.measured;
      meter.value = count;
      meter.setAttribute('aria-label', label.textContent);
      number.textContent = count;
      row.append(label, meter, number);
      chart.append(row);
    }
  }
}
