<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php'; require_consent();
$fields=['name'=>'Nombre completo','email'=>'Correo electrónico','phone'=>'Número de celular','ci'=>'Carnet de identidad','birthdate'=>'Fecha de nacimiento','address'=>'Dirección'];
$examples=['name'=>'Ejemplo: María Fernanda Rojas','email'=>'Ejemplo: maria@ejemplo.test','phone'=>'Ejemplo: +591 700 12345','ci'=>'Ejemplo: 6543210 LP','birthdate'=>'Ejemplo: 14/08/1998','address'=>'Ejemplo: Av. Central 123, La Paz'];
public_page_start('Formulario de Postulación - Diseñador Gráfico','forms-page');
?>
<main class="forms-shell"><header class="form-head"><span class="text-uppercase fw-bold small text-secondary"><i class="bi bi-palette-fill"></i> convocatoria creativa</span><h1>Formulario de Postulación - Diseñador Gráfico</h1><p>Postúlate para unirte a nuestro equipo creativo.</p>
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
</header><form id="practiceForm" autocomplete="off"><input type="hidden" id="formCsrf" value="<?= h(csrf_token()) ?>"><section class="form-question"><h2>Completa el perfil ficticio</h2><p>Usa únicamente datos inventados. Estos campos no se envían al servidor.</p><?php foreach($fields as $key=>$label): ?><label class="form-field"><span><b><?= h($label) ?><?= $key==='ci'?' <em>(opcional)</em>':'' ?></b></span><input type="<?= $key==='email'?'email':($key==='birthdate'?'text':'text') ?>" data-category="<?= h($key) ?>" placeholder="<?= h($examples[$key]) ?>" autocomplete="off" <?= $key==='birthdate'?'inputmode="numeric"':'' ?>></label><?php endforeach; ?><div id="formResult" class="form-result" role="status" aria-live="polite" hidden></div></section><div class="form-actions"><button type="button" id="submitPracticeForm"><i class="bi bi-send"></i> Simular envío</button><button type="button" id="clearForm" class="clear"><i class="bi bi-arrow-counterclockwise"></i> Borrar campos</button><a href="index.php" class="back-home ms-auto">Volver al inicio</a></div></form></main>
<?php public_page_end(); ?>
