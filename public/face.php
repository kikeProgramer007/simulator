<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php'; require_consent();
public_page_start(PRACTICE_TAB, 'face-page');
?>
<main class="face-layout"><section class="face-photo"><div class="face-logo"><span class="conecta-logo" aria-hidden="true"></span> <?= h(PRACTICE_NAME) ?></div>
<figure class="site-qr">
  <a class="branded-qr" href="<?= h(SIMULATOR_PUBLIC_URL) ?>" aria-label="Abrir la portada del simulador">
    <canvas width="328" height="328" aria-hidden="true"></canvas>
  </a>
</figure>
<script src="assets/js/qrcode.js?v=2"></script>
<script>
  const qr = document.querySelector('.site-qr');
  window.QrLocal.draw(qr.querySelector('canvas'), qr.querySelector('a').href);
</script>
<div class="face-story"><span class="text-uppercase small fw-bold">UN ESPACIO PARA COMPARTIR</span><h1>Momentos que nos acercan.</h1><p>Esta interfaz ficticia es parte de una práctica para aprender a reconocer páginas y proteger tu información.</p></div><small>Experiencia de demostración · Identidad y servicio ficticios</small></section>
<section class="face-form-side"><div class="face-form"><div class="fake-brand"><span class="conecta-logo" aria-hidden="true"></span><h2><?= h(PRACTICE_HEADING) ?></h2><p>Simulación educativa · Datos de ejemplo de solo lectura</p></div>
<!-- 1. El alias pertenece a la sesión de práctica. Los puntos son solo una representación visual. -->
<div class="practice-example">
  <div class="example-line"><?= h(practice_alias()) ?></div>
  <div class="example-line" aria-label="Contraseña de ejemplo oculta">••••••••••</div>
</div>

<form id="practiceLogin" autocomplete="off">
  <input type="hidden" id="csrfToken" value="<?= h(csrf_token()) ?>">
  <button class="face-submit" id="practiceSubmit" type="button">
    Iniciar sesión <i class="bi bi-arrow-right"></i>
  </button>
  <p id="practiceMessage" class="practice-message" role="status" aria-live="polite" hidden></p>
</form>
<details class="mobile-help">
  <summary>¿Cómo verifico este sitio?</summary>
  <p>Revisa la dirección en tu navegador. El dominio de esta práctica es <strong><?= h(parse_url(SIMULATOR_PUBLIC_URL, PHP_URL_HOST)) ?></strong>.</p>
</details>
<a href="index.php" class="back-home"><i class="bi bi-arrow-left"></i> Volver al inicio</a></div></section></main>
<?php public_page_end(); ?>
