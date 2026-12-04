<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(APP_URL . '/login.php');
}

if (!verify_csrf()) { http_response_code(403); exit('Your session expired. Reload the login page.'); }
if (!rate_limit('login', 20, 900)) { http_response_code(429); exit('Too many login attempts. Try again in 15 minutes.'); }

$email = strtolower(request_text('email',150));
$password = request_password('password');

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
    redirect(APP_URL . '/login.php?error=' . rawurlencode('Enter a valid email and password.'));
}

$statement = db()->prepare(
    'SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = :email LIMIT 1'
);
$statement->execute([':email' => $email]);
$user = $statement->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    redirect(APP_URL . '/login.php?error=' . rawurlencode('Email or password is incorrect.'));
}

if ($user['status'] !== 'active') {
    redirect(APP_URL . '/login.php?error=' . rawurlencode('This account is not active. Contact the administrator.'));
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) $user['id'];
$_SESSION['last_seen'] = time();
unset($_SESSION['csrf_token']);
if(isset($_POST['remember']))remember_device((int)$user['id']);else forget_device();

redirect(APP_URL . '/account.php');
