<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
if (isset($_POST['simpan'])) {
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $umur = $_POST['umur'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];

    mysqli_query($koneksi, "INSERT INTO pasien VALUES('', '$nama', '$jk', '$umur', '$alamat', '$hp')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Pasien</title>
<style>
body {
  font-family: Poppins, sans-serif;
  background: linear-gradient(135deg, #0a2463, #3e92cc);
  margin: 0; padding: 0;
}
.form-container {
  width: 400px; margin: 60px auto;
  background: #fff; padding: 25px;
  border-radius: 15px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}
h2 { text-align: center; color: #0a2463; }
input, select {
  width: 100%; padding: 10px; margin: 8px 0;
  border: 1px solid #ccc; border-radius: 10px;
}
button {
  width: 100%; padding: 10px;
  background: #0a2463; color: #fff;
  border: none; border-radius: 10px;
  cursor: pointer;
  transition: 0.3s;
}
button:hover { background: #3e92cc; }
</style>
</head>
<body>
<div class="form-container">
  <h2>Tambah Data Pasien</h2>
  <form method="post">
    <input type="text" name="nama" placeholder="Nama Pasien" required>
    <select name="jenis_kelamin" required>
      <option value="">--Pilih Jenis Kelamin--</option>
      <option value="Laki-laki">Laki-laki</option>
      <option value="Perempuan">Perempuan</option>
    </select>
    <input type="number" name="umur" placeholder="Umur" required>
    <input type="text" name="alamat" placeholder="Alamat">
    <input type="text" name="no_hp" placeholder="No HP">
    <button name="simpan">Simpan</button>
  </form>
</div>
</body>
</html>
