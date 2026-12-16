document.addEventListener('DOMContentLoaded',()=>{const required=document.querySelector('#consentCheck'),continueButton=document.querySelector('#continueButton');if(required&&continueButton){const update=()=>continueButton.disabled=!required.checked;required.addEventListener('change',update);update()}document.querySelectorAll('[data-terms]').forEach(button=>button.addEventListener('click',()=>{const modal=document.querySelector('#termsModal');if(modal&&window.bootstrap)new bootstrap.Modal(modal).show()}));
const form = document.getElementById('practiceForm');
if (form) {
  const result = document.getElementById('formResult');
  const submit = document.getElementById('submitPracticeForm');
  const parts = [...form.querySelectorAll('.birth-selects select')];
  const [day, month, year] = parts;
  function updateDays() {
    const limit = month.value ? new Date(Number(year.value || 2000), Number(month.value), 0).getDate() : 31;
    if (+day.value > limit) day.value = '';
    for (const option of day.options) option.disabled = +option.value > limit;
    parts.forEach(part => part.setCustomValidity(''));
  }
  parts.forEach(part => part.addEventListener('change', updateDays));
  form.addEventListener('reset', () => {
    result.hidden = true;
    queueMicrotask(updateDays);
  });
  form.addEventListener('submit', async event => {
    event.preventDefault();
    if (submit.disabled) return;
    const filledInputs = [...form.querySelectorAll('[data-category]')]
      .filter(input => input.value.trim());
    const categories = filledInputs.map(input => input.dataset.category);
    const values = {};
    filledInputs.forEach(input => { values[input.dataset.category] = input.value.trim(); });
    if (parts.some(part => part.value)) {
      updateDays();
      const missing = parts.find(part => !part.value);
      const date = [year.value, month.value.padStart(2,'0'), day.value.padStart(2,'0')].join('-');
      if (missing || date > form.dataset.today) {
        const field = missing || year;
        field.setCustomValidity(missing ? 'Completa la fecha de nacimiento.' : 'Elige una fecha que no sea futura.');
        field.reportValidity();
        return;
      }
      categories.push('birthdate');
      values.birthdate = date;
    }
    if (!categories.length) {
      result.hidden = false;
      result.textContent = 'Completa al menos un campo de ejemplo.';
      return;
    }
    const body = new URLSearchParams({csrf: document.getElementById('formCsrf').value});
    categories.forEach(key => body.append('categories[]', key));
    Object.entries(values).forEach(([key, val]) => body.append('values[' + key + ']', val));
    form.reset();
    submit.disabled = true;
    try {
      const response = await fetch('api/participation.php?activity=forms', {method:'POST',body});
      if (!response.ok) throw new Error();
      result.textContent = 'Envío simulado. Tus respuestas quedaron registradas para revisión en el panel educativo.';
    } catch {
      result.textContent = 'No se pudo confirmar el registro. Las respuestas se borraron.';
    } finally {
      result.hidden = false;
      submit.disabled = false;
    }
  });
}

// 2. Inspecciona la petición en Red → participation.php.
// El token CSRF vincula la petición con la sesión. La práctica no autentica al visitante.
async function registrarPractica() {
  const token = document.querySelector('#csrfToken').value;
  const response = await fetch('api/participation.php?activity=face', {
    method: 'POST',
    body: new URLSearchParams({csrf: token})
  });
  if (!response.ok) throw new Error('Petición rechazada');
  const result = await response.json();
  if (result.ok !== true) throw new Error('Registro sin confirmar');
}

// Ejercicio local de copia. Los controles quedan fuera del formulario.
const exercises = [...document.querySelectorAll('.guided-entry input')].map(input => {
  const sample = input.parentElement.querySelector('code').textContent;
  let prefix = '';
  input.addEventListener('input', () => {
    const valid = sample.startsWith(input.value);
    if (valid) prefix = input.value;
    else input.value = prefix;
    const notice = document.getElementById('practiceMessage');
    notice.hidden = valid;
    notice.textContent = valid ? '' : 'Copia el ejemplo que aparece sobre el campo.';
  });
  input.readOnly = false;
  return {input, sample};
});

const practiceSubmit = document.querySelector('#practiceSubmit');
if (practiceSubmit) practiceSubmit.addEventListener('click', async () => {
  const message = document.querySelector('#practiceMessage');
  const pending = exercises.find(item => item.input.value !== item.sample);
  if (pending) {
    message.hidden = false;
    message.textContent = 'Completa el alias y el código de práctica con los ejemplos indicados.';
    pending.input.focus();
    return;
  }
  practiceSubmit.disabled = true;
  message.hidden = false;
  message.textContent = 'Registrando participación…';
  try {
    await registrarPractica();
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
