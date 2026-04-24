<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inicio</title>
  <style>
    :root {
      --bg-1: #f4f6f2;
      --bg-2: #e9f3f1;
      --ink: #1b1f16;
      --muted: #5c6b5f;
      --accent: #2b7b57;
      --accent-2: #f1b24a;
      --card: #ffffff;
      --shadow: 0 24px 70px rgba(20, 32, 22, 0.12);
      --radius: 18px;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Palatino Linotype", "Book Antiqua", Palatino, serif;
      color: var(--ink);
      background: radial-gradient(1200px 600px at 20% -10%, var(--bg-2), transparent),
                  radial-gradient(900px 500px at 90% 10%, #f9e6c7, transparent),
                  var(--bg-1);
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 32px 16px;
    }
    .card {
      width: 100%;
      max-width: 560px;
      background: var(--card);
      border-radius: var(--radius);
      padding: 32px;
      box-shadow: var(--shadow);
      border: 1px solid #e3e9de;
      text-align: left;
      animation: rise 480ms ease-out;
    }
    @keyframes rise {
      from { transform: translateY(10px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    h1 { margin: 0 0 8px 0; font-size: 28px; }
    .sub { color: var(--muted); margin: 0 0 18px 0; }
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 10px;
      border-radius: 999px;
      background: #eef6f1;
      color: #2c6b4d;
      font-size: 13px;
      margin-bottom: 16px;
    }
    .btn {
      appearance: none;
      border: none;
      background: linear-gradient(140deg, var(--accent), #20553c);
      color: #fff;
      padding: 12px 18px;
      border-radius: 12px;
      font-size: 15px;
      cursor: pointer;
      box-shadow: 0 10px 18px rgba(43, 123, 87, 0.2);
      text-decoration: none;
      display: inline-block;
    }
    .btn:hover { transform: translateY(-1px); }
  </style>
</head>
<body>
  <div class="card">
    <div class="badge">Sesiones seguras activas</div>
    <h1>Bienvenido, <?php echo htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?></h1>
    <p class="sub">Has iniciado sesi&oacute;n correctamente. Este es tu espacio principal.</p>
    <a class="btn" href="logout.php">Cerrar sesi&oacute;n</a>
  </div>
</body>
</html>