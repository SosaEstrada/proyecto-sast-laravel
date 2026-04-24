<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/db.php';

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name === '' || $email === '' || $password === '') {
    $_SESSION['flash_error'] = 'Todos los campos son obligatorios.';
    header('Location: register.php');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['flash_error'] = 'Email inválido.';
    header('Location: register.php');
    exit;
}
if (strlen($password) < 8) {
    $_SESSION['flash_error'] = 'La contraseña debe tener al menos 8 caracteres.';
    header('Location: register.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
$stmt->execute([$email]);
if ($stmt->fetch()) {
    $_SESSION['flash_error'] = 'El email ya está registrado.';
    header('Location: register.php');
    exit;
}

$argonOptions = [
    'memory_cost' => 1 << 17, // 128 MiB
    'time_cost' => 4,
    'threads' => 2,
];
$hash = password_hash($password, PASSWORD_ARGON2ID, $argonOptions);

$stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
$stmt->execute([$name, $email, $hash]);

$_SESSION['user'] = [
    'id' => (int)$pdo->lastInsertId(),
    'name' => $name,
    'email' => $email,
];

header('Location: index.php');
exit;
