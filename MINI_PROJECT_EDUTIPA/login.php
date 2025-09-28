<?php
session_start();
require 'config.php';

$error = ""; //buat nampilin kode yg error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Gridas Library</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="form-container">
    <div class="logo">
      <img src="img/logo.png" alt="Logo" />
    </div>

    <h2>LOGIN</h2>
    <p class="suruhan">Masukan Username dan Password!</p>

    <form method="POST">
      <div class="input-group">
        <img src="img/user.png" alt="User Icon">
        <input type="text" name="username" placeholder="Username" required>
      </div>

      <div class="input-group <?php if($error) echo 'error'; ?>">
        <img src="img/lock.png" alt="Lock Icon">
        <input type="password" name="password" placeholder="Password" required>
      </div>
      <?php if($error): ?>
        <span class="error-message"><?= $error ?></span>
      <?php endif; ?>

      <button type="submit" class="btn">Login</button>
    </form>

    <p class="bawah-text">Belum punya akun? 
      <a href="register.php">Register</a>
    </p>
  </div>
</body>
</html>
