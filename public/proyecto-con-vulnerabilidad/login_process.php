<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['flash_error'] = 'Email y contraseña son obligatorios.';
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, email, password_hash FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password_hash'])) {
    $_SESSION['flash_error'] = 'Credenciales inválidas.';
    header('Location: login.php');
    exit;
}

$argonOptions = [
    'memory_cost' => 1 << 17, // 128 MiB
    'time_cost' => 4,
    'threads' => 2,
];

if (password_needs_rehash($user['password_hash'], PASSWORD_ARGON2ID, $argonOptions)) {
    $newHash = password_hash($password, PASSWORD_ARGON2ID, $argonOptions);
    $upd = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
    $upd->execute([$newHash, $user['id']]);
}

$_SESSION['user'] = [
    'id' => (int)$user['id'],
    'name' => $user['name'],
    'email' => $user['email'],
];

header('Location: index.php');
exit;
