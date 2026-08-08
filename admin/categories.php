<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('categories.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        if ($name === '') { flash('Name required.', 'err'); redirect('categories.php'); }
        $data = [$name, trim($_POST['description'] ?? ''), trim($_POST['icon'] ?? ''), (int)($_POST['sort_order'] ?? 0), isset($_POST['active']) ? 1 : 0];
        if ($id) {
            db_exec('UPDATE categories SET name=?,description=?,icon=?,sort_order=?,active=? WHERE id=?', array_merge($data, [$id]));
            flash('Category updated.');
        } else {
            $slug = slugify($name);
            db_exec('INSERT INTO categories (name,slug,description,icon,sort_order,active) VALUES (?,?,?,?,?,?)',
                [$name, $slug, $data[1], $data[2], $data[3], $data[4]]);
            flash('Category added.');
        }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM categories WHERE id=?', [(int)$_POST['id']]);
        flash('Category deleted. Products in it are now uncategorised.');
    }
    redirect('categories.php');
}

$rows = db_all('SELECT c.*, (SELECT COUNT(*) FROM products p WHERE p.category_id=c.id) cnt FROM categories c ORDER BY sort_order,name');
$edit = null;
if (isset($_GET['id'])) { $edit = db_one('SELECT * FROM categories WHERE id=?', [(int)$_GET['id']]); }
$admin_title = 'Categories';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Category' : 'Add Category' ?></h2>
  <form method="post" action="categories.php">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field"><label>Name *</label><input name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
      <div class="field"><label>Icon (emoji)</label><input name="icon" value="<?= e($edit['icon'] ?? '') ?>" placeholder="🛒"></div>
      <div class="field full"><label>Description</label><input name="description" value="<?= e($edit['description'] ?? '') ?>"></div>
      <div class="field"><label>Sort Order</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="categories.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Icon</th><th>Name</th><th>Slug</th><th>Products</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td style="font-size:1.3rem"><?= e($r['icon']) ?></td><td><strong><?= e($r['name']) ?></strong><br><small style="color:var(--muted)"><?= e($r['description']) ?></small></td>
      <td><?= e($r['slug']) ?></td><td><?= (int)$r['cnt'] ?></td><td><?= (int)$r['sort_order'] ?></td>
      <td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="categories.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="categories.php" onsubmit="return confirm('Delete this category?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
