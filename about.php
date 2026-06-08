<?php
/**
 * Luxora Portfolio — About Page
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo  = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
$avatar_url = $prof['avatar'] ? BASE_URL . '/uploads/profile/' . $prof['avatar'] : null;
$resume_url = $prof['resume'] ? BASE_URL . '/uploads/resume/' . $prof['resume'] : null;

// Load About Page Settings
$s_raw = $pdo->query("SELECT `key`, value FROM site_settings WHERE `key` LIKE 'about_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
$about_hero_title    = $s_raw['about_hero_title'] ?? 'The Story <span class="gradient-text">Behind the Code</span>';
$about_hero_subtitle = $s_raw['about_hero_subtitle'] ?? 'Passionate developer. Creative problem solver. Lifelong learner.';
$about_content_badge = $s_raw['about_content_badge'] ?? 'Full Stack Developer';
$about_content_title = $s_raw['about_content_title'] ?? 'Crafting Digital <span class="gradient-text">Experiences</span> with Passion';

$exp_data = !empty($s_raw['about_experience']) ? json_decode($s_raw['about_experience'], true) : [];
$edu_data = !empty($s_raw['about_education']) ? json_decode($s_raw['about_education'], true) : [];
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Learn more about <?= e($prof['name'] ?? SITE_OWNER) ?>, a passionate Full Stack Developer based in <?= e($prof['location'] ?? 'India') ?>.">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= BASE_URL ?>/about.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
  <script>
    (function(){ var t=localStorage.getItem('luxora-theme')||'dark'; document.documentElement.setAttribute('data-theme',t==='light'?'light':''); })();
  </script>
  <style>
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: var(--space-xl);
      align-items: start;
    }
    .timeline { position:relative; padding-left:30px; }
    .timeline::before {
      content:''; position:absolute; left:0; top:0; bottom:0; width:2px;
      background:linear-gradient(to bottom,var(--accent-primary),var(--accent-secondary),transparent);
    }
    .timeline-item { position:relative; margin-bottom:var(--space-lg); }
    .timeline-item::before {
      content:''; position:absolute; left:-36px; top:6px;
      width:12px; height:12px; border-radius:50%;
      background:var(--accent-primary); border:3px solid var(--bg-primary);
      box-shadow:0 0 0 3px rgba(var(--accent-primary-rgb),0.30), 0 0 14px rgba(var(--accent-primary-rgb), 0.60);
    }
    .timeline-date { font-size:0.78rem; font-weight:600; color:var(--accent-primary); text-transform:uppercase; letter-spacing:.08em; margin-bottom:6px; }
    .timeline-title { font-size:1.05rem; font-weight:700; margin-bottom:4px; }
    .timeline-sub   { font-size:0.88rem; color:var(--text-muted); margin-bottom:8px; }
    .timeline-desc  { font-size:0.9rem; color:var(--text-secondary); line-height:1.6; }

    .about-img-card {
      position:relative; border-radius:var(--radius-xl); overflow:hidden;
      background:var(--gradient-card); border:1px solid var(--border-color);
    }
    .about-img-card img { width:100%; height:420px; object-fit:cover; object-position: top center; }
    .about-img-placeholder {
      width:100%; height:420px; display:flex; align-items:center; justify-content:center;
      font-size:8rem; background:var(--gradient-card);
    }
    .about-badge-float {
      position:absolute; bottom:20px; left:20px; right:20px;
      background:var(--bg-glass); backdrop-filter:var(--blur-md);
      border:1px solid var(--bg-glass-border); border-radius:var(--radius-md);
      padding:14px 18px; display:flex; align-items:center; gap:12px;
    }
    .badge-icon {
      width:42px;height:42px;border-radius:50%;
      background:linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
      display:flex; align-items:center;
      justify-content:center; color:#fff; font-size:1.1rem; flex-shrink:0;
    }
    .info-item { display:flex; align-items:center; gap:10px; padding:10px 0; border-bottom:1px solid var(--border-color); }
    .info-item:last-child { border-bottom:none; }
    .info-icon { width:36px;height:36px;border-radius:var(--radius-sm); background:rgba(108,99,255,0.12); display:flex; align-items:center; justify-content:center; color:var(--accent-primary); font-size:0.9rem; flex-shrink:0; }
    .info-label { font-size:0.78rem; color:var(--text-muted); font-weight:500; text-transform:uppercase; letter-spacing:.06em; }
    .info-val   { font-size:0.9rem; font-weight:600; }
    .about-cta-btns { display:flex; flex-direction:column; gap:12px; margin-top:var(--space-md); }
    .about-cta-btns .btn { width:100%; justify-content:center; }
    .about-stats-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin: 28px 0;
    }

    /* ── Mobile Overrides ── */
    @media (max-width: 900px) {
      .about-grid { grid-template-columns: 1fr; gap: var(--space-lg); }
      .about-image-wrap { position: relative !important; top: unset !important; }
      .about-img-card img,
      .about-img-placeholder { height: 300px !important; }
    }
    @media (max-width: 600px) {
      .about-img-card img,
      .about-img-placeholder { height: 240px !important; }
      .about-badge-float { padding: 10px 12px; gap: 8px; }
      .about-stats-row { gap: 8px; }
      .about-stats-row .glass-card { padding: 12px !important; }
      .about-stats-row .glass-card [style*="font-size:2rem"] { font-size: 1.6rem !important; }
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
      <a href="<?= BASE_URL ?>/about.php" class="active">About</a>
      <a href="<?= BASE_URL ?>/skills.php">Skills</a>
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
    <a href="<?= BASE_URL ?>/about.php" class="active">👤 About</a>
    <a href="<?= BASE_URL ?>/skills.php">⚡ Skills</a>
    <a href="<?= BASE_URL ?>/services.php">🛠️ Services</a>
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="background:var(--bg-secondary);border-bottom:1px solid var(--border-color);">
  <div class="blob blob-1" aria-hidden="true" style="top:-200px;left:-100px;opacity:.08;"></div>
  <div class="container">
    <span class="section-badge"><i class="fas fa-user"></i> About Me</span>
    <h1><?= $about_hero_title ?></h1>
    <p><?= e($about_hero_subtitle) ?></p>
  </div>
</div>

<!-- ABOUT MAIN -->
<section class="section about-grid-section">
  <div class="container">
    <div class="about-grid">
      <!-- Left: Image + Quick Info (Sticky for professional layout) -->
      <div class="about-image-wrap" style="position: sticky; top: 120px; z-index: 10;" id="about-image-wrap">
        <div class="about-img-card tilt-card">
          <?php 
            $image_path = ROOT_PATH . '/uploads/profile/' . $prof['avatar'];
            if ($prof['avatar'] && file_exists($image_path)): 
              $shape_class = strpos($avatar_url, '-square') !== false ? 'shape-square' : (strpos($avatar_url, '-round') !== false ? 'shape-round' : '');
          ?>
            <img src="<?= e($avatar_url) ?>" alt="<?= e($prof['name'] ?? SITE_OWNER) ?>" style="width:100%; height:420px; object-fit:cover;">
          <?php else: ?>
            <div class="about-img-placeholder"><?= strtoupper(substr($prof['name'] ?? 'I', 0, 1)) ?></div>
          <?php endif; ?>
          <div class="about-badge-float glow-pulse">
            <div class="badge-icon"><i class="fas fa-check"></i></div>
            <div>
              <div style="font-weight:700;font-size:.9rem;">Available for Hire</div>
              <div style="font-size:.78rem;color:var(--text-muted);">Open to projects</div>
            </div>
          </div>
        </div>

        <!-- Quick Info -->
        <div class="glass-card" style="padding:var(--space-lg);margin-top:var(--space-lg);">
          <h4 style="margin-bottom:var(--space-md);font-size:1rem;">Quick Info</h4>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-user"></i></div>
            <div><div class="info-label">Full Name</div><div class="info-val"><?= e($prof['name'] ?? SITE_OWNER) ?></div></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div><div class="info-label">Location</div><div class="info-val"><?= e($prof['location'] ?? 'India') ?></div></div>
          </div>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-envelope"></i></div>
            <div><div class="info-label">Email</div><div class="info-val"><?= e($prof['email'] ?? '') ?></div></div>
          </div>
          <?php if ($prof['phone']): ?>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-phone"></i></div>
            <div><div class="info-label">Phone</div><div class="info-val"><?= e($prof['phone']) ?></div></div>
          </div>
          <?php endif; ?>
          <div class="info-item">
            <div class="info-icon"><i class="fas fa-briefcase"></i></div>
            <div><div class="info-label">Experience</div><div class="info-val"><?= (int)($prof['experience_years']??3) ?>+ Years</div></div>
          </div>
          <div class="about-cta-btns">
            <a href="<?= BASE_URL ?>/download.php?type=resume" class="btn btn-primary" title="Download Resume">
              <i class="fas fa-file-download"></i> Download CV
            </a>
            <a href="<?= BASE_URL ?>/hire.php" class="btn btn-outline" title="Hire Me">
              <i class="fas fa-paper-plane"></i> Hire Me
            </a>
          </div>
        </div>
      </div>

      <!-- Right: Bio + Timeline + Tech Stack -->
      <div class="about-text-content">
        <span class="section-badge" style="margin-bottom:16px;"><i class="fas fa-code"></i> <?= e($about_content_badge) ?></span>
        <h2 style="margin-bottom:20px;"><?= $about_content_title ?></h2>

        <div style="line-height:1.85;color:var(--text-secondary);">
          <?php if ($prof['bio_long']): ?>
            <?= $prof['bio_long'] /* already HTML, safe from DB */ ?>
          <?php else: ?>
            <p>Hi there! I'm <strong style="color:var(--text-primary);">Imtiyaz Ahamed</strong>, a passionate Full Stack Developer with <?= (int)($prof['experience_years']??3) ?>+ years of experience building premium web applications.</p>
            <p style="margin-top:12px;">I specialize in PHP, React, Node.js, and modern frontend technologies. I'm deeply passionate about creating products that not only look stunning but deliver exceptional user experiences.</p>
          <?php endif; ?>
        </div>



        <!-- Cards Row -->
        <div class="about-stats-row">
          <div class="glass-card" style="padding:16px;text-align:center;">
            <div style="font-size:2rem;font-weight:900;color:var(--accent-primary);"><?= (int)($prof['projects_count']??50) ?>+</div>
            <div style="font-size:.82rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.08em;">Projects</div>
          </div>
          <div class="glass-card" style="padding:16px;text-align:center;">
            <div style="font-size:2rem;font-weight:900;color:var(--accent-primary);"><?= (int)($prof['clients_count']??30) ?>+</div>
            <div style="font-size:.82rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.08em;">Clients</div>
          </div>
        </div>

        <!-- Work Experience -->
        <h3 style="margin-bottom:20px;">Work <span class="gradient-text">Experience</span></h3>
        <div class="timeline" style="margin-bottom: 32px;">
          <?php if (empty($exp_data)): ?>
            <div class="timeline-item">
              <div class="timeline-date">2023 – Present</div>
              <div class="timeline-title">Freelance Web Developer</div>
              <div class="timeline-sub">Self-Employed / Remote</div>
              <div class="timeline-desc">Built custom portfolios, landing pages, and web applications for local clients. Managed the full project lifecycle from design to deployment.</div>
            </div>
            <div class="timeline-item">
              <div class="timeline-date">Jun 2023 – Dec 2023</div>
              <div class="timeline-title">Web Development Intern</div>
              <div class="timeline-sub">Tech Startup / Agency</div>
              <div class="timeline-desc">Assisted in developing dynamic front-end interfaces and RESTful APIs. Collaborated with senior developers to fix bugs and optimize website load times.</div>
            </div>
          <?php else: ?>
            <?php foreach($exp_data as $exp): ?>
            <div class="timeline-item">
              <div class="timeline-date"><?= e($exp['date']) ?></div>
              <div class="timeline-title"><?= e($exp['title']) ?></div>
              <div class="timeline-sub"><?= e($exp['sub']) ?></div>
              <div class="timeline-desc"><?= e($exp['desc']) ?></div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- Academic Background -->
        <h3 style="margin-bottom:20px;">Academic <span class="gradient-text">Background</span></h3>
        <div class="timeline">
          <?php if (empty($edu_data)): ?>
            <div class="timeline-item">
              <div class="timeline-date">2020 – 2024</div>
              <div class="timeline-title">B.E. Computer Science & Engineering</div>
              <div class="timeline-sub">Your University Name, City</div>
              <div class="timeline-desc">Focused on software engineering, data structures, and modern web technologies. Developed a full-stack application as a final year capstone project.</div>
            </div>
            <div class="timeline-item">
              <div class="timeline-date">2018 – 2020</div>
              <div class="timeline-title">Higher Secondary Education</div>
              <div class="timeline-sub">Your School Name, City</div>
              <div class="timeline-desc">Graduated with distinction. Core subjects: Mathematics, Physics, and Computer Science.</div>
            </div>
          <?php else: ?>
            <?php foreach($edu_data as $edu): ?>
            <div class="timeline-item">
              <div class="timeline-date"><?= e($edu['date']) ?></div>
              <div class="timeline-title"><?= e($edu['title']) ?></div>
              <div class="timeline-sub"><?= e($edu['sub']) ?></div>
              <div class="timeline-desc"><?= e($edu['desc']) ?></div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<?php require_once 'includes/frontend_footer.php'; ?>

<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
</body>
</html>
