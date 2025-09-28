<?php 
require 'config.php';

$error = ""; //untuk cek error

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // mengecek apakah username sudah ada
    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->bind_param("s", $username);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Username sudah digunakan, silakan pilih yang lain!";
    } else {
        // tambah user baru
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);

        if ($stmt->execute()) {
            echo "<script>alert('Registrasi berhasil! Silakan login'); window.location='login.php';</script>";
            exit;
        } else {
            $error = "Terjadi kesalahan: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Gridas Library</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="login.css">
</head>

<body>
  <div class="form-container">
    <div class="logo">
      <img src="img/logo.png" alt="Logo" />
    </div>

    <h2>REGISTER</h2>
    <p class="suruhan">Buat akun baru untuk melanjutkan</p>

    <?php if ($error): ?>
      <span class="error-message"><?= $error ?></span>
    <?php endif; ?>

    <form method="POST">
      <div class="input-group">
        <img src="img/user.png" alt="User Icon">
        <input type="text" name="username" placeholder="Username" required>
      </div>

      <div class="input-group">
        <img src="img/lock.png" alt="Lock Icon">
        <input type="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="btn">Register</button>
    </form>

    <p class="bawah-text">Sudah punya akun? 
      <a href="login.php">Login</a>
    </p>
  </div>
</body>
</html>
