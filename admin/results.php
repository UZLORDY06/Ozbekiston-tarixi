<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../classes/Quiz.php';

$quiz = new Quiz();
$results = $quiz->getResults();
include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1>Test natijalari tarixi</h1>
  <p class="muted">Foydalanuvchilar tomonidan topshirilgan test natijalari bazada saqlanadi.</p>
</div>

<div class="card">
  <table>
    <thead>
      <tr><th>ID</th><th>Ism</th><th>Ball</th><th>Jami</th><th>Foiz</th><th>Sana</th></tr>
    </thead>
    <tbody>
      <?php foreach ($results as $r): ?>
        <tr>
          <td><?= (int)$r['id'] ?></td>
          <td><?= htmlspecialchars($r['full_name']) ?></td>
          <td><strong><?= (int)$r['score'] ?></strong></td>
          <td><?= (int)$r['total_questions'] ?></td>
          <td><?= htmlspecialchars($r['percent']) ?>%</td>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($results)): ?><tr><td colspan="6">Hozircha natija yo'q.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
