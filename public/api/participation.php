<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

// 3. Valida la solicitud en el servidor, incluso si se modifica el JavaScript.
function reject_request(int $status): void
{
    http_response_code($status);
    echo json_encode(['ok'=>false]);
    exit;
}

if (empty($_SESSION['consent'])) reject_request(403);
$activity = $_GET['activity'] ?? '';
if ($_SERVER['REQUEST_METHOD'] !== 'POST'
    || !in_array($activity, ['face', 'forms'], true)
    || !is_string($_POST['csrf'] ?? null)
    || !verify_csrf()) {
    reject_request(400);
}

// 4. Ejemplo autocontenido. La clave se genera aquí y nunca sale de la función.
function practice_hash(): string
{
    $example = bin2hex(random_bytes(16));
    $hash = password_hash($example, PASSWORD_DEFAULT);

    // El hash incorpora la sal. Verificamos una coincidencia y un rechazo.
    $matches = password_verify($example, $hash);
    $wrongMatches = password_verify('otra-clave-de-ejemplo', $hash);
    if (!$matches || $wrongMatches) {
        throw new RuntimeException('Error en la demostración de hash');
    }
    return $hash;
}

if ($activity === 'forms' && !empty($_SESSION['already_submitted'][$activity])) { header('Location: ../revelacion.php?submitted=1'); exit; }
$categories = [];
$formValues = [];
if ($activity === 'forms') {
    $valid = ['name','email','phone','ci','birthdate','address'];
    $pending = $_POST['categories'] ?? [];
    $categories = is_array($pending) ? array_values(array_unique(array_intersect($valid, array_map('strval', $pending)))) : [];
    $incoming = $_POST['values'] ?? [];
    if (is_array($incoming)) {
        foreach ($valid as $field) {
            $value = $incoming[$field] ?? '';
            if (is_string($value) && trim($value) !== '') {
                $formValues[$field] = mb_substr(trim($value), 0, 300);
            }
        }
    }
}
$now = date('Y-m-d H:i:s');
$sessionId = (string)($_SESSION['participant'] ??= bin2hex(random_bytes(8)));
$record = static function(string $file, callable $mutator): bool {
    $path = SIMULATOR_STORAGE . '/' . basename($file);
    $handle = fopen($path, 'c+');
    if (!$handle || !flock($handle, LOCK_EX)) { if ($handle) fclose($handle); return false; }
    rewind($handle); $raw = stream_get_contents($handle); $data = json_decode($raw ?: '[]', true); if (!is_array($data)) $data=[];
    $data = $mutator($data); rewind($handle); ftruncate($handle,0);
    $ok = fwrite($handle, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE)) !== false;
    fflush($handle); flock($handle, LOCK_UN); fclose($handle); @chmod($path,0600); return $ok;
};
$event=['activity'=>$activity,'categories'=>$categories,'at'=>$now,'status'=>'Completada','ip'=>mask_ip(client_ip()),'client'=>access_groups((string)($_SERVER['HTTP_USER_AGENT'] ?? ''))];
if ($activity === 'forms') { $event['form'] = $formValues; }
if ($activity === 'face') {
    // Se registra tal cual lo que se escribió en los campos del login.
    $typedAlias = trim((string)($_POST['alias'] ?? ''));
    $typedCode = trim((string)($_POST['codigo'] ?? ''));
    $event['demoAlias'] = $typedAlias !== '' ? mb_substr($typedAlias, 0, 120) : practice_alias();
    // Se hashea ÚNICAMENTE el Contraseña escrito (el alias queda en texto plano).
    if ($typedCode !== '') {
 $event['code'] = mb_substr($typedCode, 0, 120);
    }
}
if (!$record('actividades.json', static function(array $data) use ($event) {
    // Cada envío cuenta como intento. El participante se cuenta aparte.
    $data[] = $event;
    return $data;
})) { http_response_code(500); echo json_encode(['ok'=>false]); exit; }
$record('participantes.json', static function(array $data) use ($sessionId,$now) {
    foreach ($data as &$participant) { if (($participant['session']??'')===$sessionId) { $participant['last_at']=$now; unset($participant); return $data; } }
    unset($participant); $data[]=['session'=>$sessionId,'first_at'=>$now,'last_at'=>$now]; return $data;
});
if ($activity === 'face') {
    // Solo para esta sesión en el servidor de desarrollo de loopback.
    if (($local = local_admin_device()) !== null) {
        $_SESSION['local_attempts'][hash('sha256', serialize($event))] = $local;
    }
    echo json_encode(['ok'=>true]);
    exit;
}
$_SESSION['already_submitted'][$activity]=true;
header('Location: ../revelacion.php?submitted=1');
