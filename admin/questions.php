<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../classes/Quiz.php';

$quiz = new Quiz();
$message = '';
$error = '';
$editItem = null;
$editOptions = ['', '', '', ''];
$editCorrect = 0;

if (isset($_GET['edit'])) {
    $editItem = $quiz->getQuestionById((int) $_GET['edit']);
    if ($editItem) {
        $opts = $quiz->getOptionsByQuestion((int) $editItem['id']);
        $editOptions = [];
        foreach ($opts as $i => $opt) {
            $editOptions[] = $opt['option_text'];
            if ((int) $opt['is_correct'] === 1) $editCorrect = $i;
        }
        while (count($editOptions) < 4) $editOptions[] = '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create' || $action === 'update') {
        $options = $_POST['options'] ?? [];
        $data = [
            'question_text' => $_POST['question_text'] ?? '',
            'explanation' => $_POST['explanation'] ?? '',
            'sort_order' => $_POST['sort_order'] ?? 0,
            'options' => $options,
            'correct_index' => (int) ($_POST['correct_index'] ?? -1),
        ];

        if ($action === 'create') {
            $ok = $quiz->createQuestion($data);
            $message = $ok ? 'Savol qo\'shildi.' : '';
        } else {
            $id = (int) ($_POST['id'] ?? 0);
            $ok = $quiz->updateQuestion($id, $data);
            $message = $ok ? 'Savol yangilandi.' : '';
            if ($ok) $editItem = null;
        }
        if (!$ok) {
            $error = implode(' ', $quiz->getErrors());
            $editOptions = $_POST['options'] ?? ['', '', '', ''];
            $editCorrect = (int) ($_POST['correct_index'] ?? 0);
            if ($action === 'update') {
                $editItem = $quiz->getQuestionById((int) ($_POST['id'] ?? 0));
            }
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($quiz->deleteQuestion($id)) {
            $message = 'Savol o\'chirildi.';
        } else {
            $error = 'O\'chirishda xatolik.';
        }
    }
}

$questions = $quiz->getAllQuestionsAdmin();
include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1>Test savollari</h1>
  <p class="muted">Test savollari va variantlarini qo'shish, tahrirlash, o'chirish (CRUD). To'g'ri javobni radio orqali belgilang.</p>
  <?php if ($message): ?><div class="alert alert-ok"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
</div>

<div class="card">
  <h2><?= $editItem ? 'Savolni tahrirlash' : 'Yangi savol qo\'shish' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>"><?php endif; ?>

    <div class="field">
      <label>Savol matni</label>
      <input type="text" name="question_text" required maxlength="500" value="<?= htmlspecialchars($editItem['question_text'] ?? '') ?>">
    </div>
    <div class="field">
      <label>Izoh (javobdan keyin ko'rsatiladi)</label>
      <textarea name="explanation" required maxlength="1000"><?= htmlspecialchars($editItem['explanation'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>Tartib raqami</label>
      <input type="number" name="sort_order" value="<?= (int) ($editItem['sort_order'] ?? 0) ?>" style="max-width:160px;">
    </div>

    <div class="field">
      <label>Variantlar (to'g'risini belgilang)</label>
      <?php for ($i = 0; $i < 4; $i++): ?>
        <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
          <input type="radio" name="correct_index" value="<?= $i ?>" <?= ($editCorrect === $i) ? 'checked' : '' ?> required style="width:auto;">
          <input type="text" name="options[]" placeholder="Variant <?= $i + 1 ?>" value="<?= htmlspecialchars($editOptions[$i] ?? '') ?>" <?= $i < 2 ? 'required' : '' ?>>
        </div>
      <?php endfor; ?>
      <p class="muted">Kamida 2 ta variant to'ldiring. To'g'ri javobni chapdagi radio tugma bilan belgilang.</p>
    </div>

    <div class="actions">
      <button class="btn" type="submit"><?= $editItem ? 'Saqlash' : 'Qo\'shish' ?></button>
      <?php if ($editItem): ?><a class="btn btn-gold" href="questions.php">Bekor qilish</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <h2>Mavjud savollar</h2>
  <table>
    <thead><tr><th>ID</th><th>Savol</th><th>Tartib</th><th>Variantlar</th><th>Amallar</th></tr></thead>
    <tbody>
      <?php foreach ($questions as $q): ?>
        <?php $opts = $quiz->getOptionsByQuestion((int)$q['id']); ?>
        <tr>
          <td><?= (int)$q['id'] ?></td>
          <td><strong><?= htmlspecialchars($q['question_text']) ?></strong><br><span class="muted"><?= htmlspecialchars($q['explanation']) ?></span></td>
          <td><?= (int)$q['sort_order'] ?></td>
          <td>
            <ul style="margin:0; padding-left:18px;">
              <?php foreach ($opts as $opt): ?>
                <li><?= ((int)$opt['is_correct'] === 1) ? '<strong style="color:#2f855a;">✓ ' : '' ?><?= htmlspecialchars($opt['option_text']) ?><?= ((int)$opt['is_correct'] === 1) ? '</strong>' : '' ?></li>
              <?php endforeach; ?>
            </ul>
          </td>
          <td class="actions">
            <a class="btn btn-sm" href="questions.php?edit=<?= (int)$q['id'] ?>">Tahrirlash</a>
            <form method="post" onsubmit="return confirm('Savolni o\'chirishni tasdiqlaysizmi?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$q['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">O'chirish</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($questions)): ?><tr><td colspan="5">Hozircha savol yo'q.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
