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
  <title>Login</title>
  <style>
    :root {
      --bg-1: #f6f1e9;
      --bg-2: #e5efe9;
      --ink: #1d1b16;
      --muted: #6a5f53;
      --accent: #0f6f5c;
      --accent-2: #f2a154;
      --card: #ffffff;
      --shadow: 0 20px 60px rgba(19, 16, 10, 0.12);
      --radius: 18px;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Palatino Linotype", "Book Antiqua", Palatino, serif;
      color: var(--ink);
      background: radial-gradient(1200px 600px at 20% -10%, var(--bg-2), transparent),
                  radial-gradient(900px 500px at 90% 10%, #f8e7d2, transparent),
                  var(--bg-1);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 32px 16px;
    }
    .wrap {
      width: 100%;
      max-width: 520px;
    }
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
      box-shadow: 0 10px 20px rgba(15, 111, 92, 0.25);
    }
    .brand h1 {
      font-size: 28px;
      margin: 0;
      letter-spacing: 0.4px;
    }
    .card {
      background: var(--card);
      border-radius: var(--radius);
      padding: 28px;
      box-shadow: var(--shadow);
      border: 1px solid #efe5d7;
      animation: rise 480ms ease-out;
    }
    @keyframes rise {
      from { transform: translateY(10px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .subtitle {
      color: var(--muted);
      margin: 4px 0 18px 0;
      font-size: 15px;
    }
    label {
      display: block;
      margin-top: 14px;
      font-size: 14px;
      color: var(--muted);
    }
    input {
      width: 100%;
      padding: 12px 14px;
      border-radius: 12px;
      border: 1px solid #e6dccc;
      background: #fffaf3;
      font-size: 15px;
      outline: none;
      transition: border-color 160ms ease, box-shadow 160ms ease;
    }
    input:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(15, 111, 92, 0.12);
    }
    .error {
      color: #a02222;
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
      background: linear-gradient(140deg, var(--accent), #0b5b4b);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 10px 18px rgba(15, 111, 92, 0.2);
      transition: transform 140ms ease, box-shadow 140ms ease;
    }
    .btn:hover { transform: translateY(-1px); box-shadow: 0 14px 24px rgba(15, 111, 92, 0.22); }
    .link {
      color: var(--accent);
      text-decoration: none;
      font-size: 14px;
    }
    .link:hover { text-decoration: underline; }
    .foot {
      margin-top: 16px;
      color: var(--muted);
      font-size: 14px;
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="brand">
      <div class="mark" aria-hidden="true"></div>
      <h1>Acceso</h1>
    </div>
    <div class="card">
      <p class="subtitle">Inicia sesi&oacute;n para continuar.</p>
      <?php if ($error): ?>
        <p class="error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
      <?php endif; ?>
      <form method="post" action="login_process.php" autocomplete="off">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
        <label for="password">Contrase&ntilde;a</label>
        <input type="password" id="password" name="password" required>
        <div class="actions">
          <button type="submit" class="btn">Entrar</button>
          <a class="link" href="register.php">Crear cuenta</a>
        </div>
      </form>
      <p class="foot">Acceso seguro con Argon2id.</p>
    </div>
  </div>
</body>
</html>