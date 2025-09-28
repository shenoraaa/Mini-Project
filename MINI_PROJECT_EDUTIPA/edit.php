<?php
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: dashboard.php");
    exit;
}

$sql = "SELECT * FROM buku WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $book = $result->fetch_assoc();
} else {
  
    header("Location: dashboard.php");
    exit;
}

// update data saat di submit
if (isset($_POST['update'])) {
    $judul      = isset($_POST['judul']) ? trim($_POST['judul']) : '';
    $penulis    = isset($_POST['penulis']) ? trim($_POST['penulis']) : '';
    $tahun      = isset($_POST['tahun']) ? (int)$_POST['tahun'] : 0;
    $stok       = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;
    $deskripsi  = isset($_POST['deskripsi']) ? trim($_POST['deskripsi']) : '';
    $gambar     = isset($book['gambar']) ? $book['gambar'] : null; // default tetap gambar lama

    // kalo ada upload gambar baru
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
          
            if ($gambar && file_exists($uploadDir . $gambar)) {
                @unlink($uploadDir . $gambar);
            }
            $gambar = $newFileName;
        }
    }

    //update database
    $sql = "UPDATE buku SET judul=?, penulis=?, tahun=?, stok=?, deskripsi=?, gambar=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssiissi", $judul, $penulis, $tahun, $stok, $deskripsi, $gambar, $id);
    $stmt->execute();

    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="edit.css">

</head>
<body>
  <div class="form-container" role="main" aria-labelledby="judul-form">
    <h2 id="judul-form">Edit Buku</h2>

    <form method="POST" enctype="multipart/form-data" novalidate>
      <label for="judul">Judul</label>
      <input id="judul" type="text" name="judul" required
             value="<?= htmlspecialchars($book['judul'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

      <label for="penulis">Penulis</label>
      <input id="penulis" type="text" name="penulis" required
             value="<?= htmlspecialchars($book['penulis'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

      <label for="tahun">Tahun</label>
      <input id="tahun" type="number" name="tahun" required
             value="<?= htmlspecialchars($book['tahun'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

      <label for="stok">Stok</label>
      <input id="stok" type="number" name="stok" required min="0"
             value="<?= htmlspecialchars($book['stok'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

      <label for="deskripsi">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" required><?= htmlspecialchars($book['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>

      <label for="gambar">Gambar Buku (opsional)</label>
      <input id="gambar" type="file" name="gambar" accept="image/*">

      <div class="preview" aria-live="polite">
        <?php if (!empty($book['gambar']) && file_exists('uploads/' . $book['gambar'])): ?>
          <img src="uploads/<?= htmlspecialchars($book['gambar'], ENT_QUOTES, 'UTF-8'); ?>" alt="Preview Gambar Buku">
        <?php else: ?>
        <?php endif; ?>
      </div>

      <div class="btn-container">
        <a href="dashboard.php" class="btn-cancel" role="button">Batal</a>
        <button type="submit" name="update" class="btn btn-update">Update Buku</button>
      </div>
    </form>
  </div>
</body>
</html>
