<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php'; require_admin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    header('Content-Type: application/json; charset=utf-8');
    if (!verify_csrf()) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }
    $action=(string)($_POST['action']??'');
    if ($action==='clear') { access_counts(null, true); json_write('actividades.json',[]); json_write('participantes.json',[]); json_write('configuracion.json',['revelada'=>false]); echo json_encode(['ok'=>true]); exit; }
    if ($action==='reveal') { json_write('configuracion.json',['revelada'=>true]); echo json_encode(['ok'=>true]); exit; }
    if ($action==='hide_reveal') { json_write('configuracion.json',['revelada'=>false]); echo json_encode(['ok'=>true]); exit; }
    http_response_code(400); echo json_encode(['ok'=>false]); exit;
}
$csrf=h(csrf_token()); $data=json_read('actividades.json',[]); $isRevealed=(bool)(json_read('configuracion.json',['revelada'=>false])['revelada']??false);
public_page_start('Panel administrativo | Simulador','dark-admin');
?>
<header class="admin-top"><div class="admin-brand"><i class="bi bi-shield-lock-fill"></i> Simulador <span class="text-secondary">·</span> Administrador</div><div class="admin-tools"><button id="soundButton" class="dark-btn"><i class="bi bi-volume-mute"></i> Sonido</button><button id="fullscreenButton" class="dark-btn"><i class="bi bi-fullscreen"></i> Pantalla completa</button><a href="../api/qr.php" class="dark-btn"><i class="bi bi-qr-code"></i> QR principal</a><form method="post" action="logout.php" class="d-inline"><input type="hidden" name="csrf" value="<?= $csrf ?>"><button class="dark-btn"><i class="bi bi-box-arrow-right"></i> Salir</button></form></div></header>
<main class="admin-main" data-admin data-csrf="<?= $csrf ?>"><div class="dashboard-title"><div><h1>Panel de participación</h1><p>Actividad anónima · Actualización automática cada 2 segundos · Hora de La Paz</p></div><div class="d-flex gap-2"><button class="dark-btn" id="revealButton"><i class="bi bi-eye"></i> Revelar actividad</button><button class="dark-btn" id="clearButton"><i class="bi bi-trash3"></i> Limpiar registros</button></div></div><div class="metric-grid"><div class="metric-card"><span><i class="bi bi-people"></i> Total de participantes</span><b id="totalParticipants">0</b></div><div class="metric-card"><span><i class="bi bi-person-hearts"></i> Práctica de red social</span><b id="faceCount">0</b></div><div class="metric-card"><span><i class="bi bi-ui-checks"></i> Formulario laboral</span><b id="formsCount">0</b></div><div class="metric-card"><span><i class="bi bi-person-vcard"></i> Compartirían su carnet</span><b id="ciCount">0</b></div><div class="metric-card"><span><i class="bi bi-check2-circle"></i> Actividades completadas</span><b id="activityCount">0</b></div></div>
<section class="visit-summary">
  <h2>Bitácora de accesos <small id="visitDate"></small></h2>
  <dl>
    <div><dt>Sesiones</dt><dd id="visitSessions">—</dd></div>
    <div><dt>Inicio</dt><dd id="visitHome">—</dd></div>
    <div><dt>Red social</dt><dd id="visitFace">—</dd></div>
    <div><dt>Formulario</dt><dd id="visitForms">—</dd></div>
  </dl>
  <p>Una sesión por pantalla al día. Las visitas incluyen recargas después de aceptar los términos.</p>
  <dl>
    <div><dt>Visitas</dt><dd id="dailyViews">—</dd></div>
    <div><dt>Tiempo visible medio</dt><dd id="meanTime">—</dd></div>
  </dl>
  <div class="visit-charts">
    <section><h3>Visitas por hora · La Paz</h3><div id="hoursChart"></div></section>
    <section><h3>Dispositivos</h3><div id="deviceChart"></div></section>
    <section><h3>Navegadores</h3><div id="browserChart"></div></section>
    <section><h3>Sistemas operativos</h3><div id="osChart"></div></section>
  </div>
  <p id="sampleNote"></p>
</section>
<nav class="tabs"><button class="tab-button active" data-filter="all">Todas</button><button class="tab-button" data-filter="face">Red social</button><button class="tab-button" data-filter="forms">Formulario laboral</button></nav><section class="activity-panel"><div class="activity-head"><h2>Registro de actividad</h2><span><i class="bi bi-broadcast"></i> <span id="updatedAt">Conectando…</span></span></div><div class="table-wrap"><table><thead><tr><th>N.º</th><th>PARTICIPANTE</th><th>FECHA Y HORA</th><th>ACTIVIDAD</th><th>CATEGORÍAS SELECCIONADAS</th><th>ESTADO</th></tr></thead><tbody id="activityRows"><tr><td class="admin-empty" colspan="6">Esperando participaciones</td></tr></tbody></table></div><div class="admin-footer"><span>Solo se muestran selecciones anónimas.</span><span>Los datos se guardan temporalmente en JSON local.</span></div></section></main>
<div id="revealOverlay" class="admin-reveal" <?= $isRevealed?'':'hidden' ?>><div><i class="bi bi-shield-fill-check"></i><h1>¡Esto fue una simulación!</h1><p>La apariencia de una página web puede engañarte.<br>Antes de proporcionar información personal, verifica siempre quién la solicita y a qué dominio pertenece.</p><p><b>Tu información y tus contraseñas son privadas.</b><br>¡Piensa antes de hacer clic!</p><button id="hideRevealButton" class="btn btn-primary mt-3">Volver al panel</button></div></div>
<?php public_page_end(); ?>
