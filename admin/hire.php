<?php
/**
 * Admin — Hire Requests Management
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

if ($action==='delete' && $id) { csrf_abort(); $pdo->prepare('DELETE FROM hire_requests WHERE id=?')->execute([$id]); set_flash('success','Request deleted.'); redirect(BASE_URL.'/admin/hire.php'); }

// Status update
if ($action==='status' && $id) {
    csrf_abort();
    $new_status = sanitize_input($_POST['status'] ?? 'new');
    $allowed    = ['new','reviewing','in_progress','completed','rejected'];
    if (in_array($new_status, $allowed)) {
        $pdo->prepare('UPDATE hire_requests SET status=? WHERE id=?')->execute([$new_status,$id]);
    }
    redirect(BASE_URL.'/admin/hire.php');
}

// CSV Export
if ($action==='export') {
    $all = $pdo->query('SELECT * FROM hire_requests ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="hire_requests_'.date('Y-m-d').'.csv"');
    $fp = fopen('php://output','w');
    fputcsv($fp,['ID','Name','Email','Company','Budget','Timeline','Project Type','Status','Date']);
    foreach ($all as $r) fputcsv($fp,[$r['id'],$r['name'],$r['email'],$r['company'],$r['budget'],$r['timeline'],$r['project_type'],$r['status'],$r['created_at']]);
    fclose($fp); exit;
}

// View single
$hire = null;
if ($action==='view' && $id) {
    $s = $pdo->prepare('SELECT * FROM hire_requests WHERE id=?');
    $s->execute([$id]);
    $hire = $s->fetch();
}

$page    = max(1,(int)($_GET['p']??1));
$per_pg  = 15;
$total   = $pdo->query('SELECT COUNT(*) FROM hire_requests')->fetchColumn();
$pag     = paginate($total,$per_pg,$page);
$hires   = $pdo->prepare('SELECT * FROM hire_requests ORDER BY created_at DESC LIMIT ? OFFSET ?');
$hires->execute([$per_pg,$pag['offset']]);
$hires   = $hires->fetchAll();
$flash   = get_flash();

$badge_map = ['new'=>'badge-info','reviewing'=>'badge-purple','in_progress'=>'badge-warning','completed'=>'badge-success','rejected'=>'badge-danger'];

admin_header('Hire Requests','hire');
?>
<?php if ($flash): ?><div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>"><i class="fas fa-check-circle"></i><?= e($flash['message']) ?></div><?php endif; ?>

<?php if ($hire): ?>
<!-- View Single Request -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;">Hire Request #<?= $hire['id'] ?></h2><a href="hire.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a></div>
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;">
  <div class="admin-card"><div class="admin-card-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Client</div><strong><?= e($hire['name']) ?></strong></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Email</div><a href="mailto:<?= e($hire['email']) ?>"><?= e($hire['email']) ?></a></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Company</div><?= e($hire['company']??'—') ?></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Phone</div><?= e($hire['phone']??'—') ?></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Job Role</div><?= e($hire['project_type']??'—') ?></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Work Model</div><?= e($hire['timeline']??'—') ?></div>
      <div><div style="font-size:.75rem;color:#64748B;margin-bottom:3px;">Submitted</div><?= date('d M Y, H:i',strtotime($hire['created_at'])) ?></div>
    </div>
    <div style="font-size:.75rem;color:#64748B;margin-bottom:6px;">Job Description</div>
    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:8px;padding:16px;line-height:1.7;"><?= nl2br(e($hire['description'])) ?></div>
    <div style="margin-top:16px;"><a href="mailto:<?= e($hire['email']) ?>" class="btn-a btn-primary-a"><i class="fas fa-reply"></i> Reply via Email</a></div>
  </div></div>

  <!-- Status Update -->
  <div class="admin-card"><div class="admin-card-body">
    <h3 style="margin-bottom:16px;font-size:1rem;">Update Status</h3>
    <div style="margin-bottom:16px;"><span class="badge-a <?= $badge_map[$hire['status']]??'badge-info' ?>" style="font-size:.85rem;padding:6px 14px;"><?= e(str_replace('_',' ',ucfirst($hire['status']))) ?></span></div>
    <form method="POST" action="hire.php?action=status&id=<?= $hire['id'] ?>">
      <?= csrf_field() ?>
      <select name="status" class="adm-control" style="margin-bottom:12px;">
        <?php foreach (['new','reviewing','in_progress','completed','rejected'] as $st): ?>
          <option value="<?= $st ?>" <?= $hire['status']===$st?'selected':'' ?>><?= ucwords(str_replace('_',' ',$st)) ?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn-a btn-primary-a" style="width:100%;justify-content:center;"><i class="fas fa-save"></i> Update Status</button>
    </form>
    <div style="margin-top:16px;"><a href="hire.php?action=delete&id=<?= $hire['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a" style="width:100%;justify-content:center;" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i> Delete Request</a></div>
  </div></div>
</div>

<?php else: ?>
<!-- List -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;"><h2 style="font-size:1.2rem;">Hire Requests <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= $total ?>)</span></h2><a href="hire.php?action=export" class="btn-a btn-ghost-a"><i class="fas fa-download"></i> Export CSV</a></div>
<div class="admin-card"><div class="admin-table-wrap"><table class="admin-table">
  <thead><tr><th>Client</th><th>Job Role</th><th>Work Model</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($hires as $h): ?>
    <tr>
      <td><strong><?= e($h['name']) ?></strong><div style="font-size:.78rem;color:#64748B;"><?= e($h['email']) ?></div></td>
      <td style="font-size:.85rem;"><?= e($h['project_type']??'—') ?></td>
      <td style="font-size:.85rem;"><?= e($h['timeline']??'—') ?></td>
      <td style="font-size:.78rem;color:#64748B;"><?= date('d M Y',strtotime($h['created_at'])) ?></td>
      <td><span class="badge-a <?= $badge_map[$h['status']]??'badge-info' ?>"><?= e(str_replace('_',' ',ucfirst($h['status']))) ?></span></td>
      <td><div class="tbl-actions">
        <a href="hire.php?action=view&id=<?= $h['id'] ?>" class="btn-a btn-ghost-a btn-sm-a"><i class="fas fa-eye"></i></a>
        <a href="mailto:<?= e($h['email']) ?>" class="btn-a btn-success-a btn-sm-a"><i class="fas fa-reply"></i></a>
        <a href="hire.php?action=delete&id=<?= $h['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a btn-sm-a" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($hires)): ?><tr><td colspan="7" style="text-align:center;padding:40px;color:#64748B;">No hire requests yet.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
<?php if ($pag['total_pages']>1): ?><div style="display:flex;gap:6px;justify-content:center;margin-top:16px;flex-wrap:wrap;"><?php for ($i=1;$i<=$pag['total_pages'];$i++): ?><a href="hire.php?p=<?= $i ?>" style="padding:7px 13px;border-radius:8px;font-size:.85rem;background:<?= $i===$page?'linear-gradient(135deg,#6C63FF,#a855f7)':'rgba(255,255,255,.05)' ?>;color:<?= $i===$page?'#fff':'#94a3b8' ?>;border:1px solid rgba(255,255,255,.08);"><?= $i ?></a><?php endfor; ?></div><?php endif; ?>
<?php endif; ?>

<?php admin_footer(); ?>
