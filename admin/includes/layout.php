<?php
/**
 * Admin — Shared layout helper
 * Include at top of every admin page after auth check
 */

function admin_header(string $page_title, string $active_nav): void {
    global $pdo;
    $unread_contacts = $pdo->query('SELECT COUNT(*) FROM contacts WHERE is_read=0')->fetchColumn();
    $new_hire        = $pdo->query("SELECT COUNT(*) FROM hire_requests WHERE status='new'")->fetchColumn();
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width,initial-scale=1.0">
      <title><?= e($page_title) ?> | Admin — <?= SITE_NAME ?></title>
      <meta name="robots" content="noindex, nofollow">
      <link rel="stylesheet" href="<?= BASE_URL ?>/admin/assets/admin.css">
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
      <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    </head>
    <body>
    <div class="admin-layout">
      <!-- SIDEBAR -->
      <aside class="admin-sidebar" id="admin-sidebar">
        <div class="sidebar-logo">&lt;IA /&gt; Admin</div>
        <nav class="sidebar-nav">
          <div class="nav-label">Main</div>
          <a href="<?= BASE_URL ?>/admin/index.php" class="nav-item <?= $active_nav==='dashboard'?'active':'' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

          <div class="nav-label">Content</div>
          <a href="<?= BASE_URL ?>/admin/profile.php"      class="nav-item <?= $active_nav==='profile'?'active':'' ?>"><i class="fas fa-user-circle"></i> Profile</a>
          <a href="<?= BASE_URL ?>/admin/sections.php"     class="nav-item <?= $active_nav==='sections'?'active':'' ?>"><i class="fas fa-heading"></i> Homepage Sections</a>
          <a href="<?= BASE_URL ?>/admin/about_page.php"   class="nav-item <?= $active_nav==='about_page'?'active':'' ?>"><i class="fas fa-address-card"></i> About Page Content</a>
          <a href="<?= BASE_URL ?>/admin/projects.php"     class="nav-item <?= $active_nav==='projects'?'active':'' ?>"><i class="fas fa-layer-group"></i> Projects</a>
          <a href="<?= BASE_URL ?>/admin/skills.php"       class="nav-item <?= $active_nav==='skills'?'active':'' ?>"><i class="fas fa-bolt"></i> Skills</a>
          <a href="<?= BASE_URL ?>/admin/services.php"     class="nav-item <?= $active_nav==='services'?'active':'' ?>"><i class="fas fa-tools"></i> Services</a>
          <a href="<?= BASE_URL ?>/admin/testimonials.php" class="nav-item <?= $active_nav==='testimonials'?'active':'' ?>"><i class="fas fa-quote-right"></i> Testimonials</a>
          <a href="<?= BASE_URL ?>/admin/blogs.php"        class="nav-item <?= $active_nav==='blogs'?'active':'' ?>"><i class="fas fa-pen-nib"></i> Blog Posts</a>

          <div class="nav-label">Inquiries</div>
          <a href="<?= BASE_URL ?>/admin/contacts.php" class="nav-item <?= $active_nav==='contacts'?'active':'' ?>">
            <i class="fas fa-envelope"></i> Contacts
            <?php if ($unread_contacts > 0): ?><span class="badge-count"><?= (int)$unread_contacts ?></span><?php endif; ?>
          </a>
          <a href="<?= BASE_URL ?>/admin/hire.php" class="nav-item <?= $active_nav==='hire'?'active':'' ?>">
            <i class="fas fa-briefcase"></i> Hire Requests
            <?php if ($new_hire > 0): ?><span class="badge-count"><?= (int)$new_hire ?></span><?php endif; ?>
          </a>

          <div class="nav-label">System</div>
          <a href="<?= BASE_URL ?>/admin/settings.php" class="nav-item <?= $active_nav==='settings'?'active':'' ?>"><i class="fas fa-cog"></i> Settings</a>
          <a href="<?= BASE_URL ?>/index.php" class="nav-item" target="_blank"><i class="fas fa-external-link-alt"></i> View Site</a>
        </nav>
        <div class="sidebar-footer">
          <div class="admin-user">
            <div class="admin-avatar"><?= strtoupper(substr($_SESSION['admin_username']??'A',0,1)) ?></div>
            <div><div class="admin-name"><?= e($_SESSION['admin_username'] ?? 'Admin') ?></div><div class="admin-role">Super Admin</div></div>
          </div>
          <a href="<?= BASE_URL ?>/admin/logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </aside>

      <!-- MAIN -->
      <main class="admin-main">
        <header class="admin-header">
          <div style="display:flex;align-items:center;gap:12px;">
            <button id="sidebar-toggle" style="background:none;border:none;color:var(--admin-text);cursor:pointer;font-size:1.1rem;display:none;" aria-label="Toggle sidebar">
              <i class="fas fa-bars"></i>
            </button>
            <div class="admin-header-title"><?= e($page_title) ?></div>
          </div>
          <div class="admin-header-actions">
            <span style="font-size:.8rem;color:var(--admin-muted);"><?= date('D, d M Y') ?></span>
            <a href="<?= BASE_URL ?>/admin/contacts.php" style="position:relative;color:var(--admin-muted)">
              <i class="fas fa-bell" style="font-size:1.1rem;"></i>
              <?php if ($unread_contacts > 0): ?>
              <span style="position:absolute;top:-4px;right:-4px;width:16px;height:16px;background:var(--danger);border-radius:50%;font-size:.6rem;display:flex;align-items:center;justify-content:center;color:#fff;"><?= (int)$unread_contacts ?></span>
              <?php endif; ?>
            </a>
          </div>
        </header>
        <div class="admin-content">
    <?php
}

function admin_footer(): void {
    ?>
        </div><!-- /admin-content -->
      </main>
    </div><!-- /admin-layout -->
    <script src="<?= BASE_URL ?>/admin/assets/admin.js"></script>
    </body>
    </html>
    <?php
}
