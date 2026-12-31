<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$adminName = $_SESSION['admin_name'] ?? 'Admin';
$current = basename($_SERVER['PHP_SELF']);
function navActive(string $file, string $current): string {
    return $file === $current ? ' class="active"' : '';
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin panel — O'zbekiston tarixi</title>
  <style>
    :root { --navy:#1a365d; --gold:#d69e2e; --bg:#f5f7fb; --danger:#c53030; --ok:#2f855a; }
    * { box-sizing: border-box; }
    body { margin:0; font-family: Arial, sans-serif; background:var(--bg); color:#1f2937; }
    .topbar { background:var(--navy); color:#fff; padding:14px 20px; display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; }
    .topbar a { color:#fbd38d; text-decoration:none; }
    .wrap { max-width:1200px; margin:0 auto; padding:20px; }
    .nav { display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px; }
    .nav a { padding:10px 14px; background:#fff; border:1px solid #dbe3ee; border-radius:8px; color:var(--navy); text-decoration:none; font-weight:600; }
    .nav a.active { background:var(--navy); color:#fff; }
    .card { background:#fff; border:1px solid #dbe3ee; border-radius:12px; padding:20px; margin-bottom:20px; }
    h1,h2 { margin-top:0; color:var(--navy); }
    table { width:100%; border-collapse:collapse; }
    th, td { padding:10px; border-bottom:1px solid #e5e7eb; text-align:left; vertical-align:top; }
    th { background:#f8fafc; }
    .btn { display:inline-block; padding:8px 12px; border-radius:8px; border:none; background:var(--navy); color:#fff; text-decoration:none; cursor:pointer; font-size:14px; }
    .btn-gold { background:var(--gold); color:#1a202c; }
    .btn-danger { background:var(--danger); }
    .btn-sm { padding:6px 10px; font-size:13px; }
    input[type=text], input[type=email], input[type=password], input[type=number], textarea, select {
      width:100%; padding:10px; border:1px solid #cbd5e1; border-radius:8px; font:inherit;
    }
    textarea { min-height:110px; resize:vertical; }
    .grid { display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:14px; }
    .field { margin-bottom:14px; }
    label { display:block; margin-bottom:6px; font-weight:600; }
    .alert { padding:12px 14px; border-radius:8px; margin-bottom:16px; }
    .alert-ok { background:#e6fffa; color:#22543d; border:1px solid #9ae6b4; }
    .alert-err { background:#fff5f5; color:#9b2c2c; border:1px solid #feb2b2; }
    .muted { color:#64748b; font-size:14px; }
    .actions { display:flex; gap:8px; flex-wrap:wrap; }
    @media (max-width: 800px) { .grid { grid-template-columns:1fr; } table { font-size:14px; } }
  </style>
</head>
<body>
  <div class="topbar">
    <div><strong>Admin panel</strong> — O'zbekiston tarixi</div>
    <div><?= htmlspecialchars($adminName) ?> | <a href="../index.php" target="_blank">Saytni ko'rish</a> | <a href="logout.php">Chiqish</a></div>
  </div>
  <div class="wrap">
    <div class="nav">
      <a href="index.php"<?= navActive('index.php', $current) ?>>Boshqaruv</a>
      <a href="materials.php"<?= navActive('materials.php', $current) ?>>Tarixiy materiallar</a>
      <a href="questions.php"<?= navActive('questions.php', $current) ?>>Test savollari</a>
      <a href="messages.php"<?= navActive('messages.php', $current) ?>>Murojaatlar</a>
      <a href="results.php"<?= navActive('results.php', $current) ?>>Test natijalari</a>
    </div>
