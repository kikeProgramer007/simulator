<?php
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']==='POST' && verify_csrf()) { $_SESSION=[]; session_regenerate_id(true); }
header('Location: ../index.php'); exit;
