<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php'; require_consent();
public_page_start('Inicio de sesión simulado | Conecta', 'face-page');
?>
<main class="face-layout"><section class="face-photo"><div class="face-logo"><i class="bi bi-chat-heart-fill"></i> Conecta</div>
<figure class="site-qr">
  <canvas width="328" height="328" aria-label="QR de la portada del simulador"></canvas>
  <figcaption>Abre el simulador en tu celular<br>
    <a href="<?= h(SIMULATOR_PUBLIC_URL) ?>"><?= h(parse_url(SIMULATOR_PUBLIC_URL, PHP_URL_HOST)) ?></a>
  </figcaption>
</figure>
<script src="assets/js/qrcode.js?v=2"></script>
<script>
  const qr = document.querySelector('.site-qr');
  window.QrLocal.draw(qr.querySelector('canvas'), qr.querySelector('a').href);
</script>
<div class="face-story"><span class="text-uppercase small fw-bold">UN ESPACIO PARA COMPARTIR</span><h1>Momentos que nos acercan.</h1><p>Esta interfaz ficticia es parte de una práctica para aprender a reconocer páginas y proteger tu información.</p></div><small>Experiencia de demostración · Identidad y servicio ficticios</small></section><section class="face-form-side"><div class="face-form"><div class="fake-brand"><span class="circle"><i class="bi bi-chat-heart-fill"></i></span><h2>Inicia sesión en Conecta</h2><p>Una experiencia de práctica</p></div><div class="input-notice"><i class="bi bi-info-circle"></i> Escribe solo texto ficticio. Los campos no se envían ni se guardan.</div><form id="practiceLogin" autocomplete="off"><input type="hidden" id="csrfToken" value="<?= h(csrf_token()) ?>"><label class="readonly-field">Correo electrónico<input id="demoEmail" type="email" placeholder="nombre@ejemplo.test" autocomplete="off" aria-label="Correo ficticio para la demostración"></label><label class="readonly-field">Contraseña de práctica<input id="demoPassword" type="password" placeholder="Escribe una contraseña ficticia" autocomplete="new-password" aria-label="Contraseña ficticia para la demostración"></label><button class="face-submit" id="practiceSubmit" type="button">Simular inicio de sesión <i class="bi bi-arrow-right"></i></button><p id="practiceMessage" class="practice-message" role="status" aria-live="polite" hidden></p></form><div class="subtle-note"><i class="bi bi-shield-check"></i> No escribas contraseñas reales. Al simular, el navegador transmite únicamente el evento anónimo de participación.</div><a href="index.php" class="back-home"><i class="bi bi-arrow-left"></i> Volver al inicio</a></div></section></main>
<?php public_page_end(); ?>
