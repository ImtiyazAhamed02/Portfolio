<?php
/**
 * Luxora Portfolio — Hire Me Page
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
require_once 'includes/mailer.php';

$pdo      = db();
$prof     = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
$services = $pdo->query('SELECT id,title FROM services WHERE status=1 ORDER BY sort_order ASC')->fetchAll();

$success = $error = '';
$preselect = sanitize_input($_GET['service'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_abort();
    if (!empty($_POST['website'])) die('Bot detected.');

    $name        = sanitize_input($_POST['name']         ?? '');
    $email       = filter_var($_POST['email']            ?? '', FILTER_VALIDATE_EMAIL);
    $company     = sanitize_input($_POST['company']      ?? '');
    $phone       = sanitize_input($_POST['phone']        ?? '');
    $project_type= sanitize_input($_POST['job_role']     ?? ''); // mapped to project_type in DB
    $budget      = 'N/A'; // salary range removed
    $timeline    = sanitize_input($_POST['work_model']   ?? ''); // mapped to timeline in DB
    $description = sanitize_input($_POST['job_description'] ?? ''); // mapped to description in DB

    if (!$name || !$email || !$company || !$description) {
        $error = 'Please fill in all required fields (Name, Email, Company, Description).';
    } else {
        $stmt = $pdo->prepare('INSERT INTO hire_requests(name,email,company,phone,project_type,budget,timeline,description,ip_address)VALUES(?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$name,$email,$company,$phone,$project_type,$budget,$timeline,$description,$_SERVER['REMOTE_ADDR']]);
        $data = compact('name','email','company','phone','project_type','budget','timeline','description');
        Mailer::sendHireNotification($data);
        $success = 'Thank you, ' . e($name) . '! Your hiring inquiry has been submitted. I\'ll reach out within 48 hours.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hire Me | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Hire <?= e($prof['name'] ?? SITE_OWNER) ?> for your company. Submit your job details and let's discuss opportunities.">
  <link rel="canonical" href="<?= BASE_URL ?>/hire.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    .hire-layout { display:grid;grid-template-columns:1fr 1.8fr;gap:var(--space-xl);align-items:start; }
    @media(max-width:900px){.hire-layout{grid-template-columns:1fr;}}
    .hire-sidebar { position:sticky; top:calc(var(--navbar-height)+24px); }
    .hire-form-wrap { background:var(--bg-glass);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:var(--space-xl);backdrop-filter:var(--blur-sm); }
    .form-row-2 { display:grid;grid-template-columns:1fr 1fr;gap:14px; }
    .form-row-3 { display:grid;grid-template-columns:1fr 1fr 1fr;gap:14px; }
    @media(max-width:768px){
      .form-row-2 { grid-template-columns:1fr; }
      .form-row-3 { grid-template-columns:1fr; }
    }
    .perks-list { display:flex;flex-direction:column;gap:12px;margin:var(--space-md) 0; }
    .perk-item  { display:flex;align-items:center;gap:10px;font-size:.9rem; }
    .perk-icon  { width:34px;height:34px;border-radius:50%;background:rgba(108,99,255,.12);display:flex;align-items:center;justify-content:center;color:var(--accent-primary);font-size:.85rem;flex-shrink:0; }
    .step-list  { counter-reset:steps; display:flex;flex-direction:column;gap:10px;margin:var(--space-md) 0; }
    .step-item  { display:flex;align-items:center;gap:10px;font-size:.88rem;color:var(--text-secondary); }
    .step-num   { width:26px;height:26px;border-radius:50%;background:var(--gradient-cta);color:#fff;font-weight:800;font-size:.78rem;display:flex;align-items:center;justify-content:center;flex-shrink:0; }

    @media (max-width: 900px) {
      .hire-sidebar { position:relative; top:unset; }
      .hire-form-wrap { padding: var(--space-lg); }
    }
    @media (max-width: 600px) {
      .hire-form-wrap { padding: 18px 16px; }
      .perk-item { font-size: 0.83rem; }
      .step-item { font-size: 0.8rem; }
    }
  </style>
</head>
<body>
<div id="page-loader" aria-hidden="true"><div class="loader-logo">Imtiyaz Ahamed</div><div class="loader-bar-wrap"><div class="loader-bar"></div></div></div>
<div class="custom-cursor" aria-hidden="true"></div><div class="cursor-follower" aria-hidden="true"></div>

<!-- NAVBAR -->
<header>
  <nav class="navbar"><div class="container"><div class="navbar-inner">
    <a href="<?= BASE_URL ?>/index.php" class="navbar-logo">&lt;IA /&gt;</a>
    <div class="navbar-links">
      <a href="<?= BASE_URL ?>/index.php">Home</a><a href="<?= BASE_URL ?>/about.php">About</a>
      <a href="<?= BASE_URL ?>/skills.php">Skills</a><a href="<?= BASE_URL ?>/services.php">Services</a>
      <a href="<?= BASE_URL ?>/projects.php">Projects</a><a href="<?= BASE_URL ?>/blogs.php">Blog</a>
      <a href="<?= BASE_URL ?>/contact.php">Contact</a>
    </div>
    <div class="navbar-actions">
      <button class="theme-toggle" aria-label="Toggle theme"><i class="fas fa-sun"></i></button>
      <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary btn-sm active"><i class="fas fa-handshake"></i> Hire Me</a>
      <button class="hamburger" id="hamburger-btn" aria-label="Menu"><span></span><span></span><span></span></button>
    </div>
  </div></div></nav>
  <div class="mobile-menu" id="mobile-menu">
    <a href="<?= BASE_URL ?>/index.php">🏠 Home</a><a href="<?= BASE_URL ?>/about.php">👤 About</a>
    <a href="<?= BASE_URL ?>/skills.php">⚡ Skills</a><a href="<?= BASE_URL ?>/services.php">🛠️ Services</a>
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a><a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php" class="active">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="background:var(--gradient-card);border-bottom:1px solid var(--border-color);">
  <div class="blob blob-1" aria-hidden="true" style="top:-200px;left:-100px;opacity:.08;"></div>
  <div class="blob blob-2" aria-hidden="true" style="bottom:-180px;right:-80px;opacity:.06;"></div>
  <div class="container">
    <span class="section-badge" style="background:rgba(16,185,129,.12);border-color:rgba(16,185,129,.30);color:#10b981;"><i class="fas fa-briefcase"></i> Let's Work Together</span>
    <h1>Hire <span class="gradient-text">Imtiyaz Ahamed</span></h1>
    <p>Tell me about the role and your company, and let's explore how I can add value to your team.</p>
  </div>
</div>

<!-- HIRE SECTION -->
<section class="section">
  <div class="container">
    <div class="hire-layout">
      <!-- Sidebar -->
      <div class="hire-sidebar">
        <div class="glass-card" style="padding:var(--space-lg);">
          <h3 style="margin-bottom:12px;">Why <span class="gradient-text">Hire Me?</span></h3>
          <div class="perks-list">
            <div class="perk-item"><div class="perk-icon"><i class="fas fa-medal"></i></div><span>Top 1% developer quality code</span></div>
            <div class="perk-item"><div class="perk-icon"><i class="fas fa-clock"></i></div><span>On-time delivery, always</span></div>
            <div class="perk-item"><div class="perk-icon"><i class="fas fa-shield-alt"></i></div><span>Secure, scalable architecture</span></div>
            <div class="perk-item"><div class="perk-icon"><i class="fas fa-headset"></i></div><span>24/7 post-launch support</span></div>
            <div class="perk-item"><div class="perk-icon"><i class="fas fa-mobile-alt"></i></div><span>Fully responsive & SEO ready</span></div>
          </div>

          <div style="border-top:1px solid var(--border-color);padding-top:var(--space-md);margin-top:var(--space-md);">
            <h4 style="margin-bottom:12px;font-size:1rem;">Hiring Process</h4>
            <div class="step-list">
              <div class="step-item"><div class="step-num">1</div><span>Submit job details</span></div>
              <div class="step-item"><div class="step-num">2</div><span>I review & respond in 48h</span></div>
              <div class="step-item"><div class="step-num">3</div><span>Introductory interview call</span></div>
              <div class="step-item"><div class="step-num">4</div><span>Discuss offer & onboarding!</span></div>
            </div>
          </div>

          <div style="margin-top:var(--space-md);padding-top:var(--space-md);border-top:1px solid var(--border-color);">
            <p style="font-size:.88rem;color:var(--text-muted);">Prefer direct contact?</p>
            <?php if ($prof['email']): ?>
            <a href="mailto:<?= e($prof['email']) ?>" class="btn btn-outline" style="width:100%;justify-content:center;margin-top:8px;">
              <i class="fas fa-envelope"></i> <?= e($prof['email']) ?>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Form -->
      <div class="hire-form-wrap">
        <h2 style="margin-bottom:6px;">Job <span class="gradient-text">Details</span></h2>
        <p style="margin-bottom:var(--space-lg);font-size:.95rem;">Please provide details about the open position and your company culture.</p>

        <?php if ($success): ?>
          <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="hire.php" data-validate id="hire-form" novalidate>
          <?= csrf_field() ?>
          <div style="display:none;"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

          <div class="form-row">
            <div class="form-group">
              <label for="hire-name">Full Name *</label>
              <input type="text" name="name" id="hire-name" class="form-control" placeholder="Your full name" required value="<?= e($_POST['name']??'') ?>">
              <span class="form-error"></span>
            </div>
            <div class="form-group">
              <label for="hire-email">Email Address *</label>
              <input type="email" name="email" id="hire-email" class="form-control" placeholder="your@email.com" required value="<?= e($_POST['email']??'') ?>">
              <span class="form-error"></span>
            </div>
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="hire-company">Company Name *</label>
              <input type="text" name="company" id="hire-company" class="form-control" placeholder="Acme Corp" required value="<?= e($_POST['company']??'') ?>">
              <span class="form-error"></span>
            </div>
            <div class="form-group">
              <label for="hire-phone">Phone / Recruiter Contact</label>
              <input type="tel" name="phone" id="hire-phone" class="form-control" placeholder="+91 98765 43210" value="<?= e($_POST['phone']??'') ?>">
            </div>
          </div>

          <div class="form-group">
            <label for="hire-project-type">Job Role / Title</label>
            <input type="text" name="job_role" id="hire-project-type" class="form-control" placeholder="e.g. Senior Frontend Engineer" value="<?= e($_POST['job_role']??'') ?>">
          </div>

          <div class="form-group">
            <label for="hire-timeline">Work Model</label>
            <select name="work_model" id="hire-timeline" class="form-control">
              <option value="">Select model...</option>
              <option value="Remote" <?= ($_POST['work_model']??'') === 'Remote' ? 'selected':'' ?>>Remote</option>
              <option value="Hybrid" <?= ($_POST['work_model']??'') === 'Hybrid' ? 'selected':'' ?>>Hybrid</option>
              <option value="On-site" <?= ($_POST['work_model']??'') === 'On-site' ? 'selected':'' ?>>On-site</option>
              <option value="Contract / Freelance" <?= ($_POST['work_model']??'') === 'Contract / Freelance' ? 'selected':'' ?>>Contract / Freelance</option>
            </select>
          </div>

          <div class="form-group">
            <label for="hire-description">Job Description & Requirements *</label>
            <textarea name="job_description" id="hire-description" class="form-control" rows="6" placeholder="Describe the responsibilities, tech stack, and what a typical day looks like..." required><?= e($_POST['job_description']??'') ?></textarea>
            <span class="form-error"></span>
          </div>

          <button type="submit" class="btn btn-primary" style="font-size:1rem;padding:16px 32px;width:100%;justify-content:center;" id="hire-submit-btn">
            <i class="fas fa-paper-plane"></i> Submit Application / Inquiry
          </button>
          <p style="font-size:.8rem;color:var(--text-muted);text-align:center;margin-top:12px;">🔒 Your information is 100% secure and will never be shared.</p>
        </form>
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
