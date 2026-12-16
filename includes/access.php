<?php
// El encabezado se clasifica en memoria. Solo se guardan totales independientes.
function access_groups(string $agent): array
{
    $browser = 'Otro';
    foreach (['Edge'=>'Edg(?:e|A|iOS)?', 'Opera'=>'OPR|OPiOS', 'Samsung Internet'=>'SamsungBrowser',
              'Firefox'=>'Firefox|FxiOS', 'Chrome'=>'Chrome|CriOS', 'Safari'=>'Version'] as $label=>$pattern) {
        if (preg_match("~(?:$pattern)/([0-9]{1,3})\\b~i", $agent, $match)) {
            $browser = $label . ' ' . (int)$match[1];
            break;
        }
    }
    $os = match (true) {
        (bool)preg_match('/iPhone|iPad|iPod/i', $agent) => 'iOS / iPadOS',
        str_contains($agent,'Android') => 'Android',
        str_contains($agent,'Windows') => 'Windows',
        str_contains($agent,'Macintosh') => 'macOS',
        str_contains($agent,'CrOS') => 'ChromeOS',
        str_contains($agent,'Linux') => 'Linux',
        default => 'Otro',
    };
    $device = match (true) {
        (bool)preg_match('/iPad|Tablet/i', $agent) => 'Tableta',
        (bool)preg_match('/Mobile|iPhone|iPod/i', $agent) => 'Celular',
        $os === 'Android' => 'Tableta',
        $os === 'Otro' => 'Otro',
        default => 'Computadora',
    };
    return compact('browser','os','device');
}

function access_counts(?string $page = null, bool $reset = false, bool $pulse = false): array
{
    $file = fopen(SIMULATOR_STORAGE . '/accesos.json', 'c+');
    if (!$file) throw new RuntimeException('Bitácora no disponible');
    try {
        if (!flock($file, LOCK_EX)) throw new RuntimeException('Bitácora ocupada');
        $raw = stream_get_contents($file);
        $data = $raw === '' ? [] : json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        $today = date('Y-m-d');
        $changed = $reset || ($data['day'] ?? '') !== $today;
        if ($changed) {
            $data = ['day'=>$today, 'round'=>bin2hex(random_bytes(8)),
                     'sessions'=>0, 'home'=>0, 'face'=>0, 'forms'=>0];
        }
        $data += ['views'=>0,'hours'=>array_fill(0,24,0),'seconds'=>0,'measured'=>0,
                  'browser'=>[], 'os'=>[], 'device'=>[]];
        $seen = $_SESSION['visits'] ?? [];
        $now = time();
        $sameRound = ($seen['round'] ?? '') === $data['round'];
        if (in_array($page, ['home','face','forms'], true)) {
            if (!$sameRound) {
                $seen = ['round'=>$data['round']];
                $data['sessions']++;
            }
            if (empty($seen['measured'])) {
                foreach (access_groups($_SERVER['HTTP_USER_AGENT'] ?? '') as $key=>$group) {
                    $data[$key][$group] = ($data[$key][$group] ?? 0) + 1;
                }
                $seen['measured'] = true;
                $data['measured']++;
            }
            if (empty($seen[$page])) {
                $data[$page]++;
                $seen[$page] = true;
            }
            $data['views']++;
            $data['hours'][(int)date('G')]++;
            $changed = true;
            $pulse = true;
        }
        if ($pulse && !empty($seen['measured']) && $seen['round'] === $data['round']) {
            $elapsed = $now - ($seen['last'] ?? $now);
            if ($elapsed > 0 && $elapsed <= 15) {
                $data['seconds'] += $elapsed;
                $changed = true;
            }
            $seen['last'] = $now;
        }
        if ($changed) {
            $json = json_encode($data, JSON_THROW_ON_ERROR);
            rewind($file);
            if (fwrite($file, $json) !== strlen($json) || !ftruncate($file, strlen($json)) || !fflush($file)) {
                throw new RuntimeException('No se pudo actualizar la bitácora');
            }
        }
        if ($pulse) $_SESSION['visits'] = $seen;
        unset($data['round']);
        return $data;
    } finally {
        fclose($file);
    }
}
