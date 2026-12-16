<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
if (empty($_SESSION['consent'])) { http_response_code(403); echo json_encode(['error'=>'Consentimiento requerido']); exit; }
$state=json_read('configuracion.json',['revelada'=>false]);
echo json_encode(['revealed'=>(bool)($state['revelada']??false)]);
