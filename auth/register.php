<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect(APP_URL . '/register.php');
}

if (!verify_csrf()) { http_response_code(403); exit('Your session expired. Reload the registration page.'); }
if (!rate_limit('register', 10, 3600)) { http_response_code(429); exit('Too many registration attempts. Try again later.'); }

$fullName = request_text('name',100);
$email = strtolower(request_text('email',150));
$phone = request_text('phone',25);
$address = request_text('address',255);
$password = request_password('password');
$confirm = request_password('confirm');
$terms = isset($_POST['terms']);

$errors = [];
if (mb_strlen($fullName) < 2 || mb_strlen($fullName) > 100) {
    $errors[] = 'Enter your full name.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9+\-\s()]{7,25}$/', $phone)) {
    $errors[] = 'Enter a valid phone number.';
}
if (mb_strlen($address) < 5 || mb_strlen($address) > 255) {
    $errors[] = 'Enter your address.';
}
if (strlen($password) < 12) {
    $errors[] = 'Password must be at least 12 characters.';
}
if ($password !== $confirm) {
    $errors[] = 'Passwords do not match.';
}
if (!$terms) {
    $errors[] = 'Please accept the terms.';
}

if ($errors) {
    redirect(APP_URL . '/register.php?error=' . rawurlencode(implode(' ', $errors)));
}

$check = db()->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$check->execute([':email' => $email]);
if ($check->fetch()) {
    redirect(APP_URL . '/register.php?error=' . rawurlencode('An account with this email already exists.'));
}

try {
    $insert = db()->prepare(
        'INSERT INTO users (full_name, email, phone, address, password_hash, role, status)
         VALUES (:name, :email, :phone, :address, :hash, :role, :status)'
    );
    $insert->execute([
        ':name'    => $fullName,
        ':email'   => $email,
        ':phone'   => $phone,
        ':address' => $address,
        ':hash'    => password_hash($password, PASSWORD_DEFAULT),
        ':role'    => 'user',
        ':status'  => 'active',
    ]);
} catch (PDOException $exception) {
    error_log('Registration failed: ' . $exception->getMessage());
    redirect(APP_URL . '/register.php?error=' . rawurlencode('Could not create the account. Try again.'));
}

session_regenerate_id(true);
$_SESSION['user_id'] = (int) db()->lastInsertId();
$_SESSION['last_seen'] = time();
unset($_SESSION['csrf_token']);

redirect(APP_URL . '/account.php');
