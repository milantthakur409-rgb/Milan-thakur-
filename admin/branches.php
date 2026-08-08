<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('branches.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash('Name required.', 'err'); redirect('branches.php'); }
        $d = [$name, trim($_POST['address'] ?? ''), trim($_POST['phone'] ?? ''), trim($_POST['map_embed'] ?? ''), (int)($_POST['sort_order'] ?? 0), isset($_POST['active']) ? 1 : 0];
        if ($id) { db_exec('UPDATE branches SET name=?,address=?,phone=?,map_embed=?,sort_order=?,active=? WHERE id=?', array_merge($d, [$id])); flash('Branch updated.'); }
        else { db_exec('INSERT INTO branches (name,address,phone,map_embed,sort_order,active) VALUES (?,?,?,?,?,?)', $d); flash('Branch added.'); }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM branches WHERE id=?', [(int)$_POST['id']]);
        flash('Branch deleted.');
    }
    redirect('branches.php');
}
$rows = db_all('SELECT * FROM branches ORDER BY sort_order,id');
$edit = isset($_GET['id']) ? db_one('SELECT * FROM branches WHERE id=?', [(int)$_GET['id']]) : null;
$admin_title = 'Branches';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Branch' : 'Add Branch' ?></h2>
  <form method="post" action="branches.php">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field"><label>Branch Name *</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
      <div class="field"><label>Phone</label><input name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
      <div class="field full"><label>Address</label><input name="address" value="<?= e($edit['address'] ?? '') ?>"></div>
      <div class="field full"><label>Google Maps Embed URL</label><input name="map_embed" value="<?= e($edit['map_embed'] ?? '') ?>" placeholder="https://www.google.com/maps?q=…&output=embed"></div>
      <div class="field"><label>Sort Order</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="branches.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Name</th><th>Address</th><th>Phone</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><strong><?= e($r['name']) ?></strong></td><td><?= e($r['address']) ?></td><td><?= e($r['phone']) ?></td>
      <td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="branches.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="branches.php" onsubmit="return confirm('Delete this branch?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
