<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');
if (!is_admin()) { http_response_code(401); echo json_encode(['error'=>'No autorizado']); exit; }
$events = json_read('actividades.json', []);
$people = json_read('participantes.json', []);
echo json_encode(['visits'=>access_counts(),'events'=>is_array($events)?$events:[],'participantCount'=>is_array($people)?count($people):0,'reveal'=>(bool)(json_read('configuracion.json',['revelada'=>false])['revelada'] ?? false)], JSON_UNESCAPED_UNICODE);
