<?php
include '../auth/auth.php';
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: ../index.php'); exit; }

$skin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM skins WHERE id='$id'"));
if (!$skin) { header('Location: ../index.php'); exit; }

$hero = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM heroes WHERE id='{$skin['hero_id']}'"));
$error = '';

if (isset($_POST['update'])) {
    $skin_name = trim($_POST['skin_name'] ?? '');
    $link = trim($_POST['link'] ?? '');

    if (empty($skin_name)) {
        $error = 'Nama skin wajib diisi.';
    } else {
        $skin_name_safe = mysqli_real_escape_string($conn, $skin_name);
        $link_safe      = mysqli_real_escape_string($conn, $link);
        $img_safe       = mysqli_real_escape_string($conn, $skin['image']);

        if (!empty($_FILES['skin_img']['name'])) {
            $new_img = time() . '_skin_' . basename($_FILES['skin_img']['name']);
            $ext = strtolower(pathinfo($new_img, PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp','gif'];
            if (!in_array($ext, $allowed)) {
                $error = 'Format gambar tidak valid.';
            } else {
                move_uploaded_file($_FILES['skin_img']['tmp_name'], "../upload/" . $new_img);
                $img_safe = mysqli_real_escape_string($conn, $new_img);
            }
        }

        if (!$error) {
            mysqli_query($conn, "UPDATE skins SET skin_name='$skin_name_safe', image='$img_safe', download_link='$link_safe' WHERE id='$id'");
            header("Location: ../detail.php?id={$skin['hero_id']}&success=skin_updated");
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
  <title>Edit Skin — ML Skin Future</title>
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
    <a href="../detail.php?id=<?= $skin['hero_id'] ?>"><?= htmlspecialchars($hero['name'] ?? 'Hero') ?></a>
    <span class="breadcrumb-sep">/</span>
    <span class="breadcrumb-current">Edit Skin</span>
  </nav>

  <div class="form-card fade-up">
    <span style="font-family:'Share Tech Mono',monospace; font-size:11px; color:var(--gold); letter-spacing:3px;">EDIT SKIN</span>
    <h1 class="form-title" style="margin-top:6px; background: linear-gradient(90deg, var(--gold), var(--cyan)); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">
      EDIT SKIN
    </h1>
    <p class="form-sub">Perbarui informasi skin.</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><span>⚠</span> <?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!empty($skin['image'])): ?>
    <div style="margin-bottom:24px; padding:16px; background:var(--bg-deep); border:1px solid var(--border); border-radius:var(--radius-md); display:flex;align-items:center;gap:16px;">
      <img src="../upload/<?= htmlspecialchars($skin['image']) ?>" alt="Current"
        style="width:70px;height:70px;object-fit:cover;border-radius:var(--radius-md);border:1px solid var(--border);">
      <div>
        <div style="font-size:12px;color:var(--text-muted);letter-spacing:1px;margin-bottom:4px;">FOTO SAAT INI</div>
        <div style="font-family:'Orbitron',sans-serif;font-size:14px;"><?= htmlspecialchars($skin['skin_name']) ?></div>
      </div>
    </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label">Nama Skin</label>
        <input type="text" name="skin_name" class="form-control"
          value="<?= htmlspecialchars($skin['skin_name']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Ganti Foto Skin (opsional)</label>
        <div class="file-upload-area">
          <span class="file-upload-icon">🔄</span>
          <div class="file-upload-text" id="newImgText">Klik untuk ganti foto</div>
          <div class="file-upload-hint">Biarkan kosong jika tidak ingin mengubah foto</div>
          <input type="file" name="skin_img" accept="image/*" onchange="previewNew(this)">
        </div>
        <img id="newPreview" src="" alt="" style="display:none;width:100%;border-radius:8px;margin-top:10px;max-height:200px;object-fit:cover;">
      </div>

      <div class="form-group">
        <label class="form-label">Link Download</label>
        <input type="url" name="link" class="form-control"
          value="<?= htmlspecialchars($skin['download_link'] ?? '') ?>"
          placeholder="https://...">
      </div>

      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <button type="submit" name="update" class="btn btn-success" style="flex:1;min-width:140px;justify-content:center;padding:14px;">
          ✓ Simpan Perubahan
        </button>
        <a href="../detail.php?id=<?= $skin['hero_id'] ?>" class="btn btn-outline" style="flex:1;min-width:140px;justify-content:center;padding:14px;">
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
function previewNew(input) {
  const file = input.files[0];
  if (file) {
    document.getElementById('newImgText').textContent = '✓ ' + file.name;
    const r = new FileReader();
    r.onload = e => {
      const p = document.getElementById('newPreview');
      p.src = e.target.result;
      p.style.display = 'block';
    };
    r.readAsDataURL(file);
  }
}
</script>
</body>
</html>
