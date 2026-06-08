<?php
/**
 * Luxora Portfolio — Individual Blog Post Page
 * Features: view counter, reading progress, TOC, related posts, share buttons
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo  = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();

// ─── Resolve post ─────────────────────────────────────────────────────────────
$slug = trim($_GET['slug'] ?? '');
$id   = (int)($_GET['id'] ?? 0);

if ($slug) {
    $stmt = $pdo->prepare('SELECT * FROM blogs WHERE slug=? AND status=1');
    $stmt->execute([$slug]);
} elseif ($id) {
    $stmt = $pdo->prepare('SELECT * FROM blogs WHERE id=? AND status=1');
    $stmt->execute([$id]);
} else { header('Location: ' . BASE_URL . '/blogs.php'); exit; }

$post = $stmt->fetch();
if (!$post) { http_response_code(404); header('Location: ' . BASE_URL . '/blogs.php'); exit; }

// ─── Increment view counter (fire-and-forget, silent) ────────────────────────
try {
    $pdo->prepare('UPDATE blogs SET views = views + 1 WHERE id=?')->execute([$post['id']]);
} catch (Exception $e) {}

// ─── Related posts (same category, excluding current) ─────────────────────────
$related = $pdo->prepare('SELECT id, title, slug, excerpt, cover_image, category, read_time, created_at FROM blogs WHERE status=1 AND category=? AND id!=? ORDER BY created_at DESC LIMIT 3');
$related->execute([$post['category'], $post['id']]);
$related_posts = $related->fetchAll();

// ─── Tags ─────────────────────────────────────────────────────────────────────
$tags = json_decode($post['tags'] ?? '[]', true) ?: [];

// ─── Estimated read time (re-calc from content as fallback) ───────────────────
$read_time = (int)$post['read_time'] ?: max(1, (int)(str_word_count(strip_tags($post['content'] ?? '')) / 200));

// ─── Build TOC from H2/H3 tags ────────────────────────────────────────────────
$toc = [];
if (preg_match_all('/<h([23])[^>]*>(.*?)<\/h\1>/is', $post['content'] ?? '', $matches, PREG_SET_ORDER)) {
    foreach ($matches as $m) {
        $text    = strip_tags($m[2]);
        $anchor  = slugify($text);
        $toc[]   = ['level' => (int)$m[1], 'text' => $text, 'anchor' => $anchor];
    }
}
// Inject IDs into headings for TOC linking
$content_with_ids = preg_replace_callback('/<h([23])([^>]*)>(.*?)<\/h\1>/is', function($m) {
    $text   = strip_tags($m[3]);
    $anchor = slugify($text);
    return "<h{$m[1]} id=\"{$anchor}\"{$m[2]}>{$m[3]}</h{$m[1]}>";
}, $post['content'] ?? '');

// Share URL
$post_url = BASE_URL . '/blog_post.php?slug=' . urlencode($post['slug']);
$cover_url = $post['cover_image'] ? BASE_URL . '/uploads/blog/' . $post['cover_image'] : null;
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($post['title']) ?> | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="<?= e($post['excerpt']) ?>">
  <?php if ($cover_url): ?>
  <meta property="og:image" content="<?= e($cover_url) ?>">
  <?php endif; ?>
  <meta property="og:title" content="<?= e($post['title']) ?>">
  <meta property="og:description" content="<?= e($post['excerpt']) ?>">
  <meta property="og:type" content="article">
  <meta property="og:url" content="<?= e($post_url) ?>">
  <link rel="canonical" href="<?= e($post_url) ?>">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    /* ── Reading progress bar ─────────────────────────────────── */
    #reading-progress {
      position: fixed; top: 0; left: 0; height: 3px; width: 0%;
      background: var(--gradient-cta); z-index: 9999; transition: width .1s linear;
    }

    /* ── Post Layout ─────────────────────────────────────────── */
    .post-layout { display: grid; grid-template-columns: 1fr 280px; gap: 48px; align-items: start; max-width: 1100px; margin: 0 auto; }
    @media(max-width:900px){ .post-layout { grid-template-columns: 1fr; } .post-sidebar { display:none; } }

    /* ── Cover ────────────────────────────────────────────────── */
    .post-cover { position:relative; height:440px; border-radius:var(--radius-xl); overflow:hidden; background:var(--bg-card); margin-bottom:var(--space-xl); }
    .post-cover img { width:100%; height:100%; object-fit:cover; opacity:.75; }
    .post-cover-placeholder {
      width:100%; height:100%; display:flex; align-items:center; justify-content:center; font-size:7rem;
      background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.18), rgba(var(--accent-secondary-rgb),.12));
    }

    /* ── Post Meta ────────────────────────────────────────────── */
    .post-meta { display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:20px; }
    .post-title { font-size:clamp(1.8rem,4.5vw,3rem); font-weight:900; line-height:1.2; letter-spacing:-.02em; margin-bottom:20px; }
    .post-excerpt { font-size:1.1rem; color:var(--text-secondary); line-height:1.8; margin-bottom:32px; padding-bottom:32px; border-bottom:1px solid var(--border-color); }

    /* ── Post Body ────────────────────────────────────────────── */
    .post-body { font-size:1.05rem; line-height:1.9; color:var(--text-secondary); }
    .post-body h2 { font-size:1.65rem; font-weight:800; color:var(--text-primary); margin:2.5em 0 .8em; padding-bottom:.4em; border-bottom:1px solid var(--border-color); }
    .post-body h3 { font-size:1.25rem; font-weight:700; color:var(--text-primary); margin:2em 0 .6em; }
    .post-body p  { margin-bottom:1.4em; }
    .post-body a  { color:var(--accent-primary); text-decoration:underline; text-underline-offset:3px; }
    .post-body ul, .post-body ol { padding-left:1.6em; margin-bottom:1.4em; }
    .post-body li { margin-bottom:.6em; }
    .post-body blockquote { border-left:4px solid var(--accent-primary); padding:16px 20px; margin:1.6em 0; background:rgba(var(--accent-primary-rgb),.06); border-radius:0 var(--radius-md) var(--radius-md) 0; font-style:italic; color:var(--text-primary); }
    .post-body pre { background:rgba(0,0,0,.45); border:1px solid var(--border-color); border-radius:var(--radius-md); padding:20px 24px; overflow-x:auto; font-size:.9rem; margin-bottom:1.6em; }
    .post-body code { background:rgba(var(--accent-primary-rgb),.12); padding:2px 7px; border-radius:4px; font-size:.9em; font-family:monospace; color:var(--accent-primary); }
    .post-body pre code { background:none; padding:0; color:#e2e8f0; }
    .post-body strong { color:var(--text-primary); font-weight:700; }

    /* ── Tags ─────────────────────────────────────────────────── */
    .post-tags { display:flex; flex-wrap:wrap; gap:8px; margin-top:var(--space-xl); padding-top:var(--space-xl); border-top:1px solid var(--border-color); }
    .post-tag { font-size:.78rem; font-weight:600; padding:5px 12px; border-radius:var(--radius-full); background:rgba(var(--accent-primary-rgb),.08); color:var(--text-secondary); border:1px solid var(--border-color); transition:all .2s; cursor:default; }
    .post-tag:hover { border-color:var(--accent-primary); color:var(--accent-primary); }

    /* ── Share ────────────────────────────────────────────────── */
    .share-row { display:flex; align-items:center; gap:10px; flex-wrap:wrap; margin-top:var(--space-xl); }
    .share-btn { display:inline-flex; align-items:center; gap:8px; padding:9px 18px; border-radius:var(--radius-full); font-size:.85rem; font-weight:600; text-decoration:none; transition:all .25s; border:1px solid transparent; }
    .share-linkedin { background:#1877f2; color:#fff; } .share-linkedin:hover { opacity:.85; }
    .share-twitter  { background:#1da1f2; color:#fff; } .share-twitter:hover  { opacity:.85; }
    .share-copy     { background:var(--bg-card); color:var(--text-primary); border-color:var(--border-color); cursor:pointer; }
    .share-copy:hover { border-color:var(--accent-primary); color:var(--accent-primary); }

    /* ── Author Card ──────────────────────────────────────────── */
    .author-card { display:flex; align-items:flex-start; gap:20px; padding:28px; background:var(--bg-glass); border:1px solid var(--border-color); border-radius:var(--radius-xl); margin-top:var(--space-2xl); backdrop-filter:var(--blur-sm); }
    .author-avatar { width:72px; height:72px; border-radius:50%; object-fit:cover; border:2px solid var(--border-accent); flex-shrink:0; overflow:hidden; display:flex; align-items:center; justify-content:center; background:var(--bg-card); font-size:2rem; color:var(--accent-primary); }
    .author-avatar img { width:100%; height:100%; object-fit:cover; }
    .author-name { font-size:1.05rem; font-weight:800; margin-bottom:4px; }
    .author-bio  { font-size:.88rem; color:var(--text-secondary); line-height:1.6; }

    /* ── Sticky Sidebar ───────────────────────────────────────── */
    .post-sidebar { position:sticky; top:100px; display:flex; flex-direction:column; gap:24px; }
    .sidebar-widget { background:var(--bg-glass); border:1px solid var(--border-color); border-radius:var(--radius-xl); padding:22px; backdrop-filter:var(--blur-sm); }
    .sidebar-widget h5 { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; color:var(--text-muted); margin-bottom:14px; }

    /* TOC */
    .toc-list { display:flex; flex-direction:column; gap:6px; }
    .toc-link { font-size:.85rem; color:var(--text-secondary); text-decoration:none; display:block; padding:5px 10px; border-radius:6px; border-left:2px solid transparent; transition:all .2s; }
    .toc-link:hover, .toc-link.active { color:var(--accent-primary); border-left-color:var(--accent-primary); background:rgba(var(--accent-primary-rgb),.06); }
    .toc-link.toc-h3 { padding-left:20px; font-size:.8rem; }

    /* Related posts sidebar */
    .related-mini { display:flex; flex-direction:column; gap:12px; }
    .related-mini-item { display:flex; gap:12px; align-items:flex-start; text-decoration:none; padding:8px; border-radius:var(--radius-md); transition:background .2s; }
    .related-mini-item:hover { background:rgba(var(--accent-primary-rgb),.06); }
    .related-mini-img { width:50px; height:50px; border-radius:var(--radius-sm); object-fit:cover; background:var(--bg-card); flex-shrink:0; display:flex; align-items:center; justify-content:center; font-size:1.5rem; overflow:hidden; }
    .related-mini-img img { width:100%; height:100%; object-fit:cover; }
    .related-mini-title { font-size:.85rem; font-weight:600; color:var(--text-primary); line-height:1.4; }
    .related-mini-date  { font-size:.75rem; color:var(--text-muted); margin-top:3px; }

    /* ── Related Posts Section ────────────────────────────────── */
    .related-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(290px,1fr)); gap:24px; }
    .related-card { background:var(--bg-glass); border:1px solid var(--border-color); border-radius:var(--radius-lg); overflow:hidden; display:flex; flex-direction:column; transition:transform .3s, border-color .3s; text-decoration:none; }
    .related-card:hover { transform:translateY(-6px); border-color:rgba(var(--accent-primary-rgb),.35); }
    .related-card-img { height:150px; object-fit:cover; width:100%; }
    .related-card-placeholder { height:150px; display:flex; align-items:center; justify-content:center; font-size:3rem; background:rgba(var(--accent-primary-rgb),.08); }
    .related-card-body { padding:18px; flex:1; }
    .related-card-title { font-weight:700; font-size:.95rem; color:var(--text-primary); margin-bottom:8px; line-height:1.4; }
    .related-card-excerpt { font-size:.82rem; color:var(--text-secondary); display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }

    /* ── Mobile Overrides ─────────────────────────────────────── */
    @media (max-width: 768px) {
      .post-cover { height: 240px; margin-bottom: var(--space-lg); border-radius: var(--radius-lg); }
      .post-title { font-size: 1.8rem; margin-bottom: 14px; }
      .post-meta { gap: 10px; margin-bottom: 16px; }
      .post-excerpt { font-size: 1rem; margin-bottom: 24px; padding-bottom: 24px; }
      .post-body { font-size: 1rem; line-height: 1.7; }
      .post-body h2 { font-size: 1.4rem; margin: 2em 0 0.6em; }
      .post-body h3 { font-size: 1.15rem; margin: 1.5em 0 0.5em; }
      .share-row { flex-direction: column; align-items: stretch; gap: 10px; }
      .share-row > span { display: none; }
      .share-btn { justify-content: center; width: 100%; }
      .author-card { flex-direction: column; align-items: center; text-align: center; padding: 20px; gap: 14px; }
      .related-grid { grid-template-columns: 1fr; gap: 20px; }
    }
  </style>
</head>
<body>

<div id="reading-progress" role="progressbar" aria-label="Reading progress"></div>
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
      <a href="<?= BASE_URL ?>/projects.php">Projects</a>
      <a href="<?= BASE_URL ?>/blogs.php" class="active">Blog</a>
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
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php" class="active">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- Breadcrumb -->
<div style="border-bottom:1px solid var(--border-color); padding:14px 0; background:var(--bg-secondary);">
  <div class="container">
    <nav style="font-size:.85rem; color:var(--text-muted); display:flex; gap:8px; align-items:center;">
      <a href="<?= BASE_URL ?>/index.php" style="color:var(--text-muted); text-decoration:none; transition:color .2s;" onmouseover="this.style.color='var(--accent-primary)'" onmouseout="this.style.color='var(--text-muted)'">Home</a>
      <i class="fas fa-chevron-right" style="font-size:.65rem;"></i>
      <a href="<?= BASE_URL ?>/blogs.php" style="color:var(--text-muted); text-decoration:none; transition:color .2s;" onmouseover="this.style.color='var(--accent-primary)'" onmouseout="this.style.color='var(--text-muted)'">Blog</a>
      <i class="fas fa-chevron-right" style="font-size:.65rem;"></i>
      <span style="color:var(--text-secondary);"><?= e(mb_substr($post['title'], 0, 48)) ?><?= mb_strlen($post['title']) > 48 ? '…' : '' ?></span>
    </nav>
  </div>
</div>

<!-- ARTICLE -->
<section class="section">
  <div class="container">

    <!-- Cover Image -->
    <div class="post-cover">
      <?php
        $cp = $post['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $post['cover_image'] : null;
        if ($cp && file_exists($cp)):
      ?>
        <img src="<?= BASE_URL ?>/uploads/blog/<?= e($post['cover_image']) ?>" alt="<?= e($post['title']) ?>">
      <?php else: ?>
        <div class="post-cover-placeholder">✍️</div>
      <?php endif; ?>
    </div>

    <div class="post-layout">
      <!-- ── MAIN COLUMN ─────────────────────────────────────── -->
      <main id="post-main">
        <!-- Meta -->
        <div class="post-meta">
          <span class="badge" style="background:rgba(var(--accent-primary-rgb),.12);color:var(--accent-primary);border:1px solid rgba(var(--accent-primary-rgb),.25);font-size:.75rem;font-weight:700;padding:5px 12px;border-radius:var(--radius-full);"><?= e($post['category']) ?></span>
          <span style="font-size:.82rem;color:var(--text-muted);display:flex;align-items:center;gap:5px;"><i class="fas fa-clock"></i> <?= $read_time ?> min read</span>
          <span style="font-size:.82rem;color:var(--text-muted);display:flex;align-items:center;gap:5px;"><i class="fas fa-eye"></i> <?= number_format((int)$post['views']) ?> views</span>
          <span style="font-size:.82rem;color:var(--text-muted);display:flex;align-items:center;gap:5px;"><i class="fas fa-calendar"></i> <?= date('F j, Y', strtotime($post['created_at'])) ?></span>
        </div>

        <!-- Title -->
        <h1 class="post-title"><?= e($post['title']) ?></h1>

        <!-- Excerpt / Lead -->
        <?php if ($post['excerpt']): ?>
        <p class="post-excerpt"><?= e($post['excerpt']) ?></p>
        <?php endif; ?>

        <!-- Content -->
        <article class="post-body" id="post-body">
          <?= $content_with_ids ?>
        </article>

        <!-- Tags -->
        <?php if (!empty($tags)): ?>
        <div class="post-tags">
          <?php foreach ($tags as $tag): ?>
          <a href="<?= BASE_URL ?>/blogs.php?q=<?= urlencode($tag) ?>" class="post-tag">#<?= e($tag) ?></a>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Share -->
        <div class="share-row">
          <span style="font-size:.85rem; font-weight:700; color:var(--text-muted);">Share:</span>
          <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode($post_url) ?>" target="_blank" class="share-btn share-linkedin" id="share-li">
            <i class="fab fa-linkedin-in"></i> LinkedIn
          </a>
          <a href="https://twitter.com/intent/tweet?url=<?= urlencode($post_url) ?>&text=<?= urlencode($post['title']) ?>" target="_blank" class="share-btn share-twitter" id="share-tw">
            <i class="fab fa-x-twitter"></i> Twitter
          </a>
          <button class="share-btn share-copy" id="share-copy-btn" title="Copy link">
            <i class="fas fa-link"></i> Copy Link
          </button>
        </div>

        <!-- Author Card -->
        <div class="author-card">
          <div class="author-avatar">
            <?php
              $av_path = $prof['avatar'] ? ROOT_PATH . '/uploads/profile/' . $prof['avatar'] : null;
              if ($av_path && file_exists($av_path)):
            ?>
              <img src="<?= BASE_URL ?>/uploads/profile/<?= e($prof['avatar']) ?>" alt="<?= e($prof['name'] ?? SITE_OWNER) ?>">
            <?php else: ?>
              <?= strtoupper(substr($prof['name'] ?? 'I', 0, 1)) ?>
            <?php endif; ?>
          </div>
          <div>
            <div class="author-name"><?= e($prof['name'] ?? SITE_OWNER) ?></div>
            <div class="author-bio"><?= e(mb_substr(strip_tags($prof['bio_short'] ?? 'Full Stack Developer & Creative Technologist.'), 0, 200)) ?></div>
            <div style="margin-top:10px;">
              <?php if ($prof['github_url']): ?><a href="<?= e($prof['github_url']) ?>" target="_blank" style="color:var(--text-muted); font-size:.9rem; margin-right:10px;"><i class="fab fa-github"></i></a><?php endif; ?>
              <?php if ($prof['linkedin_url']): ?><a href="<?= e($prof['linkedin_url']) ?>" target="_blank" style="color:var(--text-muted); font-size:.9rem; margin-right:10px;"><i class="fab fa-linkedin"></i></a><?php endif; ?>
            </div>
          </div>
        </div>
      </main>

      <!-- ── SIDEBAR ─────────────────────────────────────────── -->
      <aside class="post-sidebar">
        <!-- Stats widget -->
        <div class="sidebar-widget" style="text-align:center;">
          <div style="font-size:2.5rem; font-weight:900; color:var(--accent-primary);"><?= $read_time ?><span style="font-size:1rem; font-weight:500; color:var(--text-muted);"> min</span></div>
          <div style="font-size:.78rem; text-transform:uppercase; letter-spacing:.08em; color:var(--text-muted); margin-bottom:20px;">Reading time</div>
          <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <div style="background:var(--bg-card); border-radius:var(--radius-md); padding:12px; text-align:center;">
              <div style="font-size:1.2rem; font-weight:800;"><?= number_format((int)$post['views']) ?></div>
              <div style="font-size:.7rem; color:var(--text-muted);">Views</div>
            </div>
            <div style="background:var(--bg-card); border-radius:var(--radius-md); padding:12px; text-align:center;">
              <div style="font-size:1.2rem; font-weight:800;"><?= count($tags) ?></div>
              <div style="font-size:.7rem; color:var(--text-muted);">Tags</div>
            </div>
          </div>
        </div>

        <!-- TOC -->
        <?php if (!empty($toc)): ?>
        <div class="sidebar-widget">
          <h5><i class="fas fa-list" style="margin-right:6px;"></i>Table of Contents</h5>
          <nav class="toc-list">
            <?php foreach ($toc as $t): ?>
            <a href="#<?= e($t['anchor']) ?>" class="toc-link <?= $t['level'] === 3 ? 'toc-h3' : '' ?>" data-anchor="<?= e($t['anchor']) ?>"><?= e($t['text']) ?></a>
            <?php endforeach; ?>
          </nav>
        </div>
        <?php endif; ?>

        <!-- Related (sidebar) -->
        <?php if (!empty($related_posts)): ?>
        <div class="sidebar-widget">
          <h5><i class="fas fa-bookmark" style="margin-right:6px;"></i>Related Posts</h5>
          <div class="related-mini">
            <?php foreach ($related_posts as $rp): ?>
            <?php
              $rp_cover = $rp['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $rp['cover_image'] : null;
            ?>
            <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($rp['slug']) ?>" class="related-mini-item">
              <div class="related-mini-img">
                <?php if ($rp_cover && file_exists($rp_cover)): ?>
                  <img src="<?= BASE_URL ?>/uploads/blog/<?= e($rp['cover_image']) ?>" alt="<?= e($rp['title']) ?>">
                <?php else: ?>
                  📄
                <?php endif; ?>
              </div>
              <div>
                <div class="related-mini-title"><?= e($rp['title']) ?></div>
                <div class="related-mini-date"><?= date('M j, Y', strtotime($rp['created_at'])) ?></div>
              </div>
            </a>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <!-- CTA -->
        <div class="sidebar-widget" style="text-align:center; background:rgba(var(--accent-primary-rgb),.06); border-color:rgba(var(--accent-primary-rgb),.2);">
          <i class="fas fa-handshake" style="font-size:2rem; color:var(--accent-primary); margin-bottom:12px; display:block;"></i>
          <h5 style="font-size:.9rem; text-transform:none; letter-spacing:0; margin-bottom:8px;">Want to work together?</h5>
          <p style="font-size:.82rem; color:var(--text-secondary); margin-bottom:16px;">Open for freelance & full-time roles.</p>
          <a href="<?= BASE_URL ?>/hire.php" class="btn btn-primary" style="width:100%; justify-content:center; font-size:.85rem;">Hire Me</a>
        </div>
      </aside>
    </div>

    <!-- Related Posts (bottom) -->
    <?php if (!empty($related_posts)): ?>
    <div style="margin-top:var(--space-2xl); padding-top:var(--space-2xl); border-top:1px solid var(--border-color);">
      <h3 style="margin-bottom:var(--space-xl);">More in <span class="gradient-text"><?= e($post['category']) ?></span></h3>
      <div class="related-grid">
        <?php foreach ($related_posts as $rp): ?>
        <?php $rp_cover = $rp['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $rp['cover_image'] : null; ?>
        <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($rp['slug']) ?>" class="related-card">
          <?php if ($rp_cover && file_exists($rp_cover)): ?>
            <img class="related-card-img" src="<?= BASE_URL ?>/uploads/blog/<?= e($rp['cover_image']) ?>" alt="<?= e($rp['title']) ?>">
          <?php else: ?>
            <div class="related-card-placeholder">📄</div>
          <?php endif; ?>
          <div class="related-card-body">
            <div style="font-size:.72rem; color:var(--text-muted); margin-bottom:8px;"><?= date('M j, Y', strtotime($rp['created_at'])) ?> · <?= (int)$rp['read_time'] ?> min read</div>
            <div class="related-card-title"><?= e($rp['title']) ?></div>
            <div class="related-card-excerpt"><?= e($rp['excerpt']) ?></div>
          </div>
        </a>
        <?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>

    <!-- Back CTA -->
    <div style="text-align:center; margin-top:var(--space-2xl);">
      <a href="<?= BASE_URL ?>/blogs.php" class="btn btn-outline"><i class="fas fa-arrow-left"></i> Back to Blog</a>
    </div>

  </div>
</section>

<?php require_once 'includes/frontend_footer.php'; ?>
<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  // ── Reading progress bar ──────────────────────────────────────
  const bar = document.getElementById('reading-progress');
  const body = document.getElementById('post-body');
  if (bar && body) {
    window.addEventListener('scroll', () => {
      const rect     = body.getBoundingClientRect();
      const bodyH    = body.offsetHeight;
      const scrolled = Math.max(0, -rect.top);
      const pct      = Math.min(100, (scrolled / (bodyH - window.innerHeight + rect.height)) * 100);
      bar.style.width = pct + '%';
    }, { passive: true });
  }

  // ── TOC active link tracking ──────────────────────────────────
  const tocLinks = document.querySelectorAll('.toc-link[data-anchor]');
  if (tocLinks.length) {
    const headings = [...tocLinks].map(l => document.getElementById(l.dataset.anchor)).filter(Boolean);
    window.addEventListener('scroll', () => {
      let active = headings[0];
      headings.forEach(h => { if (h.getBoundingClientRect().top < 120) active = h; });
      tocLinks.forEach(l => l.classList.toggle('active', l.dataset.anchor === active?.id));
    }, { passive: true });
  }

  // ── Smooth anchor scroll ──────────────────────────────────────
  document.querySelectorAll('a[href^="#"]').forEach(link => {
    link.addEventListener('click', e => {
      const target = document.getElementById(link.getAttribute('href').slice(1));
      if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth', block: 'start' }); }
    });
  });

  // ── Copy link ─────────────────────────────────────────────────
  const copyBtn = document.getElementById('share-copy-btn');
  if (copyBtn) {
    copyBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        copyBtn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => { copyBtn.innerHTML = '<i class="fas fa-link"></i> Copy Link'; }, 2000);
      } catch { }
    });
  }
});
</script>
</body>
</html>
