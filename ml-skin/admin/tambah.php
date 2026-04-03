<?php
include '../auth/auth.php';
include '../config/koneksi.php';

$error = '';
$success = '';

if (isset($_POST['submit'])) {
    $hero_name = trim($_POST['hero'] ?? '');
    $skin_name = trim($_POST['skin'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if (empty($hero_name)) {
        $error = 'Nama hero wajib diisi.';
    } elseif (empty($skin_name)) {
        $error = 'Nama skin wajib diisi.';
    } elseif (empty($_FILES['hero_img']['name'])) {
        $error = 'Gambar hero wajib diunggah.';
    } elseif (empty($_FILES['skin_img']['name'])) {
        $error = 'Gambar skin wajib diunggah.';
    } else {
        // Upload hero image
        $hero_img_name = time() . '_hero_' . basename($_FILES['hero_img']['name']);
        $hero_img_ext = strtolower(pathinfo($hero_img_name, PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','webp','gif'];

        if (!in_array($hero_img_ext, $allowed)) {
            $error = 'Format gambar hero tidak valid. Gunakan JPG, PNG, atau WEBP.';
        } else {
            move_uploaded_file($_FILES['hero_img']['tmp_name'], "../upload/" . $hero_img_name);

            $hero_name_safe = mysqli_real_escape_string($conn, $hero_name);
            $hero_img_safe  = mysqli_real_escape_string($conn, $hero_img_name);

            mysqli_query($conn, "INSERT INTO heroes (name, image) VALUES ('$hero_name_safe', '$hero_img_safe')");
            $hero_id = mysqli_insert_id($conn);

            // Upload skin image
            $skin_img_name = time() . '_skin_' . basename($_FILES['skin_img']['name']);
            $skin_img_ext = strtolower(pathinfo($skin_img_name, PATHINFO_EXTENSION));

            if (!in_array($skin_img_ext, $allowed)) {
                $error = 'Format gambar skin tidak valid.';
            } else {
                move_uploaded_file($_FILES['skin_img']['tmp_name'], "../upload/" . $skin_img_name);

                $skin_name_safe = mysqli_real_escape_string($conn, $skin_name);
                $skin_img_safe  = mysqli_real_escape_string($conn, $skin_img_name);
                $link_safe      = mysqli_real_escape_string($conn, $link);

                mysqli_query($conn, "INSERT INTO skins (hero_id, skin_name, image, download_link)
                    VALUES ('$hero_id', '$skin_name_safe', '$skin_img_safe', '$link_safe')");

                header('Location: ../index.php?success=hero_added');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Hero — ML Skin Future</title>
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
    <a href="auth/logout.php" class="btn btn-outline btn-sm" onclick="this.href='../auth/logout.php'">Logout</a>
    <button class="theme-toggle" onclick="toggleTheme()" id="themeBtn">🌙</button>
  </div>
</header>

<main class="main-content">

  <nav class="breadcrumb fade-up">
    <a href="../index.php">🏠 Home</a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current">Tambah Hero Baru</span>
  </nav>

  <div class="form-card fade-up">
    <span style="font-family:'Share Tech Mono',monospace; font-size:11px; color:var(--cyan); letter-spacing:3px;">NEW ENTRY</span>
    <h1 class="form-title" style="margin-top:6px;">TAMBAH HERO</h1>
    <p class="form-sub">Masukkan data hero baru beserta skin pertamanya.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><span>⚠</span> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" novalidate>

      <div class="form-divider" style="margin-top:0; margin-bottom:20px;">
        <span>Data Hero</span>
      </div>

      <div class="form-group">
        <label class="form-label" for="hero">Nama Hero</label>
        <input type="text" name="hero" id="hero" class="form-control" placeholder="Contoh: Layla, Tigreal, Alucard..."
          value="<?= htmlspecialchars($_POST['hero'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Hero</label>
        <div class="file-upload-area" id="heroImgArea">
          <span class="file-upload-icon">🖼</span>
          <div class="file-upload-text" id="heroImgText">Klik atau drag foto hero di sini</div>
          <div class="file-upload-hint">JPG, PNG, WEBP — Max 5MB</div>
          <input type="file" name="hero_img" accept="image/*" required onchange="previewFile(this, 'heroImgText', 'heroPreview')">
        </div>
        <img id="heroPreview" src="" alt="" style="display:none;width:100%;border-radius:8px;margin-top:10px;max-height:200px;object-fit:cover;">
      </div>

      <div class="form-divider">
        <span>Skin Pertama</span>
      </div>

      <div class="form-group">
        <label class="form-label" for="skin">Nama Skin</label>
        <input type="text" name="skin" id="skin" class="form-control" placeholder="Contoh: Crimson Warrior, Star Dust..."
          value="<?= htmlspecialchars($_POST['skin'] ?? '') ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Skin</label>
        <div class="file-upload-area" id="skinImgArea">
          <span class="file-upload-icon">🎮</span>
          <div class="file-upload-text" id="skinImgText">Klik atau drag foto skin di sini</div>
          <div class="file-upload-hint">JPG, PNG, WEBP — Max 5MB</div>
          <input type="file" name="skin_img" accept="image/*" required onchange="previewFile(this, 'skinImgText', 'skinPreview')">
        </div>
        <img id="skinPreview" src="" alt="" style="display:none;width:100%;border-radius:8px;margin-top:10px;max-height:200px;object-fit:cover;">
      </div>

      <div class="form-group">
        <label class="form-label" for="link">Link Download Skin</label>
        <input type="url" name="link" id="link" class="form-control" placeholder="https://..."
          value="<?= htmlspecialchars($_POST['link'] ?? '') ?>">
      </div>

      <div style="display:flex;gap:12px;margin-top:8px;flex-wrap:wrap;">
        <button type="submit" name="submit" class="btn btn-primary" style="flex:1;min-width:140px;justify-content:center;padding:14px;letter-spacing:1px;">
          💾 Simpan Hero
        </button>
        <a href="../index.php" class="btn btn-outline" style="flex:1;min-width:140px;justify-content:center;padding:14px;">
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

function previewFile(input, textId, previewId) {
  const file = input.files[0];
  const textEl = document.getElementById(textId);
  const previewEl = document.getElementById(previewId);
  if (file) {
    textEl.textContent = '✓ ' + file.name;
    const reader = new FileReader();
    reader.onload = e => {
      previewEl.src = e.target.result;
      previewEl.style.display = 'block';
    };
    reader.readAsDataURL(file);
  }
}
</script>
</body>
</html>
