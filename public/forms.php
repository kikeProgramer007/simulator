<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_consent();
$fields = ['name'=>'Nombre completo','email'=>'Correo electrónico','phone'=>'Número de celular',
           'ci'=>'Carnet de identidad','birthdate'=>'Fecha de nacimiento','address'=>'Dirección'];
$months = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
public_page_start('Postulación para camarero | Práctica', 'forms-page');
?>
<main class="forms-shell waiter">
<header class="form-head">
  <span class="job-tag">Restaurante · Atención en sala</span>
  <h1>Postulación para camarero</h1>
  <p>Buscamos una persona para recibir a los clientes, tomar pedidos y servir las mesas de nuestro restaurante.</p>
  <p class="training-note"><strong>Práctica educativa.</strong> Usa datos inventados: no escribas información real. Tus respuestas se registran y se muestran en el panel educativo para revisión.</p>
<div class="fake-account" style="flex-wrap:wrap;font-size:14px">
  <span class="fake-avatar" aria-hidden="true" id="profileInitial">T</span>
  <strong id="profileEmail" aria-live="polite">tucorreo@gmail.bo</strong>
  <button type="button" class="btn btn-link p-0 small" style="font-size:14px;min-height:42px" id="changeProfile">Cambiar cuenta</button>
  <span class="badge text-bg-light">Cuenta de ejemplo</span>
</div>
<dialog id="profilePicker" class="border-0 rounded-4 p-4 shadow" aria-labelledby="profileTitle">
  <h2 id="profileTitle" class="h5">Elige una cuenta de ejemplo</h2>
  <p class="small text-secondary">El cambio solo se aplica a esta práctica.</p>
  <form method="dialog" class="d-grid gap-2">
    <button class="btn btn-outline-primary py-2" value="tucorreo@gmail.bo">tucorreo@gmail.bo</button>
    <button class="btn btn-outline-primary py-2" value="maria@ejemplo.test">maria@ejemplo.test</button>
    <button class="btn btn-light" value="">Cancelar</button>
  </form>
</dialog>
<script>
  const picker = document.getElementById('profilePicker');
  document.getElementById('changeProfile').addEventListener('click', () => {
    picker.returnValue = '';
    picker.showModal();
  });
  picker.addEventListener('close', () => {
    if (!picker.returnValue) return;
    document.getElementById('profileEmail').textContent = picker.returnValue;
    document.getElementById('profileInitial').textContent = picker.returnValue[0].toUpperCase();
  });
</script>
</header>
<form id="practiceForm" autocomplete="off" data-today="<?= date('Y-m-d') ?>">
  <input type="hidden" id="formCsrf" value="<?= h(csrf_token()) ?>">
  <?php foreach ($fields as $key=>$label): ?>
    <?php if ($key === 'birthdate'): ?>
      <section class="form-question" role="group" aria-labelledby="dateTitle">
        <h2 id="dateTitle"><?= h($label) ?></h2>
        <div class="birth-selects">
          <select id="birthDay" aria-label="Día">
            <option value="">Día</option>
            <?php foreach (range(1,31) as $day): ?><option><?= $day ?></option><?php endforeach; ?>
          </select>
          <select id="birthMonth" aria-label="Mes">
            <option value="">Mes</option>
            <?php foreach ($months as $i=>$month): ?><option value="<?= $i+1 ?>"><?= $month ?></option><?php endforeach; ?>
          </select>
          <select id="birthYear" aria-label="Año">
            <option value="">Año</option>
            <?php foreach (range((int)date('Y'),1900) as $year): ?><option><?= $year ?></option><?php endforeach; ?>
          </select>
        </div>
      </section>
    <?php else: ?>
      <label class="form-question form-field">
        <span><?= h($label) ?><?= $key==='ci'?' (opcional)':'' ?></span>
        <input type="<?= ['email'=>'email','phone'=>'tel'][$key] ?? 'text' ?>"
               data-category="<?= h($key) ?>" placeholder="Tu respuesta" autocomplete="off">
      </label>
    <?php endif; ?>
  <?php endforeach; ?>
  <div id="formResult" class="form-result" role="status" hidden></div>
  <div class="form-actions">
    <button type="submit" id="submitPracticeForm">Simular envío</button>
    <button type="reset" id="clearForm" class="clear">Borrar formulario</button>
  </div>
  <a href="index.php" class="back-home">Volver al inicio</a>
</form>
</main>
<?php public_page_end(); ?>
