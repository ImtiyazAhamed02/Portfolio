<?php
/**
 * Luxora Portfolio — Contact Page + Form Handler
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';
require_once 'includes/mailer.php';

$pdo  = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
$maps = $pdo->query("SELECT value FROM site_settings WHERE `key`='google_maps_embed'")->fetchColumn();

$success = $error = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_abort();

    // Honeypot check
    if (!empty($_POST['website'])) {
        die('Bot detected.');
    }

    $name    = sanitize_input($_POST['name']    ?? '');
    $email   = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (!$name || !$email || !$subject || !$message) {
        $error = 'Please fill in all required fields.';
    } elseif (strlen($message) < 10) {
        $error = 'Message must be at least 10 characters.';
    } else {
        // Save to DB
        $stmt = $pdo->prepare('INSERT INTO contacts (name,email,subject,message,ip_address,user_agent)VALUES(?,?,?,?,?,?)');
        $stmt->execute([$name, $email, $subject, $message, $_SERVER['REMOTE_ADDR'], $_SERVER['HTTP_USER_AGENT'] ?? '']);

        $data = compact('name','email','subject','message');
        Mailer::sendContactNotification($data);
        Mailer::sendContactConfirmation($data);

        $success = 'Thank you, ' . e($name) . '! Your message has been sent. I\'ll reply within 24–48 hours.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Get in touch with <?= e($prof['name'] ?? SITE_OWNER) ?> for web development projects, collaborations, or inquiries.">
  <link rel="canonical" href="<?= BASE_URL ?>/contact.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    .contact-info-card {
      background:var(--bg-glass); border:1px solid var(--border-color);
      border-radius:var(--radius-lg); padding:var(--space-lg);
      backdrop-filter:var(--blur-sm); height:100%;
    }
    .contact-item {
      display:flex; align-items:flex-start; gap:14px; padding:14px 0;
      border-bottom:1px solid var(--border-color);
    }
    .contact-item:last-of-type { border-bottom:none; }
    .contact-item-icon {
      width:44px;height:44px;border-radius:var(--radius-md);
      display:flex;align-items:center;justify-content:center;
      font-size:1rem;color:#fff;flex-shrink:0;
    }
    .contact-item-label { font-size:.78rem;color:var(--text-muted);font-weight:500;text-transform:uppercase;letter-spacing:.08em;margin-bottom:3px; }
    .contact-item-val   { font-size:.95rem;font-weight:600; }
    .contact-item-val a { color:var(--text-primary); transition:color var(--transition-fast); }
    .contact-item-val a:hover { color:var(--accent-primary); }
    .contact-form-wrap {
      background:var(--bg-glass); border:1px solid var(--border-color);
      border-radius:var(--radius-lg); padding:var(--space-xl);
      backdrop-filter:var(--blur-sm);
    }
    .form-row { display:grid;grid-template-columns:1fr 1fr;gap:16px; }
    @media(max-width:600px){.form-row{grid-template-columns:1fr;}}
    .send-btn { width:100%;justify-content:center;font-size:1rem;padding:15px; }
    .maps-embed { border-radius:var(--radius-lg);overflow:hidden;margin-top:var(--space-lg);border:1px solid var(--border-color); }
    .maps-embed iframe { width:100%;height:220px;border:0;display:block; }
    .availability-badge {
      display:inline-flex;align-items:center;gap:8px;padding:8px 16px;
      background:rgba(16,185,129,.12);border:1px solid rgba(16,185,129,.30);
      border-radius:var(--radius-full);font-size:.82rem;font-weight:600;color:#10b981;
      margin-top:var(--space-md);
    }
    .availability-badge .dot{width:8px;height:8px;background:#10b981;border-radius:50%;animation:pulse-dot 2s infinite;}

    @media (max-width: 768px) {
      .contact-form-wrap { padding: var(--space-lg) var(--space-md); }
      .contact-info-card  { padding: var(--space-md); }
      .contact-item { padding: 10px 0; gap: 12px; }
      .contact-item-icon { width: 38px; height: 38px; font-size: 0.9rem; }
      .contact-item-val  { font-size: 0.88rem; }
      .send-btn { padding: 13px; font-size: 0.92rem; }
      .maps-embed iframe { height: 180px; }
    }
    @media (max-width: 480px) {
      .contact-form-wrap { padding: 16px 14px; }
      .contact-info-card  { padding: 14px; }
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
      <a href="<?= BASE_URL ?>/index.php">Home</a><a href="<?= BASE_URL ?>/about.php">About</a>
      <a href="<?= BASE_URL ?>/skills.php">Skills</a><a href="<?= BASE_URL ?>/services.php">Services</a>
      <a href="<?= BASE_URL ?>/projects.php">Projects</a><a href="<?= BASE_URL ?>/contact.php" class="active">Contact</a>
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
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/contact.php" class="active">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="background:var(--bg-secondary);border-bottom:1px solid var(--border-color);">
  <div class="container">
    <span class="section-badge"><i class="fas fa-envelope"></i> Get In Touch</span>
    <h1>Let's <span class="gradient-text">Connect</span></h1>
    <p>Have a project in mind? Let's talk. I typically respond within 24 hours.</p>
  </div>
</div>

<!-- CONTACT SECTION -->
<section class="section">
  <div class="container">
    <div class="contact-grid">
      <!-- Left: Info -->
      <div class="contact-info">
        <div class="contact-info-card">
          <h2 style="margin-bottom:6px;">Say <span class="gradient-text">Hello!</span></h2>
          <p style="margin-bottom:var(--space-md);font-size:.95rem;">I'm always excited to hear about new projects and opportunities.</p>

          <div class="availability-badge"><span class="dot"></span> Currently Available for Projects</div>

          <div style="margin-top:var(--space-md);">
            <?php if ($prof['email']): ?>
            <div class="contact-item">
              <div class="contact-item-icon" style="background:var(--gradient-cta);"><i class="fas fa-envelope"></i></div>
              <div><div class="contact-item-label">Email</div><div class="contact-item-val"><a href="mailto:<?= e($prof['email']) ?>"><?= e($prof['email']) ?></a></div></div>
            </div>
            <?php endif; ?>
            <?php if ($prof['phone']): ?>
            <div class="contact-item">
              <div class="contact-item-icon" style="background:var(--gradient-green);"><i class="fas fa-phone"></i></div>
              <div><div class="contact-item-label">Phone</div><div class="contact-item-val"><a href="tel:<?= e($prof['phone']) ?>"><?= e($prof['phone']) ?></a></div></div>
            </div>
            <?php endif; ?>
            <?php if ($prof['location']): ?>
            <div class="contact-item">
              <div class="contact-item-icon" style="background:linear-gradient(135deg,#f093fb,#f5576c);"><i class="fas fa-map-marker-alt"></i></div>
              <div><div class="contact-item-label">Location</div><div class="contact-item-val"><?= e($prof['location']) ?></div></div>
            </div>
            <?php endif; ?>
            <div class="contact-item">
              <div class="contact-item-icon" style="background:linear-gradient(135deg,#38bdf8,#0ea5e9);"><i class="fas fa-clock"></i></div>
              <div><div class="contact-item-label">Response Time</div><div class="contact-item-val">Within 24–48 hours</div></div>
            </div>
          </div>

          <!-- Socials -->
          <div style="margin-top:var(--space-md);">
            <div class="contact-item-label" style="margin-bottom:12px;">Find Me On</div>
            <div class="hero-socials">
              <?php if ($prof['github_url']): ?><a href="<?= e($prof['github_url']) ?>" class="social-link" target="_blank"><i class="fab fa-github"></i></a><?php endif; ?>
              <?php if ($prof['linkedin_url']): ?><a href="<?= e($prof['linkedin_url']) ?>" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
              <?php if ($prof['twitter_url']): ?><a href="<?= e($prof['twitter_url']) ?>" class="social-link" target="_blank"><i class="fab fa-x-twitter"></i></a><?php endif; ?>
              <a href="<?= !empty($prof['instagram_url']) ? e($prof['instagram_url']) : 'https://instagram.com/imtiyazahamed' ?>" class="social-link" target="_blank"><i class="fab fa-instagram"></i></a>
              <a href="https://wa.me/919789710637" class="social-link" target="_blank" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
          </div>

          <!-- Map -->
          <?php if ($maps): ?>
          <div class="maps-embed">
            <iframe src="<?= e($maps) ?>" allowfullscreen="" loading="lazy" title="Location map"></iframe>
          </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right: Form -->
      <div class="contact-form-wrap">
        <h2 style="margin-bottom:6px;">Send a <span class="gradient-text">Message</span></h2>
        <p style="margin-bottom:var(--space-lg);font-size:.95rem;">Fill in the form below and I'll get back to you as soon as possible.</p>

        <?php if ($success): ?>
          <div class="alert alert-success"><i class="fas fa-check-circle"></i><?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php" data-validate id="contact-form" novalidate>
          <?= csrf_field() ?>
          <!-- Honeypot -->
          <div style="display:none;"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

          <div class="form-row">
            <div class="form-group">
              <label for="contact-name">Full Name *</label>
              <input type="text" name="name" id="contact-name" class="form-control" placeholder="John Doe" required value="<?= e($_POST['name'] ?? '') ?>">
              <span class="form-error"></span>
            </div>
            <div class="form-group">
              <label for="contact-email">Email Address *</label>
              <input type="email" name="email" id="contact-email" class="form-control" placeholder="john@example.com" required value="<?= e($_POST['email'] ?? '') ?>">
              <span class="form-error"></span>
            </div>
          </div>
          <div class="form-group">
            <label for="contact-subject">Subject *</label>
            <input type="text" name="subject" id="contact-subject" class="form-control" placeholder="Project Inquiry / Collaboration" required value="<?= e($_POST['subject'] ?? '') ?>">
            <span class="form-error"></span>
          </div>
          <div class="form-group">
            <label for="contact-message">Message *</label>
            <textarea name="message" id="contact-message" class="form-control" rows="6" placeholder="Tell me about your project..." required><?= e($_POST['message'] ?? '') ?></textarea>
            <span class="form-error"></span>
          </div>
          <button type="submit" class="btn btn-primary send-btn" id="contact-submit-btn">
            <i class="fas fa-paper-plane"></i> Send Message
          </button>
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
