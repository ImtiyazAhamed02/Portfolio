<?php
/**
 * Luxora Portfolio — Services Page
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo      = db();
$prof     = $pdo->query('SELECT name FROM profile LIMIT 1')->fetch();
$services = $pdo->query('SELECT * FROM services WHERE status=1 ORDER BY sort_order ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Services | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Professional web development services offered by <?= e($prof['name'] ?? SITE_OWNER) ?> — Web Development, UI/UX Design, API Integration, and more.">
  <link rel="canonical" href="<?= BASE_URL ?>/services.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    /* Flip Card Overrides */
    .flip-card-front .svc-icon {
      width:70px;height:70px;border-radius:var(--radius-lg);
      display:flex;align-items:center;justify-content:center;
      font-size:2rem;color:#fff;margin-bottom:16px;
    }
    .flip-card-front h3 { margin-bottom:8px; font-size:1.15rem; }
    .flip-card-front p  { font-size:.88rem; color:var(--text-secondary); }
    .flip-card-front .svc-price {
      margin-top:auto; padding-top:16px;
      font-size:.85rem; font-weight:700; color:var(--accent-primary);
      border-top:1px solid var(--border-color); width:100%;
      text-align:center; padding-top:12px; margin-top:16px;
    }
    .flip-card-back { gap:8px; }
    .flip-card-back h3 { font-size:1rem; margin-bottom:4px; }
    .back-features { list-style:none; width:100%; text-align:left; }
    .back-features li {
      font-size:.85rem; padding:6px 0; border-bottom:1px solid rgba(255,255,255,.07);
      display:flex; align-items:center; gap:8px; color:var(--text-secondary);
    }
    .back-features li:last-child { border-bottom:none; }
    .back-features li i { color:var(--accent-success); font-size:.75rem; flex-shrink:0; }
    .flip-hint {
      position:absolute; bottom:12px; right:14px;
      font-size:.7rem; color:var(--text-muted); font-weight:500;
      display:flex; align-items:center; gap:4px;
    }
    /* Process section */
    .process-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:var(--space-lg); }
    .process-card {
      background:var(--bg-glass); border:1px solid var(--border-color);
      border-radius:var(--radius-lg); padding:var(--space-lg); text-align:center;
      backdrop-filter:var(--blur-sm); transition:all var(--transition-base); position:relative;
    }
    .process-card:hover { border-color:var(--border-accent); box-shadow:var(--shadow-glow); transform:translateY(-5px); }
    .process-num {
      position:absolute; top:-16px; left:50%; transform:translateX(-50%);
      width:32px;height:32px;border-radius:50%;background:var(--gradient-cta);
      color:#fff;font-weight:800;font-size:.9rem;display:flex;align-items:center;justify-content:center;
    }
    .process-icon { font-size:2rem; color:var(--accent-primary); margin:var(--space-sm) 0 12px; }
    .process-card h4 { margin-bottom:6px; font-size:1rem; }
    .process-card p  { font-size:.85rem; }

    /* ── Flip card base (from animations.css) ── */
    .flip-card { perspective: 1000px; height: 320px; }
    .flip-card-inner {
      position: relative; width: 100%; height: 100%;
      transition: transform 0.7s cubic-bezier(.4,0,.2,1);
      transform-style: preserve-3d;
    }
    .flip-card:hover .flip-card-inner { transform: rotateY(180deg); }
    .flip-card.flipped .flip-card-inner { transform: rotateY(180deg); }
    .flip-card-front, .flip-card-back {
      position: absolute; inset: 0;
      backface-visibility: hidden; -webkit-backface-visibility: hidden;
      border-radius: var(--radius-lg);
      background: var(--bg-glass); border: 1px solid var(--border-color);
      backdrop-filter: var(--blur-sm);
      display: flex; flex-direction: column;
      align-items: center; padding: var(--space-lg);
      transition: border-color var(--transition-base);
    }
    .flip-card-back { transform: rotateY(180deg); }
    .flip-card:hover .flip-card-front,
    .flip-card.flipped .flip-card-front { border-color: var(--border-accent); }
    .flip-card:hover .flip-card-back,
    .flip-card.flipped .flip-card-back { border-color: var(--border-accent); box-shadow: var(--shadow-glow); }

    /* ── Mobile overrides ── */
    @media (max-width: 768px) {
      .flip-card { height: auto; perspective: none; }
      .flip-card-inner { transform: none !important; transform-style: flat; transition: none; }
      .flip-card-front { position: relative; transform: none; border-radius: var(--radius-lg) var(--radius-lg) 0 0; border-bottom: none; }
      .flip-card-back  { position: relative; transform: none; border-radius: 0 0 var(--radius-lg) var(--radius-lg); }
      .flip-card-front, .flip-card-back { backface-visibility: visible; -webkit-backface-visibility: visible; }
      .flip-hint { display: none; }
      .process-grid { grid-template-columns: 1fr 1fr; gap: var(--space-md); }
      .process-card { padding: var(--space-md) var(--space-sm); padding-top: 28px; }
      .process-num  { width: 28px; height: 28px; font-size: 0.8rem; }
      .process-icon { font-size: 1.6rem; margin: var(--space-xs) 0 8px; }
      .process-card h4 { font-size: 0.9rem; }
      .process-card p  { font-size: 0.78rem; }
    }
    @media (max-width: 480px) {
      .process-grid { grid-template-columns: 1fr; gap: 24px; }
      .process-card { padding: var(--space-md); padding-top: 28px; }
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
      <a href="<?= BASE_URL ?>/skills.php">Skills</a>
      <a href="<?= BASE_URL ?>/services.php" class="active">Services</a>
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
    <a href="<?= BASE_URL ?>/skills.php">⚡ Skills</a>
    <a href="<?= BASE_URL ?>/services.php" class="active">🛠️ Services</a>
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="background:var(--bg-secondary);border-bottom:1px solid var(--border-color);">
  <div class="blob blob-2" aria-hidden="true" style="bottom:-200px;right:-100px;opacity:.07;"></div>
  <div class="container">
    <span class="section-badge"><i class="fas fa-tools"></i> What I Offer</span>
    <h1>Services & <span class="gradient-text">Expertise</span></h1>
    <p>Professional solutions tailored to bring your digital vision to life. Hover cards to flip for details!</p>
  </div>
</div>

<!-- SERVICES GRID -->
<section class="section">
  <div class="container">
    <div class="services-grid">
      <?php foreach ($services as $svc):
        $features = [];
        if ($svc['features']) { try { $features = json_decode($svc['features'], true) ?? []; } catch(Exception $e) {} }
      ?>
      <div class="flip-card" id="service-<?= (int)$svc['id'] ?>">
        <div class="flip-card-inner">
          <!-- Front -->
          <div class="flip-card-front">
            <div class="svc-icon" style="background:<?= e($svc['color_gradient']) ?>;">
              <i class="<?= e($svc['icon']) ?>"></i>
            </div>
            <h3><?= e($svc['title']) ?></h3>
            <p><?= e($svc['description']) ?></p>
            <div class="flip-hint"><i class="fas fa-sync-alt"></i> Hover to flip</div>
          </div>
          <!-- Back -->
          <div class="flip-card-back">
            <div class="svc-icon" style="background:<?= e($svc['color_gradient']) ?>;">
              <i class="<?= e($svc['icon']) ?>"></i>
            </div>
            <h3><?= e($svc['title']) ?></h3>
            <?php if (!empty($features)): ?>
            <ul class="back-features">
              <?php foreach ($features as $f): ?>
              <li><i class="fas fa-check-circle"></i><?= e($f) ?></li>
              <?php endforeach; ?>
            </ul>
            <?php endif; ?>
            <a href="<?= BASE_URL ?>/hire.php?service=<?= urlencode($svc['title']) ?>" class="btn btn-primary btn-sm" style="margin-top:auto;width:100%;justify-content:center;">
              <i class="fas fa-paper-plane"></i> Get This Service
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="section-sm" style="background:var(--bg-secondary);border-top:1px solid var(--border-color);">
  <div class="container">
    <div class="section-header">
      <span class="section-badge"><i class="fas fa-sitemap"></i> How I Work</span>
      <h2 class="section-title">My <span class="gradient-text">Process</span></h2>
      <p class="section-subtitle">A streamlined workflow to deliver excellent results on time.</p>
    </div>
    <div class="process-grid">
      <div class="process-card">
        <div class="process-num">1</div>
        <i class="fas fa-comments process-icon"></i>
        <h4>Discovery</h4>
        <p>We start with a deep discussion about your vision, goals, and requirements.</p>
      </div>
      <div class="process-card">
        <div class="process-num">2</div>
        <i class="fas fa-pencil-ruler process-icon"></i>
        <h4>Planning</h4>
        <p>I create a detailed roadmap, architecture plan, and timeline for your project.</p>
      </div>
      <div class="process-card">
        <div class="process-num">3</div>
        <i class="fas fa-code process-icon"></i>
        <h4>Development</h4>
        <p>Agile development with regular updates and feedback loops throughout the build.</p>
      </div>
      <div class="process-card">
        <div class="process-num">4</div>
        <i class="fas fa-rocket process-icon"></i>
        <h4>Launch</h4>
        <p>Thorough testing, optimization, and seamless deployment to production.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-sm">
  <div class="container container-narrow">
    <div class="cta-section">
      <h2>Ready to get <span class="gradient-text">started?</span></h2>
      <p>Let's discuss your project and create something extraordinary together.</p>
      <div class="cta-buttons">
        <a href="<?= BASE_URL ?>/hire.php"    class="btn btn-primary btn-lg"><i class="fas fa-handshake"></i> Hire Me Now</a>
        <a href="<?= BASE_URL ?>/contact.php" class="btn btn-outline btn-lg"><i class="fas fa-envelope"></i> Ask a Question</a>
      </div>
    </div>
  </div>
</section>

<?php require_once 'includes/frontend_footer.php'; ?>
<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
</body>
</html>
