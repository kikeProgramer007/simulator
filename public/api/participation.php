<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if (empty($_SESSION['consent'])) { http_response_code(403); echo json_encode(['ok'=>false,'error'=>'Consentimiento requerido']); exit; }
$activity = (string)($_GET['activity'] ?? '');
$allowed = ['face'=>'Inicio de sesión de práctica','forms'=>'Formulario laboral'];
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($allowed[$activity]) || !verify_csrf()) { http_response_code(400); echo json_encode(['ok'=>false]); exit; }
if (!empty($_SESSION['already_submitted'][$activity])) { header('Location: ../revelacion.php?submitted=1'); exit; }
$categories = [];
if ($activity === 'forms') {
    $valid = ['name','email','phone','ci','birthdate','address'];
    $pending = $_POST['categories'] ?? [];
    $categories = is_array($pending) ? array_values(array_unique(array_intersect($valid, array_map('strval', $pending)))) : [];
}
$now = date('Y-m-d H:i:s');
$sessionId = (string)($_SESSION['participant'] ?? bin2hex(random_bytes(8)));
$record = static function(string $file, callable $mutator): bool {
    $path = SIMULATOR_STORAGE . '/' . basename($file);
    $handle = fopen($path, 'c+');
    if (!$handle || !flock($handle, LOCK_EX)) { if ($handle) fclose($handle); return false; }
    rewind($handle); $raw = stream_get_contents($handle); $data = json_decode($raw ?: '[]', true); if (!is_array($data)) $data=[];
    $data = $mutator($data); rewind($handle); ftruncate($handle,0);
    $ok = fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) !== false;
    fflush($handle); flock($handle, LOCK_UN); fclose($handle); @chmod($path,0600); return $ok;
};
$event=['activity'=>$activity,'categories'=>$categories,'at'=>$now,'status'=>'Completada'];
if (!$record('actividades.json', static function(array $data) use ($event) { $data[]=$event; return $data; })) { http_response_code(500); echo json_encode(['ok'=>false]); exit; }
$record('participantes.json', static function(array $data) use ($sessionId,$now) {
    foreach ($data as &$participant) { if (($participant['session']??'')===$sessionId) { $participant['last_at']=$now; unset($participant); return $data; } }
    unset($participant); $data[]=['session'=>$sessionId,'first_at'=>$now,'last_at'=>$now]; return $data;
});
$_SESSION['already_submitted'][$activity]=true;
header('Location: ../revelacion.php?submitted=1');
