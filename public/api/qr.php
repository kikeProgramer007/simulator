<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_admin();
$url=SIMULATOR_PUBLIC_URL;
public_page_start('Código QR | Simulador','home');
?>
<main class="home-shell text-center"><div class="hero-icon"><i class="bi bi-qr-code"></i></div><h1 class="h2">Código QR de la actividad</h1><p class="text-secondary">Escanea para abrir la página principal del simulador.</p><div class="bg-white rounded-4 p-3 d-inline-block my-3 shadow"><div class="branded-qr"><canvas id="qrImage" width="300" height="300" aria-label="Código QR a la página principal"></canvas></div></div><p><code><?= h($url) ?></code></p><a href="../admin/" class="btn btn-primary">Volver al panel</a></main>
<script src="../assets/js/qrcode.js?v=2"></script><script>document.addEventListener('DOMContentLoaded',()=>QrLocal.draw(document.querySelector('#qrImage'),<?= json_encode($url) ?>))</script>
<?php public_page_end(); ?>
