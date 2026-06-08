<?php
/**
 * Admin — Services CRUD
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo    = db();
$action = $_GET['action'] ?? 'list';
$id     = (int)($_GET['id'] ?? 0);
$err    = '';

if ($action==='delete' && $id) { csrf_abort(); $pdo->prepare('DELETE FROM services WHERE id=?')->execute([$id]); set_flash('success','Service deleted.'); redirect(BASE_URL.'/admin/services.php'); }
if ($action==='toggle' && $id) { csrf_abort(); $pdo->prepare('UPDATE services SET status=NOT status WHERE id=?')->execute([$id]); redirect(BASE_URL.'/admin/services.php'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && in_array($action,['add','edit'])) {
    csrf_abort();
    $title    = sanitize_input($_POST['title']??'');
    $desc     = sanitize_input($_POST['description']??'');
    $features = sanitize_input($_POST['features']??'');
    $icon     = sanitize_input($_POST['icon']??'fas fa-code');
    $price    = sanitize_input($_POST['price_label']??'');
    $gradient = sanitize_input($_POST['color_gradient']??'');
    $sort     = (int)($_POST['sort_order']??0);
    $stat     = isset($_POST['status'])?1:0;

    $feat_arr  = array_map('trim', explode("\n", $features));
    $feat_json = json_encode(array_filter($feat_arr));

    if (!$title||!$desc) { $err='Title and description are required.'; }
    else {
        if ($action==='add') { $pdo->prepare('INSERT INTO services(title,description,features,icon,price_label,color_gradient,sort_order,status)VALUES(?,?,?,?,?,?,?,?)')->execute([$title,$desc,$feat_json,$icon,$price,$gradient,$sort,$stat]); set_flash('success','Service added.'); }
        else { $pdo->prepare('UPDATE services SET title=?,description=?,features=?,icon=?,price_label=?,color_gradient=?,sort_order=?,status=? WHERE id=?')->execute([$title,$desc,$feat_json,$icon,$price,$gradient,$sort,$stat,$id]); set_flash('success','Service updated.'); }
        redirect(BASE_URL.'/admin/services.php');
    }
}
$service  = [];
if ($action==='edit' && $id) { $s=$pdo->prepare('SELECT * FROM services WHERE id=?'); $s->execute([$id]); $service=$s->fetch(); if (!$service) redirect(BASE_URL.'/admin/services.php'); }
$services = $pdo->query('SELECT * FROM services ORDER BY sort_order ASC')->fetchAll();
$flash    = get_flash();

admin_header('Services','services');
?>
<?php if ($flash): ?><div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>"><i class="fas fa-check-circle"></i><?= e($flash['message']) ?></div><?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;"><?= $action==='add'?'Add Service':'Edit Service' ?></h2><a href="services.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a></div>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><?= e($err) ?></div><?php endif; ?>
<div class="admin-card"><div class="admin-card-body">
  <form method="POST" action="services.php?action=<?= $action ?>&id=<?= $id ?>">
    <?= csrf_field() ?>
    <div class="adm-row">
      <div class="adm-form-group"><label>Title *</label><input type="text" name="title" class="adm-control" required value="<?= e($service['title']??'') ?>"></div>
      <div class="adm-form-group"><label>Price Label</label><input type="text" name="price_label" class="adm-control" placeholder="Starting at $500 / $80/hour" value="<?= e($service['price_label']??'') ?>"></div>
    </div>
    <div class="adm-form-group"><label>Description *</label><textarea name="description" class="adm-control" rows="3" required><?= e($service['description']??'') ?></textarea></div>
    <div class="adm-form-group"><label>Features (one per line)</label><textarea name="features" class="adm-control" rows="6" placeholder="Custom PHP Development&#10;React Frontends&#10;API Integration"><?= e(implode("\n", json_decode($service['features']??'[]',true)??[])) ?></textarea></div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Icon Class (FontAwesome)</label><input type="text" name="icon" class="adm-control" placeholder="fas fa-laptop-code" value="<?= e($service['icon']??'fas fa-code') ?>"></div>
      <div class="adm-form-group"><label>Card Gradient</label><input type="text" name="color_gradient" class="adm-control" placeholder="linear-gradient(135deg,#6C63FF,#a855f7)" value="<?= e($service['color_gradient']??'') ?>"></div>
    </div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Sort Order</label><input type="number" name="sort_order" class="adm-control" value="<?= $service['sort_order']??0 ?>" min="0"></div>
      <div class="adm-form-group" style="display:flex;align-items:flex-end;"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-bottom:0;"><input type="checkbox" name="status" value="1" <?= ($service['status']??1)?'checked':'' ?>> ✅ Published</label></div>
    </div>
    <div style="display:flex;gap:10px;"><button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Save Service</button><a href="services.php" class="btn-a btn-ghost-a">Cancel</a></div>
  </form>
</div></div>

<?php else: ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;">Services <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= count($services) ?>)</span></h2><a href="services.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> Add Service</a></div>
<div class="admin-card"><div class="admin-table-wrap"><table class="admin-table">
  <thead><tr><th>Icon</th><th>Title</th><th>Price</th><th>Status</th><th>Sort</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($services as $sv): ?>
    <tr>
      <td><i class="<?= e($sv['icon']) ?>" style="font-size:1.3rem;background:<?= e($sv['color_gradient']) ?>;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;"></i></td>
      <td><strong><?= e($sv['title']) ?></strong><div style="font-size:.78rem;color:#64748B;"><?= e(substr($sv['description'],0,60)) ?>…</div></td>
      <td style="font-size:.85rem;color:#10b981;"><?= e($sv['price_label']??'—') ?></td>
      <td><a href="services.php?action=toggle&id=<?= $sv['id'] ?>&csrf_token=<?= csrf_token() ?>"><?= $sv['status']?'<span class="badge-a badge-success">Live</span>':'<span class="badge-a badge-danger">Hidden</span>' ?></a></td>
      <td style="color:#64748B;"><?= $sv['sort_order'] ?></td>
      <td><div class="tbl-actions"><a href="services.php?action=edit&id=<?= $sv['id'] ?>" class="btn-a btn-ghost-a btn-sm-a"><i class="fas fa-edit"></i></a><a href="services.php?action=delete&id=<?= $sv['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a btn-sm-a" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></div></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
<?php endif; ?>
<?php admin_footer(); ?>
