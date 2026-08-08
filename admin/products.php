<?php
require_once __DIR__ . '/includes/auth.php';
require_admin();
require_once __DIR__ . '/includes/upload.php';

$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);

/* ---------- POST handlers ---------- */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!csrf_check()) { flash('Session expired, please retry.', 'err'); redirect('products.php'); }
    $do = $_POST['do'] ?? '';

    if ($do === 'save') {
        $pid = (int)($_POST['id'] ?? 0);
        $name = trim($_POST['name'] ?? '');
        $sku  = trim($_POST['sku'] ?? '');
        if ($name === '' || $sku === '') { flash('Name and SKU are required.', 'err'); redirect('products.php?action=' . ($pid ? "edit&id=$pid" : 'add')); }

        $data = [
            'name'         => $name,
            'category_id'  => ($_POST['category_id'] ?? '') !== '' ? (int)$_POST['category_id'] : null,
            'brand_id'     => ($_POST['brand_id'] ?? '') !== '' ? (int)$_POST['brand_id'] : null,
            'sku'          => $sku,
            'hsn'          => trim($_POST['hsn'] ?? ''),
            'gst_rate'     => (float)($_POST['gst_rate'] ?? 0),
            'price'        => (float)($_POST['price'] ?? 0),
            'mrp'          => ($_POST['mrp'] ?? '') !== '' ? (float)$_POST['mrp'] : null,
            'unit'         => trim($_POST['unit'] ?? '1 kg'),
            'stock'        => (int)($_POST['stock'] ?? 0),
            'availability' => trim($_POST['availability'] ?? 'In Stock'),
            'description'  => trim($_POST['description'] ?? ''),
            'featured'     => isset($_POST['featured']) ? 1 : 0,
            'active'       => isset($_POST['active']) ? 1 : 0,
        ];

        // Image upload (optional)
        $newImage = handle_upload('image', 'products');
        if ($newImage === false) { flash('Image upload failed (allowed: jpg, png, webp, gif; max 3MB).', 'err'); redirect('products.php?action=' . ($pid ? "edit&id=$pid" : 'add')); }

        try {
            if ($pid) {
                $set = 'name=?,category_id=?,brand_id=?,sku=?,hsn=?,gst_rate=?,price=?,mrp=?,unit=?,stock=?,availability=?,description=?,featured=?,active=?';
                $params = array_values($data);
                if ($newImage) { $set .= ',image=?'; $params[] = $newImage; }
                $params[] = $pid;
                db_exec("UPDATE products SET $set WHERE id=?", $params);
                flash('Product updated.');
            } else {
                $slug = slugify($name) . '-' . substr(bin2hex(random_bytes(3)), 0, 5);
                db_exec('INSERT INTO products (name,slug,category_id,brand_id,sku,hsn,gst_rate,price,mrp,unit,stock,availability,description,featured,active,image)
                         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
                    array_merge([$data['name'], $slug], array_slice(array_values($data), 1), [$newImage ?: '']));
                flash('Product added.');
            }
        } catch (PDOException $e) {
            flash('Save failed: ' . (str_contains($e->getMessage(), 'Duplicate') ? 'SKU already exists.' : 'database error.'), 'err');
        }
        redirect('products.php');
    }

    if ($do === 'delete') {
        $pid = (int)($_POST['id'] ?? 0);
        db_exec('DELETE FROM products WHERE id=?', [$pid]);
        flash('Product deleted.');
        redirect('products.php');
    }

    if ($do === 'quickstock') {
        db_exec('UPDATE products SET stock=? WHERE id=?', [(int)$_POST['stock'], (int)$_POST['id']]);
        flash('Stock updated.');
        redirect('products.php');
    }
}

$categories = db_all('SELECT * FROM categories ORDER BY name');
$brands     = db_all('SELECT * FROM brands ORDER BY name');
$admin_title = 'Products';

/* ---------- Add / Edit form ---------- */
if ($action === 'add' || $action === 'edit') {
    $p = $action === 'edit' ? db_one('SELECT * FROM products WHERE id=?', [$id]) : [];
    if ($action === 'edit' && !$p) { flash('Product not found.', 'err'); redirect('products.php'); }
    include __DIR__ . '/includes/layout.php';
    ?>
    <div class="panel-head">
      <h2><?= $action === 'edit' ? 'Edit Product' : 'Add New Product' ?></h2>
      <a class="btn btn-outline btn-sm" href="products.php">← Back to list</a>
    </div>
    <div class="panel">
      <form method="post" action="products.php" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="do" value="save">
        <input type="hidden" name="id" value="<?= (int)($p['id'] ?? 0) ?>">
        <div class="form-grid">
          <div class="field full"><label>Product Name *</label><input name="name" required value="<?= e($p['name'] ?? '') ?>"></div>
          <div class="field"><label>SKU *</label><input name="sku" required value="<?= e($p['sku'] ?? '') ?>"></div>
          <div class="field"><label>HSN Code</label><input name="hsn" value="<?= e($p['hsn'] ?? '') ?>"></div>
          <div class="field"><label>Category</label><select name="category_id"><option value="">— none —</option>
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= ($p['category_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select></div>
          <div class="field"><label>Brand</label><select name="brand_id"><option value="">— none —</option>
            <?php foreach ($brands as $b): ?><option value="<?= $b['id'] ?>" <?= ($p['brand_id'] ?? '') == $b['id'] ? 'selected' : '' ?>><?= e($b['name']) ?></option><?php endforeach; ?>
          </select></div>
          <div class="field"><label>GST Rate (%)</label><input name="gst_rate" type="number" step="0.01" min="0" value="<?= e($p['gst_rate'] ?? '0') ?>"></div>
          <div class="field"><label>Unit / Pack</label><input name="unit" value="<?= e($p['unit'] ?? '1 kg') ?>" placeholder="e.g. 1 kg, 5 L, Carton (24)"></div>
          <div class="field"><label>Wholesale Price (₹, ex-GST)</label><input name="price" type="number" step="0.01" min="0" required value="<?= e($p['price'] ?? '') ?>"></div>
          <div class="field"><label>MRP (₹, optional)</label><input name="mrp" type="number" step="0.01" min="0" value="<?= e($p['mrp'] ?? '') ?>"></div>
          <div class="field"><label>Stock</label><input name="stock" type="number" min="0" value="<?= e($p['stock'] ?? '0') ?>"></div>
          <div class="field"><label>Availability</label><select name="availability">
            <?php foreach (['In Stock', 'Limited Stock', 'Out of Stock', 'Pre-Order'] as $opt): ?>
              <option <?= ($p['availability'] ?? 'In Stock') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select></div>
          <div class="field full"><label>Description</label><textarea name="description"><?= e($p['description'] ?? '') ?></textarea></div>
          <div class="field full"><label>Product Image</label>
            <?php if (!empty($p['image'])): ?><img src="../uploads/products/<?= e($p['image']) ?>" class="thumb" style="width:70px;height:70px;margin-bottom:.5rem" alt=""><?php endif; ?>
            <input type="file" name="image" accept="image/*"><p class="hint">JPG/PNG/WEBP, max 3MB. Leave empty to keep current image.</p></div>
          <div class="field"><label><input type="checkbox" name="featured" value="1" <?= !empty($p['featured']) ? 'checked' : '' ?>> Featured (show on homepage)</label></div>
          <div class="field"><label><input type="checkbox" name="active" value="1" <?= (!isset($p['active']) || $p['active']) ? 'checked' : '' ?>> Active (visible on site)</label></div>
        </div>
        <button type="submit" class="btn btn-primary">💾 Save Product</button>
      </form>
    </div>
    <?php
    include __DIR__ . '/includes/layout_end.php';
    exit;
}

/* ---------- List ---------- */
$q      = trim($_GET['q'] ?? '');
$fcat   = (int)($_GET['cat'] ?? 0);
$where  = 'WHERE 1=1';
$params = [];
if ($q !== '')   { $where .= ' AND (p.name LIKE ? OR p.sku LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($fcat)       { $where .= ' AND p.category_id=?'; $params[] = $fcat; }
$products = db_all("SELECT p.*, b.name AS brand_name, c.name AS cat_name
                    FROM products p LEFT JOIN brands b ON b.id=p.brand_id LEFT JOIN categories c ON c.id=p.category_id
                    $where ORDER BY p.updated_at DESC LIMIT 500", $params);
include __DIR__ . '/includes/layout.php';
?>
<div class="panel-head">
  <h2>Products (<?= count($products) ?>)</h2>
  <div style="display:flex;gap:.5rem;flex-wrap:wrap">
    <form method="get" action="products.php" style="display:flex;gap:.5rem">
      <input class="admin-search" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name / SKU…">
      <select class="admin-search" name="cat" onchange="this.form.submit()">
        <option value="0">All categories</option>
        <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= $fcat == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
      <button class="btn btn-outline btn-sm" type="submit">Filter</button>
    </form>
    <a class="btn btn-primary btn-sm" href="products.php?action=add">+ Add Product</a>
  </div>
</div>
<div class="table-wrap"><table class="data">
  <thead><tr><th>Img</th><th>Name</th><th>SKU / HSN</th><th>Cat / Brand</th><th>Price</th><th>GST</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
  <?php foreach ($products as $p): ?>
    <tr>
      <td><img class="thumb" src="<?= !empty($p['image']) ? '../uploads/products/' . e($p['image']) : '../assets/images/placeholder.svg' ?>" alt=""></td>
      <td><strong><?= e($p['name']) ?></strong><br><small style="color:var(--muted)"><?= e($p['unit']) ?></small></td>
      <td><?= e($p['sku']) ?><br><small style="color:var(--muted)"><?= e($p['hsn']) ?></small></td>
      <td><?= e($p['cat_name'] ?? '—') ?><br><small style="color:var(--muted)"><?= e($p['brand_name'] ?? '—') ?></small></td>
      <td><?= money0($p['price']) ?></td>
      <td><?= e(gst_fmt($p['gst_rate'])) ?>%</td>
      <td>
        <form method="post" action="products.php" style="display:flex;gap:.25rem;align-items:center">
          <?= csrf_field() ?><input type="hidden" name="do" value="quickstock"><input type="hidden" name="id" value="<?= $p['id'] ?>">
          <input type="number" name="stock" value="<?= (int)$p['stock'] ?>" min="0" style="width:60px;padding:.25rem;border:1px solid var(--line);border-radius:6px;background:var(--bg);color:var(--ink)">
          <button class="btn btn-outline btn-sm" type="submit" title="Update stock">✓</button>
        </form>
      </td>
      <td><span class="pill <?= $p['active'] ? 'on' : 'off' ?>"><?= $p['active'] ? 'Active' : 'Hidden' ?></span>
          <?php if ($p['featured']): ?><br><span class="pill new">★ Featured</span><?php endif; ?></td>
      <td><div class="row-actions">
        <a class="edit" href="products.php?action=edit&id=<?= $p['id'] ?>">Edit</a>
        <form method="post" action="products.php" onsubmit="return confirm('Delete this product permanently?')">
          <?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button class="del" type="submit">Delete</button>
        </form>
      </div></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$products): ?><tr><td colspan="9" style="text-align:center;color:var(--muted);padding:2rem">No products found.</td></tr><?php endif; ?>
  </tbody>
</table></div>
<?php include __DIR__ . '/includes/layout_end.php'; ?>
