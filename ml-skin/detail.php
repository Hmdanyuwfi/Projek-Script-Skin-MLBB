<?php
include 'config/koneksi.php';
session_start();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: index.php'); exit; }

$hero = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM heroes WHERE id='$id'"));
if (!$hero) { header('Location: index.php'); exit; }

$skins = mysqli_query($conn, "SELECT * FROM skins WHERE hero_id='$id' ORDER BY id ASC");
$skin_count = mysqli_num_rows($skins);
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($hero['name']) ?> — ML Skin Future</title>
  <meta name="description" content="Koleksi skin <?= htmlspecialchars($hero['name']) ?> — <?= $skin_count ?> skin tersedia.">
  <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- Header -->
<header class="site-header">
  <a href="index.php" class="header-logo">
    <div class="logo-icon">⚔️</div>
    <span class="logo-text">ML SKIN</span>
  </a>
  <div class="header-center">
    <form method="GET" action="index.php" class="search-wrap">
      <input type="text" name="search" class="search-input" placeholder="Cari hero...">
    </form>
  </div>
  <div class="header-actions">
    <?php if (isset($_SESSION['login'])): ?>
      <a href="admin/tambah.php" class="btn btn-primary btn-sm">＋ Tambah</a>
      <a href="auth/logout.php" class="btn btn-outline btn-sm">Logout</a>
    <?php else: ?>
      <a href="auth/login.php" class="btn btn-outline btn-sm">Login Admin</a>
    <?php endif; ?>
    <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙</button>
  </div>
</header>

<main class="main-content">

  <!-- Breadcrumb -->
  <nav class="breadcrumb fade-up">
    <a href="index.php">🏠 Home</a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current"><?= htmlspecialchars($hero['name']) ?></span>
  </nav>

  <!-- Hero Info Header -->
  <div class="detail-hero-header fade-up">
    <?php if (!empty($hero['image'])): ?>
      <img class="detail-hero-avatar" src="upload/<?= htmlspecialchars($hero['image']) ?>" alt="<?= htmlspecialchars($hero['name']) ?>">
    <?php else: ?>
      <div class="detail-hero-avatar" style="display:grid;place-items:center;background:var(--bg-deep);font-size:36px;">⚔️</div>
    <?php endif; ?>
    <div>
      <h1 class="detail-hero-name"><?= htmlspecialchars(strtoupper($hero['name'])) ?></h1>
      <div class="detail-hero-meta">
        <span class="section-badge"><?= $skin_count ?> SKIN TERSEDIA</span>
        &nbsp;
        <span style="color:var(--text-muted); font-size:13px; font-family:'Share Tech Mono',monospace;">ID #<?= str_pad($hero['id'], 4, '0', STR_PAD_LEFT) ?></span>
      </div>
      <?php if (isset($_SESSION['login'])): ?>
      <div style="margin-top: 14px; display: flex; gap: 8px; flex-wrap:wrap;">
        <a href="admin/edit.php?id=<?= $hero['id'] ?>" class="btn btn-outline btn-sm">✎ Edit Hero</a>
        <a href="admin/tambah_skin.php?hero_id=<?= $hero['id'] ?>" class="btn btn-primary btn-sm">＋ Tambah Skin</a>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Skins Section -->
  <div class="section-header">
    <h2 class="section-title">KOLEKSI SKIN</h2>
    <div class="section-line"></div>
    <span class="section-badge"><?= $skin_count ?> skin</span>
  </div>

  <?php if ($skin_count > 0): ?>
  <div class="card-grid">
    <?php
    $delay = 0;
    // Reset pointer
    mysqli_data_seek($skins, 0);
    while ($skin = mysqli_fetch_assoc($skins)):
    ?>
    <div class="skin-card" style="animation: cardIn 0.5s <?= $delay ?>ms ease both;">
      <div class="card-image-wrap">
        <?php if (!empty($skin['image'])): ?>
          <img src="upload/<?= htmlspecialchars($skin['image']) ?>" alt="<?= htmlspecialchars($skin['skin_name']) ?>" loading="lazy">
        <?php else: ?>
          <div style="width:100%;height:100%;background:var(--bg-deep);display:grid;place-items:center;font-size:48px;">🎮</div>
        <?php endif; ?>
        <span class="skin-tier">SKIN</span>
      </div>
      <div class="card-body">
        <h3 class="card-name"><?= htmlspecialchars($skin['skin_name']) ?></h3>
        <div class="card-meta mono"><?= htmlspecialchars($hero['name']) ?></div>
        <?php if (!empty($skin['download_link'])): ?>
          <a href="<?= htmlspecialchars($skin['download_link']) ?>" class="download-btn" target="_blank" rel="noopener">
            ⬇ Download Skin
          </a>
        <?php else: ?>
          <div class="download-btn" style="background: var(--bg-deep); color: var(--text-muted); cursor: not-allowed; opacity:0.6;">
            Link Tidak Tersedia
          </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['login'])): ?>
        <div style="display:flex; gap:8px; margin-top:10px;">
          <a href="admin/edit_skin.php?id=<?= $skin['id'] ?>" class="btn btn-outline btn-sm" style="flex:1;justify-content:center;">✎ Edit</a>
          <button
            class="btn btn-danger btn-sm"
            style="flex:1;"
            onclick="confirmDeleteSkin(<?= $skin['id'] ?>, '<?= htmlspecialchars($skin['skin_name'], ENT_QUOTES) ?>')"
          >✕ Hapus</button>
        </div>
        <?php endif; ?>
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
    <span class="empty-icon">🎮</span>
    <h3 class="empty-title">BELUM ADA SKIN</h3>
    <p style="font-size:14px; margin-bottom:20px;">Hero ini belum memiliki skin yang ditambahkan.</p>
    <?php if (isset($_SESSION['login'])): ?>
      <a href="admin/tambah_skin.php?hero_id=<?= $hero['id'] ?>" class="btn btn-primary">＋ Tambah Skin Pertama</a>
    <?php endif; ?>
  </div>
  <?php endif; ?>

</main>

<!-- Delete Skin Modal -->
<div class="modal-overlay" id="deleteSkinModal">
  <div class="modal">
    <span class="modal-icon">⚠️</span>
    <h3 class="modal-title">HAPUS SKIN?</h3>
    <p class="modal-text" id="deleteSkinModalText">Skin ini akan dihapus secara permanen.</p>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="closeSkinModal()">Batal</button>
      <a href="#" id="deleteSkinConfirmBtn" class="btn btn-danger">Ya, Hapus</a>
    </div>
  </div>
</div>

<footer style="text-align:center; padding:40px 20px; color:var(--text-muted); font-size:12px; letter-spacing:2px; position:relative; z-index:1;">
  <a href="index.php" style="color:var(--text-secondary);text-decoration:none;">← Kembali ke Semua Hero</a>
</footer>

<script>
(function() {
  const saved = localStorage.getItem('mlTheme') || 'dark';
  document.documentElement.setAttribute('data-theme', saved);
  document.getElementById('themeBtn').textContent = saved === 'dark' ? '🌙' : '☀️';
})();

function toggleTheme() {
  const html = document.documentElement;
  const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
  html.setAttribute('data-theme', next);
  localStorage.setItem('mlTheme', next);
  document.getElementById('themeBtn').textContent = next === 'dark' ? '🌙' : '☀️';
}

function confirmDeleteSkin(id, name) {
  document.getElementById('deleteSkinModalText').textContent = `Hapus skin "${name}"? Aksi ini tidak bisa dibatalkan.`;
  document.getElementById('deleteSkinConfirmBtn').href = 'admin/hapus_skin.php?id=' + id + '&hero_id=<?= $hero['id'] ?>';
  document.getElementById('deleteSkinModal').classList.add('active');
}

function closeSkinModal() {
  document.getElementById('deleteSkinModal').classList.remove('active');
}

document.getElementById('deleteSkinModal').addEventListener('click', function(e) {
  if (e.target === this) closeSkinModal();
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeSkinModal(); });
</script>
</body>
</html>
