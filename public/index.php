<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accept_terms'])) {
    if (!verify_csrf()) { http_response_code(400); exit('Solicitud inválida. Recarga la página.'); }
    if (($_POST['consent'] ?? '') !== 'yes') { header('Location: index.php?consent=required'); exit; }
    session_regenerate_id(true);
    $_SESSION['consent'] = true;
    $_SESSION['participant'] = bin2hex(random_bytes(8));
    header('Location: index.php?accepted=1'); exit;
}
$accepted = !empty($_SESSION['consent']);
public_page_start('Bienvenido al simulador de seguridad digital', 'home');
?>
<main class="home-shell">
 <div class="home-brand"><i class="bi bi-shield-lock-fill"></i> BITSYS <span>·</span> CAPACITACIÓN DIGITAL</div>
 <header class="hero"><div class="hero-icon"><i class="bi bi-shield-check"></i></div><h1>Bienvenido al simulador de seguridad digital</h1><p>Esta actividad tiene como objetivo concientizar sobre los riesgos de compartir información personal en internet y aprender a identificar posibles amenazas digitales.</p></header>
 <?php if (!$accepted): ?>
 <div class="warning"><i class="bi bi-exclamation-triangle-fill"></i><div><b>Importante para tu seguridad.</b> No utilices información personal ni contraseñas reales. Todas las pantallas y datos de esta actividad son ficticios.</div></div>
 <form method="post" class="consent-form"><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><input type="hidden" name="accept_terms" value="1"><label class="consent"><input id="consentCheck" type="checkbox" name="consent" value="yes" required><span>Acepto los <button type="button" class="terms-link" data-terms>términos y condiciones</button> y entiendo que esta actividad es exclusivamente educativa.</span></label><button class="continue" id="continueButton" type="submit" disabled>Continuar <i class="bi bi-arrow-right"></i></button></form>
 <div class="modal fade" id="termsModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h2 class="modal-title fs-5"><i class="bi bi-shield-check"></i> Términos y condiciones</h2><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button></div><div class="modal-body"><p>Esta experiencia es una simulación presencial con fines de capacitación en seguridad digital.</p><ul><li>Usa únicamente la información ficticia que aparece en pantalla.</li><li>No ingreses contraseñas, documentos ni datos personales reales.</li><li>Al aceptar, se contabilizan las visitas por hora y pantalla, el tiempo visible aproximado, las actividades y las categorías completadas. El navegador, su versión principal, el sistema y el tipo de dispositivo se resumen por separado en estadísticas diarias.</li><li>Puedes salir de la actividad en cualquier momento.</li></ul><p>Al continuar confirmas que comprendes el carácter educativo de la actividad.</p></div><div class="modal-footer"><button class="btn btn-primary" data-bs-dismiss="modal">Entendido</button></div></div></div></div>
 <?php else: ?>
 <div class="warning"><i class="bi bi-info-circle-fill"></i><div>Selecciona una actividad. Recuerda no compartir información real.</div></div>
 <nav class="option-grid" aria-label="Actividades disponibles"><a class="option-card" href="face.php"><i class="bi bi-people-fill"></i><b>Facebook — Práctica</b><span>Inicio de sesión simulado <i class="bi bi-arrow-up-right"></i></span></a><a class="option-card" href="forms.php"><i class="bi bi-ui-checks-grid"></i><b>Google Forms — Práctica</b><span>Formulario laboral simulado <i class="bi bi-arrow-up-right"></i></span></a><a class="option-card" href="admin/"><i class="bi bi-display"></i><b>Administrador</b><span>Panel de capacitación <i class="bi bi-arrow-up-right"></i></span></a></nav>
 <?php endif; ?>
 <footer class="home-foot">Un espacio seguro para aprender, reflexionar y decidir mejor.</footer>
</main>
<?php if (($_GET['consent'] ?? '') === 'required'): ?><script>document.addEventListener('DOMContentLoaded',()=>Swal.fire({icon:'info',title:'Acepta los términos para continuar',text:'Las actividades solo están disponibles después de aceptar su propósito educativo.',confirmButtonColor:'#347bed'}))</script><?php endif; ?>
<?php public_page_end(); ?>
