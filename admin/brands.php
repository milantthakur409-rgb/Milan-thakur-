<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('brands.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash('Name required.', 'err'); redirect('brands.php'); }
        $active = isset($_POST['active']) ? 1 : 0;
        if ($id) {
            db_exec('UPDATE brands SET name=?,active=? WHERE id=?', [$name, $active, $id]);
            flash('Brand updated.');
        } else {
            try { db_exec('INSERT INTO brands (name,slug,active) VALUES (?,?,?)', [$name, slugify($name), $active]); flash('Brand added.'); }
            catch (PDOException $e) { flash('That brand already exists.', 'err'); }
        }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM brands WHERE id=?', [(int)$_POST['id']]);
        flash('Brand deleted.');
    }
    redirect('brands.php');
}
$rows = db_all('SELECT b.*, (SELECT COUNT(*) FROM products p WHERE p.brand_id=b.id) cnt FROM brands b ORDER BY b.name');
$edit = isset($_GET['id']) ? db_one('SELECT * FROM brands WHERE id=?', [(int)$_GET['id']]) : null;
$admin_title = 'Brands';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Brand' : 'Add Brand' ?></h2>
  <form method="post" action="brands.php">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field"><label>Brand Name *</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="brands.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><strong><?= e($r['name']) ?></strong></td><td><?= e($r['slug']) ?></td><td><?= (int)$r['cnt'] ?></td>
      <td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="brands.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="brands.php" onsubmit="return confirm('Delete this brand?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
