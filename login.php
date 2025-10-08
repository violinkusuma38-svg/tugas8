<?php
include 'config.php';
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    $data = mysqli_query($koneksi, "SELECT * FROM login WHERE username='$user' AND password='$pass'");
    if (mysqli_num_rows($data) > 0) {
        $_SESSION['username'] = $user;
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Username atau Password salah!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login Klinik</title>
<style>
body {
  font-family: Poppins, sans-serif;
  background: linear-gradient(135deg, #0a2463, #3e92cc);
  display: flex; justify-content: center; align-items: center;
  height: 100vh; margin: 0;
}
form {
  background: #fff;
  padding: 35px 45px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.3);
  width: 360px; text-align: center;
}
h2 { color: #0a2463; margin-bottom: 20px; }
input[type=text], input[type=password] {
  width: 90%; padding: 10px; margin: 10px 0;
  border: 1px solid #ccc; border-radius: 10px;
}
button {
  width: 95%; padding: 10px; border: none; border-radius: 10px;
  background: #0a2463; color: #fff; font-size: 16px;
  cursor: pointer; transition: 0.3s;
}
button:hover { background: #3e92cc; }
</style>
</head>
<body>
  <form method="post">
    <h2>Login Klinik</h2>
    <input type="text" name="username" placeholder="Username" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Masuk</button>
  </form>
</body>
</html>
