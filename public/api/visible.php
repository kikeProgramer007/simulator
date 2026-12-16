<?php
require_once dirname(__DIR__,2) . '/includes/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['consent']) || is_admin() || !verify_csrf()) {
    http_response_code(403);
    exit;
}
access_counts(null, false, true);
http_response_code(204);
