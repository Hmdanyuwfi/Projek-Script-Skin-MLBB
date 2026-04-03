<?php
include '../config/koneksi.php';
session_start();

if (isset($_SESSION['login'])) {
    header('Location: ../index.php');
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $u = mysqli_real_escape_string($conn, $_POST['user'] ?? '');
    $p = md5($_POST['pass'] ?? '');

    if (empty($u) || empty($_POST['pass'])) {
        $error = 'Username dan password wajib diisi.';
    } else {
        $cek = mysqli_query($conn, "SELECT * FROM admins WHERE username='$u' AND password='$p'");
        if (mysqli_num_rows($cek) > 0) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $u;
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Username atau password salah. Coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin — ML Skin Future</title>
  <link rel="stylesheet" href="../style.css">
  <style>
    .login-grid {
      display: grid;
      grid-template-columns: 1fr;
      min-height: 100vh;
    }
    .login-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      position: relative;
      z-index: 1;
    }
    .login-visual {
      display: none;
      background: linear-gradient(135deg, var(--bg-deep) 0%, #0a0025 100%);
      border-right: 1px solid var(--border);
      align-items: center;
      justify-content: center;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }
    @media (min-width: 768px) {
      .login-grid { grid-template-columns: 1fr 1fr; }
      .login-visual { display: flex; }
    }
    .visual-content { text-align: center; padding: 40px; }
    .visual-icon {
      font-size: 80px;
      display: block;
      margin-bottom: 24px;
      filter: drop-shadow(0 0 20px var(--cyan-glow));
      animation: floatIcon 3s ease-in-out infinite;
    }
    @keyframes floatIcon {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-12px); }
    }
    .visual-title {
      font-family: 'Orbitron', sans-serif;
      font-size: clamp(22px, 4vw, 36px);
      font-weight: 900;
      letter-spacing: 3px;
      background: linear-gradient(135deg, #fff, var(--cyan));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
      margin-bottom: 12px;
    }
    .visual-sub {
      color: var(--text-secondary);
      font-size: 14px;
      letter-spacing: 2px;
    }
    /* Decorative circles */
    .deco-circle {
      position: absolute;
      border-radius: 50%;
      border: 1px solid var(--border);
      animation: rotateDeco 20s linear infinite;
    }
    .deco-circle:nth-child(1) { width: 300px; height: 300px; top: 50%; left: 50%; transform: translate(-50%,-50%); }
    .deco-circle:nth-child(2) { width: 450px; height: 450px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-direction: reverse; animation-duration: 30s; opacity:0.5; }
    .deco-circle:nth-child(3) { width: 600px; height: 600px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation-duration: 40s; opacity:0.3; }
    @keyframes rotateDeco {
      from { transform: translate(-50%, -50%) rotate(0deg); }
      to   { transform: translate(-50%, -50%) rotate(360deg); }
    }
    /* Password eye toggle */
    .input-group { position: relative; }
    .input-group .form-control { padding-right: 44px; }
    .eye-toggle {
      position: absolute;
      right: 14px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      font-size: 16px;
      padding: 0;
      transition: color 0.2s;
    }
    .eye-toggle:hover { color: var(--cyan); }
  </style>
</head>
<body>

<div class="login-grid">

  <!-- Visual Side -->
  <div class="login-visual">
    <div class="deco-circle"></div>
    <div class="deco-circle"></div>
    <div class="deco-circle"></div>
    <div class="visual-content">
      <span class="visual-icon">⚔️</span>
      <div class="visual-title">ML SKIN FUTURE</div>
      <div class="visual-sub">Admin Control Panel</div>
      <div style="margin-top:40px; display:flex; flex-direction:column; gap:12px; text-align:left;">
        <div style="display:flex;align-items:center;gap:12px;color:var(--text-secondary);font-size:13px;">
          <span style="color:var(--cyan);">✓</span> Kelola hero & skin koleksi
        </div>
        <div style="display:flex;align-items:center;gap:12px;color:var(--text-secondary);font-size:13px;">
          <span style="color:var(--cyan);">✓</span> Upload gambar hero & skin
        </div>
        <div style="display:flex;align-items:center;gap:12px;color:var(--text-secondary);font-size:13px;">
          <span style="color:var(--cyan);">✓</span> Tambah link download skin
        </div>
      </div>
    </div>
  </div>

  <!-- Form Side -->
  <div class="login-panel">
    <div style="width:100%; max-width:380px;">

      <!-- Back link -->
      <a href="../index.php" style="display:inline-flex;align-items:center;gap:6px;color:var(--text-muted);text-decoration:none;font-size:13px;margin-bottom:32px;transition:color 0.2s;"
         onmouseover="this.style.color='var(--cyan)'" onmouseout="this.style.color='var(--text-muted)'">
        ← Kembali ke Home
      </a>

      <div class="form-card" style="max-width:100%;">
        <div style="margin-bottom:6px;">
          <span style="font-family:'Share Tech Mono',monospace; font-size:11px; color:var(--cyan); letter-spacing:3px;">SYSTEM ACCESS</span>
        </div>
        <h1 class="form-title">LOGIN ADMIN</h1>
        <p class="form-sub">Masukkan kredensial untuk mengakses panel admin.</p>

        <?php if ($error): ?>
          <div class="alert alert-error">
            <span>⚠</span> <?= htmlspecialchars($error) ?>
          </div>
        <?php endif; ?>

        <form method="POST" id="loginForm" novalidate>
          <div class="form-group">
            <label class="form-label" for="user">Username</label>
            <input
              type="text"
              name="user"
              id="user"
              class="form-control"
              placeholder="Masukkan username..."
              value="<?= htmlspecialchars($_POST['user'] ?? '') ?>"
              autocomplete="username"
              required
            >
          </div>
          <div class="form-group">
            <label class="form-label" for="pass">Password</label>
            <div class="input-group">
              <input
                type="password"
                name="pass"
                id="pass"
                class="form-control"
                placeholder="Masukkan password..."
                autocomplete="current-password"
                required
              >
              <button type="button" class="eye-toggle" onclick="togglePassword()" id="eyeBtn">👁</button>
            </div>
          </div>
          <button type="submit" name="login" class="btn btn-primary" style="width:100%;justify-content:center;padding:14px;font-size:15px;letter-spacing:2px;margin-top:8px;">
            MASUK →
          </button>
        </form>
      </div>

      <div style="text-align:center; margin-top:24px; font-size:12px; color:var(--text-muted); letter-spacing:1px;">
        Hanya admin yang berwenang dapat login
      </div>

    </div>
  </div>

</div>

<script>
(function() {
  const saved = localStorage.getItem('mlTheme') || 'dark';
  document.documentElement.setAttribute('data-theme', saved);
})();

function togglePassword() {
  const p = document.getElementById('pass');
  const btn = document.getElementById('eyeBtn');
  if (p.type === 'password') {
    p.type = 'text';
    btn.textContent = '🙈';
  } else {
    p.type = 'password';
    btn.textContent = '👁';
  }
}
</script>
</body>
</html>
