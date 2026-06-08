<?php
/**
 * Luxora Portfolio — Skills Page
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo  = db();
$prof = $pdo->query('SELECT name FROM profile LIMIT 1')->fetch();

// Group skills by category
$allSkills = $pdo->query('SELECT * FROM skills WHERE status=1 ORDER BY sort_order ASC')->fetchAll();
$grouped   = [];
foreach ($allSkills as $sk) {
    $grouped[$sk['category']][] = $sk;
}
$categories = array_keys($grouped);
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Skills | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Technical skills and expertise of <?= e($prof['name'] ?? SITE_OWNER) ?> — Frontend, Backend, Databases, Tools, and Design.">
  <link rel="canonical" href="<?= BASE_URL ?>/skills.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    .skill-card {
      background:var(--bg-glass); border:1px solid var(--border-color);
      border-radius:var(--radius-lg); padding:var(--space-lg);
      backdrop-filter:var(--blur-sm); transition:all var(--transition-base);
      display:flex; flex-direction:column; align-items:center; text-align:center;
      gap:12px;
    }
    .skill-card:hover {
      border-color:var(--border-accent); box-shadow:var(--shadow-glow);
      transform:translateY(-6px);
    }
    .skill-icon {
      width:60px;height:60px; border-radius:var(--radius-md);
      background:var(--gradient-card); display:flex; align-items:center;
      justify-content:center; font-size:2.2rem; transition:transform var(--transition-base);
    }
    .skill-card:hover .skill-icon { transform:scale(1.15) rotate(-5deg); }
    .skill-name { font-weight:700; font-size:1rem; }
    .skill-level-bar {
      width:100%; height:6px; background:var(--border-color);
      border-radius:var(--radius-full); overflow:hidden; margin-top:4px;
    }
    .skill-level-fill {
      height:100%; border-radius:var(--radius-full);
      background:var(--gradient-text); width:0;
      transition:width 1.5s cubic-bezier(.4,0,.2,1);
    }
    .skill-percent { font-size:.8rem; color:var(--accent-primary); font-weight:600; }
    .category-section { margin-bottom:var(--space-xl); }
    .category-header {
      display:flex; align-items:center; gap:12px;
      margin-bottom:var(--space-lg); padding-bottom:12px;
      border-bottom:1px solid var(--border-color);
    }
    .category-icon {
      width:42px;height:42px;border-radius:var(--radius-md);
      display:flex; align-items:center; justify-content:center;
      font-size:1.1rem; color:#fff;
    }
    .category-title { font-size:1.2rem; font-weight:700; }
    .category-count  { font-size:.8rem; color:var(--text-muted); font-weight:500; }

    @media (max-width: 768px) {
      .skill-card  { padding: var(--space-md) 10px; gap: 8px; }
      .skill-icon  { width: 48px; height: 48px; font-size: 1.8rem; }
      .skill-name  { font-size: 0.82rem; }
      .skill-percent { font-size: 0.72rem; }
      .category-header { margin-bottom: var(--space-md); }
      .category-icon { width: 36px; height: 36px; font-size: 0.95rem; }
      .category-title { font-size: 1rem; }
      .category-section { margin-bottom: var(--space-lg); }
    }
    @media (max-width: 480px) {
      .skill-card  { padding: 12px 6px; gap: 6px; }
      .skill-icon  { width: 40px; height: 40px; font-size: 1.5rem; }
      .skill-name  { font-size: 0.75rem; }
    }
  </style>
</head>
<body>
<div id="page-loader" aria-hidden="true"><div class="loader-logo">Imtiyaz Ahamed</div><div class="loader-bar-wrap"><div class="loader-bar"></div></div></div>
<div class="custom-cursor" aria-hidden="true"></div>
<div class="cursor-follower" aria-hidden="true"></div>

<!-- NAVBAR -->
<header>
  <nav class="navbar"><div class="container"><div class="navbar-inner">
    <a href="<?= BASE_URL ?>/index.php" class="navbar-logo">&lt;IA /&gt;</a>
    <div class="navbar-links">
      <a href="<?= BASE_URL ?>/index.php">Home</a>
      <a href="<?= BASE_URL ?>/about.php">About</a>
      <a href="<?= BASE_URL ?>/skills.php" class="active">Skills</a>
      <a href="<?= BASE_URL ?>/services.php">Services</a>
      <a href="<?= BASE_URL ?>/projects.php">Projects</a>
      <a href="<?= BASE_URL ?>/blogs.php">Blog</a>
      <a href="<?= BASE_URL ?>/contact.php">Contact</a>
    </div>
    <div class="navbar-actions">
      <button class="theme-toggle" aria-label="Toggle theme"><i class="fas fa-sun"></i></button>
      <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-sm"><i class="fas fa-handshake"></i> Hire Me</a>
      <button class="hamburger" id="hamburger-btn" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div></div></nav>
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?= BASE_URL ?>/index.php">🏠 Home</a>
    <a href="<?= BASE_URL ?>/about.php">👤 About</a>
    <a href="<?= BASE_URL ?>/skills.php" class="active">⚡ Skills</a>
    <a href="<?= BASE_URL ?>/services.php">🛠️ Services</a>
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="background:var(--bg-secondary);border-bottom:1px solid var(--border-color);">
  <div class="blob blob-1" aria-hidden="true" style="top:-200px;left:-100px;opacity:.07;"></div>
  <div class="container">
    <span class="section-badge"><i class="fas fa-bolt"></i> My Expertise</span>
    <h1>Skills & <span class="gradient-text">Technologies</span></h1>
    <p>A comprehensive overview of my technical proficiency across the full stack.</p>
  </div>
</div>

<!-- FILTER TABS -->
<div class="container" style="padding-top: var(--space-xl); padding-bottom: var(--space-md);">
  <div class="filter-tabs" id="skill-filter-tabs" data-target="#skills-container">
    <button class="filter-tab active" data-filter="all" id="filter-all">All Skills</button>
    <?php foreach ($categories as $cat): ?>
    <button class="filter-tab" data-filter="<?= e($cat) ?>" id="filter-<?= e($cat) ?>">
      <?= e(ucfirst($cat)) ?>
    </button>
    <?php endforeach; ?>
  </div>
</div>

<!-- SKILLS GRID -->
<section style="padding-bottom: var(--space-3xl);">
  <div class="container" id="skills-container">
    <?php
    $catIcons = [
      'frontend' => ['icon'=>'fas fa-laptop-code','color'=>'linear-gradient(135deg,#6C63FF,#a855f7)'],
      'backend'  => ['icon'=>'fas fa-server',     'color'=>'linear-gradient(135deg,#10b981,#059669)'],
      'database' => ['icon'=>'fas fa-database',   'color'=>'linear-gradient(135deg,#6366F1,#4F46E5)'],
      'tools'    => ['icon'=>'fas fa-tools',       'color'=>'linear-gradient(135deg,#38bdf8,#0ea5e9)'],
      'design'   => ['icon'=>'fas fa-palette',     'color'=>'linear-gradient(135deg,#f093fb,#f5576c)'],
      'other'    => ['icon'=>'fas fa-star',         'color'=>'linear-gradient(135deg,#a18cd1,#fbc2eb)'],
    ];
    foreach ($grouped as $category => $skills): ?>
    <div class="category-section" data-category="<?= e($category) ?>">
      <div class="category-header">
        <div class="category-icon" style="background:<?= $catIcons[$category]['color'] ?? 'var(--gradient-cta)' ?>;">
          <i class="<?= $catIcons[$category]['icon'] ?? 'fas fa-code' ?>"></i>
        </div>
        <div>
          <div class="category-title"><?= e(ucfirst($category)) ?></div>
          <div class="category-count"><?= count($skills) ?> skills</div>
        </div>
      </div>
      <div class="skills-grid">
        <?php foreach ($skills as $sk): ?>
        <div class="skill-card tilt-card" data-category="<?= e($category) ?>">
          <div class="skill-icon">
            <?php if (str_starts_with($sk['icon'] ?? '', 'devicon')): ?>
              <i class="<?= e($sk['icon']) ?>" style="color:<?= e($sk['color']) ?>;"></i>
            <?php elseif (!empty($sk['icon'])): ?>
              <i class="<?= e($sk['icon']) ?>" style="color:<?= e($sk['color']) ?>;"></i>
            <?php else: ?>
              <i class="fas fa-code" style="color:var(--accent-primary);"></i>
            <?php endif; ?>
          </div>
          <div class="skill-name"><?= e($sk['name']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- CTA -->
<section class="section-sm" style="background:var(--bg-secondary);border-top:1px solid var(--border-color);">
  <div class="container container-narrow text-center">
    <h2 style="margin-bottom:12px;">Want to work with these <span class="gradient-text">technologies?</span></h2>
    <p style="margin-bottom:28px;">Let's build something extraordinary together.</p>
    <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-lg"><i class="fas fa-rocket"></i> Start a Project</a>
  </div>
</section>

<?php require_once 'includes/frontend_footer.php'; ?>

<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<script>
// Skill bar animation on scroll
document.addEventListener('DOMContentLoaded', () => {
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (!e.isIntersecting) return;
      const fill = e.target;
      fill.style.width = fill.dataset.level + '%';
      obs.unobserve(fill);
    });
  }, { threshold: 0.3 });
  document.querySelectorAll('.skill-level-fill').forEach(el => obs.observe(el));

  // Filter tabs
  const tabs = document.querySelectorAll('#skill-filter-tabs .filter-tab');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const filter = tab.dataset.filter;
      document.querySelectorAll('.category-section').forEach(sec => {
        sec.style.display = (filter === 'all' || sec.dataset.category === filter) ? '' : 'none';
      });
    });
  });
});
</script>
</body>
</html>
