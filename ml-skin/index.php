<?php
include 'config/koneksi.php';
session_start();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_safe = mysqli_real_escape_string($conn, $search);

$query = "SELECT * FROM heroes WHERE name LIKE '%$search_safe%' ORDER BY name ASC";
$result = mysqli_query($conn, $query);
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ML Skin Future — Mobile Legends Skin Hub</title>
  <meta name="description" content="Koleksi skin Mobile Legends terlengkap. Download skin hero favoritmu.">
  <link rel="stylesheet" href="style.css">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚔️</text></svg>">
</head>
<body>

<!-- Header -->
<header class="site-header">
  <a href="index.php" class="header-logo">
    <div class="logo-icon">⚔️</div>
    <span class="logo-text">ML SCRIPT SKIN</span>
  </a>

  <div class="header-center">
    <form method="GET" class="search-wrap">
      <input
        type="text"
        name="search"
        class="search-input"
        placeholder="Cari hero..."
        value="<?= htmlspecialchars($search) ?>"
        autocomplete="off"
      >
    </form>
  </div>

  <div class="header-actions">
    <?php if (isset($_SESSION['login'])): ?>
      <span class="admin-badge" style="display:none" id="adminBadgeMobile">ADMIN</span>
      <a href="admin/tambah.php" class="btn btn-primary btn-sm">
        <span>＋</span> Tambah Hero
      </a>
      <a href="auth/logout.php" class="btn btn-outline btn-sm">Logout</a>
    <?php else: ?>
      <a href="auth/login.php" class="btn btn-outline btn-sm">Login Admin</a>
    <?php endif; ?>
    <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn" title="Toggle tema">🌙</button>
  </div>
</header>

<!-- Mobile Search -->
<div class="mobile-search">
  <form method="GET" class="search-wrap">
    <input
      type="text"
      name="search"
      class="search-input"
      placeholder="Cari hero..."
      value="<?= htmlspecialchars($search) ?>"
      autocomplete="off"
    >
  </form>
</div>

<main class="main-content">

  <!-- Hero Banner -->
  <?php if (empty($search)): ?>
  <div class="hero-banner">
    <h1 class="hero-title glitch" data-text="MOBILE LEGENDS">MOBILE LEGENDS</h1>
    <p class="hero-sub">Skin Hub • Collection • Download</p>
    <div class="hero-stats">
      <?php
        $total_heroes = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM heroes"));
        $total_skins  = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM skins"));
      ?>
      <div class="stat-item">
        <span class="stat-num"><?= $total_heroes ?></span>
        <span class="stat-label">Heroes</span>
      </div>
      <div class="stat-item">
        <span class="stat-num"><?= $total_skins ?></span>
        <span class="stat-label">Skins</span>
      </div>
      <div class="stat-item">
        <span class="stat-num">FREE</span>
        <span class="stat-label">Download</span>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <?php if (isset($_SESSION['login'])): ?>
  <div class="admin-bar fade-up">
    <span class="admin-badge">ADMIN MODE</span>
    <span style="color:var(--text-secondary); font-size:13px;">Kamu login sebagai admin. CRUD aktif.</span>
    <a href="admin/tambah.php" class="btn btn-primary btn-sm" style="margin-left:auto;">＋ Tambah Hero Baru</a>
  </div>
  <?php endif; ?>

  <!-- Section Header -->
  <div class="section-header">
    <h2 class="section-title">
      <?= $search ? 'HASIL PENCARIAN' : 'SEMUA HERO' ?>
    </h2>
    <div class="section-line"></div>
    <span class="section-badge"><?= $total ?> hero</span>
  </div>

  <!-- Search active info -->
  <?php if ($search): ?>
  <div style="margin-bottom: 20px; font-size: 14px; color: var(--text-secondary);">
    Menampilkan hasil untuk: <strong style="color: var(--cyan);">"<?= htmlspecialchars($search) ?>"</strong>
    — <a href="index.php" style="color: var(--text-muted); text-decoration: none;">Hapus filter ×</a>
  </div>
  <?php endif; ?>

  <!-- Card Grid -->
  <?php if ($total > 0): ?>
  <div class="card-grid">
    <?php
    $delay = 0;
    while ($hero = mysqli_fetch_assoc($result)):
      $skin_count = mysqli_num_rows(mysqli_query($conn, "SELECT id FROM skins WHERE hero_id='{$hero['id']}'"));
    ?>
    <div class="hero-card" style="animation-delay: <?= $delay ?>ms">
      <div class="card-image-wrap">
        <?php if (!empty($hero['image'])): ?>
          <img src="upload/<?= htmlspecialchars($hero['image']) ?>" alt="<?= htmlspecialchars($hero['name']) ?>" loading="lazy">
        <?php else: ?>
          <div style="width:100%;height:100%;background:var(--bg-deep);display:grid;place-items:center;font-size:48px;">⚔️</div>
        <?php endif; ?>
        <span class="card-role-badge"><?= $skin_count ?> SKINS</span>
      </div>
      <div class="card-body">
        <h3 class="card-name"><?= htmlspecialchars($hero['name']) ?></h3>
        <div class="card-meta mono">ID #<?= str_pad($hero['id'], 4, '0', STR_PAD_LEFT) ?></div>
        <div class="card-actions">
          <a href="detail.php?id=<?= $hero['id'] ?>" class="btn btn-primary btn-sm" style="flex:1; justify-content:center;">
            ▸ Lihat Skin
          </a>
          <?php if (isset($_SESSION['login'])): ?>
          <a href="admin/edit.php?id=<?= $hero['id'] ?>" class="btn btn-outline btn-sm" data-tooltip="Edit hero">✎</a>
          <button
            class="btn btn-danger btn-sm"
            onclick="confirmDelete(<?= $hero['id'] ?>, '<?= htmlspecialchars($hero['name'], ENT_QUOTES) ?>')"
            data-tooltip="Hapus hero"
          >✕</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php
      $delay += 60;
      if ($delay > 600) $delay = 600;
    endwhile;
    ?>
  </div>

  <?php else: ?>
  <div class="empty-state fade-up">
    <span class="empty-icon">🔍</span>
    <h3 class="empty-title">HERO TIDAK DITEMUKAN</h3>
    <p style="font-size:14px; margin-bottom:20px;">Tidak ada hero dengan nama "<?= htmlspecialchars($search) ?>"</p>
    <a href="index.php" class="btn btn-outline">← Kembali ke Semua Hero</a>
  </div>
  <?php endif; ?>

</main>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">
  <div class="modal">
    <span class="modal-icon">⚠️</span>
    <h3 class="modal-title">HAPUS HERO?</h3>
    <p class="modal-text" id="deleteModalText">Aksi ini tidak dapat dibatalkan. Semua skin hero ini juga akan terhapus.</p>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="closeModal()">Batal</button>
      <a href="#" id="deleteConfirmBtn" class="btn btn-danger">Ya, Hapus</a>
    </div>
  </div>
</div>

<!-- Footer -->
<footer style="text-align:center; padding: 40px 20px; color: var(--text-muted); font-size: 12px; letter-spacing: 2px; position: relative; z-index: 1;">
  <div style="font-family:'Orbitron',sans-serif; font-size:11px; margin-bottom:8px; color: var(--border-bright);">ML SKIN FUTURE © <?= date('Y') ?></div>
  Mobile Legends Fan Collection — Not affiliated with Moonton
</footer>

<script>
// ── Theme Toggle ──
(function() {
  const saved = localStorage.getItem('mlTheme') || 'dark';
  document.documentElement.setAttribute('data-theme', saved);
  document.getElementById('themeBtn').textContent = saved === 'dark' ? '🌙' : '☀️';
})();

function toggleTheme() {
  const html = document.documentElement;
  const current = html.getAttribute('data-theme');
  const next = current === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-theme', next);
  localStorage.setItem('mlTheme', next);
  document.getElementById('themeBtn').textContent = next === 'dark' ? '🌙' : '☀️';
}

// ── Delete Modal ──
function confirmDelete(id, name) {
  document.getElementById('deleteModalText').textContent =
    `Hapus hero "${name}"? Semua skin-nya juga akan terhapus secara permanen.`;
  document.getElementById('deleteConfirmBtn').href = 'admin/hapus.php?id=' + id;
  document.getElementById('deleteModal').classList.add('active');
}

function closeModal() {
  document.getElementById('deleteModal').classList.remove('active');
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') closeModal();
});

// ── Search live submit ──
const searchInputs = document.querySelectorAll('.search-input');
searchInputs.forEach(inp => {
  let timer;
  inp.addEventListener('input', function() {
    clearTimeout(timer);
    timer = setTimeout(() => {
      this.closest('form').submit();
    }, 500);
  });
});
</script>
</body>
</html>
