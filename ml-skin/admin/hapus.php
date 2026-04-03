<?php
include '../auth/auth.php';
include '../config/koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { header('Location: ../index.php'); exit; }

// Delete associated skins first
mysqli_query($conn, "DELETE FROM skins WHERE hero_id='$id'");

// Delete hero
mysqli_query($conn, "DELETE FROM heroes WHERE id='$id'");

header('Location: ../index.php?success=hero_deleted');
exit;
