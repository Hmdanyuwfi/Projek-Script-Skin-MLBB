<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'ml_skin_db';

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die('<div style="font-family:monospace;padding:20px;background:#0a0a1e;color:#ff3366;border:1px solid #ff3366;border-radius:8px;margin:20px;">
        ⚠ Koneksi database gagal: ' . mysqli_connect_error() . '
        <br><br>Pastikan:<br>• MySQL/MariaDB berjalan<br>• Database <strong>ml_skin_db</strong> sudah dibuat<br>• Username dan password sudah benar di config/koneksi.php
    </div>');
}

mysqli_set_charset($conn, 'utf8mb4');
?>
