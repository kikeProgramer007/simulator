document.addEventListener('DOMContentLoaded',()=>{const root=document.querySelector('[data-admin]');if(!root)return;const csrf=root.dataset.csrf,labels={name:'Nombre completo',email:'Correo electrónico',phone:'Número de celular',ci:'Carnet de identidad',birthdate:'Fecha de nacimiento',address:'Dirección'};let filter='face',sound=true,audio=null,lastCount=null,revealed=!!document.querySelector('#revealOverlay:not([hidden])');const rows=document.querySelector('#activityRows');function safe(text){const span=document.createElement('span');span.textContent=text;return span.innerHTML}
function practiceDetail(event, categories) {
  if (event.activity !== 'face') return safe(categories);
  if (!event.demoHash) return 'Sin cuenta de ejemplo';
  return '<div class="demo-hash">Hash de clave ficticia<code>' + safe(event.demoHash) + '</code></div>';
}
function deviceCells(event) {
  const labels = {browser:'Navegador', os:'Sistema operativo', device:'Dispositivo', ip:'IP de acceso'};
  return Object.entries(labels).map(([key,label]) => {
    const value = key === 'ip' ? (event.ip || event.ownDevice?.ip) : event.ownDevice?.[key];
    return '<td class="device-field col-dev' + (value ? '' : ' is-empty') + '" data-label="' + label + '">' + safe(value || '—') + '</td>';
  }
  ).join('');
}
function formCells(event) {
  const keys = ['name','email','phone','ci','birthdate','address'];
  const data = event.activity === 'forms' ? (event.form || {}) : null;
  return keys.map(k =>
    '<td class="form-value col-form' + (data && data[k] ? '' : ' is-empty') + '" data-label="' + labels[k] + '">' + (data && data[k] ? safe(data[k]) : '—') + '</td>'
  ).join('');
}
function render(events){
  const attempts = new Map();
  const filtered = events.map((e,i) => {
    let attempt = 0;
    if (e.activity === 'face' && e.demoAlias) {
      attempt = (attempts.get(e.demoAlias) || 0) + 1;
      attempts.set(e.demoAlias, attempt);
    }
    return {...e, number:i+1, attempt};
  }).filter(e=>filter==='all'||e.activity===filter);if(!filtered.length){rows.innerHTML='<tr><td class="admin-empty" colspan="16">Aún no hay participaciones en esta pestaña.</td></tr>';return}rows.innerHTML=filtered.slice().reverse().map(e=>{const cats=(e.categories||[]).map(c=>labels[c]||'').filter(Boolean).join(', ')||'Sin categorías';return `<tr><td>${String(e.number).padStart(3,'0')}</td><td class="col-alias">${e.demoAlias ? safe(e.demoAlias.split('@')[0]) : 'Participante '+String(e.number).padStart(2,'0')}</td><td>${safe(e.at||'')}</td><td class="act-cell col-act">${e.activity==='face'?'Login' + (e.attempt ? ' · Intento ' + e.attempt : ''):'Formulario laboral'}</td><td class="col-detail">${practiceDetail(e,cats)}</td>${formCells(e)}${deviceCells(e)}<td class="status-cell"><span class="pill">${safe(e.status || "Completada")}</span></td></tr>`}).join('')}async function poll(){try{const r=await fetch('../api/state.php',{cache:'no-store',credentials:'same-origin'});if(!r.ok)return;const d=await r.json(),events=d.events||[];
const visits=d.visits;
if(visits){renderSummary(visits);
  document.querySelector('#visitDate').textContent=visits.day.split('-').reverse().join('/');
  for(const key of ['Face','Forms']){
    document.getElementById('visit'+key).textContent=visits[key.toLowerCase()];
  }
}
document.querySelector('#totalParticipants').textContent=d.participantCount ?? d.participants?.length ?? 0;if(sound&&lastCount!==null&&events.length>lastCount){try{const a=audio||(audio=new AudioContext());a.resume?.();const o=a.createOscillator(),g=a.createGain();o.connect(g);g.connect(a.destination);o.frequency.value=740;g.gain.value=.04;o.start();o.stop(a.currentTime+.13)}catch{}}lastCount=events.length;render(events);document.querySelector('#updatedAt').textContent='Actualizado '+new Date().toLocaleTimeString('es-BO',{timeZone:'America/La_Paz'});const overlay=document.querySelector('#revealOverlay');if(overlay&&d.reveal!==revealed){revealed=d.reveal;overlay.hidden=!revealed}}catch{document.querySelector('#updatedAt').textContent='Esperando conexión'}}function send(action){const body=new URLSearchParams({action,csrf});return fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body,credentials:'same-origin'}).then(r=>r.json())}document.querySelectorAll('[data-filter]').forEach(b=>b.addEventListener('click',()=>{filter=b.dataset.filter;document.querySelector('.activity-panel').className='activity-panel tab-'+filter;document.querySelectorAll('[data-filter]').forEach(x=>x.classList.toggle('active',x===b));poll()}));document.querySelector('#clearButton').addEventListener('click',async()=>{const result=window.Swal?await Swal.fire({icon:'warning',title:'¿Limpiar registros?',text:'Se eliminarán las actividades, los participantes y la bitácora de accesos.',showCancelButton:true,confirmButtonText:'Limpiar registros',cancelButtonText:'Cancelar',confirmButtonColor:'#d34b58'}):{isConfirmed:confirm('¿Limpiar los registros?')};if(result.isConfirmed){await send('clear');lastCount=0;poll()}});document.querySelector('#revealButton')?.addEventListener('click',async()=>{await send('reveal');revealed=true;document.querySelector('#revealOverlay').hidden=false});document.querySelector('#hideRevealButton').addEventListener('click',async()=>{await send('hide_reveal');revealed=false;document.querySelector('#revealOverlay').hidden=true});document.querySelector('#soundButton').addEventListener('click',e=>{sound=!sound;e.currentTarget.innerHTML=sound?'<i class="bi bi-volume-up"></i> Sonido activado':'<i class="bi bi-volume-mute"></i> Sonido'});document.querySelector('#fullscreenButton').addEventListener('click',()=>document.fullscreenElement?document.exitFullscreen():document.documentElement.requestFullscreen?.());const unlock=()=>{try{audio=audio||new AudioContext();audio.resume?.()}catch{}};document.addEventListener('pointerdown',unlock,{once:true});document.addEventListener('keydown',unlock,{once:true});poll();setInterval(poll,2000)});

function renderSummary(data) {
  if (!data.hours) return;
  const show = (id, value) => { document.getElementById(id).textContent = value; };
  show('dailyViews', data.views);
  show('sampleNote', 'Estimaciones sobre ' + data.measured + ' sesiones.');
  for (const key of ['device', 'os']) {
    const chart = document.getElementById(key + 'Chart');
    const entries = Object.entries(data[key]).filter(([, count]) => count > 0);
    if (key !== 'hours') entries.sort((a, b) => b[1] - a[1]);
    const signature = JSON.stringify(entries);
    if (chart.dataset.series === signature) continue;
    chart.dataset.series = signature;
    chart.replaceChildren();
    if (!entries.length) chart.textContent = '—';
    for (const [name, count] of entries) {
      const row = document.createElement('span');
      const number = document.createElement('strong');
      row.className = 'visit-item';
      number.textContent = count;
      row.append(name + ' ', number);
      chart.append(row);
    }
  }
}
