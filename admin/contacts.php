<?php
/**
 * Admin — Contacts Management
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

if ($action==='delete' && $id) { csrf_abort(); $pdo->prepare('DELETE FROM contacts WHERE id=?')->execute([$id]); set_flash('success','Contact deleted.'); redirect(BASE_URL.'/admin/contacts.php'); }
if ($action==='read' && $id)   { $pdo->prepare('UPDATE contacts SET is_read=1 WHERE id=?')->execute([$id]); }
if ($action==='mark_replied' && $id) { csrf_abort(); $pdo->prepare('UPDATE contacts SET is_replied=1,is_read=1 WHERE id=?')->execute([$id]); redirect(BASE_URL.'/admin/contacts.php'); }

// CSV Export
if ($action==='export') {
    $all = $pdo->query('SELECT id,name,email,subject,message,created_at FROM contacts ORDER BY created_at DESC')->fetchAll();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="contacts_'.date('Y-m-d').'.csv"');
    $fp = fopen('php://output','w');
    fputcsv($fp, ['ID','Name','Email','Subject','Message','Date']);
    foreach ($all as $r) fputcsv($fp,[$r['id'],$r['name'],$r['email'],$r['subject'],$r['message'],$r['created_at']]);
    fclose($fp); exit;
}

// View single
$contact = null;
if ($action==='view' && $id) {
    $s = $pdo->prepare('SELECT * FROM contacts WHERE id=?');
    $s->execute([$id]);
    $contact = $s->fetch();
    if ($contact && !$contact['is_read']) { $pdo->prepare('UPDATE contacts SET is_read=1 WHERE id=?')->execute([$id]); }
}

// Pagination
$page     = max(1,(int)($_GET['p']??1));
$per_page = 15;
$total    = $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn();
$pag      = paginate($total, $per_page, $page);
$contacts = $pdo->prepare('SELECT * FROM contacts ORDER BY created_at DESC LIMIT ? OFFSET ?');
$contacts->execute([$per_page, $pag['offset']]);
$contacts = $contacts->fetchAll();

$flash = get_flash();
admin_header('Contacts','contacts');
?>
<?php if ($flash): ?><div class="adm-alert adm-alert-<?= $flash['type']==='success'?'success':'error' ?>"><i class="fas fa-check-circle"></i><?= e($flash['message']) ?></div><?php endif; ?>

<?php if ($contact): ?>
<!-- Single View -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
  <h2 style="font-size:1.2rem;">View Message</h2>
  <a href="contacts.php" class="btn-a btn-ghost-a"><i class="fas fa-arrow-left"></i> Back</a>
</div>
<div class="admin-card"><div class="admin-card-body">
  <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:20px;">
    <div><div style="font-size:.78rem;color:#64748B;margin-bottom:3px;">From</div><strong><?= e($contact['name']) ?></strong> &lt;<?= e($contact['email']) ?>&gt;</div>
    <div><div style="font-size:.78rem;color:#64748B;margin-bottom:3px;">Date</div><?= date('d M Y, H:i', strtotime($contact['created_at'])) ?></div>
    <div><div style="font-size:.78rem;color:#64748B;margin-bottom:3px;">Subject</div><strong><?= e($contact['subject']) ?></strong></div>
    <div><div style="font-size:.78rem;color:#64748B;margin-bottom:3px;">IP</div><code style="font-size:.82rem;"><?= e($contact['ip_address']) ?></code></div>
  </div>
  <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.07);border-radius:8px;padding:16px;line-height:1.7;font-size:.95rem;">
    <?= nl2br(e($contact['message'])) ?>
  </div>
  <div style="display:flex;gap:10px;margin-top:20px;">
    <a href="mailto:<?= e($contact['email']) ?>?subject=Re: <?= urlencode($contact['subject']) ?>" class="btn-a btn-primary-a"><i class="fas fa-reply"></i> Reply via Email</a>
    <a href="contacts.php?action=mark_replied&id=<?= $contact['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-success-a"><i class="fas fa-check"></i> Mark Replied</a>
    <a href="contacts.php?action=delete&id=<?= $contact['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i> Delete</a>
  </div>
</div></div>

<?php else: ?>
<!-- List View -->
<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
  <h2 style="font-size:1.2rem;">Contact Messages <span style="font-size:.85rem;color:#64748B;font-weight:400;">(<?= $total ?> total)</span></h2>
  <a href="contacts.php?action=export" class="btn-a btn-ghost-a"><i class="fas fa-download"></i> Export CSV</a>
</div>
<div class="admin-card"><div class="admin-table-wrap"><table class="admin-table">
  <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    <?php foreach ($contacts as $c): ?>
    <tr style="<?= !$c['is_read']?'background:rgba(108,99,255,.04);':'' ?>">
      <td><strong><?= e($c['name']) ?></strong><?= !$c['is_read']?' <span style="color:#6C63FF;font-size:.7rem;">●</span>':'' ?></td>
      <td style="font-size:.85rem;"><?= e($c['email']) ?></td>
      <td style="max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($c['subject']) ?></td>
      <td style="font-size:.78rem;color:#64748B;"><?= date('d M Y', strtotime($c['created_at'])) ?></td>
      <td>
        <?php if ($c['is_replied']): ?><span class="badge-a badge-success">Replied</span>
        <?php elseif ($c['is_read']): ?><span class="badge-a badge-purple">Read</span>
        <?php else: ?><span class="badge-a badge-info">New</span>
        <?php endif; ?>
      </td>
      <td><div class="tbl-actions">
        <a href="contacts.php?action=view&id=<?= $c['id'] ?>" class="btn-a btn-ghost-a btn-sm-a"><i class="fas fa-eye"></i></a>
        <a href="mailto:<?= e($c['email']) ?>" class="btn-a btn-success-a btn-sm-a"><i class="fas fa-reply"></i></a>
        <a href="contacts.php?action=delete&id=<?= $c['id'] ?>&csrf_token=<?= csrf_token() ?>" class="btn-a btn-danger-a btn-sm-a" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
      </div></td>
    </tr>
    <?php endforeach; ?>
    <?php if (empty($contacts)): ?><tr><td colspan="6" style="text-align:center;padding:40px;color:#64748B;">No messages yet.</td></tr><?php endif; ?>
  </tbody>
</table></div></div>
<!-- Pagination -->
<?php if ($pag['total_pages']>1): ?>
<div style="display:flex;gap:6px;justify-content:center;margin-top:16px;flex-wrap:wrap;">
  <?php for ($i=1;$i<=$pag['total_pages'];$i++): ?>
    <a href="contacts.php?p=<?= $i ?>" style="padding:7px 13px;border-radius:8px;font-size:.85rem;background:<?= $i===$page?'linear-gradient(135deg,#6C63FF,#a855f7)':'rgba(255,255,255,.05)' ?>;color:<?= $i===$page?'#fff':'#94a3b8' ?>;border:1px solid rgba(255,255,255,.08);"><?= $i ?></a>
  <?php endfor; ?>
</div>
<?php endif; ?>
<?php endif; ?>

<?php admin_footer(); ?>
