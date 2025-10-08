<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM pasien WHERE id_pasien=$id");
$d = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
  $nama = $_POST['nama'];
  $jk = $_POST['jenis_kelamin'];
  $umur = $_POST['umur'];
  $alamat = $_POST['alamat'];
  $hp = $_POST['no_hp'];

  mysqli_query($koneksi, "UPDATE pasien SET nama_pasien='$nama', jenis_kelamin='$jk', umur='$umur', alamat='$alamat', no_hp='$hp' WHERE id_pasien=$id");
  header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pasien</title>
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
  <h2>Edit Data Pasien</h2>
  <form method="post">
    <input type="text" name="nama" value="<?= $d['nama_pasien'] ?>" required>
    <select name="jenis_kelamin" required>
      <option value="Laki-laki" <?= ($d['jenis_kelamin']=="Laki-laki")?'selected':'' ?>>Laki-laki</option>
      <option value="Perempuan" <?= ($d['jenis_kelamin']=="Perempuan")?'selected':'' ?>>Perempuan</option>
    </select>
    <input type="number" name="umur" value="<?= $d['umur'] ?>" required>
    <input type="text" name="alamat" value="<?= $d['alamat'] ?>">
    <input type="text" name="no_hp" value="<?= $d['no_hp'] ?>">
    <button name="update">Update</button>
  </form>
</div>
</body>
</html>
