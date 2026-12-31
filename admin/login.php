<?php
session_start();
require_once __DIR__ . '/../classes/Admin.php';

if (Admin::check()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = (string) ($_POST['password'] ?? '');

    $admin = new Admin();
    if ($admin->attempt($username, $password)) {
        header('Location: index.php');
        exit;
    }
    $error = 'Login yoki parol noto\'g\'ri.';
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin kirish</title>
  <style>
    body { margin:0; font-family: Arial, sans-serif; background:#f5f7fb; display:flex; min-height:100vh; align-items:center; justify-content:center; padding:20px; }
    .card { width:100%; max-width:420px; background:#fff; border:1px solid #dbe3ee; border-radius:14px; padding:28px; box-shadow:0 10px 30px rgba(0,0,0,.06); }
    h1 { margin:0 0 8px; color:#1a365d; font-size:28px; }
    p { color:#64748b; margin-top:0; }
    label { display:block; margin:14px 0 6px; font-weight:600; }
    input { width:100%; padding:12px; border:1px solid #cbd5e1; border-radius:8px; font:inherit; box-sizing:border-box; }
    button { width:100%; margin-top:18px; padding:12px; border:none; border-radius:8px; background:#1a365d; color:#fff; font:inherit; font-weight:700; cursor:pointer; }
    .err { background:#fff5f5; color:#9b2c2c; border:1px solid #feb2b2; padding:10px 12px; border-radius:8px; margin-bottom:10px; }
    .hint { margin-top:16px; font-size:13px; color:#64748b; }
    a { color:#1a365d; }
  </style>
</head>
<body>
  <div class="card">
    <h1>Admin kirish</h1>
    <p>O'zbekiston tarixi — boshqaruv paneli</p>
    <?php if ($error): ?>
      <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post" action="">
      <label for="username">Login</label>
      <input type="text" id="username" name="username" required autocomplete="username">
      <label for="password">Parol</label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
      <button type="submit">Kirish</button>
    </form>
    <p class="hint">Standart: <strong>admin</strong> / <strong>admin123</strong><br><a href="../index.php">← Saytga qaytish</a></p>
  </div>
</body>
</html>
