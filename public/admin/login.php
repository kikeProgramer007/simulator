<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
if (empty($_SESSION['consent'])) { header('Location: ../index.php?consent=required'); exit; }
if (is_admin()) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!verify_csrf()) $error='La sesión expiró. Vuelve a intentarlo.';
    elseif (($_POST['username']??'')===ADMIN_USERNAME && password_verify((string)($_POST['password']??''),ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    }
    else $error='Usuario o contraseña incorrectos.';
}
public_page_start('Acceso administrativo','dark-admin');
?>
<main class="admin-login"><form class="admin-login-card" method="post"><div class="text-center text-primary fs-2"><i class="bi bi-shield-lock-fill"></i></div><h1>Acceso administrador</h1><p>Ingresa para gestionar la capacitación.</p><?php if($error): ?><div class="alert alert-danger py-2 small"><?= h($error) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>"><label>Usuario<input name="username" autocomplete="username" required></label><label>Contraseña<input type="password" name="password" autocomplete="current-password" required></label><button type="submit">Iniciar sesión <i class="bi bi-arrow-right"></i></button><a href="../index.php" class="back-home">Volver al inicio</a></form></main>
<?php public_page_end(); ?>
