<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../classes/HistoricalMaterial.php';

$model = new HistoricalMaterial();
$message = '';
$error = '';
$editItem = null;

if (isset($_GET['edit'])) {
    $editItem = $model->find((int) $_GET['edit']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'create') {
        if ($model->create($_POST)) {
            $message = 'Material qo\'shildi.';
        } else {
            $error = implode(' ', $model->getErrors());
        }
    } elseif ($action === 'update') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($model->update($id, $_POST)) {
            $message = 'Material yangilandi.';
            $editItem = null;
        } else {
            $error = implode(' ', $model->getErrors());
            $editItem = $model->find($id);
        }
    } elseif ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($model->delete($id)) {
            $message = 'Material o\'chirildi.';
        } else {
            $error = 'O\'chirishda xatolik.';
        }
    }
}

$items = $model->all();
include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1>Tarixiy materiallar</h1>
  <p class="muted">Tarixiy davrlar/materiallar bo'yicha CRUD (qo'shish, tahrirlash, o'chirish).</p>
  <?php if ($message): ?><div class="alert alert-ok"><?= htmlspecialchars($message) ?></div><?php endif; ?>
  <?php if ($error): ?><div class="alert alert-err"><?= htmlspecialchars($error) ?></div><?php endif; ?>
</div>

<div class="card">
  <h2><?= $editItem ? 'Materialni tahrirlash' : 'Yangi material qo\'shish' ?></h2>
  <form method="post">
    <input type="hidden" name="action" value="<?= $editItem ? 'update' : 'create' ?>">
    <?php if ($editItem): ?><input type="hidden" name="id" value="<?= (int) $editItem['id'] ?>"><?php endif; ?>
    <div class="grid">
      <div class="field">
        <label>Sarlavha</label>
        <input type="text" name="title" required maxlength="200" value="<?= htmlspecialchars($editItem['title'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Davr</label>
        <input type="text" name="period" required maxlength="100" value="<?= htmlspecialchars($editItem['period'] ?? '') ?>" placeholder="Masalan: XIV-XV asrlar">
      </div>
    </div>
    <div class="field">
      <label>Qisqa tavsif</label>
      <textarea name="summary" required maxlength="500"><?= htmlspecialchars($editItem['summary'] ?? '') ?></textarea>
    </div>
    <div class="field">
      <label>To'liq matn</label>
      <textarea name="content" required><?= htmlspecialchars($editItem['content'] ?? '') ?></textarea>
    </div>
    <div class="grid">
      <div class="field">
        <label>Rasm URL (ixtiyoriy)</label>
        <input type="text" name="image_url" maxlength="500" value="<?= htmlspecialchars($editItem['image_url'] ?? '') ?>">
      </div>
      <div class="field">
        <label>Tartib raqami</label>
        <input type="number" name="sort_order" value="<?= (int) ($editItem['sort_order'] ?? 0) ?>">
      </div>
    </div>
    <div class="actions">
      <button class="btn" type="submit"><?= $editItem ? 'Saqlash' : 'Qo\'shish' ?></button>
      <?php if ($editItem): ?><a class="btn btn-gold" href="materials.php">Bekor qilish</a><?php endif; ?>
    </div>
  </form>
</div>

<div class="card">
  <h2>Mavjud materiallar</h2>
  <table>
    <thead>
      <tr><th>ID</th><th>Sarlavha</th><th>Davr</th><th>Tartib</th><th>Amallar</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int) $item['id'] ?></td>
          <td><strong><?= htmlspecialchars($item['title']) ?></strong><br><span class="muted"><?= htmlspecialchars($item['summary']) ?></span></td>
          <td><?= htmlspecialchars($item['period']) ?></td>
          <td><?= (int) $item['sort_order'] ?></td>
          <td class="actions">
            <a class="btn btn-sm" href="materials.php?edit=<?= (int) $item['id'] ?>">Tahrirlash</a>
            <form method="post" onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">O'chirish</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="5">Hozircha material yo'q.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
