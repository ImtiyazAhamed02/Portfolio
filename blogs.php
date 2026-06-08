<?php
/**
 * Luxora Portfolio — Blogs Listing Page
 * Full production-grade blog with categories, search, pagination & featured hero
 */
require_once 'config.php';
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$pdo  = db();
$prof = $pdo->query('SELECT * FROM profile LIMIT 1')->fetch();

// ─── Query Params ─────────────────────────────────────────────────────────────
$current_page = max(1, (int)($_GET['page'] ?? 1));
$per_page     = 9;
$category     = trim($_GET['cat'] ?? '');
$search       = trim($_GET['q'] ?? '');

// ─── All categories ───────────────────────────────────────────────────────────
$cats = $pdo->query("SELECT DISTINCT category FROM blogs WHERE status=1 ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// ─── Featured Post (hero) ─────────────────────────────────────────────────────
$featured_post = $pdo->query("SELECT * FROM blogs WHERE status=1 AND featured=1 ORDER BY created_at DESC LIMIT 1")->fetch();

// ─── Build WHERE clause ───────────────────────────────────────────────────────
$where  = ['b.status = 1'];
$params = [];
if ($featured_post) {
    $where[]  = 'b.id != ?';
    $params[] = $featured_post['id'];
}
if ($category) { $where[] = 'b.category = ?'; $params[] = $category; }
if ($search)   { $where[] = '(b.title LIKE ? OR b.excerpt LIKE ?)'; $params[] = "%$search%"; $params[] = "%$search%"; }
$where_sql = implode(' AND ', $where);

// ─── Count & Paginate ─────────────────────────────────────────────────────────
$total_count = (int)$pdo->prepare("SELECT COUNT(*) FROM blogs b WHERE $where_sql")->execute($params) ? 
               $pdo->prepare("SELECT COUNT(*) FROM blogs b WHERE $where_sql") : 0;
$stmt_count  = $pdo->prepare("SELECT COUNT(*) FROM blogs b WHERE $where_sql");
$stmt_count->execute($params);
$total_count  = (int)$stmt_count->fetchColumn();
$pagination   = paginate($total_count, $per_page, $current_page);

// ─── Fetch Posts ──────────────────────────────────────────────────────────────
$stmt = $pdo->prepare("SELECT * FROM blogs b WHERE $where_sql ORDER BY b.created_at DESC LIMIT ? OFFSET ?");
$stmt->execute(array_merge($params, [$per_page, $pagination['offset']]));
$posts = $stmt->fetchAll();

// ─── Build paginate URL ───────────────────────────────────────────────────────
function page_url(int $p, string $cat = '', string $q = ''): string {
    $args = ['page' => $p];
    if ($cat) $args['cat'] = $cat;
    if ($q)   $args['q']   = $q;
    return BASE_URL . '/blogs.php?' . http_build_query($args);
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blog | <?= e($prof['name'] ?? SITE_OWNER) ?></title>
  <meta name="description" content="Thoughts on web development, engineering, and the craft of building software — by <?= e($prof['name'] ?? SITE_OWNER) ?>.">
  <link rel="canonical" href="<?= BASE_URL ?>/blogs.php">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/variables.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/main.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/animations.css">
  <link rel="stylesheet" href="<?= ASSETS_URL ?>/css/responsive.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <script>(function(){var t=localStorage.getItem('luxora-theme')||'dark';document.documentElement.setAttribute('data-theme',t==='light'?'light':'');})();</script>
  <style>
    /* ── Blog Hero ──────────────────────────────────────────── */
    .blog-hero {
      position: relative; border-radius: var(--radius-xl); overflow: hidden;
      min-height: 380px; display: flex; align-items: center;
      background: var(--bg-card); margin-bottom: var(--space-2xl);
      cursor: pointer; transition: transform 0.4s ease, box-shadow 0.4s ease;
      padding: 40px;
    }
    .blog-hero:hover { transform: translateY(-4px); box-shadow: 0 24px 80px rgba(0,0,0,.5), 0 0 60px rgba(var(--accent-primary-rgb),.12); }
    .blog-hero-img { position:absolute; inset:0; width:100%; height:100%; object-fit:cover; opacity:.3; transition: opacity .4s, transform .6s; }
    .blog-hero:hover .blog-hero-img { opacity:.5; transform: scale(1.035); }
    .blog-hero-img-placeholder {
      position:absolute; inset:0;
      background: linear-gradient(135deg, rgba(var(--accent-primary-rgb),.15), rgba(var(--accent-secondary-rgb),.1));
    }
    .blog-hero-gradient {
      position:absolute; inset:0;
      background: linear-gradient(90deg, rgba(5,3,18,.95) 0%, rgba(5,3,18,.4) 100%);
    }
    .blog-hero-content {
      position:relative; z-index:2; padding: 0;
      display:flex; flex-direction:column; gap:14px; max-width:780px;
    }
    .blog-hero-meta { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .blog-hero-title { font-size:clamp(1.6rem,4vw,2.4rem); font-weight:900; line-height:1.2; color:#fff; }
    .blog-hero-excerpt { font-size:.98rem; color:rgba(255,255,255,.75); line-height:1.7; max-width:620px; }
    .blog-hero-arrow {
      display:inline-flex; align-items:center; gap:8px;
      color: var(--accent-primary); font-weight:700; font-size:.9rem;
      transition: gap .3s;
    }
    .blog-hero:hover .blog-hero-arrow { gap: 14px; }

    /* ── Category Tabs ───────────────────────────────────────── */
    .blog-filters { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:var(--space-xl); }
    .blog-search-wrap { position:relative; }
    .blog-search { background:var(--bg-card); border:1px solid var(--border-color); border-radius:var(--radius-full); padding:10px 18px 10px 42px; color:var(--text-primary); font-size:.9rem; width:240px; transition: border-color .3s, width .3s; }
    .blog-search:focus { outline:none; border-color:var(--accent-primary); width:300px; }
    .blog-search-icon { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:.9rem; pointer-events:none; }

    /* ── Blog Card ───────────────────────────────────────────── */
    .blog-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(330px,1fr)); gap:28px; }
    .blog-card {
      background:var(--bg-glass); border:1px solid var(--border-color); border-radius:var(--radius-xl);
      overflow:hidden; display:flex; flex-direction:column;
      transition: transform .4s cubic-bezier(.4,0,.2,1), border-color .3s, box-shadow .4s;
      opacity:0; transform:translateY(30px);
    }
    .blog-card.in-view { opacity:1; transform:none; }
    .blog-card:hover {
      transform:translateY(-8px);
      border-color:rgba(var(--accent-primary-rgb),.35);
      box-shadow:0 16px 50px rgba(0,0,0,.35), 0 0 40px rgba(var(--accent-primary-rgb),.08);
    }
    .blog-card-img-wrap { position:relative; height:200px; overflow:hidden; background:var(--bg-card); flex-shrink:0; }
    .blog-card-img { width:100%; height:100%; object-fit:cover; transition:transform .5s ease, opacity .3s; opacity:.8; }
    .blog-card:hover .blog-card-img { transform:scale(1.07); opacity:1; }
    .blog-card-img-placeholder {
      width:100%; height:100%; display:flex; align-items:center; justify-content:center;
      font-size:3.5rem; background:linear-gradient(135deg, rgba(var(--accent-primary-rgb),.15), rgba(var(--accent-secondary-rgb),.1));
    }

    .blog-card-body { padding:24px; flex:1; display:flex; flex-direction:column; gap:12px; }
    .blog-card-meta { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .blog-card-title { font-size:1.15rem; font-weight:800; line-height:1.35; color:var(--text-primary); text-decoration:none; display:block; transition:color .2s; }
    .blog-card-title:hover { color:var(--accent-primary); }
    .blog-card-excerpt { font-size:.88rem; color:var(--text-secondary); line-height:1.7; flex:1; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
    .blog-card-footer { display:flex; align-items:center; justify-content:space-between; padding-top:14px; border-top:1px solid var(--border-color); margin-top:auto; }
    .blog-card-date { font-size:.8rem; color:var(--text-muted); }
    .blog-card-read-link { font-size:.85rem; font-weight:700; color:var(--accent-primary); text-decoration:none; display:flex; align-items:center; gap:5px; transition:gap .25s; }
    .blog-card-read-link:hover { gap:10px; }

    /* ── Shared Badges ───────────────────────────────────────── */
    .badge-cat { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.08em; padding:4px 10px; border-radius:var(--radius-full); background:rgba(var(--accent-primary-rgb),.12); color:var(--accent-primary); border:1px solid rgba(var(--accent-primary-rgb),.2); }
    .badge-read-time { font-size:.75rem; color:var(--text-muted); display:flex; align-items:center; gap:5px; }

    /* ── Empty State ─────────────────────────────────────────── */
    .blog-empty { text-align:center; padding:var(--space-2xl) var(--space-xl); }
    .blog-empty i { font-size:4rem; color:var(--text-muted); margin-bottom:20px; }

    /* ── Pagination ──────────────────────────────────────────── */
    .pagination { display:flex; align-items:center; justify-content:center; gap:8px; margin-top:var(--space-2xl); flex-wrap:wrap; }
    .page-btn {
      display:inline-flex; align-items:center; justify-content:center; min-width:42px; height:42px;
      border-radius:var(--radius-md); background:var(--bg-card); border:1px solid var(--border-color);
      color:var(--text-secondary); font-size:.9rem; font-weight:600; text-decoration:none;
      transition:all .25s; padding:0 12px;
    }
    .page-btn:hover { border-color:var(--accent-primary); color:var(--accent-primary); }
    .page-btn.active { background:var(--accent-primary); color:#fff; border-color:var(--accent-primary); box-shadow:0 4px 20px rgba(var(--accent-primary-rgb),.35); }
    .page-btn.disabled { opacity:.35; pointer-events:none; }

    /* ── Mobile Overrides ── */
    @media (max-width: 768px) {
      /* Blog Hero */
      .blog-hero { min-height: 260px; padding: 24px 20px; margin-bottom: var(--space-xl); border-radius: var(--radius-lg); }
      .blog-hero-title { font-size: clamp(1.3rem, 5vw, 1.7rem); }
      .blog-hero-excerpt { font-size: 0.85rem; -webkit-line-clamp: 2; display: -webkit-box; -webkit-box-orient: vertical; overflow: hidden; }
      .blog-hero-content { gap: 10px; }

      /* Blog Grid: single column */
      .blog-grid { grid-template-columns: 1fr; gap: 20px; }
      .blog-card-img-wrap { height: 180px; }
      .blog-card-body { padding: 18px; gap: 10px; }
      .blog-card-title { font-size: 1rem; }
      .blog-card-excerpt { font-size: 0.82rem; }

      /* Filters: stack and scroll */
      .blog-filters { flex-direction: column; align-items: flex-start; gap: 10px; margin-bottom: var(--space-lg); }
      .filter-tabs { flex-wrap: nowrap !important; overflow-x: auto; -webkit-overflow-scrolling: touch; padding-bottom: 4px; scrollbar-width: none; width: 100%; }
      .filter-tabs::-webkit-scrollbar { display: none; }
      .filter-tab { flex-shrink: 0; }
      .blog-search-wrap { width: 100%; }
      .blog-search { width: 100% !important; box-sizing: border-box; }
      .blog-search:focus { width: 100% !important; }

      /* Pagination: touch-friendly */
      .pagination { gap: 6px; margin-top: var(--space-xl); }
      .page-btn { min-width: 38px; height: 38px; font-size: 0.82rem; }
    }
    @media (max-width: 480px) {
      .blog-hero { padding: 18px 16px; min-height: 220px; }
      .blog-hero-title { font-size: 1.25rem; }
      .blog-card-img-wrap { height: 160px; }
      .blog-card-body { padding: 14px; }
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
    <a href="<?= BASE_URL ?>/about.php">👤 About</a>
    <a href="<?= BASE_URL ?>/projects.php">💼 Projects</a>
    <a href="<?= BASE_URL ?>/blogs.php" class="active">✍️ Blog</a>
    <a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>
    <a href="<?= BASE_URL ?>/hire.php">🤝 Hire Me</a>
  </div>
</header>

<!-- PAGE HEADER -->
<div class="page-header" style="border-bottom:1px solid var(--border-color);">
  <div class="blob blob-1" aria-hidden="true" style="top:-200px;left:-100px;opacity:.07;"></div>
  <div class="container">
    <span class="section-badge"><i class="fas fa-pen-nib"></i> Thoughts & Insights</span>
    <h1>Developer <span class="gradient-text">Blog</span></h1>
    <p>Deep dives into web development, engineering principles, and the craft of building great software.</p>
  </div>
</div>

<!-- MAIN CONTENT -->
<section class="section" style="padding-top: var(--space-lg);">
  <div class="container">

    <?php if ($featured_post && !$category && !$search && $current_page === 1): ?>
    <!-- Featured Hero Post -->
    <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($featured_post['slug']) ?>" class="blog-hero" id="blog-hero-card" style="text-decoration:none;">
      <?php
        $cover_path = $featured_post['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $featured_post['cover_image'] : null;
        if ($cover_path && file_exists($cover_path)):
      ?>
        <img class="blog-hero-img" src="<?= BASE_URL ?>/uploads/blog/<?= e($featured_post['cover_image']) ?>" alt="<?= e($featured_post['title']) ?>">
      <?php else: ?>
        <div class="blog-hero-img-placeholder"></div>
      <?php endif; ?>
      <div class="blog-hero-gradient"></div>
      <div class="blog-hero-content">
        <div class="blog-hero-meta">
          <span class="badge-cat"><?= e($featured_post['category']) ?></span>
          <span class="badge-read-time"><i class="fas fa-clock"></i> <?= (int)$featured_post['read_time'] ?> min read</span>
          <span style="font-size:.8rem; color:rgba(255,255,255,.5);"><?= date('M j, Y', strtotime($featured_post['created_at'])) ?></span>
        </div>
        <h2 class="blog-hero-title"><?= e($featured_post['title']) ?></h2>
        <p class="blog-hero-excerpt"><?= e($featured_post['excerpt']) ?></p>
        <span class="blog-hero-arrow"><i class="fas fa-arrow-right"></i> Read Article</span>
      </div>
    </a>
    <?php endif; ?>

    <!-- Filters Row -->
    <div class="blog-filters">
      <div class="filter-tabs" style="flex:1; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>/blogs.php" class="filter-tab <?= !$category ? 'active' : '' ?>">All</a>
        <?php foreach ($cats as $cat): ?>
        <a href="<?= BASE_URL ?>/blogs.php?cat=<?= urlencode($cat) ?>" class="filter-tab <?= $category === $cat ? 'active' : '' ?>"><?= e($cat) ?></a>
        <?php endforeach; ?>
      </div>
      <form method="GET" action="<?= BASE_URL ?>/blogs.php" class="blog-search-wrap" role="search">
        <?php if ($category): ?><input type="hidden" name="cat" value="<?= e($category) ?>"><?php endif; ?>
        <i class="fas fa-search blog-search-icon"></i>
        <input type="search" name="q" value="<?= e($search) ?>" class="blog-search" placeholder="Search articles…" id="blog-search-input">
      </form>
    </div>

    <!-- Results info -->
    <?php if ($search || $category): ?>
    <p style="margin-bottom:var(--space-lg); color:var(--text-muted); font-size:.9rem;">
      <?= $total_count ?> article<?= $total_count !== 1 ? 's' : '' ?> found
      <?= $search ? ' for "<strong style="color:var(--text-primary)">' . e($search) . '</strong>"' : '' ?>
      <?= $category ? ' in <strong style="color:var(--text-primary)">' . e($category) . '</strong>' : '' ?>
      — <a href="<?= BASE_URL ?>/blogs.php" style="color:var(--accent-primary);">Clear</a>
    </p>
    <?php endif; ?>

    <!-- Blog Grid -->
    <?php if (empty($posts)): ?>
    <div class="blog-empty">
      <i class="fas fa-file-pen"></i>
      <h3>No articles yet</h3>
      <p style="color:var(--text-muted); margin-top:10px;">Check back soon — more posts are on the way.</p>
    </div>
    <?php else: ?>
    <div class="blog-grid" id="blog-grid">
      <?php foreach ($posts as $i => $post):
        $tags = json_decode($post['tags'] ?? '[]', true) ?: [];
        $cover_path  = $post['cover_image'] ? ROOT_PATH . '/uploads/blog/' . $post['cover_image'] : null;
        $post_emojis = ['💡','🚀','⚡','🔥','🛠️','🧠','📐','🎯'];
        $post_emoji  = $post_emojis[$i % count($post_emojis)];
      ?>
      <article class="blog-card tilt-card" style="transition-delay:<?= $i * 0.07 ?>s">
        <a href="<?= BASE_URL ?>/blog_post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card-img-wrap" style="text-decoration:none;" tabindex="-1">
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
            <span style="font-size:.75rem; color:var(--text-muted);"><?= (int)$post['views'] ?> views</span>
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
    <?php endif; ?>

    <!-- Pagination -->
    <?php if ($pagination['total_pages'] > 1): ?>
    <nav class="pagination" aria-label="Blog pagination">
      <a href="<?= page_url($pagination['current'] - 1, $category, $search) ?>" class="page-btn <?= !$pagination['has_prev'] ? 'disabled' : '' ?>">
        <i class="fas fa-chevron-left"></i>
      </a>
      <?php for ($p = 1; $p <= $pagination['total_pages']; $p++): ?>
        <?php if ($p === 1 || $p === $pagination['total_pages'] || abs($p - $pagination['current']) <= 2): ?>
          <a href="<?= page_url($p, $category, $search) ?>" class="page-btn <?= $p === $pagination['current'] ? 'active' : '' ?>"><?= $p ?></a>
        <?php elseif (abs($p - $pagination['current']) === 3): ?>
          <span class="page-btn disabled">…</span>
        <?php endif; ?>
      <?php endfor; ?>
      <a href="<?= page_url($pagination['current'] + 1, $category, $search) ?>" class="page-btn <?= !$pagination['has_next'] ? 'disabled' : '' ?>">
        <i class="fas fa-chevron-right"></i>
      </a>
    </nav>
    <?php endif; ?>

  </div>
</section>

<?php require_once 'includes/frontend_footer.php'; ?>
<div id="toast-container"></div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tsparticles@2.12.0/tsparticles.bundle.min.js"></script>
<script src="<?= ASSETS_URL ?>/js/theme.js"></script>
<script src="<?= ASSETS_URL ?>/js/particles.js"></script>
<script src="<?= ASSETS_URL ?>/js/animations.js"></script>
<script src="<?= ASSETS_URL ?>/js/main.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  if (typeof initTsParticles === 'function') initTsParticles();

  // Animate blog cards in on scroll
  const cards = document.querySelectorAll('.blog-card');
  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    cards.forEach((card, i) => {
      gsap.to(card, {
        scrollTrigger: { trigger: card, start: 'top 90%' },
        opacity: 1, y: 0, duration: 0.7, delay: (i % 3) * 0.1, ease: 'power3.out'
      });
    });
  } else {
    // Fallback: IntersectionObserver
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in-view'); io.unobserve(e.target); } });
    }, { threshold: 0.1 });
    cards.forEach(c => io.observe(c));
  }

  // Live search with debounce
  const searchInput = document.getElementById('blog-search-input');
  if (searchInput) {
    let timeout;
    searchInput.addEventListener('input', () => {
      clearTimeout(timeout);
      timeout = setTimeout(() => { if (searchInput.value.length === 0 || searchInput.value.length > 2) searchInput.form.submit(); }, 500);
    });
  }
});
</script>
</body>
</html>
