<?php
include '../auth/auth.php';
include '../config/koneksi.php';

$hero_id = isset($_GET['hero_id']) ? (int)$_GET['hero_id'] : 0;
if (!$hero_id) { header('Location: ../index.php'); exit; }

$hero = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM heroes WHERE id='$hero_id'"));
if (!$hero) { header('Location: ../index.php'); exit; }

$error = '';

if (isset($_POST['submit'])) {
    $skin_name = trim($_POST['skin_name'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if (empty($skin_name)) {
        $error = 'Nama skin wajib diisi.';
    } elseif (empty($_FILES['skin_img']['name'])) {
        $error = 'Gambar skin wajib diunggah.';
    } else {
        $skin_img = time() . '_skin_' . basename($_FILES['skin_img']['name']);
        $ext = strtolower(pathinfo($skin_img, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];

        if (!in_array($ext, $allowed)) {
            $error = 'Format gambar tidak valid.';
        } else {
            move_uploaded_file($_FILES['skin_img']['tmp_name'], "../upload/" . $skin_img);

            $skin_name_safe = mysqli_real_escape_string($conn, $skin_name);
            $skin_img_safe  = mysqli_real_escape_string($conn, $skin_img);
            $link_safe      = mysqli_real_escape_string($conn, $link);

            mysqli_query($conn, "INSERT INTO skins (hero_id, skin_name, image, download_link)
                VALUES ('$hero_id', '$skin_name_safe', '$skin_img_safe', '$link_safe')");

            header("Location: ../detail.php?id=$hero_id&success=skin_added");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Skin — <?= htmlspecialchars($hero['name']) ?> — ML Skin Future</title>
  <link rel="stylesheet" href="../style.css">
</head>
<body>

<header class="site-header">
  <a href="../index.php" class="header-logo">
    <div class="logo-icon">⚔️</div>
    <span class="logo-text">ML SKIN</span>
  </a>
  <div class="header-actions">
    <span class="admin-badge">ADMIN</span>
    <a href="../auth/logout.php" class="btn btn-outline btn-sm">Logout</a>
    <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙</button>
  </div>
</header>

<main class="main-content">

  <nav class="breadcrumb fade-up">
    <a href="../index.php">🏠 Home</a>
    <span class="breadcrumb-sep">/</span>
    <a href="../detail.php?id=<?= $hero_id ?>"><?= htmlspecialchars($hero['name']) ?></a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current">Tambah Skin</span>
  </nav>

  <div class="form-card fade-up">
    <span style="font-family:'Share Tech Mono',monospace; font-size:11px; color:var(--cyan); letter-spacing:3px;">NEW SKIN</span>
    <h1 class="form-title" style="margin-top:6px;">TAMBAH SKIN</h1>
    <p class="form-sub">Tambahkan skin baru untuk <strong style="color:var(--cyan);"><?= htmlspecialchars($hero['name']) ?></strong></p>

    <?php if ($error): ?>
      <div class="alert alert-error"><span>⚠</span> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>
      <div class="form-group">
        <label class="form-label" for="skin_name">Nama Skin</label>
        <input type="text" name="skin_name" id="skin_name" class="form-control"
          placeholder="Contoh: Crimson Warrior, Star Dust..."
          value="<?= htmlspecialchars($_POST['skin_name'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Skin</label>
        <div class="file-upload-area">
          <span class="file-upload-icon">🎮</span>
          <div class="file-upload-text" id="skinImgText">Klik atau drag foto skin di sini</div>
          <div class="file-upload-hint">JPG, PNG, WEBP — Max 5MB</div>
          <input type="file" name="skin_img" accept="image/*" required onchange="previewFile(this)">
        </div>
        <img id="skinPreview" src="" alt="" style="display:none;width:100%;border-radius:8px;margin-top:10px;max-height:200px;object-fit:cover;">
      </div>

      <div class="form-group">
        <label class="form-label" for="link">Link Download</label>
        <input type="url" name="link" id="link" class="form-control"
          placeholder="https://..."
          value="<?= htmlspecialchars($_POST['link'] ?? '') ?>">
      </div>

      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <button type="submit" name="submit" class="btn btn-primary" style="flex:1;min-width:140px;justify-content:center;padding:14px;">
          💾 Simpan Skin
        </button>
        <a href="../detail.php?id=<?= $hero_id ?>" class="btn btn-outline" style="flex:1;min-width:140px;justify-content:center;padding:14px;">
          Batal
        </a>
      </div>
    </form>
  </div>

</main>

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
function previewFile(input) {
  const file = input.files[0];
  if (file) {
    document.getElementById('skinImgText').textContent = '✓ ' + file.name;
    const r = new FileReader();
    r.onload = e => {
      const p = document.getElementById('skinPreview');
      p.src = e.target.result;
      p.style.display = 'block';
    };
    r.readAsDataURL(file);
  }
}
</script>
</body>
</html>
