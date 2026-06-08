<?php
/**
 * Luxora Portfolio — Home Page (Single-Page Portfolio)
 * Owner: Imtiyaz Ahamed
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
require_once 'includes/mailer.php';

// ─── Fetch profile & settings ──────────────────────────────────────────────
$pdo = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
$stats = [
  'experience' => $prof['experience_years'] ?? 3,
  'projects' => $prof['projects_count'] ?? 50,
  'clients' => $prof['clients_count'] ?? 30,
];
$typed_roles = $prof['typed_roles'] ?? '["Full Stack Developer","UI/UX Designer","PHP Expert","Creative Technologist"]';
$hf_skills = json_decode($prof['hero_floating_skills'] ?? '', true);
if (!$hf_skills || !is_array($hf_skills)) {
    $hf_skills = [
        ['icon'=>'devicon-php-plain', 'text'=>'PHP Expert'],
        ['icon'=>'devicon-mysql-plain', 'text'=>'MySQL'],
        ['icon'=>'devicon-react-original', 'text'=>'ReactJS'],
        ['icon'=>'devicon-wordpress-plain', 'text'=>'WordPress']
    ];
}

// ─── Featured projects ─────────────────────────────────────────────────────
$featuredStmt = $pdo->prepare('SELECT * FROM projects WHERE featured=1 AND status=1 ORDER BY sort_order ASC');
$featuredStmt->execute();
$featured = $featuredStmt->fetchAll();

// ─── Testimonials ─────────────────────────────────────────────────────────
$testiStmt = $pdo->prepare('SELECT * FROM testimonials WHERE status=1 ORDER BY sort_order ASC LIMIT 6');
$testiStmt->execute();
$testimonials = $testiStmt->fetchAll();

// ─── Skills (top 18 for home page) ────────────────────────────────────────
$skillsStmt = $pdo->prepare('SELECT * FROM skills WHERE status=1 ORDER BY sort_order ASC LIMIT 18');
$skillsStmt->execute();
$skills_home = $skillsStmt->fetchAll();
$skills_grouped = [];
foreach ($skills_home as $sk) { $skills_grouped[$sk['category']][] = $sk; }

// ─── Services ─────────────────────────────────────────────────────────────
$servicesStmt = $pdo->prepare('SELECT * FROM services WHERE status=1 ORDER BY sort_order ASC');
$servicesStmt->execute();
$services_home = $servicesStmt->fetchAll();

// ─── Latest Blogs ─────────────────────────────────────────────────────────
$blogsStmt = $pdo->prepare('SELECT * FROM blogs WHERE status=1 AND featured=1 ORDER BY created_at DESC');
$blogsStmt->execute();
$latest_blogs = $blogsStmt->fetchAll();

// ─── Homepage Sections Config ───────────────────────────────────────────────
$sections_raw = $pdo->query("SELECT `key`, value FROM site_settings WHERE `key` LIKE 'section_%'")->fetchAll();
$sec_config = [];
foreach ($sections_raw as $s) {
    $sec_config[$s['key']] = json_decode($s['value'], true) ?: [];
}

function get_sec($sec_config, $key, $defaults) {
    $val = $sec_config['section_' . $key] ?? [];
    return [
        'icon' => $val['icon'] ?? $defaults['icon'],
        'badge' => $val['badge'] ?? $defaults['badge'],
        'title' => $val['title'] ?? $defaults['title'],
        'title_gradient' => $val['title_gradient'] ?? $defaults['title_gradient'],
        'subtitle' => $val['subtitle'] ?? $defaults['subtitle']
    ];
}

// ─── Maps embed ───────────────────────────────────────────────────────────
$maps_embed = $pdo->query("SELECT value FROM site_settings WHERE `key`='google_maps_embed'")->fetchColumn();

// ─── Contact form handler ─────────────────────────────────────────────────
$contact_success = $contact_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
  csrf_abort();
  if (!empty($_POST['website'])) die('Bot detected.');
  $c_name    = sanitize_input($_POST['name'] ?? '');
  $c_email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
  $c_subject = sanitize_input($_POST['subject'] ?? '');
  $c_message = sanitize_input($_POST['message'] ?? '');
  if (!$c_name || !$c_email || !$c_subject || !$c_message) {
    $contact_error = 'Please fill in all required fields.';
  } elseif (strlen($c_message) < 10) {
    $contact_error = 'Message must be at least 10 characters.';
  } else {
    $stmt = $pdo->prepare('INSERT INTO contacts (name,email,subject,message,ip_address,user_agent)VALUES(?,?,?,?,?,?)');
    $stmt->execute([$c_name, $c_email, $c_subject, $c_message, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'] ?? '']);
    $data = ['name'=>$c_name,'email'=>$c_email,'subject'=>$c_subject,'message'=>$c_message];
    Mailer::sendContactNotification($data);
    Mailer::sendContactConfirmation($data);
    $contact_success = 'Thank you, ' . e($c_name) . '! Your message has been sent. I\'ll reply within 24–48 hours.';
  }
}

$page_title = e($prof['meta_title'] ?? SITE_OWNER . ' | Full Stack Developer');
$page_desc = e($prof['meta_description'] ?? 'World-class portfolio website for ' . SITE_OWNER);
$avatar_url = $prof['avatar'] ? BASE_URL . '/uploads/profile/' . $prof['avatar'] : null;
$resume_url = $prof['resume'] ? BASE_URL . '/uploads/resume/' . $prof['resume'] : null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">

  <!-- SEO -->
  <title><?= $page_title ?></title>
  <meta name="description" content="<?= $page_desc ?>">
  <meta name="keywords" content="<?= e($prof['meta_keywords'] ?? 'full stack developer, PHP, React, portfolio') ?>">
  <meta name="author" content="<?= e($prof['name'] ?? SITE_OWNER) ?>">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= BASE_URL ?>/">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= $page_title ?>">
  <meta property="og:description" content="<?= $page_desc ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= BASE_URL ?>/">
  <?php if ($avatar_url): ?>
    <meta property="og:image" content="<?= e($avatar_url) ?>">
  <?php endif; ?>

  <!-- Twitter Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= $page_title ?>">
  <meta name="twitter:description" content="<?= $page_desc ?>">

  <!-- Favicon -->
  <link rel="icon" type="image/svg+xml" href="<?= ASSETS_URL ?>/images/favicon.svg">

  <!-- CSS -->
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <!-- Devicon (skill icons) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">

  <!-- Swiper CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Inline theme script (runs before body renders to prevent flash) -->
  <script>
    (function () {
      var t = localStorage.getItem('luxora-theme') || 'dark';
      document.documentElement.setAttribute('data-theme', t === 'light' ? 'light' : '');
    })();
  </script>

  <style>
    /* Page-specific enhancements */
    .hero {
      min-height: 100vh;
    }

    #tsparticles {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
    }

    /* ── New Reference-Style Project Cards ───────────────── */
    .swiper-continuous .swiper-wrapper {
      transition-timing-function: linear !important;
    }
    .projects-swiper {
      padding: 40px 15px;
      margin: -20px -15px;
      overflow: hidden;
    }
    .projects-swiper .swiper-slide {
      height: auto;
      display: flex;
      align-items: stretch;
    }

    .project-card {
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

    /* Purple radial orb behind everything */
    .project-card::before {
      content: '';
      position: absolute;
      bottom: -10%;
      left: 50%;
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

    .project-card:hover {
      transform: scale(1.03) translateY(-6px);
      box-shadow:
        0 0 0 1px rgba(139, 92, 246, 0.30),
        0 16px 60px rgba(0, 0, 0, 0.9),
        0 0 100px rgba(139, 92, 246, 0.22),
        0 0 200px rgba(109, 40, 217, 0.10);
    }

    /* Top info row */
    .pc-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 32px 32px 0;
      position: relative;
      z-index: 2;
      flex-shrink: 0;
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

    /* Body text */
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

    /* Image section */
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

    /* Testimonial Swiper */
    .testimonial-card {
      background: var(--bg-glass);
      border: 1px solid var(--border-color);
      border-radius: var(--radius-lg);
      padding: var(--space-lg);
      backdrop-filter: var(--blur-sm);
      transition: all var(--transition-base);
    }

    .testimonial-card:hover {
      border-color: var(--border-accent);
      box-shadow: var(--shadow-glow);
    }

    .testi-stars {
      color: var(--accent-primary);
      font-size: 0.9rem;
      margin-bottom: 12px;
    }

    .testi-content {
      font-size: 0.95rem;
      line-height: 1.7;
      color: var(--text-secondary);
      font-style: italic;
      margin-bottom: 20px;
    }

    .testi-author {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .testi-avatar {
      width: 46px;
      height: 46px;
      border-radius: 50%;
      background: var(--gradient-card);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
      color: var(--accent-primary);
      overflow: hidden;
      flex-shrink: 0;
    }

    .testi-avatar img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .testi-name {
      font-weight: 700;
      font-size: 0.95rem;
    }

    .testi-pos {
      font-size: 0.82rem;
      color: var(--text-muted);
    }

    /* removed cta-section styles since they are now in main.css */

    /* ── Blog Card (Index) ───────────────────────────────────── */
    .blog-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(330px,1fr)); gap:28px; }
    .blog-card { background:var(--bg-glass); border:1px solid var(--border-color); border-radius:var(--radius-xl); overflow:hidden; display:flex; flex-direction:column; transition: transform .4s cubic-bezier(.4,0,.2,1), border-color .3s, box-shadow .4s; }
    .blog-card:hover { transform:translateY(-8px); border-color:rgba(var(--accent-primary-rgb),.35); box-shadow:0 16px 50px rgba(0,0,0,.35), 0 0 40px rgba(var(--accent-primary-rgb),.08); }
    .blog-card-img-wrap { position:relative; height:200px; overflow:hidden; background:var(--bg-card); flex-shrink:0; }
    .blog-card-img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease, opacity .3s; opacity:.8; }
    .blog-card:hover .blog-card-img { transform:scale(1.07); opacity:1; }
    .blog-card-img-placeholder { width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:3.5rem; background:linear-gradient(135deg, rgba(var(--accent-primary-rgb),.15), rgba(var(--accent-secondary-rgb),.1)); }
    .blog-card-body { padding:24px; flex:1; display:flex; flex-direction:column; gap:12px; }
    .blog-card-meta { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .blog-card-title { font-size:1.15rem; font-weight:800; line-height:1.35; color:var(--text-primary); text-decoration:none; display:block; transition:color .2s; }
    .blog-card-title:hover { color:var(--accent-primary); }
    .blog-card-excerpt { font-size:.88rem; color:var(--text-secondary); line-height:1.7; flex:1; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    .blog-card-footer { display:flex; align-items:center; justify-content:space-between; padding-top:14px; border-top:1px solid var(--border-color); margin-top:auto; }
    .blog-card-date { font-size:.8rem; color:var(--text-muted); }
    .blog-card-read-link { font-size:.85rem; font-weight:700; color:var(--accent-primary); text-decoration:none; display:flex; align-items:center; gap:5px; transition:gap .25s; }
    .blog-card-read-link:hover { gap:10px; }
    .badge-cat { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; padding:4px 10px; border-radius:var(--radius-full); background:rgba(var(--accent-primary-rgb),.12); color:var(--accent-primary); border:1px solid rgba(var(--accent-primary-rgb),.2); }
    .badge-read-time { font-size:.75rem; color:var(--text-muted); display:flex; align-items:center; gap:5px; }

    /* ── Anchor-scroll offset (for fixed navbar) ──────────── */
    [id] { scroll-margin-top: calc(var(--navbar-height) + 20px); }

    /* ── Parallax 3D Backgrounds ─────────────────────────── */
    .section-parallax {
      position: relative;
      overflow: hidden;
      background: transparent !important;
    }
    /* Layer 0: Image — absolutely positioned, driven by JS */
    .section-parallax::after {
      content: '';
      position: absolute;
      inset: -100px 0;
      background-position: center;
      background-repeat: no-repeat;
      background-size: cover;
      z-index: 0;
      transform: translateY(var(--parallax-y, 0px));
      will-change: transform;
      transition: transform 0.08s linear;
    }
    /* Layer 1: Dark overlay — above image, below content */
    .section-parallax::before {
      content: '';
      position: absolute;
      inset: 0;
      background: rgba(8, 7, 18, 0.50);
      z-index: 1;
    }
    /* Layer 2: Content — always on top */
    .section-parallax > .container {
      position: relative;
      z-index: 2;
    }
    

    /* ── Navbar anchor active highlight ──────────────────── */
    .navbar-links .nav-anchor.active {
      color: var(--accent-primary);
      background: rgba(var(--accent-primary-rgb), 0.08);
    }
    .navbar-links .nav-anchor.active::after {
      content: '';
      position: absolute;
      bottom: 2px; left: 50%;
      transform: translateX(-50%);
      width: 20px; height: 2px;
      background: var(--gradient-text);
      border-radius: 2px;
    }

    /* ── About Section ───────────────────────────────────── */
    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: var(--space-2xl);
      align-items: start;
    }
    @media (max-width: 900px) { .about-grid { grid-template-columns: 1fr; } }
    .about-img-card { position:relative; border-radius:var(--radius-xl); overflow:hidden; background:var(--gradient-card); border:1px solid var(--border-color); }
    .about-img-placeholder { width:100%;height:420px;display:flex;align-items:center;justify-content:center;font-size:8rem;background:var(--gradient-card); }
    .about-badge-float { position:absolute;bottom:20px;left:20px;right:20px;background:var(--bg-glass);backdrop-filter:var(--blur-md);border:1px solid var(--bg-glass-border);border-radius:var(--radius-md);padding:14px 18px;display:flex;align-items:center;gap:12px; }
    .badge-icon { width:42px;height:42px;border-radius:50%;background:var(--gradient-cta);display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.1rem;flex-shrink:0; }
    .info-item { display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid var(--border-color); }
    .info-item:last-child { border-bottom:none; }
    .info-icon { width:36px;height:36px;border-radius:var(--radius-sm);background:rgba(108,99,255,0.12);display:flex;align-items:center;justify-content:center;color:var(--accent-primary);font-size:.9rem;flex-shrink:0; }
    .info-label { font-size:.78rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.06em; }
    .info-val { font-size:.9rem;font-weight:600; }
    .timeline { position:relative;padding-left:30px; }
    .timeline::before { content:'';position:absolute;left:0;top:0;bottom:0;width:2px;background:linear-gradient(to bottom,var(--accent-primary),var(--accent-secondary),transparent); }
    .timeline-item { position:relative;margin-bottom:var(--space-lg); }
    .timeline-item::before { content:'';position:absolute;left:-36px;top:6px;width:12px;height:12px;border-radius:50%;background:var(--accent-primary);border:3px solid var(--bg-primary);box-shadow:0 0 0 3px rgba(var(--accent-primary-rgb),.30),0 0 14px rgba(var(--accent-primary-rgb),.60); }
    .timeline-date { font-size:.78rem;font-weight:600;color:var(--accent-primary);text-transform:uppercase;letter-spacing:.08em;margin-bottom:6px; }
    .timeline-title { font-size:1.05rem;font-weight:700;margin-bottom:4px; }
    .timeline-sub { font-size:.88rem;color:var(--text-muted);margin-bottom:8px; }
    .timeline-desc { font-size:.9rem;color:var(--text-secondary);line-height:1.6; }

    /* ── Skills Section ──────────────────────────────────── */
    .skills-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
      gap: var(--space-md);
    }
    .skill-card {
      background: var(--bg-glass);border:1px solid var(--border-color);
      border-radius:var(--radius-lg);padding:var(--space-lg);
      backdrop-filter:var(--blur-sm);transition:all var(--transition-base);
      display:flex;flex-direction:column;align-items:center;text-align:center;gap:12px;
    }
    .skill-card:hover { border-color:var(--border-accent);box-shadow:var(--shadow-glow);transform:translateY(-6px); }
    .skill-icon { width:60px;height:60px;border-radius:var(--radius-md);background:var(--gradient-card);display:flex;align-items:center;justify-content:center;font-size:2.2rem;transition:transform var(--transition-base); }
    .skill-card:hover .skill-icon { transform:scale(1.15) rotate(-5deg); }
    .skill-name { font-weight:700;font-size:.95rem; }

    /* ── Services Section ────────────────────────────────── */
    .services-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:var(--space-lg); }
    .flip-hint { position:absolute;bottom:12px;right:14px;font-size:.7rem;color:var(--text-muted);font-weight:500;display:flex;align-items:center;gap:4px; }

    /* ── Contact Section ─────────────────────────────────── */
    .contact-grid { display:grid;grid-template-columns:1fr 1.4fr;gap:var(--space-xl);align-items:start; }
    @media (max-width: 900px) { .contact-grid { grid-template-columns: 1fr; } }
    .contact-info-card { background:var(--bg-glass);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:var(--space-lg);backdrop-filter:var(--blur-sm); }
    .contact-item { display:flex;align-items:flex-start;gap:14px;padding:14px 0;border-bottom:1px solid var(--border-color); }
    .contact-item:last-of-type { border-bottom:none; }
    .contact-item-icon { width:44px;height:44px;border-radius:var(--radius-md);display:flex;align-items:center;justify-content:center;font-size:1rem;color:#fff;flex-shrink:0; }
    .contact-item-label { font-size:.78rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px; }
    .contact-item-val { font-size:.95rem;font-weight:600; }
    .contact-item-val a { color:var(--text-primary);transition:color var(--transition-fast); }
    .contact-item-val a:hover { color:var(--accent-primary); }
    .contact-form-wrap { background:var(--bg-glass);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:var(--space-xl);backdrop-filter:var(--blur-sm); }
    .form-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
    @media(max-width:600px){.form-row{grid-template-columns:1fr;}}

    /* ── Gradient CTAs (used by contact item icons) ──────── */
    .gradient-cta { background: var(--gradient-cta, linear-gradient(135deg, var(--accent-primary), var(--accent-secondary))); }

    /* ── Section Reveal Pre-state (handled by GSAP) ──────── */
    .sp-anim-header,
    .sp-anim-about,
    .sp-anim-skills .skill-card,
    .sp-anim-services .flip-card,
    .sp-anim-contact {
      will-change: transform, opacity;
    }


    /* ── Mobile Overrides for Inline Styles ──────── */
    @media (max-width: 768px) {
      .projects-swiper { padding: 20px 10px; margin: -10px -10px; }
      .pc-header { padding: 24px 24px 0; }
      .pc-index { font-size: 3.2rem; }
      .pc-body { padding: 18px 24px 12px; }
      .pc-title { font-size: 1.6rem; }
      .pc-image-wrap { height: 200px; margin: 16px; }
      .blog-card-img-wrap { height: 180px; }
      .hero-text { text-align: center; }
    }
    @media (max-width: 480px) {
      .pc-header { padding: 20px 20px 0; }
      .pc-index { font-size: 2.5rem; }
      .pc-body { padding: 14px 20px 10px; }
      .pc-title { font-size: 1.35rem; }
      .pc-image-wrap { height: 160px; margin: 12px; border-radius: 14px; }
      .blog-card-body { padding: 18px; }
    }

    /* ── About Section Layout Classes (replaces inline grids) ── */
    .idx-about-grid {
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: 60px;
      align-items: center;
    }
    .idx-about-img-wrap {
      position: relative;
    }
    .idx-about-img {
      width: 100%;
      height: 460px;
      object-fit: cover;
      object-position: top center;
      display: block;
    }
    .idx-about-img-placeholder {
      height: 460px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 7rem;
      font-weight: 900;
      color: #fff;
      background: var(--gradient-hero);
    }
    .idx-stats-row {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 12px;
      margin-top: 18px;
    }
    .idx-about-btns {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
    }

    @media (max-width: 900px) {
      .idx-about-grid {
        grid-template-columns: 1fr;
        gap: 32px;
      }
    }
    @media (max-width: 768px) {
      .idx-about-img     { height: 300px !important; }
      .idx-about-img-placeholder { height: 300px !important; font-size: 5rem !important; }
      .idx-stats-row     { grid-template-columns: 1fr 1fr 1fr; gap: 8px; }
      .idx-about-btns    { flex-direction: column; }
      .idx-about-btns .btn { width: 100%; justify-content: center; }
    }
    @media (max-width: 480px) {
      .idx-about-img     { height: 240px !important; }
      .idx-about-img-placeholder { height: 240px !important; font-size: 4rem !important; }
      .idx-stats-row     { grid-template-columns: 1fr 1fr 1fr; gap: 6px; }
      .idx-stats-row .glass-card { padding: 12px 6px !important; }
    }
  </style>
</head>

<body>

  <!-- Page Loader -->
  <div id="page-loader" aria-hidden="true">
    <div class="loader-logo">Imtiyaz Ahamed</div>
    <div class="loader-bar-wrap">
      <div class="loader-bar"></div>
    </div>
  </div>

  <!-- Custom Cursor -->
  <div class="custom-cursor" aria-hidden="true"></div>
  <div class="cursor-follower" aria-hidden="true"></div>

  <!-- ═══ NAVBAR ════════════════════════════════════════════════════════ -->
  <header>
    <nav class="navbar" role="navigation" aria-label="Main navigation">
      <div class="container">
        <div class="navbar-inner">
          <!-- Logo -->
          <a href="<?= BASE_URL ?>/index.php" class="navbar-logo" aria-label="Luxora Portfolio Home">
            &lt;IA /&gt;
          </a>

          <!-- Desktop Links (Anchor Scroll on Home Page) -->
          <div class="navbar-links" role="menubar" id="main-nav-links">
            <a href="#hero" class="nav-anchor active" role="menuitem">Home</a>
            <a href="#about" class="nav-anchor" role="menuitem">About</a>
            <a href="#skills" class="nav-anchor" role="menuitem">Skills</a>
            <a href="#services" class="nav-anchor" role="menuitem">Services</a>
            <a href="#projects" class="nav-anchor" role="menuitem">Projects</a>
            <a href="<?= BASE_URL ?>/blogs.php" role="menuitem">Blog</a>
            <a href="#contact" class="nav-anchor" role="menuitem">Contact</a>
          </div>

          <!-- Actions -->
          <div class="navbar-actions">
            <!-- Theme Toggle -->
            <button class="theme-toggle" id="theme-toggle-btn" aria-label="Toggle theme" title="Toggle theme">
              <i class="fas fa-sun"></i>
            </button>

            <!-- Hire Me CTA -->
            <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-sm">
              <i class="fas fa-handshake"></i> Hire Me
            </a>

            <!-- Hamburger -->
            <button class="hamburger" id="hamburger-btn" aria-label="Open menu" aria-expanded="false">
              <span></span><span></span><span></span>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Mobile Menu (Anchor Scroll) -->
    <div class="mobile-menu" id="mobile-menu" role="menu">
      <a href="#hero" class="nav-anchor" role="menuitem">🏠 Home</a>
      <a href="#about" class="nav-anchor" role="menuitem">👤 About</a>
      <a href="#skills" class="nav-anchor" role="menuitem">⚡ Skills</a>
      <a href="#services" class="nav-anchor" role="menuitem">🛠️ Services</a>
      <a href="#projects" class="nav-anchor" role="menuitem">💼 Projects</a>
      <a href="<?= BASE_URL ?>/blogs.php" role="menuitem">✍️ Blog</a>
      <a href="#contact" class="nav-anchor" role="menuitem">✉️ Contact</a>
      <a href="<?= BASE_URL ?>/hire.php" role="menuitem">🤝 Hire Me</a>
    </div>
  </header>

  <!-- ═══ HERO ══════════════════════════════════════════════════════════ -->
  <section id="hero" class="hero" aria-label="Hero section">
    <!-- Background Blobs -->
    <div class="blob blob-1" aria-hidden="true"></div>
    <div class="blob blob-2" aria-hidden="true"></div>
    <div class="blob blob-3" aria-hidden="true"></div>

    <!-- Three.js Canvas -->
    <canvas id="hero-three-canvas" class="hero-canvas" aria-hidden="true"></canvas>

    <!-- tsParticles -->
    <div id="tsparticles" aria-hidden="true"></div>

    <div class="container">
      <div class="hero-content">
        <!-- Text Content -->
        <div class="hero-text">
          <div class="hero-badge">
            <span class="dot"></span>
            Available for freelance projects
          </div>

          <h1 class="hero-name text-glow">
            Hi, I'm <span class="gradient-text"><?= e($prof['name'] ?? SITE_OWNER) ?></span>
          </h1>

          <div class="hero-typed-wrap" aria-live="polite">
            <span id="typed-roles" data-roles='<?= e($typed_roles) ?>' aria-label="Role: Full Stack Developer"></span>
          </div>

          <p class="hero-bio">
            <?= e($prof['bio_short'] ?? 'I craft stunning digital experiences that merge elegant design with powerful functionality.') ?>
          </p>

          <div class="hero-buttons">
            <a href="<?= BASE_URL ?>/download.php?type=resume" class="btn btn-primary" title="Download Resume">
              <i class="fas fa-download"></i> Download Resume
            </a>
            <a href="<?= BASE_URL ?>/hire.php" class="btn btn-outline" title="Hire Me">
              <i class="fas fa-paper-plane"></i> Hire Me
            </a>
          </div>

          <!-- Socials -->
          <div class="hero-socials" aria-label="Social media links">
            <?php if (!empty($prof['github_url'])): ?>
              <a href="<?= e($prof['github_url']) ?>" class="social-link" target="_blank" rel="noopener"
                aria-label="GitHub">
                <i class="fab fa-github"></i>
              </a>
            <?php endif; ?>
            <?php if (!empty($prof['linkedin_url'])): ?>
              <a href="<?= e($prof['linkedin_url']) ?>" class="social-link" target="_blank" rel="noopener"
                aria-label="LinkedIn">
                <i class="fab fa-linkedin-in"></i>
              </a>
            <?php endif; ?>
            <?php if (!empty($prof['twitter_url'])): ?>
              <a href="<?= e($prof['twitter_url']) ?>" class="social-link" target="_blank" rel="noopener"
                aria-label="Twitter">
                <i class="fab fa-x-twitter"></i>
              </a>
            <?php endif; ?>
            <?php if (!empty($prof['instagram_url'])): ?>
              <a href="<?= e($prof['instagram_url']) ?>" class="social-link" target="_blank" rel="noopener"
                aria-label="Instagram">
                <i class="fab fa-instagram"></i>
              </a>
            <?php endif; ?>
          </div>
        </div>

        <!-- Avatar Wrap -->
        <div class="hero-avatar-wrap" aria-hidden="true">
          <div class="skills-orbit">
            <?php for($i=0; $i<4; $i++): 
              $sk = $hf_skills[$i] ?? ['icon'=>'','text'=>''];
              if (!$sk['text']) continue;
            ?>
              <div class="skill-float skill-float-<?= $i+1 ?>">
                <div class="skill-counter-orbit">
                  <div class="skill-float-inner">
                    <i class="<?= e($sk['icon']) ?>"></i> <?= e($sk['text']) ?>
                  </div>
                </div>
              </div>
            <?php endfor; ?>
          </div>

          <div class="avatar-glow-ring tilt-card" id="hero-avatar-tilt">
            <?php
            $image_path = ROOT_PATH . '/uploads/profile/' . $prof['avatar'];
            if ($prof['avatar'] && file_exists($image_path)):
              $shape_class = strpos($avatar_url, '-square') !== false ? 'shape-square' : (strpos($avatar_url, '-round') !== false ? 'shape-round' : '');
              ?>
              <img src="<?= e($avatar_url) ?>" alt="<?= e($prof['name'] ?? SITE_OWNER) ?>"
                class="avatar-img <?= $shape_class ?>">
            <?php else: ?>
              <div class="avatar-placeholder"><?= strtoupper(substr($prof['name'] ?? 'I', 0, 1)) ?></div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="hero-scroll-indicator" aria-hidden="true">
      <div class="scroll-mouse">
        <div class="scroll-wheel"></div>
      </div>
      <span>Scroll</span>
    </div>
  </section>

  <!-- ═══ STATS ═════════════════════════════════════════════════════════ -->
  <section class="stats-section" aria-label="Statistics">
    <div class="container">
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-number">
            <span data-counter data-target="<?= (int) $stats['experience'] ?>"
              data-suffix="+"><?= (int) $stats['experience'] ?>+</span>
          </div>
          <p class="stat-label">Years Experience</p>
        </div>
        <div class="stat-card">
          <div class="stat-number">
            <span data-counter data-target="<?= (int) $stats['projects'] ?>"
              data-suffix="+"><?= (int) $stats['projects'] ?>+</span>
          </div>
          <p class="stat-label">Projects Completed</p>
        </div>
        <div class="stat-card">
          <div class="stat-number">
            <span data-counter data-target="<?= (int) $stats['clients'] ?>"
              data-suffix="+"><?= (int) $stats['clients'] ?>+</span>
          </div>
          <p class="stat-label">Happy Clients</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ ABOUT ════════════════════════════════════════════════════════════ -->
  <section id="about" class="section" style="border-top: 1px solid var(--border-color);">

    <div class="container">

      <?php $s_abt = get_sec($sec_config, 'about', ['icon'=>'fas fa-user','badge'=>'About Me','title'=>'Who I','title_gradient'=>'Am','subtitle'=>'Passionate developer. Pixel-perfect designer. Problem solver.']); ?>
      <div class="section-header">
        <span class="section-badge"><i class="<?= e($s_abt['icon']) ?>"></i> <?= e($s_abt['badge']) ?></span>
        <h2 class="section-title"><?= e($s_abt['title']) ?> <span class="gradient-text"><?= e($s_abt['title_gradient']) ?></span></h2>
        <p class="section-subtitle"><?= e($s_abt['subtitle']) ?></p>
      </div>

      <div class="idx-about-grid">

        <!-- Left: Photo -->
        <div class="idx-about-img-wrap">
          <div style="position:absolute; inset:-20px; border-radius:var(--radius-xl); background:radial-gradient(circle at 50% 60%, hsla(var(--hue),70%,55%,0.18) 0%, transparent 70%); pointer-events:none;"></div>
          <div class="tilt-card" style="position:relative; border-radius:var(--radius-xl); overflow:hidden; border:1px solid rgba(var(--accent-primary-rgb),0.25); box-shadow:0 0 40px rgba(var(--accent-primary-rgb),0.15);">
            <?php if ($prof['avatar'] && file_exists(ROOT_PATH . '/uploads/profile/' . $prof['avatar'])): ?>
              <img src="<?= e($avatar_url) ?>" alt="<?= e($prof['name'] ?? SITE_OWNER) ?>" class="idx-about-img">
            <?php else: ?>
              <div class="idx-about-img-placeholder"><?= strtoupper(substr($prof['name'] ?? 'I', 0, 1)) ?></div>
            <?php endif; ?>
            <div style="position:absolute; bottom:0; left:0; right:0; height:100px; background:linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 100%);"></div>
            <div style="position:absolute; bottom:16px; left:50%; transform:translateX(-50%); display:flex; align-items:center; gap:8px; background:rgba(0,0,0,0.55); backdrop-filter:blur(10px); border:1px solid rgba(16,185,129,0.4); border-radius:var(--radius-full); padding:8px 18px; white-space:nowrap;">
              <span style="width:8px;height:8px;background:#10B981;border-radius:50%;animation:pulse-dot 2s infinite;flex-shrink:0;"></span>
              <span style="font-size:0.82rem;font-weight:700;color:#fff;">Available for Freelance</span>
            </div>
          </div>
          <div class="idx-stats-row">
            <div class="glass-card" style="padding:16px 10px;text-align:center;">
              <div style="font-size:1.6rem;font-weight:900;color:var(--accent-primary);line-height:1;"><?= (int)($prof['projects_count']??50) ?>+</div>
              <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Projects</div>
            </div>
            <div class="glass-card" style="padding:16px 10px;text-align:center;">
              <div style="font-size:1.6rem;font-weight:900;color:#10B981;line-height:1;"><?= (int)($prof['clients_count']??30) ?>+</div>
              <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Clients</div>
            </div>
            <div class="glass-card" style="padding:16px 10px;text-align:center;">
              <div style="font-size:1.6rem;font-weight:900;color:#F59E0B;line-height:1;"><?= (int)($prof['experience_years']??3) ?>+</div>
              <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.08em;margin-top:4px;">Yrs Exp</div>
            </div>
          </div>
        </div>

        <!-- Right: Content -->
        <div>
          <?php $idx_about_heading = $pdo->query("SELECT value FROM site_settings WHERE `key`='idx_about_heading'")->fetchColumn() ?: 'Building things that are both <span class="gradient-text">beautiful</span> and blazing fast.'; ?>
          <h3 style="font-size:clamp(1.5rem,2.8vw,2.1rem);margin-bottom:20px;line-height:1.2;color:var(--text-primary);">
            <?= $idx_about_heading ?>
          </h3>
          <p style="font-size:1rem;line-height:1.85;color:var(--text-secondary);margin-bottom:28px;">
            <?php if (!empty($prof['bio_short'])): ?>
              <?= e($prof['bio_short']) ?>
            <?php else: ?>
              I'm a full-stack developer passionate about building premium web experiences. I specialize in PHP, React, and modern frontend tech — writing code that's clean, scalable, and delightful to use.
            <?php endif; ?>
          </p>

          <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;padding:20px;background:var(--bg-card);border-radius:var(--radius-lg);border:1px solid var(--border-color);">
            <?php if (!empty($prof['name'])): ?>
              <div style="display:flex;align-items:center;gap:14px;"><i class="fas fa-user" style="width:18px;color:var(--accent-primary);"></i><span style="color:var(--text-muted);font-size:0.85rem;min-width:90px;">Name</span><span style="color:var(--text-primary);font-weight:600;"><?= e($prof['name']) ?></span></div>
            <?php endif; ?>
            <?php if (!empty($prof['location'])): ?>
              <div style="display:flex;align-items:center;gap:14px;"><i class="fas fa-map-marker-alt" style="width:18px;color:var(--accent-primary);"></i><span style="color:var(--text-muted);font-size:0.85rem;min-width:90px;">Location</span><span style="color:var(--text-primary);font-weight:600;"><?= e($prof['location']) ?></span></div>
            <?php endif; ?>
            <?php if (!empty($prof['email'])): ?>
              <div style="display:flex;align-items:center;gap:14px;"><i class="fas fa-envelope" style="width:18px;color:var(--accent-primary);"></i><span style="color:var(--text-muted);font-size:0.85rem;min-width:90px;">Email</span><span style="color:var(--text-primary);font-weight:600;"><?= e($prof['email']) ?></span></div>
            <?php endif; ?>
            <div style="display:flex;align-items:center;gap:14px;"><i class="fas fa-briefcase" style="width:18px;color:var(--accent-primary);"></i><span style="color:var(--text-muted);font-size:0.85rem;min-width:90px;">Experience</span><span style="color:var(--text-primary);font-weight:600;"><?= (int)($prof['experience_years']??3) ?>+ Years</span></div>
          </div>

          <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:32px;">
            <?php foreach(['PHP','React','MySQL','WordPress','Node.js','UI/UX'] as $sk): ?>
              <span style="padding:5px 14px;border-radius:var(--radius-full);background:rgba(var(--accent-primary-rgb),0.10);border:1px solid rgba(var(--accent-primary-rgb),0.28);font-size:0.82rem;font-weight:600;color:var(--accent-primary);"><?= $sk ?></span>
            <?php endforeach; ?>
          </div>

          <div class="idx-about-btns">
            <a href="<?= BASE_URL ?>/about.php" class="btn btn-primary"><i class="fas fa-arrow-right"></i> Full Story</a>
            <a href="<?= BASE_URL ?>/download.php?type=resume" class="btn btn-outline"><i class="fas fa-download"></i> Download CV</a>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- ═══ SKILLS ════════════════════════════════════════════════════════════ -->
  <?php if (!empty($skills_home)): ?>
  <section id="skills" class="section" aria-labelledby="skills-heading">
    <div class="container">
      <?php $s_skl = get_sec($sec_config, 'skills', ['icon'=>'fas fa-bolt','badge'=>'My Expertise','title'=>'Skills &','title_gradient'=>'Technologies','subtitle'=>'A comprehensive overview of my technical proficiency across the full stack.']); ?>
      <div class="section-header sp-anim-header">
        <span class="section-badge"><i class="<?= e($s_skl['icon']) ?>"></i> <?= e($s_skl['badge']) ?></span>
        <h2 id="skills-heading" class="section-title"><?= e($s_skl['title']) ?> <span class="gradient-text"><?= e($s_skl['title_gradient']) ?></span></h2>
        <p class="section-subtitle"><?= e($s_skl['subtitle']) ?></p>
      </div>
      <div class="skills-grid sp-anim-skills">
        <?php foreach ($skills_home as $sk): ?>
        <div class="skill-card tilt-card">
          <div class="skill-icon">
            <?php if (!empty($sk['icon']) && str_starts_with($sk['icon'], 'devicon')): ?>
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
      <div class="text-center" style="margin-top:var(--space-xl);">
        <a href="<?= BASE_URL ?>/skills.php" class="btn btn-outline"><i class="fas fa-arrow-right"></i> View All Skills</a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ SERVICES ══════════════════════════════════════════════════════════ -->
  <?php if (!empty($services_home)): ?>
  <section id="services" class="section" style="border-top:1px solid var(--border-color);" aria-labelledby="services-heading">
    <div class="container">
      <?php $s_svc = get_sec($sec_config, 'services', ['icon'=>'fas fa-tools','badge'=>'What I Offer','title'=>'Services &','title_gradient'=>'Expertise','subtitle'=>'Professional solutions tailored to bring your digital vision to life.']); ?>
      <div class="section-header sp-anim-header">
        <span class="section-badge"><i class="<?= e($s_svc['icon']) ?>"></i> <?= e($s_svc['badge']) ?></span>
        <h2 id="services-heading" class="section-title"><?= e($s_svc['title']) ?> <span class="gradient-text"><?= e($s_svc['title_gradient']) ?></span></h2>
        <p class="section-subtitle"><?= e($s_svc['subtitle']) ?></p>
      </div>
      <div class="services-grid sp-anim-services">
        <?php foreach ($services_home as $svc):
          $svc_features = [];
          if ($svc['features']) { try { $svc_features = json_decode($svc['features'], true) ?? []; } catch(Exception $e) {} }
        ?>
        <div class="flip-card">
          <div class="flip-card-inner">
            <div class="flip-card-front">
              <div class="svc-icon" style="width:70px;height:70px;border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;margin-bottom:16px;background:<?= e($svc['color_gradient']) ?>;">
                <i class="<?= e($svc['icon']) ?>"></i>
              </div>
              <h3 style="margin-bottom:8px;font-size:1.15rem;"><?= e($svc['title']) ?></h3>
              <p style="font-size:.88rem;color:var(--text-secondary);"><?= e($svc['description']) ?></p>
              <div class="flip-hint"><i class="fas fa-sync-alt"></i> Hover to flip</div>
            </div>
            <div class="flip-card-back" style="gap:8px;">
              <div class="svc-icon" style="width:70px;height:70px;border-radius:var(--radius-lg);display:flex;align-items:center;justify-content:center;font-size:2rem;color:#fff;background:<?= e($svc['color_gradient']) ?>;">
                <i class="<?= e($svc['icon']) ?>"></i>
              </div>
              <h3 style="font-size:1rem;margin-bottom:4px;"><?= e($svc['title']) ?></h3>
              <?php if (!empty($svc_features)): ?>
              <ul style="list-style:none;width:100%;text-align:left;">
                <?php foreach (array_slice($svc_features, 0, 4) as $f): ?>
                <li style="font-size:.85rem;padding:5px 0;border-bottom:1px solid rgba(255,255,255,.07);display:flex;align-items:center;gap:8px;color:var(--text-secondary);"><i class="fas fa-check-circle" style="color:var(--accent-success);font-size:.75rem;"></i><?= e($f) ?></li>
                <?php endforeach; ?>
              </ul>
              <?php endif; ?>
              <a href="<?= BASE_URL ?>/hire.php?service=<?= urlencode($svc['title']) ?>" class="btn btn-primary btn-sm" style="margin-top:auto;width:100%;justify-content:center;"><i class="fas fa-paper-plane"></i> Get This Service</a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center" style="margin-top:var(--space-xl);">
        <a href="<?= BASE_URL ?>/services.php" class="btn btn-outline"><i class="fas fa-arrow-right"></i> View All Services</a>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ═══ FEATURED PROJECTS ═════════════════════════════════════════════ -->
  <?php if (!empty($featured)): ?>
    <section id="projects" class="section" aria-labelledby="featured-heading">
      <div class="container">
        <?php $s_prj = get_sec($sec_config, 'projects', ['icon'=>'fas fa-star','badge'=>'Featured Work','title'=>'My','title_gradient'=>'Best Projects','subtitle'=>'A curated selection of projects that showcase my skills and expertise.']); ?>
        <div class="section-header">
          <span class="section-badge"><i class="<?= e($s_prj['icon']) ?>"></i> <?= e($s_prj['badge']) ?></span>
          <h2 id="featured-heading" class="section-title"><?= e($s_prj['title']) ?> <span class="gradient-text"><?= e($s_prj['title_gradient']) ?></span></h2>
          <p class="section-subtitle"><?= e($s_prj['subtitle']) ?></p>
        </div>
        
        <style>
          /* === Swiper Slide Scale Animation === */
          .projects-swiper .swiper-slide {
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease;
            opacity: 0.4;
            transform: scale(0.85);
            width: 85vw;
            max-width: 450px;
          }
          .projects-swiper .swiper-slide-active {
            opacity: 1;
            transform: scale(1);
          }
          /* === Pagination Dots === */
          .projects-swiper .swiper-pagination-bullet {
            background: var(--text-muted);
            opacity: 0.5;
            width: 10px;
            height: 10px;
            transition: all 0.3s ease;
          }
          .projects-swiper .swiper-pagination-bullet-active {
            background: var(--accent-primary);
            opacity: 1;
            width: 24px;
            border-radius: 5px;
          }
          /* === Project Card Premium Orb (shifted down-right) === */
          .projects-swiper .project-card {
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            background: linear-gradient(175deg, #0f0d18 0%, #0a0815 55%, #0f0c24 100%);
            box-shadow: 0 0 0 1px rgba(139, 92, 246, 0.10), 0 8px 40px rgba(0,0,0,0.8);
            display: flex;
            flex-direction: column;
          }
          .projects-swiper .project-card::before {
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
          /* === Featured card glow === */
          .projects-swiper .project-card.featured-card {
            box-shadow:
              0 0 0 1px rgba(139, 92, 246, 0.45),
              0 8px 40px rgba(0, 0, 0, 0.8),
              0 0 60px rgba(139, 92, 246, 0.20);
            border-left: 3px solid rgba(139, 92, 246, 0.75);
          }
          .projects-swiper .project-card.featured-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, rgba(139,92,246,0.9), transparent);
            border-radius: 28px 28px 0 0;
            z-index: 3;
          }
        </style>

        <div class="swiper projects-swiper" id="projects-swiper" style="padding-bottom: 50px; overflow: visible;">
          <div class="swiper-wrapper">
          <?php 
            // Duplicate projects to prevent Swiper empty space bug, but keep original numbering
            $display_featured = $featured;
            $unique_count = count($featured);
            if ($unique_count > 0 && $unique_count < 6) {
                $multiplier = ceil(6 / $unique_count);
                $display_featured = [];
                for ($i = 0; $i < $multiplier; $i++) {
                    $display_featured = array_merge($display_featured, $featured);
                }
            }
            $loop_idx = 0;
            foreach ($display_featured as $proj_item):
              $t_str_idx = $proj_item['tech_stack'] ?? '';
              $tech_arr_idx = json_decode($t_str_idx, true);
              if (!is_array($tech_arr_idx)) {
                $tech_arr_idx = array_filter(array_map('trim', explode(',', $t_str_idx)));
              }
              // Visual index that loops perfectly (01, 02, 03, 01, 02...)
              $visual_index = ($loop_idx % $unique_count) + 1;
              $idx_str = str_pad($visual_index, 2, '0', STR_PAD_LEFT);
              $loop_idx++;
          ?>
            <div class="swiper-slide">
              <article class="project-card <?= !empty($proj_item['featured']) ? 'featured-card' : '' ?>" data-category="<?= e($proj_item['category']) ?>" style="position: relative;">

              <!-- Header row: number + category + featured badge inline -->
              <div class="pc-header">
                <span class="pc-index"><?= $idx_str ?></span>
                <div style="display:flex; flex-direction:column; align-items:flex-end; gap:6px;">
                  <span class="pc-category"><?= e(ucfirst($proj_item['category'])) ?></span>
                  <span style="background: rgba(var(--accent-primary-rgb), 0.18); color: var(--accent-primary); border: 1px solid rgba(var(--accent-primary-rgb), 0.4); padding: 3px 10px; border-radius: 20px; font-size: 0.65rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; display:flex; align-items:center; gap:4px;"><i class="fas fa-star" style="font-size:0.6rem;"></i> Featured</span>
                </div>
              </div>

              <!-- Body: title + tech -->
              <div class="pc-body">
                <a href="<?= BASE_URL ?>/project_details.php?id=<?= $proj_item['id'] ?>" style="text-decoration:none;">
                  <h3 class="pc-title"><?= e($proj_item['title']) ?></h3>
                </a>
                <?php if (!empty($tech_arr_idx)): ?>
                <div class="pc-tech-label">Technologies used</div>
                <div class="pc-tech-list"><?= e(implode(', ', array_slice($tech_arr_idx, 0, 5))) ?></div>
                <?php endif; ?>
              </div>

              <!-- Image -->
              <div class="pc-image-wrap">
                <?php 
                  $fallback_images = ['ph_webapp.png', 'ph_aiml.png', 'ph_workspace.png'];
                  $temp_img = ASSETS_URL . '/images/' . $fallback_images[($loop_idx-1) % 3];
                ?>
                <img src="<?= $temp_img ?>" alt="<?= e($proj_item['title']) ?>" loading="lazy">
                <a href="<?= BASE_URL ?>/project_details.php?id=<?= $proj_item['id'] ?>" class="pc-arrow" aria-label="View <?= e($proj_item['title']) ?>">
                  <i class="fas fa-arrow-up-right-from-square"></i>
                </a>
              </article>
            </div>
          <?php endforeach; ?>
          </div>
          <!-- Pagination -->
          <div class="swiper-pagination"></div>
        </div>
        <div class="text-center" style="margin-top:var(--space-xl);">
          <a href="<?= BASE_URL ?>/projects.php" class="btn btn-outline btn-lg" id="view-all-projects-btn">
            <i class="fas fa-th-large"></i> View All Projects
          </a>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- ═══ LATEST BLOGS ══════════════════════════════════════════════════ -->
  <?php if (!empty($latest_blogs)): ?>
    <section id="blogs" class="section" aria-labelledby="blogs-heading">
      <div class="container">
        <?php $s_blg = get_sec($sec_config, 'blogs', ['icon'=>'fas fa-pen-nib','badge'=>'Thoughts & Insights','title'=>'Latest','title_gradient'=>'Articles','subtitle'=>'Deep dives into web development, engineering principles, and more.']); ?>
        <div class="section-header">
          <span class="section-badge"><i class="<?= e($s_blg['icon']) ?>"></i> <?= e($s_blg['badge']) ?></span>
          <h2 id="blogs-heading" class="section-title"><?= e($s_blg['title']) ?> <span class="gradient-text"><?= e($s_blg['title_gradient']) ?></span></h2>
          <p class="section-subtitle"><?= e($s_blg['subtitle']) ?></p>
        </div>
        <div class="blog-grid" id="blog-grid">
          <?php foreach ($latest_blogs as $i => $post):
            $cover_path  = $post['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $post['cover_image'] : null;
            $post_emojis = ['💡','🚀','⚡'];
            $post_emoji  = $post_emojis[$i % count($post_emojis)];
          ?>
          <article class="blog-card tilt-card">
            <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card-img-wrap" tabindex="-1">
              <?php if ($cover_path && file_exists($cover_path)): ?>
                <img class="blog-card-img" src="<?= BASE_URL ?>/uploads/blog/<?= e($post['cover_image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy">
              <?php else: ?>
                <div class="blog-card-img-placeholder"><?= $post_emoji ?></div>
              <?php endif; ?>
            </a>
            <div class="blog-card-body">
              <div class="blog-card-meta">
                <span class="badge-cat"><?= e($post['category']) ?></span>
                <span class="badge-read-time"><i class="fas fa-clock"></i> <?= (int)$post['read_time'] ?> min</span>
              </div>
              <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card-title"><?= e($post['title']) ?></a>
              <p class="blog-card-excerpt"><?= e($post['excerpt']) ?></p>
              <div class="blog-card-footer">
                <span class="blog-card-date"><?= date('M j, Y', strtotime($post['created_at'])) ?></span>
                <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card-read-link">
                  Read more <i class="fas fa-arrow-right"></i>
                </a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top:var(--space-xl);">
          <a href="<?= BASE_URL ?>/blogs.php" class="btn btn-outline btn-lg" id="view-all-blogs-btn">
            <i class="fas fa-th-large"></i> Go To Blog
          </a>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- ═══ TESTIMONIALS ══════════════════════════════════════════════════ -->
  <?php if (!empty($testimonials)): ?>
    <section id="testimonials" class="section"
      style="border-top:1px solid var(--border-color);border-bottom:1px solid var(--border-color);"
      aria-labelledby="testi-heading">
      <div class="container">
        <?php $s_tst = get_sec($sec_config, 'testimonials', ['icon'=>'fas fa-quote-left','badge'=>'Testimonials','title'=>'What','title_gradient'=>'Clients Say','subtitle'=>'What people say about working with me.']); ?>
        <div class="section-header">
          <span class="section-badge"><i class="<?= e($s_tst['icon']) ?>"></i> <?= e($s_tst['badge']) ?></span>
          <h2 id="testi-heading" class="section-title"><?= e($s_tst['title']) ?> <span class="gradient-text"><?= e($s_tst['title_gradient']) ?></span></h2>
          <?php if (!empty($s_tst['subtitle'])): ?><p class="section-subtitle"><?= e($s_tst['subtitle']) ?></p><?php endif; ?>
        </div>
        <div class="swiper testimonials-swiper swiper-continuous" id="testimonials-swiper">
          <div class="swiper-wrapper">
            <?php foreach ($testimonials as $t): ?>
              <div class="swiper-slide">
                <article class="testimonial-card">
                  <div class="testi-stars">
                    <?= str_repeat('★', min(5, (int) $t['rating'])) ?>    <?= str_repeat('☆', max(0, 5 - (int) $t['rating'])) ?>
                  </div>
                  <p class="testi-content">"<?= e($t['content']) ?>"</p>
                  <div class="testi-author">
                    <div class="testi-avatar">
                      <?php if ($t['avatar']): ?>
                        <img src="<?= BASE_URL ?>/uploads/profile/<?= e($t['avatar']) ?>" alt="<?= e($t['name']) ?>">
                      <?php else: ?>
                        <?= strtoupper(substr($t['name'], 0, 1)) ?>
                      <?php endif; ?>
                    </div>
                    <div>
                      <div class="testi-name"><?= e($t['name']) ?></div>
                      <div class="testi-pos"><?= e($t['position'] . ($t['company'] ? ' · ' . $t['company'] : '')) ?></div>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="swiper-pagination" style="margin-top:24px;position:relative;"></div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <!-- ═══ CONTACT ════════════════════════════════════════════════════════ -->
  <section id="contact" class="section" style="border-top:1px solid var(--border-color);" aria-labelledby="contact-heading">
    <div class="container">
      <?php $s_cnt = get_sec($sec_config, 'contact', ['icon'=>'fas fa-envelope','badge'=>'Get In Touch','title'=>'Let\'s','title_gradient'=>'Connect','subtitle'=>'Have a project in mind? Let\'s talk. I typically respond within 24 hours.']); ?>
      <div class="section-header sp-anim-header">
        <span class="section-badge"><i class="<?= e($s_cnt['icon']) ?>"></i> <?= e($s_cnt['badge']) ?></span>
        <h2 id="contact-heading" class="section-title"><?= e($s_cnt['title']) ?> <span class="gradient-text"><?= e($s_cnt['title_gradient']) ?></span></h2>
        <p class="section-subtitle"><?= e($s_cnt['subtitle']) ?></p>
      </div>
      <div class="contact-grid sp-anim-contact">
        <!-- Left: Info -->
        <div class="contact-info">
          <div class="contact-info-card">
            <h2 style="margin-bottom:6px;">Say <span class="gradient-text">Hello!</span></h2>
            <p style="margin-bottom:var(--space-md);font-size:.95rem;">I'm always excited to hear about new projects and opportunities.</p>
            <div style="display:inline-flex;align-items:center;gap:8px;padding:8px 16px;background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.30);border-radius:var(--radius-full);font-size:.82rem;font-weight:600;color:#10b981;margin-bottom:var(--space-md);">
              <span style="width:8px;height:8px;background:#10b981;border-radius:50%;animation:pulse-dot 2s infinite;display:inline-block;"></span> Currently Available
            </div>
            <div>
              <?php if ($prof['email']): ?>
              <div class="contact-item"><div class="contact-item-icon" style="background:var(--gradient-cta);"><i class="fas fa-envelope"></i></div><div><div class="contact-item-label">Email</div><div class="contact-item-val"><a href="mailto:<?= e($prof['email']) ?>"><?= e($prof['email']) ?></a></div></div></div>
              <?php endif; ?>
              <?php if (!empty($prof['phone'])): ?>
              <div class="contact-item"><div class="contact-item-icon" style="background:linear-gradient(135deg,#10b981,#059669);"><i class="fas fa-phone"></i></div><div><div class="contact-item-label">Phone</div><div class="contact-item-val"><a href="tel:<?= e($prof['phone']) ?>"><?= e($prof['phone']) ?></a></div></div></div>
              <?php endif; ?>
              <?php if ($prof['location']): ?>
              <div class="contact-item"><div class="contact-item-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);"><i class="fas fa-map-marker-alt"></i></div><div><div class="contact-item-label">Location</div><div class="contact-item-val"><?= e($prof['location']) ?></div></div></div>
              <?php endif; ?>
              <div class="contact-item"><div class="contact-item-icon" style="background:linear-gradient(135deg,#38bdf8,#0ea5e9);"><i class="fas fa-clock"></i></div><div><div class="contact-item-label">Response Time</div><div class="contact-item-val">Within 24–48 hours</div></div></div>
            </div>
            <div style="margin-top:var(--space-md);">
              <div class="contact-item-label" style="margin-bottom:12px;">Find Me On</div>
              <div class="hero-socials">
                <?php if (!empty($prof['github_url'])): ?><a href="<?= e($prof['github_url']) ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-github"></i></a><?php endif; ?>
                <?php if (!empty($prof['linkedin_url'])): ?><a href="<?= e($prof['linkedin_url']) ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
                <?php if (!empty($prof['twitter_url'])): ?><a href="<?= e($prof['twitter_url']) ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-x-twitter"></i></a><?php endif; ?>
                <a href="<?= !empty($prof['instagram_url']) ? e($prof['instagram_url']) : 'https://instagram.com/imtiyazahamed' ?>" class="social-link" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/919789710637" class="social-link" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
              </div>
            </div>
          </div>
        </div>
        <!-- Right: Form -->
        <div class="contact-form-wrap">
          <h2 style="margin-bottom:6px;">Send a <span class="gradient-text">Message</span></h2>
          <p style="margin-bottom:var(--space-lg);font-size:.95rem;">Fill in the form below and I'll get back to you as soon as possible.</p>
          <?php if ($contact_success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $contact_success ?></div><?php endif; ?>
          <?php if ($contact_error): ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= e($contact_error) ?></div><?php endif; ?>
          <form method="POST" action="index.php#contact" data-validate id="home-contact-form" novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="contact_submit" value="1">
            <div style="display:none;"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div class="form-row">
              <div class="form-group"><label for="hc-name">Full Name *</label><input type="text" name="name" id="hc-name" class="form-control" placeholder="John Doe" required value="<?= e($_POST['name'] ?? '') ?>"><span class="form-error"></span></div>
              <div class="form-group"><label for="hc-email">Email Address *</label><input type="email" name="email" id="hc-email" class="form-control" placeholder="john@example.com" required value="<?= e($_POST['email'] ?? '') ?>"><span class="form-error"></span></div>
            </div>
            <div class="form-group"><label for="hc-subject">Subject *</label><input type="text" name="subject" id="hc-subject" class="form-control" placeholder="Project Inquiry" required value="<?= e($_POST['subject'] ?? '') ?>"><span class="form-error"></span></div>
            <div class="form-group"><label for="hc-message">Message *</label><textarea name="message" id="hc-message" class="form-control" rows="5" placeholder="Tell me about your project..." required><?= e($_POST['message'] ?? '') ?></textarea><span class="form-error"></span></div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;font-size:1rem;padding:15px;" id="home-contact-submit"><i class="fas fa-paper-plane"></i> Send Message</button>
          </form>
        </div>
      </div>
    </div>
  </section>

  <!-- ═══ CTA ═══════════════════════════════════════════════════════════ -->
  <section class="section" style="border-top:1px solid var(--border-color);">
    <div class="container container-narrow">
      <div class="cta-section">
        <span class="section-badge"><i class="fas fa-rocket"></i> Let's Work Together</span>
        <h2>Ready to Build Something <span class="gradient-text">Extraordinary?</span></h2>
        <p>I'm currently available for freelance projects, collaborations, and full-time opportunities. Let's create something amazing together.</p>
        <div class="cta-buttons">
          <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-lg" id="cta-hire-btn"><i class="fas fa-handshake"></i> Start a Project</a>
          <a href="#contact" class="btn btn-outline btn-lg nav-anchor" id="cta-contact-btn"><i class="fas fa-envelope"></i> Send a Message</a>
        </div>
      </div>
    </div>
  </section>


  <!-- ═══ FOOTER ════════════════════════════════════════════════════════ -->
  <?php require_once 'includes/frontend_footer.php'; ?>

  <!-- Lightbox -->
  <div class="lightbox-overlay" id="lightbox" role="dialog" aria-modal="true" aria-label="Image preview">
    <img class="lightbox-img" src="" alt="Project preview">
    <button class="lightbox-close" id="lightbox-close" aria-label="Close lightbox"><i class="fas fa-times"></i></button>
  </div>

  <!-- Toast Container -->
  <div id="toast-container" aria-live="polite" aria-atomic="true"></div>

  <!-- ═══ SCRIPTS ═══════════════════════════════════════════════════════ -->
  <!-- CDN Libraries (DEFERRED FOR PERFORMANCE) -->
  <script defer src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/typed.js@2.1.0/dist/typed.umd.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- App Scripts -->
  <script defer src="<?= ASSETS_URL ?>/js/theme.js"></script>
  <script defer src="<?= ASSETS_URL ?>/js/particles.js"></script>
  <script defer src="<?= ASSETS_URL ?>/js/animations.js"></script>
  <script defer src="<?= ASSETS_URL ?>/js/main.js"></script>
  <script src="<?= ASSETS_URL ?>/js/typed-init.js"></script>

  <script>
    // ─── Testimonials Swiper ──────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
      if (document.getElementById('testimonials-swiper')) {
        new Swiper('#testimonials-swiper', {
          slidesPerView: 1,
          spaceBetween: 24,
          loop: true,
          freeMode: true,
          speed: 6000,
          autoplay: { delay: 0, disableOnInteraction: false },
          pagination: { el: '.swiper-pagination', clickable: true },
          breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
          },
        });
      }
      if (document.getElementById('projects-swiper')) {
        document.querySelector('#projects-swiper .swiper-wrapper').style.transitionTimingFunction = 'linear';
        new Swiper('#projects-swiper', {
          grabCursor: true,
          centeredSlides: true,
          slidesPerView: 'auto',
          loop: true,
          speed: 4000,
          spaceBetween: 30,
          freeMode: true,
          autoplay: { delay: 0, disableOnInteraction: false },
          pagination: { el: '#projects-swiper .swiper-pagination', clickable: true }
        });
      }
    });
  </script>

  <!-- ─── Parallax Background Scroll Driver ─────────────────── -->
  <script>
    (function() {
      const parallaxSections = document.querySelectorAll('.section-parallax');
      if (!parallaxSections.length) return;

      function updateParallax() {
        const scrollY = window.scrollY;
        parallaxSections.forEach(function(section) {
          const rect = section.getBoundingClientRect();
          // Only process sections near the viewport
          if (rect.bottom < -200 || rect.top > window.innerHeight + 200) return;
          // Calculate how far through the section we've scrolled
          const sectionTop  = section.offsetTop;
          const offset      = (scrollY - sectionTop) * 0.28; // 28% parallax speed
          section.style.setProperty('--parallax-y', offset + 'px');
        });
      }

      // Run on load and on every scroll frame
      updateParallax();
      let ticking = false;
      window.addEventListener('scroll', function() {
        if (!ticking) {
          window.requestAnimationFrame(function() {
            updateParallax();
            ticking = false;
          });
          ticking = true;
        }
      }, { passive: true });
    })();
  </script>

</body>

</html>