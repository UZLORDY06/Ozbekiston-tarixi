<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../classes/ContactMessage.php';

$model = new ContactMessage();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($action === 'read') {
        $model->markAsRead($id);
        $message = 'Murojaat o\'qilgan deb belgilandi.';
    } elseif ($action === 'delete') {
        $model->delete($id);
        $message = 'Murojaat o\'chirildi.';
    }
}

$items = $model->all();
include __DIR__ . '/includes/header.php';
?>
<div class="card">
  <h1>Aloqa murojaatlari</h1>
  <p class="muted">Saytdagi aloqa formasidan AJAX orqali yuborilgan murojaatlar.</p>
  <?php if ($message): ?><div class="alert alert-ok"><?= htmlspecialchars($message) ?></div><?php endif; ?>
</div>

<div class="card">
  <table>
    <thead>
      <tr><th>ID</th><th>Ism</th><th>Email</th><th>Mavzu / Xabar</th><th>Sana</th><th>Holat</th><th>Amal</th></tr>
    </thead>
    <tbody>
      <?php foreach ($items as $item): ?>
        <tr>
          <td><?= (int)$item['id'] ?></td>
          <td><?= htmlspecialchars($item['full_name']) ?></td>
          <td><a href="mailto:<?= htmlspecialchars($item['email']) ?>"><?= htmlspecialchars($item['email']) ?></a></td>
          <td>
            <strong><?= htmlspecialchars($item['subject']) ?></strong><br>
            <span class="muted"><?= nl2br(htmlspecialchars($item['message'])) ?></span>
          </td>
          <td><?= htmlspecialchars($item['created_at']) ?></td>
          <td><?= ((int)$item['is_read'] === 1) ? '<span style="color:#2f855a;">O\'qilgan</span>' : '<span style="color:#c05621;">Yangi</span>' ?></td>
          <td class="actions">
            <?php if ((int)$item['is_read'] === 0): ?>
              <form method="post">
                <input type="hidden" name="action" value="read">
                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                <button class="btn btn-sm" type="submit">O'qildi</button>
              </form>
            <?php endif; ?>
            <form method="post" onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?');">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">O'chirish</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($items)): ?><tr><td colspan="7">Hozircha murojaat yo'q.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
