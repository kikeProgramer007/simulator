<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
// Esta es ahora la página de entrada. Al abrirla se habilita la sesión de
// práctica (antes se hacía en la portada de bienvenida que se eliminó), de
// modo que los registros de participación lleguen al panel.
if (empty($_SESSION['consent'])) {
    session_regenerate_id(true);
    $_SESSION['consent'] = true;
    $_SESSION['participant'] ??= bin2hex(random_bytes(8));
}
$guided = PHP_SAPI === 'cli-server' && ($_SERVER['REMOTE_ADDR'] ?? '') === '127.0.0.1';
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
<section class="face-form-side"><div class="face-form"><div class="fake-brand"><span class="conecta-logo" aria-hidden="true"></span><h2><?= h(PRACTICE_HEADING) ?></h2><p>Simulación educativa · <?= $guided ? "Copia los ejemplos indicados. No uses datos reales." : "Datos de ejemplo de solo lectura" ?></p></div>
<?php if ($guided): ?>
<div class="practice-example guided-entry">
  <label>Alias de práctica
    <code><?= h(explode('@', practice_alias())[0]) ?></code>
    <input type="text" autocomplete="off" autocapitalize="none" spellcheck="false" readonly>
  </label>
  <label>Código de práctica
    <code>482613</code>
    <input type="text" autocomplete="off" inputmode="numeric" readonly>
  </label>
</div>
<?php else: ?>
<!-- 1. El alias pertenece a la sesión de práctica. Los puntos son solo una representación visual. -->
<div class="practice-example">
  <div class="example-line"><?= h(practice_alias()) ?></div>
  <div class="example-line" aria-label="Contraseña de ejemplo oculta">••••••••••</div>
</div>

<?php endif; ?>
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
</details></div></section></main>
<?php public_page_end(); ?>
