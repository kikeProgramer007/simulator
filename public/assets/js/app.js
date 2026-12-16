document.addEventListener('DOMContentLoaded',()=>{const required=document.querySelector('#consentCheck'),continueButton=document.querySelector('#continueButton');if(required&&continueButton){const update=()=>continueButton.disabled=!required.checked;required.addEventListener('change',update);update()}document.querySelectorAll('[data-terms]').forEach(button=>button.addEventListener('click',()=>{const modal=document.querySelector('#termsModal');if(modal&&window.bootstrap)new bootstrap.Modal(modal).show()}));const clearForm=document.querySelector('#clearForm');if(clearForm)clearForm.addEventListener('click',()=>{document.querySelectorAll('#practiceForm [data-category]').forEach(input=>input.value='');const result=document.querySelector('#formResult');result.hidden=true});const formSubmit=document.querySelector('#submitPracticeForm');if(formSubmit)formSubmit.addEventListener('click',async()=>{const inputs=[...document.querySelectorAll('#practiceForm [data-category]')],categories=inputs.filter(input=>input.value.trim()!=='').map(input=>input.dataset.category);inputs.forEach(input=>input.value='');const result=document.querySelector('#formResult');result.hidden=false;if(!categories.length){result.textContent='Completa al menos un campo de ejemplo para simular el envío.';return}formSubmit.disabled=true;try{const body=new URLSearchParams({csrf:document.querySelector('#formCsrf').value});categories.forEach(category=>body.append('categories[]',category));const response=await fetch('api/participation.php?activity=forms',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body,credentials:'same-origin'});result.textContent=response.ok?'Envío simulado. Se registraron las categorías completadas y los valores se borraron sin transmitirse.':'No se pudo registrar la simulación. Los valores se borraron de todos modos.'}catch{result.textContent='No se pudo completar el registro. Los valores se borraron de todos modos.'}finally{formSubmit.disabled=false}});
const practiceSubmit = document.querySelector('#practiceSubmit');
if (practiceSubmit) practiceSubmit.addEventListener('click', async () => {
  const message = document.querySelector('#practiceMessage');
  practiceSubmit.disabled = true;
  message.hidden = false;
  message.textContent = 'Registrando participación…';
  try {
    const body = new URLSearchParams({csrf:document.querySelector('#csrfToken').value});
    const response = await fetch('api/participation.php?activity=face', {method:'POST', body});
    if (!response.ok) throw new Error();
    message.textContent = 'Práctica completada. No se inició ninguna sesión real.';
  } catch {
    message.textContent = 'No se pudo registrar la participación. Vuelve a intentarlo.';
  } finally {
    practiceSubmit.disabled = false;
  }
});
if(document.body.classList.contains('face-page')||document.body.classList.contains('forms-page')){const checkReveal=async()=>{try{const r=await fetch('api/reveal_state.php',{cache:'no-store'});if(r.ok&&(await r.json()).revealed)window.location.href='revelacion.php'}catch{}};checkReveal();setInterval(checkReveal,2000)}});

const visitToken = document.getElementById('visitToken');
if (visitToken) {
  const pulse = () => {
    if (document.visibilityState !== 'visible') return;
    fetch('api/visible.php', {
      method: 'POST', body: new URLSearchParams({csrf: visitToken.value})
    }).catch(() => {});
  };
  setInterval(pulse, 10000);
  document.addEventListener('visibilitychange', pulse);
}
