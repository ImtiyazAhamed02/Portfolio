<?php
/**
 * Admin Dashboard — Stats overview + recent activity
 */
require_once '../config.php';
require_once '../includes/db.php';
require_once '../includes/auth.php';
require_once '../includes/helpers.php';
require_once 'includes/layout.php';

Auth::require();
$pdo = db();

// Stats
$stats = [
    'projects'    => $pdo->query('SELECT COUNT(*) FROM projects WHERE status=1')->fetchColumn(),
    'skills'      => $pdo->query('SELECT COUNT(*) FROM skills WHERE status=1')->fetchColumn(),
    'services'    => $pdo->query('SELECT COUNT(*) FROM services WHERE status=1')->fetchColumn(),
    'contacts'    => $pdo->query('SELECT COUNT(*) FROM contacts')->fetchColumn(),
    'unread'      => $pdo->query('SELECT COUNT(*) FROM contacts WHERE is_read=0')->fetchColumn(),
    'hire'        => $pdo->query('SELECT COUNT(*) FROM hire_requests')->fetchColumn(),
    'new_hire'    => $pdo->query("SELECT COUNT(*) FROM hire_requests WHERE status='new'")->fetchColumn(),
    'testimonials'=> $pdo->query('SELECT COUNT(*) FROM testimonials WHERE status=1')->fetchColumn(),
];

// Recent contacts
$recent_contacts = $pdo->query('SELECT * FROM contacts ORDER BY created_at DESC LIMIT 5')->fetchAll();
// Recent hire requests
$recent_hire     = $pdo->query('SELECT * FROM hire_requests ORDER BY created_at DESC LIMIT 5')->fetchAll();

// Monthly contacts for chart (last 6 months)
$monthly = $pdo->query("
    SELECT DATE_FORMAT(created_at,'%b %Y') AS month, COUNT(*) AS cnt
    FROM contacts
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
    GROUP BY YEAR(created_at), MONTH(created_at)
    ORDER BY created_at ASC
")->fetchAll();

admin_header('Dashboard', 'dashboard');
?>

<!-- Welcome Banner -->
<div style="background:linear-gradient(135deg,rgba(108,99,255,.15),rgba(168,85,247,.08));border:1px solid rgba(108,99,255,.25);border-radius:12px;padding:24px 28px;margin-bottom:24px;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;">
  <div>
    <h2 style="font-size:1.4rem;margin-bottom:4px;">Welcome back, <?= e(ucfirst($_SESSION['admin_username'] ?? 'Admin')) ?>! 👋</h2>
    <p style="color:#94a3b8;font-size:.9rem;">Here's what's happening with your portfolio today.</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="<?= BASE_URL ?>/index.php" target="_blank" class="btn-a btn-ghost-a"><i class="fas fa-eye"></i> View Site</a>
    <a href="<?= BASE_URL ?>/admin/projects.php?action=add" class="btn-a btn-primary-a"><i class="fas fa-plus"></i> New Project</a>
  </div>
</div>

<!-- Stats Row -->
<div class="stats-row">
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(108,99,255,.15);color:#6C63FF;"><i class="fas fa-layer-group"></i></div>
    <div><div class="stat-widget-num"><?= (int)$stats['projects'] ?></div><div class="stat-widget-label">Projects</div></div>
  </div>
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(16,185,129,.15);color:#10b981;"><i class="fas fa-tools"></i></div>
    <div><div class="stat-widget-num"><?= (int)$stats['services'] ?></div><div class="stat-widget-label">Services</div></div>
  </div>
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(56,189,248,.15);color:#38bdf8;"><i class="fas fa-envelope"></i></div>
    <div>
      <div class="stat-widget-num"><?= (int)$stats['contacts'] ?></div>
      <div class="stat-widget-label">Messages <?php if ($stats['unread']>0): ?><span class="badge-a badge-danger"><?= (int)$stats['unread'] ?> new</span><?php endif; ?></div>
    </div>
  </div>
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(245,158,11,.15);color:#f59e0b;"><i class="fas fa-briefcase"></i></div>
    <div>
      <div class="stat-widget-num"><?= (int)$stats['hire'] ?></div>
      <div class="stat-widget-label">Hire Requests <?php if ($stats['new_hire']>0): ?><span class="badge-a badge-warning"><?= (int)$stats['new_hire'] ?> new</span><?php endif; ?></div>
    </div>
  </div>
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(168,85,247,.15);color:#a855f7;"><i class="fas fa-bolt"></i></div>
    <div><div class="stat-widget-num"><?= (int)$stats['skills'] ?></div><div class="stat-widget-label">Skills Listed</div></div>
  </div>
  <div class="stat-widget">
    <div class="stat-widget-icon" style="background:rgba(240,147,251,.15);color:#f093fb;"><i class="fas fa-star"></i></div>
    <div><div class="stat-widget-num"><?= (int)$stats['testimonials'] ?></div><div class="stat-widget-label">Testimonials</div></div>
  </div>
</div>

<!-- Row: Chart + Quick Actions -->
<div style="display:grid;grid-template-columns:2fr 1fr;gap:20px;margin-bottom:20px;">
  <!-- Contact Chart -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3><i class="fas fa-chart-bar" style="color:#6C63FF;"></i> Contact Messages (Last 6 Months)</h3>
    </div>
    <div class="admin-card-body">
      <canvas id="contact-chart" height="80"></canvas>
    </div>
  </div>
  <!-- Quick Actions -->
  <div class="admin-card">
    <div class="admin-card-header"><h3><i class="fas fa-zap" style="color:#f59e0b;"></i> Quick Actions</h3></div>
    <div class="admin-card-body" style="display:flex;flex-direction:column;gap:8px;">
      <a href="<?= BASE_URL ?>/admin/projects.php?action=add"     class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-plus-circle" style="color:#6C63FF;"></i> Add Project</a>
      <a href="<?= BASE_URL ?>/admin/skills.php?action=add"       class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-plus-circle" style="color:#10b981;"></i> Add Skill</a>
      <a href="<?= BASE_URL ?>/admin/services.php?action=add"     class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-plus-circle" style="color:#38bdf8;"></i> Add Service</a>
      <a href="<?= BASE_URL ?>/admin/testimonials.php?action=add" class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-plus-circle" style="color:#f093fb;"></i> Add Testimonial</a>
      <a href="<?= BASE_URL ?>/admin/profile.php"                 class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-user-edit"   style="color:#a855f7;"></i> Edit Profile</a>
      <a href="<?= BASE_URL ?>/admin/settings.php"               class="btn-a btn-ghost-a" style="justify-content:flex-start;"><i class="fas fa-cog"         style="color:#64748b;"></i> Site Settings</a>
    </div>
  </div>
</div>

<!-- Row: Recent Contacts + Recent Hire -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
  <!-- Recent Contacts -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3><i class="fas fa-envelope" style="color:#38bdf8;"></i> Recent Messages</h3>
      <a href="<?= BASE_URL ?>/admin/contacts.php" class="btn-a btn-ghost-a btn-sm-a">View All</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Name</th><th>Subject</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recent_contacts as $c): ?>
          <tr>
            <td><strong><?= e($c['name']) ?></strong><br><small style="color:#64748B;"><?= e($c['email']) ?></small></td>
            <td style="max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= e($c['subject']) ?></td>
            <td style="font-size:.78rem;color:#64748B;"><?= date('d M', strtotime($c['created_at'])) ?></td>
            <td><?= $c['is_read'] ? '<span class="badge-a badge-success">Read</span>' : '<span class="badge-a badge-info">New</span>' ?></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recent_contacts)): ?>
          <tr><td colspan="4" style="text-align:center;color:#64748B;padding:30px;">No messages yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Recent Hire Requests -->
  <div class="admin-card">
    <div class="admin-card-header">
      <h3><i class="fas fa-briefcase" style="color:#f59e0b;"></i> Recent Hire Requests</h3>
      <a href="<?= BASE_URL ?>/admin/hire.php" class="btn-a btn-ghost-a btn-sm-a">View All</a>
    </div>
    <div class="admin-table-wrap">
      <table class="admin-table">
        <thead><tr><th>Client</th><th>Budget</th><th>Date</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recent_hire as $h): ?>
          <?php $badgeClass = ['new'=>'badge-info','reviewing'=>'badge-purple','in_progress'=>'badge-warning','completed'=>'badge-success','rejected'=>'badge-danger'][$h['status']] ?? 'badge-info'; ?>
          <tr>
            <td><strong><?= e($h['name']) ?></strong><br><small style="color:#64748B;"><?= e($h['email']) ?></small></td>
            <td style="font-size:.85rem;"><?= e($h['budget']) ?></td>
            <td style="font-size:.78rem;color:#64748B;"><?= date('d M', strtotime($h['created_at'])) ?></td>
            <td><span class="badge-a <?= $badgeClass ?>"><?= e(str_replace('_',' ',ucfirst($h['status']))) ?></span></td>
          </tr>
          <?php endforeach; ?>
          <?php if (empty($recent_hire)): ?>
          <tr><td colspan="4" style="text-align:center;color:#64748B;padding:30px;">No hire requests yet.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
// Contact Chart
const monthlyData = <?= json_encode(array_values($monthly)) ?>;
const labels  = monthlyData.map(r => r.month);
const values  = monthlyData.map(r => parseInt(r.cnt));
const ctx     = document.getElementById('contact-chart').getContext('2d');
new Chart(ctx, {
  type: 'bar',
  data: {
    labels,
    datasets: [{
      label: 'Messages',
      data: values,
      backgroundColor: 'rgba(108,99,255,0.30)',
      borderColor:     '#6C63FF',
      borderWidth: 2,
      borderRadius: 6,
    }],
  },
  options: {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { color:'rgba(255,255,255,.05)' }, ticks:{color:'#64748B'} },
      y: { grid: { color:'rgba(255,255,255,.05)' }, ticks:{color:'#64748B', precision:0} },
    },
  },
});
</script>

<?php admin_footer(); ?>
