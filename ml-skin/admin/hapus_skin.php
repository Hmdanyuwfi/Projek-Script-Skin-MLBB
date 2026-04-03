<?php
include '../auth/auth.php';
include '../config/koneksi.php';

$id      = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$hero_id = isset($_GET['hero_id']) ? (int)$_GET['hero_id'] : 0;

if (!$id) { header('Location: ../index.php'); exit; }

mysqli_query($conn, "DELETE FROM skins WHERE id='$id'");

header("Location: ../detail.php?id=$hero_id&success=skin_deleted");
exit;
