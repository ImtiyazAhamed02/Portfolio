<?php
/**
 * Luxora Portfolio — Project Details (Immersive Case Study v3)
 */
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo      = db();
$profData = $pdo->query('SELECT name FROM profile LIMIT 1')->fetch();
$profName = $profData ? $profData['name'] : SITE_OWNER;

$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect(BASE_URL . '/projects.php');

$stmt = $pdo->prepare('SELECT * FROM projects WHERE id=? AND status=1');
$stmt->execute([$id]);
$proj = $stmt->fetch();
if (!$proj) redirect(BASE_URL . '/projects.php');

// Parse tech stack
$t_str      = $proj['tech_stack'] ?? '[]';
$tech_stack = json_decode($t_str, true);
if (!is_array($tech_stack)) {
    $tech_stack = array_values(array_filter(array_map('trim', explode(',', $t_str))));
}

// Related projects
$stmtR = $pdo->prepare('SELECT * FROM projects WHERE category=? AND id!=? AND status=1 ORDER BY featured DESC LIMIT 3');
$stmtR->execute([$proj['category'] ?? 'web', $id]);
$related = $stmtR->fetchAll();
if (count($related) < 3) {
    $need   = 3 - count($related);
    $stmtR2 = $pdo->prepare('SELECT * FROM projects WHERE id!=? AND status=1 AND category!=? ORDER BY featured DESC LIMIT ' . (int)$need);
    $stmtR2->execute([$id, $proj['category'] ?? 'web']);
    $related = array_merge($related, $stmtR2->fetchAll());
}

// Story content
$storyContent = '';
$raw_desc = trim($proj['long_desc'] ?? '');

if (!empty($raw_desc) && !str_starts_with($raw_desc, '{')) {
    // Legacy support: if it has raw HTML or plain text not in JSON, just render it
    $storyContent = $raw_desc;
} else {
    // New system: parse JSON and use fixed template
    $storyData = json_decode($raw_desc, true) ?: [];
    
    $cat  = ucfirst($proj['category'] ?? 'web');
    $desc = e($proj['description'] ?? 'An amazing project.');
    $techList = !empty($tech_stack) ? implode(', ', $tech_stack) : 'modern technologies';

    $chaptersConfig = [
        [
            'id'    => 'challenge',
            'icon'  => 'fas fa-lightbulb',
            'title' => 'The Challenge',
            'default' => "Every great project begins with a problem worth solving. This <strong>{$cat}</strong> project was born from a real-world need: {$desc}\n\nThe goal was clear — create something that not only works flawlessly under the hood, but also delivers a premium experience users genuinely enjoy."
        ],
        [
            'id'    => 'approach',
            'icon'  => 'fas fa-map-signs',
            'title' => 'The Approach',
            'default' => "Rather than jumping straight into code, the project kicked off with thorough planning. User flows were mapped, wireframes sketched, and architecture carefully designed to ensure scalability from day one.\n\nThe technology choices were intentional — each tool selected because it was the right one, not simply the most popular."
        ],
        [
            'id'    => 'technical',
            'icon'  => 'fas fa-cogs',
            'title' => 'Technical Decisions',
            'default' => "The stack — <strong>{$techList}</strong> — was chosen for its proven reliability and performance. Each layer was designed to be modular, making it easy to extend as requirements evolved.\n\nPerformance was a first-class citizen: optimized queries, lazy-loaded assets, and efficient rendering pipelines from the start."
        ],
        [
            'id'    => 'build',
            'icon'  => 'fas fa-hammer',
            'title' => 'The Build',
            'default' => "Development followed a structured sprint cycle. Backend was established first, then the frontend was built on top, allowing both layers to be tested and refined independently before integration.\n\nSpecial attention was paid to edge cases, error handling, and accessibility — ensuring robustness for all users in all conditions."
        ],
        [
            'id'    => 'result',
            'icon'  => 'fas fa-trophy',
            'title' => 'The Result',
            'default' => "The final deliverable is a polished, production-ready application that has achieved its original goals and more. The codebase is clean, documented, and built for long-term maintainability.\n\nFrom concept to deployment, this project represents the depth of planning and craft that goes into every piece of work in this portfolio."
        ]
    ];

    $html = '';
    foreach ($chaptersConfig as $ch) {
        $content = !empty($storyData[$ch['id']]) ? e($storyData[$ch['id']]) : $ch['default'];
        // Convert double breaks to separate paragraphs safely
        $paragraphs = array_filter(array_map('trim', preg_split('/\n\s*\n/', $content)));
        
        $html .= '<div class="chapter-block">';
        $html .= '<div class="chapter-icon-wrap"><i class="' . $ch['icon'] . '"></i></div>';
        $html .= '<div class="chapter-body">';
        $html .= '<h3 class="chapter-title">' . $ch['title'] . '</h3>';
        
        foreach ($paragraphs as $p) {
            // Allows basic HTML if it was in the default, or escapes if from user
            $html .= '<p>' . nl2br($p) . '</p>';
        }
        
        $html .= '</div></div>';
    }
    
    $storyContent = $html;
}

// Hero image (safe)
$heroImg = (!empty($proj['image']) && file_exists(ROOT_PATH . '/uploads/projects/' . $proj['image']))
           ? BASE_URL . '/uploads/projects/' . e($proj['image'])
           : null;

// Icon map for tech pills
$iconMap = [
    'php'=>'fab fa-php','mysql'=>'fas fa-database','javascript'=>'fab fa-js-square',
    'react'=>'fab fa-react','vue'=>'fab fa-vuejs','node'=>'fab fa-node-js',
    'nodejs'=>'fab fa-node-js','node.js'=>'fab fa-node-js','html'=>'fab fa-html5',
    'html5'=>'fab fa-html5','css'=>'fab fa-css3-alt','css3'=>'fab fa-css3-alt',
    'python'=>'fab fa-python','git'=>'fab fa-git-alt','docker'=>'fab fa-docker',
    'wordpress'=>'fab fa-wordpress','figma'=>'fab fa-figma','aws'=>'fab fa-aws',
    'laravel'=>'fab fa-laravel','bootstrap'=>'fab fa-bootstrap','sass'=>'fab fa-sass',
    'gsap'=>'fas fa-bolt','mongodb'=>'fas fa-leaf','three.js'=>'fas fa-cube',
    'threejs'=>'fas fa-cube','tailwind'=>'fas fa-wind','socket.io'=>'fas fa-plug',
    'yt-dlp'=>'fas fa-download','redis'=>'fas fa-server',
];
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($proj['title']) ?> — Case Study | <?= e($profName) ?></title>
  <meta name="description" content="<?= e($proj['description'] ?? '') ?>">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;900&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
  /* ═══════════════════════════════════════════════════════════
     READING PROGRESS
  ═══════════════════════════════════════════════════════════ */
  #reading-progress {
    position: fixed; top: 0; left: 0; height: 3px; width: 0%;
    background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
    z-index: 99999; transition: width 0.08s linear;
    box-shadow: 0 0 20px rgba(var(--accent-primary-rgb),1.0), 0 0 50px rgba(var(--accent-primary-rgb),0.60);
  }

  /* ═══════════════════════════════════════════════════════════
     HERO — FULL VIEWPORT
  ═══════════════════════════════════════════════════════════ */
  .pd-hero {
    position: relative;
    min-height: 100vh;
    display: flex;
    align-items: flex-end;
    overflow: hidden;
    padding-bottom: 80px;
  }

  /* Container for mobile image header */
  .pd-hero-img-mobile { display: none; }


  /* Spline 3D viewer fills the hero */
  .pd-spline-bg {
    position: absolute;
    inset: 0; z-index: 0;
    width: 100%; height: 100%;
  }
  .pd-spline-bg spline-viewer,
  .pd-spline-bg iframe {
    width: 100%; height: 100%;
    border: 0; display: block;
  }

  /* Fallback particle canvas when no Spline */
  #pd-canvas {
    position: absolute; inset: 0; z-index: 0;
    width: 100%; height: 100%;
  }

  /* Project image overlay on the right side of hero */
  .pd-hero-img-float {
    position: absolute;
    right: 0; top: 50%;
    transform: translateY(-50%);
    width: 52%;
    max-width: 860px;
    z-index: 1;
    border-radius: var(--radius-xl) 0 0 var(--radius-xl);
    overflow: hidden;
    box-shadow: -40px 0 120px rgba(0,0,0,.8);
  }
  .pd-hero-img-float img {
    width: 100%; height: 100%; object-fit: cover;
    display: block; opacity: .75;
    transition: opacity .5s ease;
  }
  .pd-hero-img-float::before {
    content: '';
    position: absolute; inset: 0; z-index: 2;
    background: linear-gradient(to right, var(--bg-primary) 0%, transparent 50%);
  }

  /* Dark overlay on top of spline so text is readable */
  .pd-hero-veil {
    position: absolute; inset: 0; z-index: 1;
    background: linear-gradient(135deg, rgba(5,5,16,.92) 0%, rgba(5,5,16,.5) 60%, transparent 100%);
  }

  .pd-hero-content {
    position: relative; z-index: 3;
    max-width: 640px;
    padding-top: calc(var(--navbar-height) + 60px);
  }

  /* Breadcrumb */
  .pd-breadcrumb {
    display: flex; align-items: center; gap: 10px;
    font-size: .85rem; color: var(--text-muted);
    margin-bottom: 28px;
  }
  .pd-breadcrumb a { color: var(--text-muted); text-decoration: none; transition: color .2s; }
  .pd-breadcrumb a:hover { color: var(--accent-primary); }
  .pd-breadcrumb-sep { opacity: .3; }

  /* Category badge (glowing) */
  .pd-cat-badge {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 5px 14px;
    background: rgba(var(--accent-primary-rgb),.12);
    border: 1px solid rgba(var(--accent-primary-rgb),.35);
    border-radius: var(--radius-full);
    font-size: .75rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase;
    color: var(--accent-primary);
    animation: badge-glow 3s ease-in-out infinite;
  }
  @keyframes badge-glow {
   0%,100% { box-shadow: 0 0 12px rgba(var(--accent-primary-rgb),.50), 0 0 25px rgba(var(--accent-primary-rgb),.25); text-shadow: 0 0 8px rgba(var(--accent-primary-rgb),.70); }
    50%      { box-shadow: 0 0 28px rgba(var(--accent-primary-rgb),.90), 0 0 60px rgba(var(--accent-primary-rgb),.45); text-shadow: 0 0 16px rgba(var(--accent-primary-rgb),1.0); }
  }

  .pd-title {
    font-size: clamp(2.8rem, 6vw, 4.5rem);
    font-weight: 900; letter-spacing: -.02em;
    line-height: 1.05; color: #fff;
    -webkit-text-fill-color: #fff;
    margin: 18px 0 20px;
  }
  .pd-title .accent {
    color: var(--accent-primary);
    -webkit-text-fill-color: var(--accent-primary);
    position: relative;
  }
  .pd-title .accent::after {
    content: '';
    position: absolute; bottom: -4px; left: 0; right: 0;
    height: 3px;
    background: var(--accent-primary);
    opacity: .4; border-radius: 2px;
  }

  .pd-tagline {
    font-size: 1.15rem; line-height: 1.75;
    color: rgba(255,255,255,.7);
    margin-bottom: 36px; max-width: 560px;
  }

  .pd-hero-btns { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 48px; }

  /* Scroll indicator */
  .pd-scroll-hint {
    display: flex; align-items: center; gap: 10px;
    font-size: .82rem; color: rgba(255,255,255,.4); font-weight: 600;
    letter-spacing: .06em; text-transform: uppercase;
  }
  .pd-scroll-line {
    width: 40px; height: 2px;
    background: linear-gradient(90deg, var(--accent-primary), transparent);
    border-radius: 2px;
    animation: scroll-line-grow 2s ease-in-out infinite;
  }
  @keyframes scroll-line-grow {
    0%,100% { width: 36px; opacity: .4; }
    50%      { width: 56px; opacity: 1; }
  }
  .pd-scroll-arrow { animation: bounce-down 2s ease-in-out infinite; }
  @keyframes bounce-down {
    0%,100% { transform: translateY(0); }
    50%      { transform: translateY(6px); }
  }

  /* ═══════════════════════════════════════════════════════════
     METRICS TICKER ROW
  ═══════════════════════════════════════════════════════════ */
  .pd-metrics {
    background: var(--bg-secondary);
    border-top: 1px solid var(--border-color);
    border-bottom: 1px solid var(--border-color);
  }
  .pd-metrics-inner {
    display: flex; overflow-x: auto; scrollbar-width: none; gap: 0;
  }
  .pd-metrics-inner::-webkit-scrollbar { display: none; }
  .pd-metric-item {
    flex: 1; min-width: 160px;
    display: flex; flex-direction: column; align-items: center;
    padding: 36px 20px;
    border-right: 1px solid var(--border-color);
    transition: background .3s;
  }
  .pd-metric-item:last-child { border-right: none; }
  .pd-metric-item:hover { background: rgba(var(--accent-primary-rgb),.06); }
  .pd-metric-icon {
    width: 48px; height: 48px;
    border-radius: 50%;
    background: rgba(var(--accent-primary-rgb),.12);
    border: 1px solid rgba(var(--accent-primary-rgb),.25);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: var(--accent-primary);
    margin-bottom: 14px;
    transition: all .3s;
  }
  .pd-metric-item:hover .pd-metric-icon {
    background: var(--accent-primary);
    color: #050510;
    box-shadow: 0 8px 24px rgba(var(--accent-primary-rgb),.4);
  }
  .pd-metric-val {
    font-size: 1.9rem; font-weight: 900;
    color: var(--accent-primary); line-height: 1;
    margin-bottom: 6px;
  }
  .pd-metric-lbl {
    font-size: .75rem; font-weight: 700;
    color: var(--text-muted); text-transform: uppercase; letter-spacing: .1em;
  }

  /* ═══════════════════════════════════════════════════════════
     STORY SECTION — SPLIT LAYOUT
  ═══════════════════════════════════════════════════════════ */
  .pd-body { padding: 100px 0; }
  .pd-body-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 80px;
    align-items: start;
  }
  @media (max-width: 1100px) { .pd-body-grid { grid-template-columns: 1fr; gap: 60px; } }

  /* Intro quote */
  .pd-intro-quote {
    font-size: 1.35rem; font-weight: 700;
    line-height: 1.75; color: var(--text-primary);
    padding: 36px 44px;
    background: var(--bg-glass);
    border-left: 5px solid var(--accent-primary);
    border-radius: 0 var(--radius-xl) var(--radius-xl) 0;
    margin-bottom: 72px;
    backdrop-filter: blur(12px);
    box-shadow: 0 4px 32px rgba(var(--accent-primary-rgb),.08);
    position: relative;
  }
  .pd-intro-quote::before {
    content: '\201C';
    position: absolute; top: -20px; left: 40px;
    font-size: 7rem; line-height: 1; font-family: Georgia, serif;
    color: var(--accent-primary); opacity: .2;
    pointer-events: none;
  }

  /* Chapter blocks — timeline */
  .chapters-timeline {
    position: relative;
    /* leave left space for the icon column (56px) + gap (28px) */
  }
  /* Vertical connecting line centered on the 56px icon column */
  .chapters-timeline::before {
    content: '';
    position: absolute;
    /* center = half icon width = 28px */
    left: 27px;
    /* Start below first icon, end above last icon */
    top: 56px;
    bottom: 56px;
    width: 2px;
    background: linear-gradient(
      to bottom,
      var(--accent-primary),
      rgba(var(--accent-primary-rgb), 0)
    );
    opacity: .3;
    border-radius: 2px;
  }

  .chapter-block {
    display: flex;
    align-items: flex-start;  /* icon aligns to top of text */
    gap: 28px;
    margin-bottom: 52px;
    position: relative;
  }
  .chapter-block:last-child { margin-bottom: 0; }

  /* Icon circle — sits above the connecting line */
  .chapter-icon-wrap {
    flex-shrink: 0;
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: rgba(var(--accent-primary-rgb), .10);
    border: 2px solid rgba(var(--accent-primary-rgb), .3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    color: var(--accent-primary);
    /* Remove any top offset — flex align-items:flex-start handles it */
    margin-top: 0;
    z-index: 1;
    transition: background .4s ease, box-shadow .4s ease, color .4s ease;
  }
  .chapter-block.is-visible .chapter-icon-wrap {
    background: var(--accent-primary);
    color: #050510;
    box-shadow: 0 0 25px rgba(var(--accent-primary-rgb), .80), 0 0 55px rgba(var(--accent-primary-rgb), .40);
  }

  /* ─── Chapter body — force ALL children to single-column block layout ─── */
  .chapter-body {
    flex: 1;
    padding-top: 8px;
    min-width: 0;
    display: block !important;    /* never become flex/grid */
  }
  /* Aggressively reset any flex/grid/columns that long_desc HTML might inject */
  .chapter-body > *,
  .chapter-body div,
  .chapter-body section {
    display: block !important;
    width: 100% !important;
    max-width: 100% !important;
    columns: unset !important;
    column-count: 1 !important;
    grid-template-columns: none !important;
    flex-direction: column !important;
  }
  .chapter-body p {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--text-secondary);
    margin: 0 0 14px;
    column-count: 1 !important;
    columns: unset !important;
    display: block !important;
    width: 100% !important;
  }
  .chapter-body p:last-child { margin-bottom: 0; }
  .chapter-body p + p { margin-top: 0; }

  /* FAIL-SAFE: Hide any residual chapter labels from legacy data */
  .chapter-num, .chapter-label { display: none !important; }
  .story-chapter { margin-bottom: 40px; }

  /* Chapter title & content typography */
  .chapter-title {
    font-size: 1.45rem;
    font-weight: 800;
    line-height: 1.2;
    margin: 0 0 14px;
    color: var(--text-primary);
    -webkit-text-fill-color: var(--text-primary);
    letter-spacing: -.01em;
  }
  /* Stage label above title (if present in content) */
  .chapter-stage-label {
    display: block;
    font-size: .7rem; font-weight: 800; letter-spacing: .18em;
    text-transform: uppercase;
    color: var(--accent-primary); opacity: .65;
    margin-bottom: 6px;
  }

  /* Tech pills section */
  .pd-tech-section { margin-top: 72px; padding-top: 56px; border-top: 1px solid var(--border-color); }
  .pd-tech-title {
    display: flex; align-items: center; gap: 12px;
    font-size: 1.2rem; font-weight: 800; color: var(--text-primary);
    -webkit-text-fill-color: var(--text-primary);
    margin-bottom: 24px;
  }
  .pd-tech-title i { color: var(--accent-primary); }
  /* ── Premium Tech Pills (glassmorphism border-glow) ── */
  .pd-pills { display: flex; flex-wrap: wrap; gap: 10px; }
  .pd-pill {
    display: inline-flex; align-items: center; gap: 9px;
    padding: 10px 18px;
    background: rgba(255,255,255,.03);
    border: 1px solid rgba(255,255,255,.10);
    border-radius: var(--radius-full);
    font-size: .88rem; font-weight: 700; color: var(--text-secondary);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: all .3s cubic-bezier(.4,0,.2,1);
    cursor: default; position: relative;
  }
  .pd-pill i { font-size: .95rem; color: var(--accent-primary); transition: transform .25s; }
  .pd-pill:hover {
    background: rgba(var(--accent-primary-rgb),.08);
    border-color: rgba(var(--accent-primary-rgb),.55);
    color: var(--accent-primary);
    transform: translateY(-3px);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.15), 0 0 18px rgba(var(--accent-primary-rgb),.2);
  }
  .pd-pill:hover i { transform: scale(1.2); }

  /* ═══════════════════════════════════════════════════════════
     SIDEBAR — STICKY
  ═══════════════════════════════════════════════════════════ */
  /* ── Premium Glassmorphism Sidebar Cards ──────────────── */
  .pd-sidebar {
    position: sticky;
    top: calc(var(--navbar-height) + 28px);
  }
  .pd-sidebar-card {
    background: linear-gradient(135deg, rgba(255,255,255,0.055) 0%, rgba(255,255,255,0.02) 100%);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: var(--radius-xl);
    padding: 28px;
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    margin-bottom: 20px;
    transition: all .4s cubic-bezier(.4,0,.2,1);
    position: relative; overflow: hidden;
    box-shadow: 0 8px 32px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.07);
  }
  .pd-sidebar-card::after {
    content: ''; position: absolute;
    inset: 0; border-radius: inherit;
    background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.06) 0%, transparent 55%);
    opacity: 0; transition: opacity .4s;
    pointer-events: none;
  }
  .pd-sidebar-card:hover {
    border-color: rgba(var(--accent-primary-rgb),.30);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.12), 0 12px 40px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.10);
  }
  .pd-sidebar-card:hover::after { opacity: 1; }
  .pd-sidebar-card-title {
    font-size: .78rem; font-weight: 800; text-transform: uppercase; letter-spacing: .14em;
    color: rgba(var(--accent-primary-rgb),0.7);
    display: flex; align-items: center; gap: 9px;
    padding-bottom: 16px; margin-bottom: 18px;
    border-bottom: 1px solid rgba(255,255,255,.06);
  }
  .pd-sidebar-card-title i { color: var(--accent-primary); }

  /* ── Snapshot info rows ─────────────────────────────────── */
  .pd-info-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 12px 0; font-size: .875rem;
    border-bottom: 1px solid rgba(255,255,255,.05);
    transition: background .2s;
  }
  .pd-info-row:last-child { border-bottom: none; padding-bottom: 0; }
  .pd-info-row .pk {
    color: var(--text-muted); display: flex; align-items: center; gap: 8px;
    font-size: .8rem; font-weight: 600; letter-spacing: .02em;
  }
  .pd-info-row .pk i { color: var(--accent-primary); opacity: .7; width: 14px; text-align: center; }
  .pd-info-row .pv {
    font-weight: 700; font-size: .85rem;
    color: var(--text-primary);
    background: rgba(var(--accent-primary-rgb),.06);
    padding: 3px 10px; border-radius: 100px;
    border: 1px solid rgba(var(--accent-primary-rgb),.12);
  }

  /* Light-theme overrides for glassmorphism cards */
  [data-theme="light"] .pd-sidebar-card {
    background: linear-gradient(135deg, rgba(255,255,255,.85) 0%, rgba(255,255,255,.6) 100%);
    border-color: rgba(0,0,0,.08);
    box-shadow: 0 8px 32px rgba(0,0,0,.10), inset 0 1px 0 rgba(255,255,255,.9);
  }
  [data-theme="light"] .pd-sidebar-card-title { border-color: rgba(0,0,0,.07); }
  [data-theme="light"] .pd-info-row { border-color: rgba(0,0,0,.05); }
  [data-theme="light"] .pd-link-btn {
    background: rgba(0,0,0,.03); border-color: rgba(0,0,0,.10); color: var(--text-secondary);
  }
  [data-theme="light"] .pd-link-btn:not(.primary):hover {
    background: rgba(var(--accent-primary-rgb),.07);
  }
  [data-theme="light"] .pd-hire-card {
    border-color: rgba(var(--accent-primary-rgb),.2);
  }
  [data-theme="light"] .pd-related-card {
    background: rgba(255,255,255,.7); border-color: rgba(0,0,0,.08);
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
  }

  /* ── Glass Link Buttons ──────────────────────────────── */
  .pd-link-btn {
    display: flex; align-items: center; justify-content: center; gap: 12px;
    width: 100%; padding: 14px 20px;
    border-radius: var(--radius-lg);
    font-size: .92rem; font-weight: 700;
    text-decoration: none; color: var(--text-secondary);
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    transition: all .35s cubic-bezier(.4,0,.2,1); margin-bottom: 10px;
    cursor: pointer; font-family: inherit; position: relative; overflow: hidden;
  }
  .pd-link-btn::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.08) 0%, transparent 60%);
    opacity: 0; transition: opacity .35s ease;
  }
  .pd-link-btn:last-child { margin-bottom: 0; }
  .pd-link-btn:not(.primary):hover {
    background: rgba(255,255,255,.05);
    border-color: rgba(var(--accent-primary-rgb),.6);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.2), 0 0 20px rgba(var(--accent-primary-rgb),.15), inset 0 0 20px rgba(var(--accent-primary-rgb),.04);
    color: var(--accent-primary);
    transform: translateY(-2px);
  }
  .pd-link-btn:not(.primary):hover::before { opacity: 1; }
  .pd-link-btn i { font-size: 1rem; transition: transform .25s; }
  .pd-link-btn:hover i { transform: scale(1.15); }
  /* Primary / CTA button — glossy glass, border glow only */
  .pd-link-btn.primary {
    background: rgba(var(--accent-primary-rgb), 0.12);
    border: 1px solid rgba(var(--accent-primary-rgb), 0.5);
    color: var(--accent-primary);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.15), 0 0 18px rgba(var(--accent-primary-rgb),.2);
    animation: border-glow-pulse 2.5s ease-in-out infinite;
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
  }
  @keyframes border-glow-pulse {
    0%,100% { box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.2), 0 0 16px rgba(var(--accent-primary-rgb),.2); }
    50% { box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.5), 0 0 32px rgba(var(--accent-primary-rgb),.4); }
  }
  .pd-link-btn.primary:hover {
    background: rgba(var(--accent-primary-rgb), 0.20);
    border-color: rgba(var(--accent-primary-rgb), 0.9);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.5), 0 0 40px rgba(var(--accent-primary-rgb),.5), inset 0 0 30px rgba(var(--accent-primary-rgb),.08);
    transform: translateY(-3px); color: var(--accent-primary); animation: none;
  }

  /* ── Premium Hire CTA Card ─────────────────────────────── */
  .pd-hire-card {
    background:
      radial-gradient(ellipse at 80% 10%, rgba(var(--accent-primary-rgb),.18) 0%, transparent 55%),
      radial-gradient(ellipse at 20% 90%, rgba(var(--accent-secondary-rgb, 168,85,247),.12) 0%, transparent 50%),
      linear-gradient(135deg, rgba(255,255,255,0.06) 0%, rgba(255,255,255,0.01) 100%);
    border: 1px solid rgba(var(--accent-primary-rgb),.3);
    text-align: center; 
    padding: 40px 28px;
    border-radius: var(--radius-xl);
    position: relative; overflow: hidden;
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.08), 0 16px 48px rgba(0,0,0,.3), inset 0 1px 0 rgba(255,255,255,.08);
  }
  /* corner glow orb */
  .pd-hire-card::before {
    content: ''; position: absolute;
    top: -40px; right: -40px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(var(--accent-primary-rgb),.35) 0%, transparent 70%);
    pointer-events: none;
  }
  .pd-hire-emoji { 
    font-size: 3rem; 
    margin-bottom: 18px; 
    display: inline-block;
    filter: drop-shadow(0 0 14px rgba(var(--accent-primary-rgb),.55));
    animation: float-emoji 3.5s ease-in-out infinite;
  }
  @keyframes float-emoji {
    0%,100% { transform: translateY(0) rotate(-4deg); }
    50% { transform: translateY(-10px) rotate(4deg); }
  }
  .pd-hire-title { 
    font-size: 1.3rem; 
    font-weight: 900; 
    margin-bottom: 10px; 
    color: var(--text-primary);
    line-height: 1.25;
    letter-spacing: -.02em;
  }
  .pd-hire-card > p { 
    font-size: .88rem; 
    color: var(--text-muted); 
    margin-bottom: 26px; 
    line-height: 1.65; 
  }

  /* ═══════════════════════════════════════════════════════════
     RELATED PROJECTS — Premium Cards
  ═══════════════════════════════════════════════════════════ */
  .pd-related { padding: 80px 0 80px; border-top: 1px solid var(--border-color); }
  .pd-related-title {
    font-size: 1.8rem; font-weight: 800;
    color: var(--text-primary); -webkit-text-fill-color: var(--text-primary);
    margin-bottom: 40px;
    display: flex; align-items: center; gap: 14px;
  }
  .pd-related-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 28px;
  }
  .pd-related-card {
    background: linear-gradient(135deg, rgba(255,255,255,.05) 0%, rgba(255,255,255,.01) 100%);
    border: 1px solid rgba(255,255,255,.08);
    border-radius: 20px; overflow: hidden;
    text-decoration: none; color: inherit;
    display: flex; flex-direction: column;
    transition: all .4s cubic-bezier(.4,0,.2,1);
    backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px);
    box-shadow: 0 8px 32px rgba(0,0,0,.25), inset 0 1px 0 rgba(255,255,255,.07);
    position: relative;
  }
  .pd-related-card::before {
    content: ''; position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.07) 0%, transparent 55%);
    opacity: 0; transition: opacity .4s; pointer-events: none; z-index: 0;
  }
  .pd-related-card:hover {
    border-color: rgba(var(--accent-primary-rgb),.45);
    box-shadow: 0 0 0 1px rgba(var(--accent-primary-rgb),.15), 0 20px 60px rgba(0,0,0,.4), 0 0 40px rgba(var(--accent-primary-rgb),.12);
    transform: translateY(-10px) scale(1.01);
    color: inherit;
  }
  .pd-related-card:hover::before { opacity: 1; }
  /* Thumb area */
  .pd-related-thumb-wrap {
    position: relative; height: 200px; overflow: hidden;
  }
  .pd-related-thumb {
    width: 100%; height: 100%; object-fit: cover; display: block;
    transition: transform .6s cubic-bezier(.4,0,.2,1);
  }
  .pd-related-card:hover .pd-related-thumb { transform: scale(1.07); }
  .pd-related-thumb-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(to top, rgba(4,4,18,.85) 0%, rgba(4,4,18,.15) 50%, transparent 100%);
    z-index: 1;
  }
  /* Arrow icon on hover */
  .pd-related-arrow {
    position: absolute; bottom: 16px; right: 16px; z-index: 2;
    width: 38px; height: 38px; border-radius: 50%;
    background: rgba(var(--accent-primary-rgb),.15);
    border: 1px solid rgba(var(--accent-primary-rgb),.4);
    backdrop-filter: blur(8px);
    display: flex; align-items: center; justify-content: center;
    color: var(--accent-primary); font-size: .85rem;
    transform: translate(6px, 6px); opacity: 0;
    transition: all .35s cubic-bezier(.4,0,.2,1);
  }
  .pd-related-card:hover .pd-related-arrow { transform: translate(0,0); opacity: 1; }
  /* Placeholder when no image */
  .pd-related-placeholder {
    width: 100%; height: 200px;
    background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.1) 0%, rgba(var(--accent-secondary-rgb,168,85,247),.06) 100%);
    display: flex; align-items: center; justify-content: center;
    font-size: 2.4rem; color: var(--accent-primary);
    position: relative;
  }
  .pd-related-placeholder::after {
    content: ''; position: absolute; inset: 0;
    background: radial-gradient(ellipse at center, rgba(var(--accent-primary-rgb),.12) 0%, transparent 70%);
  }
  /* Index number */
  .pd-related-num {
    position: absolute; top: 14px; left: 18px; z-index: 2;
    font-size: 3.5rem; font-weight: 900; line-height: 1;
    color: rgba(255,255,255,.06); pointer-events: none;
    font-variant-numeric: tabular-nums;
  }
  .pd-related-body { padding: 22px 22px 26px; flex: 1; position: relative; z-index: 1; }
  .pd-related-cat {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 3px 10px; border-radius: 100px;
    font-size: .68rem; font-weight: 800; letter-spacing: .1em; text-transform: uppercase;
    background: rgba(var(--accent-primary-rgb),.1); border: 1px solid rgba(var(--accent-primary-rgb),.25);
    color: var(--accent-primary); margin-bottom: 10px;
  }
  .pd-related-body h4 {
    font-size: 1.08rem; font-weight: 700; margin: 0 0 8px;
    line-height: 1.3;
    transition: color .25s ease;
  }
  .pd-related-card:hover h4 { color: var(--accent-primary); }
  .pd-related-body p {
    font-size: .83rem; color: var(--text-muted); line-height: 1.6;
    display: -webkit-box; -webkit-line-clamp: 2;
    -webkit-box-orient: vertical; overflow: hidden;
  }

  /* ═══════════════════════════════════════════════════════════
     STICKY CTA BAR
  ═══════════════════════════════════════════════════════════ */
  #pd-sticky {
    position: fixed; bottom: 0; left: 0; right: 0;
    background: rgba(5,5,16,.94);
    backdrop-filter: blur(20px);
    border-top: 1px solid var(--border-color);
    padding: 14px 32px;
    display: flex; align-items: center; justify-content: space-between; gap: 16px;
    z-index: 500;
    transform: translateY(100%);
    transition: transform .4s cubic-bezier(.4,0,.2,1);
  }
  @media (max-width: 768px) {
    #pd-sticky {
      bottom: calc(90px + env(safe-area-inset-bottom)); /* Lift above mobile nav */
      left: 12px; right: 12px;
      border-radius: 16px;
      border: 1px solid var(--border-color);
      box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
  }
  #pd-sticky.show { transform: translateY(0); }
  [data-theme="light"] #pd-sticky { background: rgba(248,250,252,.96); }
  .pd-sticky-title { font-weight: 700; font-size: 1rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 340px; }
  .pd-sticky-btns { display: flex; gap: 10px; flex-shrink: 0; }

  /* ═══════════════════════════════════════════════════════════
     LIGHTBOX (only when image exists)
  ═══════════════════════════════════════════════════════════ */
  #pd-lightbox {
    position: fixed; inset: 0; background: rgba(0,0,0,.95);
    z-index: 9990; display: flex; align-items: center; justify-content: center; padding: 24px;
    opacity: 0; visibility: hidden; transition: all .35s ease;
  }
  #pd-lightbox.open { opacity: 1; visibility: visible; }
  #pd-lightbox img { max-width: 95vw; max-height: 90vh; border-radius: var(--radius-xl); box-shadow: 0 40px 100px rgba(0,0,0,.9); transform: scale(.92); transition: transform .35s ease; }
  #pd-lightbox.open img { transform: scale(1); }
  .pd-lb-close {
    position: absolute; top: 20px; right: 20px;
    width: 50px; height: 50px; border-radius: 50%;
    background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2);
    color: #fff; font-size: 1.2rem; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .25s; backdrop-filter: blur(8px);
  }
  .pd-lb-close:hover { background: rgba(255,255,255,.25); transform: rotate(90deg); }

  .copy-toast.show { opacity: 1; transform: translateX(-50%) translateY(0); }

  /* ═══════════════════════════════════════════════════════════
     MOBILE OVERRIDES
  ═══════════════════════════════════════════════════════════ */
  @media (max-width: 1100px) {
    .pd-body-grid { grid-template-columns: 1fr; gap: 48px; }
    .pd-sidebar { position: relative; top: unset; }
  }

  @media (max-width: 768px) {
    /* Hero */
    .pd-hero { min-height: unset; padding-bottom: 48px; padding-top: 20px; align-items: flex-start; }
    .pd-hero-content { padding-top: calc(var(--navbar-height) + 12px); max-width: 100%; text-align: center; }
    .pd-hero-img-mobile {
      display: block;
      width: 100%;
      height: 240px;
      border-radius: var(--radius-lg);
      margin-bottom: 24px;
      overflow: hidden;
      box-shadow: 0 20px 40px rgba(0,0,0,0.4);
    }
    .pd-hero-img-mobile img { width: 100%; height: 100%; object-fit: cover; }

    .pd-title { font-size: clamp(2rem, 8vw, 3rem); margin: 12px auto 14px; text-align: center; }
    .pd-tagline { font-size: 0.95rem; margin: 0 auto 24px; text-align: center; }
    .pd-hero-btns { gap: 10px; margin-bottom: 32px; justify-content: center; }
    .pd-hero-btns .btn { padding: 12px 18px; font-size: 0.85rem; }

    /* Completely hide the floating image — it covers text */
    .pd-hero-img-float { display: none; }
    .pd-scroll-hint { display: none; }
    .pd-breadcrumb { font-size: 0.78rem; gap: 6px; margin-bottom: 18px; justify-content: center; }

    /* Metrics */
    .pd-metrics-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      overflow: visible;
    }
    .pd-metric-item {
      min-width: 0; padding: 20px 10px;
      border-bottom: 1px solid var(--border-color);
    }
    .pd-metric-item:nth-child(even) { border-right: none; }
    .pd-metric-item:last-child { border-bottom: none; grid-column: span 2; }
    .pd-metric-icon { width: 34px; height: 34px; font-size: 0.9rem; margin-bottom: 8px; }
    .pd-metric-val { font-size: 1.3rem; }
    .pd-metric-lbl { font-size: 0.65rem; }

    /* Body / story */
    .pd-body { padding: 48px 0; }
    .pd-intro-quote { font-size: 1.05rem; padding: 24px 20px; margin-bottom: 40px; }
    .pd-intro-quote::before { font-size: 5rem; top: -12px; left: 16px; }

    /* Chapter timeline — flatten for mobile */
    .chapters-timeline::before { display: none; }
    .chapter-block { gap: 16px; margin-bottom: 36px; }
    .chapter-icon-wrap { width: 44px; height: 44px; font-size: 1rem; }
    .chapter-title { font-size: 1.15rem; }
    .chapter-body p { font-size: 0.9rem; }

    /* Tech pills */
    .pd-tech-section { margin-top: 48px; padding-top: 36px; }
    .pd-pill { padding: 8px 14px; font-size: 0.8rem; }

    /* Sidebar */
    .pd-sidebar { position: relative !important; top: unset !important; }
    .pd-sidebar-card { padding: 20px; }
    .pd-info-row { padding: 10px 0; font-size: 0.82rem; }

    /* Related */
    .pd-related { padding: 48px 0; }
    .pd-related-title { font-size: 1.4rem; margin-bottom: 24px; }
    .pd-related-grid { grid-template-columns: 1fr; gap: 20px; }
    .pd-related-thumb-wrap { height: 180px; }

    /* Sticky bar */
    #pd-sticky { padding: 12px 16px; flex-wrap: wrap; }
    .pd-sticky-title { font-size: 0.88rem; max-width: 200px; }
    .pd-sticky-btns .btn { padding: 10px 14px; font-size: 0.8rem; }
  }

  @media (max-width: 480px) {
    .pd-hero { min-height: 85svh; }
    .pd-title { font-size: clamp(1.7rem, 7.5vw, 2.4rem); }
    .pd-tagline { font-size: 0.85rem; }
    .pd-hero-btns { flex-direction: column; }
    .pd-hero-btns .btn { width: 100%; justify-content: center; }
    .pd-metric-item { min-width: 110px; padding: 18px 10px; }
    .pd-related-grid { grid-template-columns: 1fr; }
    .chapter-block { gap: 12px; }
    .chapter-icon-wrap { width: 36px; height: 36px; font-size: 0.88rem; }
  }
  </style>

</head>
<body>

<div id="reading-progress"></div>
<span class="copy-toast" id="copy-hint">🔗 Link Copied!</span>

<!-- PAGE LOADER -->
<div id="page-loader" aria-hidden="true">
  <div class="loader-logo"><?= e($profName) ?></div>
  <div class="loader-bar-wrap"><div class="loader-bar"></div></div>
</div>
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
      <a href="<?= BASE_URL ?>/services.php">Services</a>
      <a href="<?= BASE_URL ?>/projects.php" class="active">Projects</a>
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
    <a href="<?= BASE_URL ?>/projects.php" class="active">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<main>
  <!-- ════════════════════ HERO ════════════════════ -->
  <section class="pd-hero" id="pd-hero">

    <!-- Spline 3D BG -->
    <div class="pd-spline-bg">
      <script type="module" src="https://unpkg.com/@splinetool/viewer@1.9.82/build/spline-viewer.js"></script>
      <spline-viewer url="https://prod.spline.design/5NeJEHLqB5EuKN5R/scene.splinecode" loading-anim-type="spinner-small-dark"></spline-viewer>
    </div>

    <!-- Dark veil for readability -->
    <div class="pd-hero-veil"></div>

    <div class="container">
      <div class="pd-hero-content">
        <!-- Project image for mobile only -->
        <?php if ($heroImg): ?>
        <div class="pd-hero-img-mobile">
          <img src="<?= $heroImg ?>" alt="<?= e($proj['title']) ?>">
        </div>
        <?php endif; ?>

        <!-- Breadcrumb -->
        <div class="pd-breadcrumb">
          <a href="<?= BASE_URL ?>/projects.php"><i class="fas fa-arrow-left"></i> Projects</a>
          <span class="pd-breadcrumb-sep">/</span>
          <span class="pd-cat-badge"><i class="fas fa-tag"></i> <?= e(ucfirst($proj['category'] ?? 'web')) ?></span>
        </div>

        <!-- Title -->
        <h1 class="pd-title">
          <?php
            $words = explode(' ', $proj['title']);
            $last  = array_pop($words);
            echo e(implode(' ', $words)) . ' <span class="accent">' . e($last) . '</span>';
          ?>
        </h1>

        <!-- Tagline -->
        <p class="pd-tagline"><?= e($proj['description'] ?? '') ?></p>

        <!-- Action buttons -->
        <div class="pd-hero-btns">
          <?php if (!empty($proj['demo_url'])): ?>
          <a href="<?= e($proj['demo_url']) ?>" class="btn btn-primary btn-lg" target="_blank" rel="noopener">
            <i class="fas fa-external-link-alt"></i> Live Demo
          </a>
          <?php endif; ?>
          <?php if (!empty($proj['github_url'])): ?>
          <a href="<?= e($proj['github_url']) ?>" class="btn btn-outline btn-lg" target="_blank" rel="noopener">
            <i class="fab fa-github"></i> Source Code
          </a>
          <?php endif; ?>
          <?php if ($heroImg): ?>
          <button onclick="openLb()" class="btn btn-ghost btn-lg" aria-label="View full image">
            <i class="fas fa-expand"></i> Full View
          </button>
          <?php endif; ?>
        </div>

        <!-- Scroll hint -->
        <div class="pd-scroll-hint">
          <div class="pd-scroll-line"></div>
          <span>Scroll to explore</span>
          <i class="fas fa-chevron-down pd-scroll-arrow"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- ════════════════════ METRICS ════════════════════ -->
  <div class="pd-metrics">
    <div class="container" style="padding:0;">
      <div class="pd-metrics-inner">
        <div class="pd-metric-item">
          <div class="pd-metric-icon"><i class="fas fa-layer-group"></i></div>
          <div class="pd-metric-val" data-metric-target="<?= count($tech_stack) ?>"><?= count($tech_stack) ?></div>
          <div class="pd-metric-lbl">Technologies</div>
        </div>
        <div class="pd-metric-item">
          <div class="pd-metric-icon"><i class="fas fa-check-circle"></i></div>
          <div class="pd-metric-val">Live</div>
          <div class="pd-metric-lbl">Status</div>
        </div>
        <div class="pd-metric-item">
          <div class="pd-metric-icon"><i class="fas fa-star"></i></div>
          <div class="pd-metric-val"><?= !empty($proj['featured']) ? '★ Yes' : 'No' ?></div>
          <div class="pd-metric-lbl">Featured</div>
        </div>
        <div class="pd-metric-item">
          <div class="pd-metric-icon"><i class="fas fa-folder-open"></i></div>
          <div class="pd-metric-val"><?= e(ucfirst($proj['category'] ?? 'web')) ?></div>
          <div class="pd-metric-lbl">Category</div>
        </div>
        <div class="pd-metric-item">
          <div class="pd-metric-icon"><i class="fas fa-code-branch"></i></div>
          <div class="pd-metric-val">v1.0</div>
          <div class="pd-metric-lbl">Version</div>
        </div>
      </div>
    </div>
  </div>

  <!-- ════════════════════ BODY ════════════════════ -->
  <section class="pd-body">
    <div class="container">
      <div class="pd-body-grid">

        <!-- LEFT: Story -->
        <div class="pd-story">
          <blockquote class="pd-intro-quote">
            <?= e($proj['description'] ?? '') ?>
          </blockquote>

          <div class="chapters-timeline">
            <?= $storyContent ?>
          </div>

          <?php if (!empty($tech_stack)): ?>
          <div class="pd-tech-section">
            <h3 class="pd-tech-title">
              <i class="fas fa-layer-group"></i>
              Built With
            </h3>
            <div class="pd-pills">
              <?php foreach ($tech_stack as $tech):
                $key  = strtolower(trim($tech));
                $icon = $iconMap[$key] ?? 'fas fa-code';
              ?>
              <div class="pd-pill" id="pill-<?= md5($tech) ?>">
                <i class="<?= $icon ?>"></i>
                <span><?= e($tech) ?></span>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>

        <!-- RIGHT: Sidebar -->
        <aside class="pd-sidebar" id="pd-sidebar">

          <!-- Project Snapshot -->
          <div class="pd-sidebar-card">
            <div class="pd-sidebar-card-title"><i class="fas fa-info-circle"></i> Snapshot</div>
            <div class="pd-info-row">
              <span class="pk"><i class="fas fa-tag"></i> Category</span>
              <span class="pv"><?= e(ucfirst($proj['category'] ?? 'web')) ?></span>
            </div>
            <div class="pd-info-row">
              <span class="pk"><i class="fas fa-check-circle"></i> Status</span>
              <span class="pv" style="color:var(--accent-success);">✓ Completed</span>
            </div>
            <?php if (!empty($proj['featured'])): ?>
            <div class="pd-info-row">
              <span class="pk"><i class="fas fa-star"></i> Spotlight</span>
              <span class="pv" style="color:var(--accent-primary);">⭐ Featured</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($tech_stack)): ?>
            <div class="pd-info-row">
              <span class="pk"><i class="fas fa-layer-group"></i> Stack Size</span>
              <span class="pv"><?= count($tech_stack) ?> technologies</span>
            </div>
            <?php endif; ?>
          </div>

          <!-- Links -->
          <div class="pd-sidebar-card">
            <div class="pd-sidebar-card-title"><i class="fas fa-link"></i> Project Links</div>
            <?php if (!empty($proj['demo_url'])): ?>
            <a href="<?= e($proj['demo_url']) ?>" class="pd-link-btn primary" target="_blank" rel="noopener">
              <i class="fas fa-external-link-alt"></i> View Live Demo
            </a>
            <?php endif; ?>
            <?php if (!empty($proj['github_url'])): ?>
            <a href="<?= e($proj['github_url']) ?>" class="pd-link-btn" target="_blank" rel="noopener">
              <i class="fab fa-github"></i> Source Code on GitHub
            </a>
            <?php endif; ?>
            <button class="pd-link-btn" id="share-btn" onclick="shareProj()">
              <i class="fas fa-share-nodes"></i> Share this Project
            </button>
            <a href="<?= BASE_URL ?>/projects.php" class="pd-link-btn">
              <i class="fas fa-th-large"></i> All Projects
            </a>
          </div>

          <!-- Hire CTA -->
          <div class="pd-sidebar-card pd-hire-card">
            <div class="pd-hire-emoji">🚀</div>
            <div class="pd-hire-title">Let's Work <span style="color:var(--accent-primary);">Together</span></div>
            <p>Like what you see? Let's discuss how I can bring the same level of quality to your team.</p>
            <a href="<?= BASE_URL ?>/hire.php" class="pd-link-btn primary" style="text-decoration:none;">
              <i class="fas fa-handshake"></i> Hire Me
            </a>
          </div>

        </aside>
      </div>

      <!-- Related Projects -->
      <?php if (!empty($related)): ?>
      <div class="pd-related">
        <h2 class="pd-related-title">
          <i class="fas fa-th-large" style="color:var(--accent-primary);"></i>
          More <span style="color:var(--accent-primary);-webkit-text-fill-color:var(--accent-primary);">Projects</span>
        </h2>
        <div class="pd-related-grid">
          <?php foreach ($related as $idx => $rel): ?>
          <a href="<?= BASE_URL ?>/project_details.php?id=<?= $rel['id'] ?>" class="pd-related-card">
            <?php if (!empty($rel['image']) && file_exists(ROOT_PATH . '/uploads/projects/' . $rel['image'])): ?>
            <div class="pd-related-thumb-wrap">
              <img src="<?= BASE_URL ?>/uploads/projects/<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" class="pd-related-thumb" loading="lazy">
              <div class="pd-related-thumb-overlay"></div>
              <div class="pd-related-num">0<?= $idx + 1 ?></div>
              <div class="pd-related-arrow"><i class="fas fa-arrow-right"></i></div>
            </div>
            <?php else: ?>
            <div class="pd-related-placeholder" style="position:relative;">
              <div class="pd-related-num" style="color:rgba(255,255,255,.1);font-size:4rem;position:absolute;top:12px;left:16px;">0<?= $idx + 1 ?></div>
              <i class="fas fa-code" style="position:relative;z-index:1;"></i>
              <div class="pd-related-arrow"><i class="fas fa-arrow-right"></i></div>
            </div>
            <?php endif; ?>
            <div class="pd-related-body">
              <span class="pd-related-cat"><i class="fas fa-folder"></i> <?= e(ucfirst($rel['category'] ?? 'web')) ?></span>
              <h4><?= e($rel['title']) ?></h4>
              <p><?= e($rel['description']) ?></p>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

</main>

<!-- STICKY CTA -->
<div id="pd-sticky">
  <span class="pd-sticky-title"><?= e($proj['title']) ?></span>
  <div class="pd-sticky-btns">
    <?php if (!empty($proj['demo_url'])): ?>
    <a href="<?= e($proj['demo_url']) ?>" class="btn btn-primary btn-sm" target="_blank"><i class="fas fa-external-link-alt"></i> Demo</a>
    <?php endif; ?>
    <?php if (!empty($proj['github_url'])): ?>
    <a href="<?= e($proj['github_url']) ?>" class="btn btn-ghost btn-sm" target="_blank"><i class="fab fa-github"></i></a>
    <?php endif; ?>
  </div>
</div>

<!-- LIGHTBOX — only rendered if hero image exists -->
<?php if ($heroImg): ?>
<div id="pd-lightbox" role="dialog" aria-label="Project image full view">
  <button class="pd-lb-close" onclick="closeLb()" aria-label="Close"><i class="fas fa-times"></i></button>
  <img src="<?= $heroImg ?>" alt="<?= e($proj['title']) ?>">
</div>
<?php endif; ?>

<!-- FOOTER -->
<?php require_once 'includes/frontend_footer.php'; ?>
<div id="toast-container"></div>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {

  // ── 1. Reading Progress ────────────────────────────────────────────
  const bar = document.getElementById('reading-progress');
  window.addEventListener('scroll', () => {
    const d = document.documentElement;
    const pct = (d.scrollTop / (d.scrollHeight - d.clientHeight)) * 100;
    bar.style.width = Math.min(pct, 100) + '%';
  }, { passive: true });

  // ── 2. Sticky CTA ─────────────────────────────────────────────────
  const sticky = document.getElementById('pd-sticky');
  const hero   = document.getElementById('pd-hero');
  if (sticky && hero) {
    new IntersectionObserver(([e]) => sticky.classList.toggle('show', !e.isIntersecting),
      { rootMargin: '-60px 0px 0px 0px' }
    ).observe(hero);
  }

  // ── 3. GSAP Animations ────────────────────────────────────────────
  if (typeof gsap === 'undefined') return;
  gsap.registerPlugin(ScrollTrigger);

  // Hero content entrance
  const heroTl = gsap.timeline({ delay: .3 });
  heroTl
    .from('.pd-breadcrumb', { opacity: 0, y: 16, duration: .6, ease: 'power3.out' })
    .from('.pd-title',      { opacity: 0, y: 32, duration: .8, ease: 'power3.out' }, '-=.3')
    .from('.pd-tagline',    { opacity: 0, y: 20, duration: .7, ease: 'power3.out' }, '-=.5')
    .from('.pd-hero-btns .btn', { opacity: 0, y: 16, stagger: .1, duration: .5, ease: 'power3.out' }, '-=.4')
    .from('.pd-scroll-hint',{ opacity: 0, y: 10, duration: .5 }, '-=.2');

  // Hero float image
  if (document.querySelector('.pd-hero-img-float')) {
    heroTl.from('.pd-hero-img-float', { opacity: 0, x: 60, duration: 1, ease: 'power3.out' }, '-=1');
  }

  // Metric items
  gsap.utils.toArray('.pd-metric-item').forEach((el, i) => {
    gsap.from(el, {
      scrollTrigger: { trigger: '.pd-metrics', start: 'top 90%' },
      opacity: 0, y: 20, duration: .6, delay: i * .1, ease: 'power2.out'
    });
  });

  // Chapters: highlight icon when scrolled into view
  const chapters = gsap.utils.toArray('.chapter-block');
  chapters.forEach((ch, i) => {
    gsap.from(ch, {
      scrollTrigger: {
        trigger: ch, start: 'top 85%',
        onEnter: () => ch.classList.add('is-visible')
      },
      opacity: 0, x: -30, duration: .7, delay: i * .04, ease: 'power3.out'
    });
  });

  // Intro quote
  gsap.from('.pd-intro-quote', {
    scrollTrigger: { trigger: '.pd-intro-quote', start: 'top 88%' },
    opacity: 0, y: 30, duration: .8, ease: 'power3.out'
  });

  // Sidebar
  gsap.from('.pd-sidebar', {
    scrollTrigger: { trigger: '.pd-story', start: 'top 75%' },
    opacity: 0, x: 40, duration: .9, ease: 'power3.out'
  });

  // Pills stagger
  gsap.utils.toArray('.pd-pill').forEach((el, i) => {
    gsap.from(el, {
      scrollTrigger: { trigger: '.pd-tech-section', start: 'top 90%' },
      opacity: 0, scale: .75, duration: .4, delay: i * .04, ease: 'back.out(1.7)'
    });
  });

  // Related cards
  gsap.utils.toArray('.pd-related-card').forEach((el, i) => {
    gsap.from(el, {
      scrollTrigger: { trigger: el, start: 'top 90%' },
      opacity: 0, y: 30, duration: .6, delay: i * .1, ease: 'power3.out'
    });
  });

});

// ── Lightbox helpers ──────────────────────────────────────────────────
function openLb() {
  const lb = document.getElementById('pd-lightbox');
  if (lb) { lb.classList.add('open'); document.body.style.overflow = 'hidden'; }
}
function closeLb() {
  const lb = document.getElementById('pd-lightbox');
  if (lb) { lb.classList.remove('open'); document.body.style.overflow = ''; }
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLb(); });

// ── Share helper ──────────────────────────────────────────────────────
function shareProj() {
  const url = window.location.href;
  if (navigator.share) {
    navigator.share({ title: document.title, url }).catch(() => copyLink(url));
  } else {
    copyLink(url);
  }
}
function copyLink(url) {
  navigator.clipboard.writeText(url).then(() => {
    const t = document.getElementById('copy-hint');
    if (t) { t.classList.add('show'); setTimeout(() => t.classList.remove('show'), 2500); }
  }).catch(() => alert('Copy this URL:\n' + url));
}
</script>
</body>
</html>
