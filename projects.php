<?php
/**
 * Luxora Portfolio — Projects Page
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo      = db();
$prof     = $pdo->query('SELECT name FROM profile LIMIT 1')->fetch();
$projects = $pdo->query('SELECT * FROM projects WHERE status=1 ORDER BY featured DESC, sort_order ASC')->fetchAll();

// Unique categories
$cats = array_unique(array_column($projects, 'category'));
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Projects | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Portfolio of projects by <?= e($prof['name'] ?? SITE_OWNER) ?> — web apps, e-commerce, tools, and more.">
  <link rel="canonical" href="<?= BASE_URL ?>/projects.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    /* ── Reference-Style Project Cards ───────────────────── */
    .swiper-slide { height: auto; display: flex; align-items: stretch; }

    .project-card {
      width: 100%;
      border-radius: 28px;
      overflow: hidden;
      background: linear-gradient(175deg, #0f0d18 0%, #0a0815 55%, #0f0c24 100%);
      box-shadow:
        0 0 0 1px rgba(139, 92, 246, 0.10),
        0 8px 40px rgba(0, 0, 0, 0.8),
        0 0 60px rgba(139, 92, 246, 0.06);
      display: flex;
      flex-direction: column;
      position: relative;
      cursor: pointer;
      transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.45s ease;
    }

    /* Purple radial orb behind everything — shifted down-right */
    .project-card::before {
      content: '';
      position: absolute;
      bottom: -15%;
      left: 60%;
      transform: translateX(-50%);
      width: 120%;
      height: 380px;
      background: radial-gradient(ellipse at center,
        rgba(139, 92, 246, 0.55) 0%,
        rgba(109, 40, 217, 0.28) 45%,
        transparent 75%);
      pointer-events: none;
      z-index: 0;
    }

    /* Featured card — glowing purple border */
    .project-card.featured-card {
      box-shadow:
        0 0 0 1px rgba(139, 92, 246, 0.45),
        0 8px 40px rgba(0, 0, 0, 0.8),
        0 0 60px rgba(139, 92, 246, 0.20),
        inset 0 0 0 1px rgba(139, 92, 246, 0.15);
      border-left: 3px solid rgba(139, 92, 246, 0.75);
    }
    .project-card.featured-card::after {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 2px;
      background: linear-gradient(90deg, rgba(139,92,246,0.9), transparent);
      border-radius: 28px 28px 0 0;
      z-index: 3;
    }

    .project-card:hover {
      transform: scale(1.03) translateY(-6px);
      box-shadow:
        0 0 0 1px rgba(139, 92, 246, 0.30),
        0 16px 60px rgba(0, 0, 0, 0.9),
        0 0 100px rgba(139, 92, 246, 0.22),
        0 0 200px rgba(109, 40, 217, 0.10);
    }

    /* Header row */
    .pc-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 32px 32px 0;
      flex-shrink: 0;
      position: relative;
      z-index: 2;
    }

    .pc-index {
      font-family: var(--font-display);
      font-size: 4.5rem;
      font-weight: 700;
      color: #fff;
      line-height: 1;
      letter-spacing: -2px;
    }

    .pc-category {
      font-family: var(--font-display);
      font-size: 1.1rem;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.85);
    }

    /* Body */
    .pc-body {
      padding: 22px 32px 12px;
      flex: 1;
      position: relative;
      z-index: 2;
    }

    .pc-title {
      font-family: var(--font-display);
      font-size: 2rem;
      font-weight: 700;
      color: #fff;
      margin: 0 0 14px;
      line-height: 1.2;
      transition: color 0.3s ease;
    }

    .project-card:hover .pc-title { color: rgba(196, 181, 253, 1); }

    .pc-tech-label {
      font-size: 0.87rem;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.55);
      margin-bottom: 5px;
    }

    .pc-tech-list {
      font-size: 0.9rem;
      color: rgba(196, 181, 253, 0.65);
      line-height: 1.5;
    }

    /* ── Featured Badge Pill ── */
    .pc-featured-badge {
      background: rgba(139, 92, 246, 0.18);
      color: #c4b5fd;
      border: 1px solid rgba(139, 92, 246, 0.45);
      padding: 3px 10px;
      border-radius: 20px;
      font-size: 0.65rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      white-space: nowrap;
    }
    .pc-featured-badge i { font-size: 0.6rem; }

    /* Image */
    .pc-image-wrap {
      position: relative;
      margin: 20px;
      height: 240px;
      border-radius: 20px;
      overflow: hidden;
      background: #07050f;
      z-index: 2;
    }

    .pc-image-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.6s ease;
      opacity: 0.80;
      display: block;
    }

    .project-card:hover .pc-image-wrap img { transform: scale(1.05); opacity: 1; }

    .pc-arrow {
      position: absolute;
      top: 14px;
      right: 14px;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: rgba(139, 92, 246, 0.15);
      border: 1px solid rgba(139, 92, 246, 0.35);
      backdrop-filter: blur(8px);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1rem;
      text-decoration: none;
      transition: all 0.3s ease;
      z-index: 5;
    }

    .project-card:hover .pc-arrow {
      background: var(--accent-primary);
      color: #000;
      border-color: transparent;
      box-shadow: 0 0 20px rgba(139, 92, 246, 0.6);
    }

    /* Swiper featured: taller image */
    .featured-swiper .pc-image-wrap { height: 260px; }
    .featured-swiper .pc-index { font-size: 3.8rem; }
    .featured-swiper .pc-title { font-size: 1.4rem; }

    /* Projects grid */
    .projects-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 28px;
    }

    /* Featured Swiper wrapper */
    .featured-swiper-wrap { 
      position: relative; 
      padding: 30px 0; 
      margin: 0 auto;
      max-width: 1300px;
    }
    .swiper-continuous .swiper-wrapper {
      transition-timing-function: linear !important;
    }
    .featured-swiper {
      padding: 40px 15px !important;
      overflow: hidden;
    }
    .featured-swiper .swiper-wrapper { align-items: stretch; }
    .featured-swiper .swiper-slide {
      height: auto;
    }
    /* Nav buttons */
    .swiper-button-next,
    .swiper-button-prev {
      color: var(--accent-primary);
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 50%;
      width: 54px;
      height: 54px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 10;
      transition: all var(--transition-base);
    }
    .swiper-button-next:hover,
    .swiper-button-prev:hover {
      background: var(--accent-primary);
      color: #050510;
      border-color: var(--accent-primary);
      box-shadow: 0 0 25px rgba(var(--accent-primary-rgb), 0.80), 0 0 50px rgba(var(--accent-primary-rgb), 0.40);
    }
    .swiper-button-next::after,
    .swiper-button-prev::after { font-size: 1.3rem; font-weight:800; }
    .swiper-button-prev { left: 10px; }
    .swiper-button-next { right: 10px; }

    /* ── Mobile Overrides ── */
    @media (max-width: 768px) {
      /* Single column grid with more side breathing room */
      .projects-grid {
        grid-template-columns: 1fr;
        gap: 24px;
        padding: 0 12px;
      }

      /* Reduce width slightly and center */
      .project-card {
        border-radius: 24px;
        width: 96%;
        margin: 0 auto;
      }

      /* Header: bigger number, right-side category + badge stacked */
      .pc-header { padding: 22px 22px 0; }
      .pc-index  { font-size: 3.5rem; letter-spacing: -2px; }
      .pc-category { font-size: 0.85rem; font-weight: 600; color: rgba(255,255,255,0.75); }

      /* Body */
      .pc-body   { padding: 16px 22px 12px; }
      .pc-title  { font-size: 1.45rem; margin-bottom: 10px; }
      .pc-tech-label { font-size: 0.78rem; }
      .pc-tech-list  { font-size: 0.82rem; line-height: 1.5; }

      /* Taller image for premium look */
      .pc-image-wrap { height: 220px; margin: 14px; border-radius: 16px; }

      /* Featured card glow on mobile */
      .project-card.featured-card {
        box-shadow:
          0 0 0 1px rgba(139, 92, 246, 0.50),
          0 8px 32px rgba(0, 0, 0, 0.85),
          0 0 40px rgba(139, 92, 246, 0.18);
        border-left: 3px solid rgba(139, 92, 246, 0.85);
      }

      /* Filter tabs scroll horizontally */
      .filter-tabs { flex-wrap: nowrap; overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 6px; scrollbar-width: none; }
      .filter-tabs::-webkit-scrollbar { display: none; }
      .filter-tab { flex-shrink: 0; }

      /* Hide nav arrows on mobile — use pagination dots */
      .featured-swiper-wrap .swiper-button-next,
      .featured-swiper-wrap .swiper-button-prev { display: none; }
      /* Full-width swiper on mobile */
      .featured-swiper { padding: 20px 0 52px !important; }
      /* Pill-style pagination dots */
      .swiper-pagination { bottom: 10px !important; }
      .swiper-pagination-bullet {
        width: 8px; height: 8px;
        background: rgba(139,92,246,0.45);
        opacity: 1;
        transition: all 0.3s ease;
        border-radius: 4px;
      }
      .swiper-pagination-bullet-active {
        background: #8b5cf6;
        width: 22px;
        border-radius: 4px;
      }
    }

    @media (max-width: 480px) {
      .pc-index  { font-size: 2.8rem; }
      .pc-title  { font-size: 1.25rem; }
      .pc-image-wrap { height: 190px; margin: 10px; border-radius: 14px; }
      .project-card { border-radius: 20px; }
      .pc-featured-badge { font-size: 0.6rem; padding: 2px 8px; }
    }
  </style>
</head>
<body>
<div id="page-loader" aria-hidden="true"><div class="loader-logo">Imtiyaz Ahamed</div><div class="loader-bar-wrap"><div class="loader-bar"></div></div></div>
<div class="custom-cursor" aria-hidden="true"></div>
<div class="cursor-follower" aria-hidden="true"></div>
<div id="tsparticles" aria-hidden="true" style="position:fixed;inset:0;z-index:0;pointer-events:none;"></div>

<!-- NAVBAR -->
<header>
  <nav class="navbar"><div class="container"><div class="navbar-inner">
    <a href="<?= BASE_URL ?>/index.php" class="navbar-logo">&lt;IA /&gt;</a>
    <div class="navbar-links">
      <a href="<?= BASE_URL ?>/index.php">Home</a>
      <a href="<?= BASE_URL ?>/about.php">About</a>
      <a href="<?= BASE_URL ?>/skills.php">Skills</a>
      <a href="<?= BASE_URL ?>/services.php">Services</a>
      <a href="<?= BASE_URL ?>/projects.php" class="active">Projects</a>
      <a href="<?= BASE_URL ?>/contact.php">Contact</a>
    </div>
    <div class="navbar-actions">
      <button class="theme-toggle" aria-label="Toggle theme"><i class="fas fa-sun"></i></button>
      <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-sm"><i class="fas fa-handshake"></i> Hire Me</a>
      <button class="hamburger" id="hamburger-btn" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div></div></nav>
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?= BASE_URL ?>/index.php">🏠 Home</a><a href="<?= BASE_URL ?>/about.php">👤 About</a>
    <a href="<?= BASE_URL ?>/skills.php">⚡ Skills</a><a href="<?= BASE_URL ?>/services.php">🛠️ Services</a>
    <a href="<?= BASE_URL ?>/projects.php" class="active">💼 Projects</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a><a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="border-bottom:1px solid var(--border-color);">
  <div class="blob blob-1" aria-hidden="true" style="top:-200px;left:-100px;opacity:.07;"></div>
  <div class="container">
    <span class="section-badge"><i class="fas fa-th-large"></i> Portfolio</span>
    <h1>My <span class="gradient-text">Projects</span></h1>
    <p>A showcase of my best work spanning web development, design, and creative technology.</p>
  </div>
</div>

<!-- FEATURED SWIPER -->
<?php $featured = array_filter($projects, fn($p) => $p['featured']); ?>
<?php if (!empty($featured)): ?>
<section class="section-sm" style="border-bottom:1px solid var(--border-color);">
  <div class="container">
    <div class="section-header" style="margin-bottom:var(--space-lg);">
      <span class="section-badge"><i class="fas fa-star"></i> Featured</span>
    </div>
    <div class="featured-swiper-wrap">
      <div class="swiper featured-swiper swiper-continuous" id="featured-swiper">
        <div class="swiper-wrapper">
          <?php 
          $feat_idx = 0;
          foreach ($featured as $p):
            $ft_str  = $p['tech_stack'] ?? '';
            $ft_tech = json_decode($ft_str, true);
            if (!is_array($ft_tech)) {
              $ft_tech = array_filter(array_map('trim', explode(',', $ft_str)));
            }
            $feat_idx++;
            $feat_idx_str = str_pad($feat_idx, 2, '0', STR_PAD_LEFT);
          ?>
          <div class="swiper-slide">
            <div class="project-card featured-card">
              <!-- Header -->
              <div class="pc-header">
                <span class="pc-index"><?= $feat_idx_str ?></span>
                <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
                  <span class="pc-category"><?= e(ucfirst($p['category'])) ?></span>
                  <span class="pc-featured-badge"><i class="fas fa-star"></i> Featured</span>
                </div>
              </div>
              <!-- Body -->
              <div class="pc-body">
                <a href="<?= BASE_URL ?>/project_details.php?id=<?= $p['id'] ?>" style="text-decoration:none;">
                  <h3 class="pc-title"><?= e($p['title']) ?></h3>
                </a>
                <?php if (!empty($ft_tech)): ?>
                <div class="pc-tech-label">Technologies used</div>
                <div class="pc-tech-list"><?= e(implode(', ', array_slice($ft_tech, 0, 5))) ?></div>
                <?php endif; ?>
              </div>
              <!-- Image -->
              <div class="pc-image-wrap">
                <?php 
                  $proj_img_path = ROOT_PATH . '/uploads/projects/' . $p['image'];
                  if (!empty($p['image']) && file_exists($proj_img_path)): 
                ?>
                  <img src="<?= BASE_URL ?>/uploads/projects/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                <?php else: 
                  $fallback_images = ['ph_webapp.png', 'ph_aiml.png', 'ph_workspace.png'];
                  $temp_img = ASSETS_URL . '/images/' . $fallback_images[($feat_idx-1) % 3];
                ?>
                  <img src="<?= $temp_img ?>" alt="<?= e($p['title']) ?>" loading="lazy">
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/project_details.php?id=<?= $p['id'] ?>" class="pc-arrow" aria-label="View <?= e($p['title']) ?>">
                  <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <div class="swiper-pagination" id="feat-pagination"></div>
      </div>
      <div class="swiper-button-prev" id="feat-prev"></div>
      <div class="swiper-button-next" id="feat-next"></div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- ALL PROJECTS -->
<section class="section">
  <div class="container">
    <!-- Filter Tabs -->
    <div class="filter-tabs" id="project-filter-tabs">
      <button class="filter-tab active" data-filter="all" id="proj-filter-all">All</button>
      <?php foreach ($cats as $cat): ?>
      <button class="filter-tab" data-filter="<?= e($cat) ?>" id="proj-filter-<?= e($cat) ?>"><?= e(ucfirst($cat)) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="projects-grid" id="projects-grid">
      <?php 
      $grid_idx = 0;
      foreach ($projects as $p):
        $t_str = $p['tech_stack'] ?? '';
        $tech = json_decode($t_str, true);
        if (!is_array($tech)) {
            $tech = array_filter(array_map('trim', explode(',', $t_str)));
        }
        $grid_idx++;
        $grid_idx_str = str_pad($grid_idx, 2, '0', STR_PAD_LEFT);
      ?>
      <article class="project-card <?= !empty($p['featured']) ? 'featured-card' : '' ?>" data-category="<?= e($p['category']) ?>" style="position: relative;">

        <!-- Header -->
        <div class="pc-header">
          <span class="pc-index"><?= $grid_idx_str ?></span>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px;">
            <span class="pc-category"><?= e(ucfirst($p['category'])) ?></span>
            <?php if (!empty($p['featured'])): ?>
            <span class="pc-featured-badge"><i class="fas fa-star"></i> Featured</span>
            <?php endif; ?>
          </div>
        </div>
        <!-- Body -->
        <div class="pc-body">
          <a href="<?= BASE_URL ?>/project_details.php?id=<?= $p['id'] ?>" style="text-decoration:none;">
            <h3 class="pc-title"><?= e($p['title']) ?></h3>
          </a>
          <?php if (!empty($tech)): ?>
          <div class="pc-tech-label">Technologies used</div>
          <div class="pc-tech-list"><?= e(implode(', ', array_slice($tech, 0, 5))) ?></div>
          <?php endif; ?>
        </div>
        <!-- Image -->
        <div class="pc-image-wrap">
          <?php
            $proj_grid_img_path = ROOT_PATH . '/uploads/projects/' . $p['image'];
            if (!empty($p['image']) && file_exists($proj_grid_img_path)):
          ?>
            <img src="<?= BASE_URL ?>/uploads/projects/<?= e($p['image']) ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <?php else: 
            $fallback_images = ['ph_webapp.png', 'ph_aiml.png', 'ph_workspace.png'];
            $temp_img = ASSETS_URL . '/images/' . $fallback_images[($grid_idx-1) % 3];
          ?>
            <img src="<?= $temp_img ?>" alt="<?= e($p['title']) ?>" loading="lazy">
          <?php endif; ?>
          <a href="<?= BASE_URL ?>/project_details.php?id=<?= $p['id'] ?>" class="pc-arrow" aria-label="View <?= e($p['title']) ?>">
            <i class="fas fa-arrow-up-right-from-square"></i>
          </a>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox-overlay" id="lightbox" role="dialog">
  <img class="lightbox-img" src="" alt="Project preview">
  <button class="lightbox-close" id="lightbox-close"><i class="fas fa-times"></i></button>
</div>

<?php require_once 'includes/frontend_footer.php'; ?>
<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/particles.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // tsparticles manual init if not triggered automatically
  if (typeof initTsParticles === 'function') initTsParticles();
  // Featured Swiper
  if (document.getElementById('featured-swiper')) {
    new Swiper('#featured-swiper', {
      slidesPerView: 1,
      centeredSlides: true,
      spaceBetween: 16,
      loop: true,
      speed: 700,
      autoplay: { delay: 3200, disableOnInteraction: false, pauseOnMouseEnter: true },
      pagination: { el: '#feat-pagination', clickable: true },
      navigation: { nextEl: '#feat-next', prevEl: '#feat-prev' },
      breakpoints: {
        480:  { slidesPerView: 1.2, spaceBetween: 16, centeredSlides: true },
        768:  {
          slidesPerView: 1.8, spaceBetween: 24, centeredSlides: false,
          freeMode: true, speed: 6000,
          autoplay: { delay: 0, disableOnInteraction: false }
        },
        1024: {
          slidesPerView: 2.2, spaceBetween: 28, centeredSlides: false,
          freeMode: true, speed: 6000,
          autoplay: { delay: 0, disableOnInteraction: false }
        },
        1400: {
          slidesPerView: 2.5, spaceBetween: 30, centeredSlides: false,
          freeMode: true, speed: 6000,
          autoplay: { delay: 0, disableOnInteraction: false }
        },
      },
    });
  }
  // Project Filter
  const tabs  = document.querySelectorAll('#project-filter-tabs .filter-tab');
  const cards = document.querySelectorAll('#projects-grid .project-card');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      const f = tab.dataset.filter;
      cards.forEach(c => {
        const show = f === 'all' || c.dataset.category === f;
        gsap.to(c, {opacity:show?1:0.15,scale:show?1:0.95,duration:0.3});
        c.style.pointerEvents = show ? '' : 'none';
      });
    });
  });
});
</script>
</body>
</html>
