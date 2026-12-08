<?php
require_once __DIR__ . '/admin-auth.php';

admin_auth_start_session();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !admin_csrf_is_valid($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Invalid logout request.');
}

unset($_SESSION['admin_authenticated'], $_SESSION['admin_last_activity'], $_SESSION['admin_csrf_token']);
session_regenerate_id(true);
header('Location: admin-login.php');
exit;
