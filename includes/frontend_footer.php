<?php
/**
 * Frontend Footer Include
 */
if (!isset($prof)) {
    // Fallback if $prof isn't loaded on the page
    require_once dirname(__DIR__) . '/includes/db.php';
    $pdo = db();
    $prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();
}
?>
<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-brand">
        <h3>&lt;IA /&gt;</h3>
        <p>Crafting digital experiences with passion, precision, and modern web technologies.</p>
        <div class="hero-socials" style="gap:10px; margin-top: 15px;">
          <?php if (!empty($prof['github_url'])): ?><a href="<?= e($prof['github_url']) ?>" class="social-link" target="_blank"><i class="fab fa-github"></i></a><?php endif; ?>
          <?php if (!empty($prof['linkedin_url'])): ?><a href="<?= e($prof['linkedin_url']) ?>" class="social-link" target="_blank"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
          <?php if (!empty($prof['twitter_url'])): ?><a href="<?= e($prof['twitter_url']) ?>" class="social-link" target="_blank"><i class="fab fa-x-twitter"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="footer-col">
        <h4>Navigation</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/index.php">Home</a></li>
          <li><a href="<?= BASE_URL ?>/about.php">About</a></li>
          <li><a href="<?= BASE_URL ?>/skills.php">Skills</a></li>
          <li><a href="<?= BASE_URL ?>/projects.php">Projects</a></li>
          <li><a href="<?= BASE_URL ?>/blogs.php">Blog</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul>
          <li><a href="<?= BASE_URL ?>/services.php">Web Development</a></li>
          <li><a href="<?= BASE_URL ?>/services.php">Frontend Design</a></li>
          <li><a href="<?= BASE_URL ?>/services.php">Backend Architecture</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Let's Talk</h4>
        <ul>
          <?php if (!empty($prof['email'])): ?>
          <li><a href="mailto:<?= e($prof['email']) ?>"><?= e($prof['email']) ?></a></li>
          <?php endif; ?>
          <li><a href="<?= BASE_URL ?>/contact.php">Contact Me</a></li>
          <li><a href="<?= BASE_URL ?>/hire.php" style="color:var(--accent-primary); font-weight:600;">Hire Me <i class="fas fa-arrow-right" style="font-size:0.7rem;margin-left:4px;"></i></a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <span>© <?= date('Y') ?> <?= e($prof['name'] ?? SITE_OWNER) ?>. All rights reserved.</span>
      <span>Built with <span style="color:#ef4444">♥</span> by Imtiyaz Ahamed</span>
    </div>
  </div>
</footer>

<!-- Mobile Bottom Navigation (only visible on max-width: 768px) -->
<nav class="mobile-bottom-nav" id="mobileBottomNav">
  <a href="<?= BASE_URL ?>/index.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : '' ?>">
    <i class="fas fa-home"></i>
    <span>HOME</span>
  </a>
  <a href="<?= BASE_URL ?>/about.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : '' ?>">
    <i class="fas fa-user"></i>
    <span>ABOUT</span>
  </a>
  <a href="<?= BASE_URL ?>/hire.php" class="nav-item nav-item-main <?= basename($_SERVER['PHP_SELF']) == 'hire.php' ? 'active' : '' ?>">
    <div class="nav-item-main-inner">
      <i class="fas fa-paper-plane"></i>
      <span class="hire-text">HIRE</span>
    </div>
  </a>
  <a href="<?= BASE_URL ?>/projects.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'projects.php' ? 'active' : '' ?>">
    <i class="fas fa-briefcase"></i>
    <span>WORK</span>
  </a>
  <a href="<?= BASE_URL ?>/services.php" class="nav-item <?= basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : '' ?>">
    <i class="fas fa-tools"></i>
    <span>SERVICES</span>
  </a>
</nav>
