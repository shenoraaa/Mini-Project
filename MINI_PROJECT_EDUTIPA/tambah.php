<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['add'])) {
    $judul     = trim($_POST['judul']);
    $penulis   = trim($_POST['penulis']);
    $tahun     = (int)$_POST['tahun'];
    $stok      = (int)$_POST['stok'];
    $deskripsi = trim($_POST['deskripsi']);
    $gambar    = null;

    // upload gambar
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['gambar']['tmp_name'];
        $fileName    = $_FILES['gambar']['name'];
        $fileExt     = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid() . '.' . $fileExt;
        $uploadDir   = 'uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        if (move_uploaded_file($fileTmpPath, $uploadDir . $newFileName)) {
            $gambar = $newFileName;
        }
    }

    $sql = "INSERT INTO buku (judul, penulis, tahun, stok, deskripsi, gambar) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiiss", $judul, $penulis, $tahun, $stok, $deskripsi, $gambar);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Buku</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="edit.css">

</head>
<body>
  <div class="form-container">
    <h2>Tambah Buku Baru</h2>

    <form method="POST" enctype="multipart/form-data" novalidate>
      <label for="judul">Judul</label>
      <input id="judul" type="text" name="judul" required>

      <label for="penulis">Penulis</label>
      <input id="penulis" type="text" name="penulis" required>

      <label for="tahun">Tahun</label>
      <input id="tahun" type="number" name="tahun" required>

      <label for="stok">Stok</label>
      <input id="stok" type="number" name="stok" required min="0">

      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" required></textarea>

      <label for="gambar">Gambar Buku</label>
      <input id="gambar" type="file" name="gambar" accept="image/*">

      <div class="btn-container">
        <a href="dashboard.php" class="btn-cancel">Batal</a>
        <button type="submit" name="add" class="btn btn-submit">Tambah Buku</button>
      </div>
    </form>
  </div>
</body>
</html>
