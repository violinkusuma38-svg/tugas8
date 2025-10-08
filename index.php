<?php
include 'config.php';
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit;
}
$data = mysqli_query($koneksi, "SELECT * FROM pasien");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Pasien</title>
<style>
body {
  font-family: Poppins, sans-serif;
  background: linear-gradient(135deg, #0a2463, #3e92cc);
  margin: 0; padding: 0;
}
.container {
  width: 90%;
  margin: 40px auto;
  background: #fff;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}
h1 { text-align: center; color: #0a2463; }
.btn {
  padding: 8px 14px;
  text-decoration: none;
  color: #fff;
  border-radius: 8px;
  margin: 5px;
}
.tambah { background: #3e92cc; }
.logout { background: #ff4b5c; float: right; }
table {
  width: 100%; border-collapse: collapse;
  margin-top: 20px;
}
th, td {
  border: 1px solid #ddd; padding: 10px; text-align: center;
}
th {
  background: #0a2463; color: #fff;
}
tr:nth-child(even) { background: #f2f2f2; }
.edit { color: #007bff; text-decoration: none; }
.hapus { color: #ff4b5c; text-decoration: none; }
</style>
</head>
<body>
<div class="container">
  <h1>Data Pasien</h1>
  <a href="tambah.php" class="btn tambah">+ Tambah Pasien</a>
  <a href="logout.php" class="btn logout">Logout</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Jenis Kelamin</th>
      <th>Umur</th>
      <th>Alamat</th>
      <th>No HP</th>
      <th>Aksi</th>
    </tr>
    <?php while ($d = mysqli_fetch_array($data)) { ?>
    <tr>
      <td><?= $d['id_pasien'] ?></td>
      <td><?= $d['nama_pasien'] ?></td>
      <td><?= $d['jenis_kelamin'] ?></td>
      <td><?= $d['umur'] ?></td>
      <td><?= $d['alamat'] ?></td>
      <td><?= $d['no_hp'] ?></td>
      <td>
        <a href="edit.php?id=<?= $d['id_pasien'] ?>" class="edit">Edit</a> |
        <a href="hapus.php?id=<?= $d['id_pasien'] ?>" class="hapus" onclick="return confirm('Yakin hapus?')">Hapus</a>
      </td>
    </tr>
    <?php } ?>
  </table>
</div>
</body>
</html>
