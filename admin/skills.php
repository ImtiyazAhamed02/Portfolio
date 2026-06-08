<?php
/**
 * Admin — Skills CRUD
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

if ($action === 'delete' && $id) { csrf_abort(); $pdo->prepare('DELETE FROM skills WHERE id=?')->execute([$id]); set_flash('success','Skill deleted.'); redirect(BASE_URL.'/admin/skills.php'); }
if ($action === 'toggle' && $id) { csrf_abort(); $pdo->prepare('UPDATE skills SET status=NOT status WHERE id=?')->execute([$id]); redirect(BASE_URL.'/admin/skills.php'); }

if ($_SERVER['REQUEST_METHOD']==='POST' && in_array($action,['add','edit'])) {
    csrf_abort();
    $name  = sanitize_input($_POST['name']??'');
    $cat   = sanitize_input($_POST['category']??'other');
    $level = min(100,max(0,(int)($_POST['level']??80)));
    $icon  = sanitize_input($_POST['icon']??'');
    $color = sanitize_input($_POST['color']??'#6C63FF');
    $sort  = (int)($_POST['sort_order']??0);
    $stat  = isset($_POST['status'])?1:0;
    if (!$name) { $err='Name is required.'; }
    else {
        if ($action==='add') { $pdo->prepare('INSERT INTO skills(name,category,level,icon,color,sort_order,status)VALUES(?,?,?,?,?,?,?)')->execute([$name,$cat,$level,$icon,$color,$sort,$stat]); set_flash('success','Skill added.'); }
        else { $pdo->prepare('UPDATE skills SET name=?,category=?,level=?,icon=?,color=?,sort_order=?,status=? WHERE id=?')->execute([$name,$cat,$level,$icon,$color,$sort,$stat,$id]); set_flash('success','Skill updated.'); }
        redirect(BASE_URL.'/admin/skills.php');
    }
}
$skill  = [];
if ($action==='edit' && $id) { $s=$pdo->prepare('SELECT * FROM skills WHERE id=?'); $s->execute([$id]); $skill=$s->fetch(); if (!$skill) redirect(BASE_URL.'/admin/skills.php'); }
$skills = $pdo->query('SELECT * FROM skills ORDER BY sort_order ASC,name ASC')->fetchAll();
$flash  = get_flash();

admin_header('Skills', 'skills');
?>
<?php if ($flash): ?><div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>"><i class="fas fa-check-circle"></i><?= e($flash['message']) ?></div><?php endif; ?>

<?php if (in_array($action,['add','edit'])): ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
  <h2 style="font-size:1.2rem;"><?= $action==='add'?'Add Skill':'Edit Skill' ?></h2>
  <a href="skills.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<?php if ($err): ?><div class="adm-alert adm-alert-error"><i class="fas fa-exclamation-circle"></i><?= e($err) ?></div><?php endif; ?>
<div class="admin-card"><div class="admin-card-body">
  <form method="POST" action="skills.php?action=<?= $action ?>&id=<?= $id ?>">
    <?= csrf_field() ?>
    <div class="adm-row">
      <div class="adm-form-group"><label>Skill Name *</label><input type="text" name="name" class="adm-control" required value="<?= e($skill['name']??'') ?>"></div>
      <div class="adm-form-group"><label>Category</label>
        <select name="category" class="adm-control">
          <?php foreach (['frontend','backend','database','tools','design','other'] as $c): ?>
            <option value="<?= $c ?>" <?= ($skill['category']??'other')===$c?'selected':'' ?>><?= ucfirst($c) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Proficiency Level (0–100)</label><input type="range" name="level" class="adm-control" min="0" max="100" value="<?= $skill['level']??80 ?>" oninput="document.getElementById('level-display').textContent=this.value+'%'"><div id="level-display" style="font-size:.85rem;color:#6C63FF;margin-top:4px;"><?= $skill['level']??80 ?>%</div></div>
      <div class="adm-form-group"><label>Color</label><input type="color" name="color" class="adm-control" style="height:44px;" value="<?= e($skill['color']??'#6C63FF') ?>"></div>
    </div>
    <div class="adm-row">
      <div class="adm-form-group"><label>Icon Class (devicon or FontAwesome)</label><input type="text" name="icon" class="adm-control" placeholder="devicon-php-plain or fas fa-code" value="<?= e($skill['icon']??'') ?>"></div>
      <div class="adm-form-group"><label>Sort Order</label><input type="number" name="sort_order" class="adm-control" value="<?= $skill['sort_order']??0 ?>" min="0"></div>
    </div>
    <label style="display:flex;align-items:center;gap:8px;cursor:pointer;margin-bottom:20px;font-size:.9rem;"><input type="checkbox" name="status" value="1" <?= ($skill['status']??1)?'checked':'' ?>> ✅ Published</label>
    <div style="display:flex;gap:10px;"><button type="submit" class="btn-a btn-primary-a"><i class="fas fa-save"></i> Save Skill</button><a href="skills.php" class="btn-a btn-ghost-a">Cancel</a></div>
  </form>
</div></div>

<?php else: ?>
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
  <h2 style="font-size:1.2rem;">Skills <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= count($skills) ?> total)</span></h2>
  <a href="skills.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> Add Skill</a>
</div>
<div class="admin-card"><div class="admin-table-wrap"><table class="admin-table">
  <thead><tr><th>Icon</th><th>Name</th><th>Category</th><th>Level</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($skills as $sk): ?>
    <tr>
      <td><i class="<?= e($sk['icon']) ?>" style="font-size:1.5rem;color:<?= e($sk['color']) ?>;"></i></td>
      <td><strong><?= e($sk['name']) ?></strong></td>
      <td><span class="badge-a badge-info"><?= e(ucfirst($sk['category'])) ?></span></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;">
          <div style="height:6px;width:80px;background:rgba(255,255,255,.08);border-radius:99px;overflow:hidden;">
            <div style="height:100%;width:<?= $sk['level'] ?>%;background:linear-gradient(90deg,#6C63FF,#a855f7);border-radius:99px;"></div>
          </div>
          <span style="font-size:.78rem;color:#6C63FF;font-weight:600;"><?= $sk['level'] ?>%</span>
        </div>
      </td>
      <td><a href="skills.php?action=toggle&id=<?= $sk['id'] ?>&csrf_token=<?= csrf_token() ?>"><?= $sk['status']?'<span class="badge-a badge-success">Live</span>':'<span class="badge-a badge-danger">Hidden</span>' ?></a></td>
      <td><div class="tbl-actions">
        <a href="skills.php?action=edit&id=<?= $sk['id'] ?>" class="btn-a btn-ghost-a btn-sm-a"><i class="fas fa-edit"></i></a>
        <a href="skills.php?action=delete&id=<?= $sk['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a btn-sm-a" onclick="return confirm('Delete this skill?')"><i class="fas fa-trash"></i></a>
      </div></td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
<?php endif; ?>
<?php admin_footer(); ?>
