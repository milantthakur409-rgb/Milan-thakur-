<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once __DIR__ . '/includes/upload.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired.', 'err'); redirect('banners.php'); }
    $do = $_POST['do'] ?? '';
    if ($do === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $img = handle_upload('image', 'banners');
        if ($img === false) { flash('Image upload failed (jpg/png/webp/gif, max 3MB).', 'err'); redirect('banners.php'); }
        $t = trim($_POST['title'] ?? ''); $s = trim($_POST['subtitle'] ?? ''); $l = trim($_POST['link'] ?? '');
        $so = (int)($_POST['sort_order'] ?? 0); $ac = isset($_POST['active']) ? 1 : 0;
        if ($id) {
            if ($img) db_exec('UPDATE banners SET title=?,subtitle=?,link=?,sort_order=?,active=?,image=? WHERE id=?', [$t, $s, $l, $so, $ac, $img, $id]);
            else      db_exec('UPDATE banners SET title=?,subtitle=?,link=?,sort_order=?,active=? WHERE id=?', [$t, $s, $l, $so, $ac, $id]);
            flash('Banner updated.');
        } else {
            db_exec('INSERT INTO banners (title,subtitle,image,link,sort_order,active) VALUES (?,?,?,?,?,?)', [$t, $s, $img, $l, $so, $ac]);
            flash('Banner added.');
        }
    } elseif ($do === 'delete') {
        db_exec('DELETE FROM banners WHERE id=?', [(int)$_POST['id']]);
        flash('Banner deleted.');
    }
    redirect('banners.php');
}
$rows = db_all('SELECT * FROM banners ORDER BY sort_order,id');
$edit = isset($_GET['id']) ? db_one('SELECT * FROM banners WHERE id=?', [(int)$_GET['id']]) : null;
$admin_title = 'Banners';
include __DIR__ . '/includes/layout.php';
?>
<div class="panel">
  <h2><?= $edit ? 'Edit Banner' : 'Add Banner' ?></h2>
  <p class="hint" style="margin-bottom:1rem">The first active banner (lowest sort order) is used as the homepage hero headline &amp; subtitle.</p>
  <form method="post" action="banners.php" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <div class="form-grid">
      <div class="field"><label>Title</label><input name="title" value="<?= e($edit['title'] ?? '') ?>"></div>
      <div class="field"><label>Link (page)</label><input name="link" value="<?= e($edit['link'] ?? '') ?>" placeholder="products.php"></div>
      <div class="field full"><label>Subtitle</label><input name="subtitle" value="<?= e($edit['subtitle'] ?? '') ?>"></div>
      <div class="field full"><label>Background Image (optional)</label>
        <?php if (!empty($edit['image'])): ?><img src="../uploads/banners/<?= e($edit['image']) ?>" class="thumb" style="width:120px;height:60px;margin-bottom:.5rem" alt=""><?php endif; ?>
        <input type="file" name="image" accept="image/*"></div>
      <div class="field"><label>Sort Order</label><input name="sort_order" type="number" value="<?= e($edit['sort_order'] ?? 0) ?>"></div>
      <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!$edit || $edit['active']) ? 'checked' : '' ?>> Active</label></div>
    </div>
    <button class="btn btn-primary" type="submit">💾 Save</button>
    <?php if ($edit): ?><a class="btn btn-outline" href="banners.php">Cancel</a><?php endif; ?>
  </form>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Image</th><th>Title / Subtitle</th><th>Link</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr><td><?php if ($r['image']): ?><img class="thumb" style="width:70px" src="../uploads/banners/<?= e($r['image']) ?>" alt=""><?php else: ?>—<?php endif; ?></td>
      <td><strong><?= e($r['title']) ?></strong><br><small style="color:var(--muted)"><?= e($r['subtitle']) ?></small></td>
      <td><?= e($r['link']) ?></td><td><?= (int)$r['sort_order'] ?></td>
      <td><span class="pill <?= $r['active'] ? 'on' : 'off' ?>"><?= $r['active'] ? 'Active' : 'Hidden' ?></span></td>
      <td><div class="row-actions"><a class="edit" href="banners.php?id=<?= $r['id'] ?>">Edit</a>
        <form method="post" action="banners.php" onsubmit="return confirm('Delete this banner?')"><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="del">Delete</button></form>
      </div></td></tr>
  <?php endforeach; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
