<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
$id = $_GET['id'];
mysqli_query($koneksi, "DELETE FROM pasien WHERE id_pasien=$id");
header("Location: index.php");
?>
