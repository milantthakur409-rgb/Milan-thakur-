<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('faq.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $q = trim($_POST['question'] ?? ''); $a = trim($_POST['answer'] ?? '');
        if ($q === '' || $a === '') { flash('Question and answer required.', 'err'); redirect('faq.php'); }
        $so = (int)($_POST['sort_order'] ?? 0); $ac = isset($_POST['active']) ? 1 : 0;
        if ($id) { db_exec('UPDATE faqs SET question=?,answer=?,sort_order=?,active=? WHERE id=?', [$q, $a, $so, $ac, $id]); flash('FAQ updated.'); }
        else { db_exec('INSERT INTO faqs (question,answer,sort_order,active) VALUES (?,?,?,?)', [$q, $a, $so, $ac]); flash('FAQ added.'); }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM faqs WHERE id=?', [(int)$_POST['id']]);
        flash('FAQ deleted.');
    }
    redirect('faq.php');
}
$rows = db_all('SELECT * FROM faqs ORDER BY sort_order,id');
$edit = isset($_GET['id']) ? db_one('SELECT * FROM faqs WHERE id=?', [(int)$_GET['id']]) : null;
$admin_title = 'FAQ';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit FAQ' : 'Add FAQ' ?></h2>
  <form method="post" action="faq.php">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field full"><label>Question *</label><input name="question" required value="<?= e($edit['question'] ?? '') ?>"></div>
      <div class="field full"><label>Answer *</label><textarea name="answer" required><?= e($edit['answer'] ?? '') ?></textarea></div>
      <div class="field"><label>Sort Order</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="faq.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Order</th><th>Question</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?= (int)$r['sort_order'] ?></td><td><strong><?= e($r['question']) ?></strong><br><small style="color:var(--muted)"><?= e(mb_strimwidth($r['answer'], 0, 90, '…')) ?></small></td>
      <td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="faq.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="faq.php" onsubmit="return confirm('Delete this FAQ?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
