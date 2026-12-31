<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../classes/Database.php';

$db = Database::getInstance();
$counts = [
    'materials' => (int) $db->query('SELECT COUNT(*) FROM historical_materials')->fetchColumn(),
    'questions' => (int) $db->query('SELECT COUNT(*) FROM quiz_questions')->fetchColumn(),
    'messages' => (int) $db->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
    'results' => (int) $db->query('SELECT COUNT(*) FROM quiz_results')->fetchColumn(),
];

include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1>Boshqaruv paneli</h1>
  <p class="muted">Tarixiy materiallar, test savollari, murojaatlar va test natijalarini shu yerdan boshqaring.</p>
</div>

<div class="grid">
  <div class="card">
    <h2>Tarixiy materiallar</h2>
    <p style="font-size:32px; margin:10px 0; color:#1a365d;"><strong><?= $counts['materials'] ?></strong></p>
    <a class="btn" href="materials.php">Boshqarish</a>
  </div>
  <div class="card">
    <h2>Test savollari</h2>
    <p style="font-size:32px; margin:10px 0; color:#1a365d;"><strong><?= $counts['questions'] ?></strong></p>
    <a class="btn" href="questions.php">Boshqarish</a>
  </div>
  <div class="card">
    <h2>Murojaatlar</h2>
    <p style="font-size:32px; margin:10px 0; color:#1a365d;"><strong><?= $counts['messages'] ?></strong></p>
    <a class="btn" href="messages.php">Ko'rish</a>
  </div>
  <div class="card">
    <h2>Test natijalari</h2>
    <p style="font-size:32px; margin:10px 0; color:#1a365d;"><strong><?= $counts['results'] ?></strong></p>
    <a class="btn" href="results.php">Ko'rish</a>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
