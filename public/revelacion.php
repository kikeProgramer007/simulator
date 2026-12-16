<?php
require_once dirname(__DIR__) . '/includes/bootstrap.php';
if (empty($_SESSION['consent'])) { header('Location: index.php'); exit; }
public_page_start('¡Esto fue una simulación!','home');
?>
<main class="home-shell admin-reveal"><div><i class="bi bi-shield-fill-check"></i><h1>¡Esto fue una simulación!</h1><p>La apariencia de una página web puede engañarte.<br>Antes de proporcionar información personal, verifica siempre quién la solicita y a qué dominio pertenece.</p><p><b>Tu información y tus contraseñas son privadas.</b><br>¡Piensa antes de hacer clic!</p><a class="btn btn-primary mt-3" href="index.php">Volver al inicio</a></div></main>
<?php public_page_end(); ?>
