<?php
declare(strict_types=1);
session_start();
if (!empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}
$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registro</title>
  <style>
    :root {
      --bg-1: #eef0f8;
      --bg-2: #f6efe9;
      --ink: #1d1b16;
      --muted: #5f5f73;
      --accent: #2c4a9a;
      --accent-2: #f4b266;
      --card: #ffffff;
      --shadow: 0 20px 60px rgba(14, 18, 40, 0.12);
      --radius: 18px;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Palatino Linotype", "Book Antiqua", Palatino, serif;
      color: var(--ink);
      background: radial-gradient(1200px 600px at 10% -10%, #e6edff, transparent),
                  radial-gradient(900px 500px at 90% 10%, var(--bg-2), transparent),
                  var(--bg-1);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 32px 16px;
    }
    .wrap { width: 100%; max-width: 560px; }
    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 18px;
    }
    .mark {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(140deg, var(--accent), var(--accent-2));
      box-shadow: 0 10px 20px rgba(44, 74, 154, 0.22);
    }
    .brand h1 { font-size: 28px; margin: 0; letter-spacing: 0.4px; }
    .card {
      background: var(--card);
      border-radius: var(--radius);
      padding: 28px;
      box-shadow: var(--shadow);
      border: 1px solid #e1e4f5;
      animation: rise 480ms ease-out;
    }
    @keyframes rise {
      from { transform: translateY(10px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .subtitle { color: var(--muted); margin: 4px 0 18px 0; font-size: 15px; }
    label { display: block; margin-top: 14px; font-size: 14px; color: var(--muted); }
    input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid #dfe3f4;
      background: #f7f8ff;
      font-size: 15px;
      outline: none;
      transition: border-color 160ms ease, box-shadow 160ms ease;
    }
    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(44, 74, 154, 0.12);
    }
    .error {
      color: #8a1f1f;
      background: #fff1f1;
      border: 1px solid #f2c6c6;
      padding: 10px 12px;
      border-radius: 10px;
      margin: 10px 0 0 0;
      font-size: 14px;
    }
    .actions {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-top: 18px;
      flex-wrap: wrap;
    }
    .btn {
      appearance: none;
      border: none;
      background: linear-gradient(140deg, var(--accent), #223a78);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 10px 18px rgba(44, 74, 154, 0.2);
      transition: transform 140ms ease, box-shadow 140ms ease;
    }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 14px 24px rgba(44, 74, 154, 0.24); }
    .link { color: var(--accent); text-decoration: none; font-size: 14px; }
    .link:hover { text-decoration: underline; }
    .foot { margin-top: 16px; color: var(--muted); font-size: 14px; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="brand">
      <div class="mark" aria-hidden="true"></div>
      <h1>Crear cuenta</h1>
    </div>
    <div class="card">
      <p class="subtitle">Completa los datos para registrarte.</p>
      <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
      <form method="post" action="register_process.php" autocomplete="off">
        <label for="name">Nombre</label>
        <input type="text" id="name" name="name" required>
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Contrase&ntilde;a</label>
        <input type="password" id="password" name="password" required minlength="8">
        <div class="actions">
          <button type="submit" class="btn">Crear cuenta</button>
          <a class="link" href="login.php">Ya tengo cuenta</a>
        </div>
      </form>
      <p class="foot">Tu contrase&ntilde;a se cifra con Argon2id.</p>
    </div>
  </div>
</body>
</html>