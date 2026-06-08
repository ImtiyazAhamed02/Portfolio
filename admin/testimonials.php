<?php
/**
 * Admin — Testimonials CRUD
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

if ($action==='delete' && $id) { csrf_abort(); $pdo->prepare('DELETE FROM testimonials WHERE id=?')->execute([$id]); set_flash('success','Deleted.'); redirect(BASE_URL.'/admin/testimonials.php'); }
if ($action==='toggle' && $id) { csrf_abort(); $pdo->prepare('UPDATE testimonials SET status=NOT status WHERE id=?')->execute([$id]); redirect(BASE_URL.'/admin/testimonials.php'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && in_array($action,['add','edit'])) {
    csrf_abort();
    $name    = sanitize_input($_POST['name']??'');
    $pos     = sanitize_input($_POST['position']??'');
    $company = sanitize_input($_POST['company']??'');
    $content = sanitize_input($_POST['content']??'');
    $rating  = min(5,max(1,(int)($_POST['rating']??5)));
    $sort    = (int)($_POST['sort_order']??0);
    $stat    = isset($_POST['status'])?1:0;
    $avatar  = null;
    if (!$name||!$content) { $err='Name and content required.'; }
    else {
        if (!empty($_FILES['avatar']['name'])) { $up=upload_file($_FILES['avatar'],'profile',ALLOWED_IMAGE_TYPES); if ($up) $avatar=$up; }
        if ($action==='add') { $pdo->prepare('INSERT INTO testimonials(name,position,company,avatar,content,rating,sort_order,status)VALUES(?,?,?,?,?,?,?,?)')->execute([$name,$pos,$company,$avatar??null,$content,$rating,$sort,$stat]); set_flash('success','Added.'); }
        else {
            $old=$pdo->prepare('SELECT avatar FROM testimonials WHERE id=?'); $old->execute([$id]); $o=$old->fetch();
            if (!$avatar) $avatar=$o['avatar']??null;
            $pdo->prepare('UPDATE testimonials SET name=?,position=?,company=?,avatar=?,content=?,rating=?,sort_order=?,status=? WHERE id=?')->execute([$name,$pos,$company,$avatar,$content,$rating,$sort,$stat,$id]);
            set_flash('success','Updated.');
        }
        redirect(BASE_URL.'/admin/testimonials.php');
    }
}
$testi = [];
if ($action==='edit' && $id) { $s=$pdo->prepare('SELECT * FROM testimonials WHERE id=?'); $s->execute([$id]); $testi=$s->fetch(); if (!$testi) redirect(BASE_URL.'/admin/testimonials.php'); }
$all   = $pdo->query('SELECT * FROM testimonials ORDER BY sort_order ASC')->fetchAll();
$flash = get_flash();

admin_header('Testimonials','testimonials');
?>
<?php if ($flash): ?><div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>"><i class="fas fa-check-circle"></i><?= e($flash['message']) ?></div><?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;"><?= $action==='add'?'Add Testimonial':'Edit Testimonial' ?></h2><a href="testimonials.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a></div>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><?= e($err) ?></div><?php endif; ?>
<div class="admin-card"><div class="admin-card-body">
  <form method="POST" action="testimonials.php?action=<?= $action ?>&id=<?= $id ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <div class="adm-row">
      <div class="adm-form-group"><label>Client Name *</label><input type="text" name="name" class="adm-control" required value="<?= e($testi['name']??'') ?>"></div>
      <div class="adm-form-group"><label>Position / Title</label><input type="text" name="position" class="adm-control" value="<?= e($testi['position']??'') ?>"></div>
    </div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Company</label><input type="text" name="company" class="adm-control" value="<?= e($testi['company']??'') ?>"></div>
      <div class="adm-form-group"><label>Rating (1–5)</label><select name="rating" class="adm-control"><?php for ($i=5;$i>=1;$i--): ?><option value="<?= $i ?>" <?= ($testi['rating']??5)==$i?'selected':'' ?>><?= $i ?> ★</option><?php endfor; ?></select></div>
    </div>
    <div class="adm-form-group"><label>Testimonial Content *</label><textarea name="content" class="adm-control" rows="5" required><?= e($testi['content']??'') ?></textarea></div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Avatar Image (optional)</label><?php if (!empty($testi['avatar'])): ?><img src="<?= BASE_URL ?>/uploads/profile/<?= e($testi['avatar']) ?>" style="height:50px;border-radius:50%;margin-bottom:8px;"><?php endif; ?><input type="file" name="avatar" class="adm-control" accept="image/*"></div>
      <div class="adm-form-group"><label>Sort Order</label><input type="number" name="sort_order" class="adm-control" value="<?= $testi['sort_order']??0 ?>" min="0"></div>
    </div>
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-bottom:20px;font-size:.9rem;"><input type="checkbox" name="status" value="1" <?= ($testi['status']??1)?'checked':'' ?>> ✅ Published</label>
    <div style="display:flex;gap:10px;"><button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Save</button><a href="testimonials.php" class="btn-a btn-ghost-a">Cancel</a></div>
  </form>
</div></div>

<?php else: ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;">Testimonials <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= count($all) ?>)</span></h2><a href="testimonials.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> Add Testimonial</a></div>
<div class="admin-card"><div class="admin-table-wrap"><table class="admin-table">
  <thead><tr><th>Client</th><th>Company</th><th>Content</th><th>Rating</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($all as $t): ?>
    <tr>
      <td style="display:flex;align-items:center;gap:10px;padding:12px 14px;">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,#6C63FF,#a855f7);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:#fff;flex-shrink:0;overflow:hidden;">
          <?php if ($t['avatar']): ?><img src="<?= BASE_URL ?>/uploads/profile/<?= e($t['avatar']) ?>" style="width:100%;height:100%;object-fit:cover;"><?php else: echo strtoupper(substr($t['name'],0,1)); endif; ?>
        </div>
        <strong><?= e($t['name']) ?></strong>
      </td>
      <td style="font-size:.85rem;"><?= e($t['company']??'—') ?></td>
      <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.85rem;color:#94a3b8;">"<?= e($t['content']) ?>"</td>
      <td style="color:#f59e0b;"><?= str_repeat('★',(int)$t['rating']) ?></td>
      <td><a href="testimonials.php?action=toggle&id=<?= $t['id'] ?>&csrf_token=<?= csrf_token() ?>"><?= $t['status']?'<span class="badge-a badge-success">Live</span>':'<span class="badge-a badge-danger">Hidden</span>' ?></a></td>
      <td><div class="tbl-actions"><a href="testimonials.php?action=edit&id=<?= $t['id'] ?>" class="btn-a btn-ghost-a btn-sm-a"><i class="fas fa-edit"></i></a><a href="testimonials.php?action=delete&id=<?= $t['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a btn-sm-a" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a></div></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
<?php endif; ?>
<?php admin_footer(); ?>
