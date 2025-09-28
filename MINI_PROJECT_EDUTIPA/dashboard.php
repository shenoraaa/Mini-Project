<?php   
session_start();
require 'config.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

// buat ngehapus
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $res = $conn->query("SELECT gambar FROM buku WHERE id=$id");
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        if ($row['gambar'] && file_exists("uploads/".$row['gambar'])) {
            unlink("uploads/".$row['gambar']);
        }
    }

    $sql = "DELETE FROM buku WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit;
}

// buat search
if (isset($_GET['search']) && $_GET['search'] != "") {
    $search = "%" . $_GET['search'] . "%";
    $sql = "SELECT * FROM buku 
            WHERE judul LIKE ? OR penulis LIKE ? OR deskripsi LIKE ? 
            ORDER BY id ASC";  // ASC = data baru di bawah
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $search, $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM buku ORDER BY id ASC"); // ASC = data baru di bawah
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin Gridas Library</title>
    <link rel="stylesheet" href="dashboard.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Flavors&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rancho&family=Style+Script&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Boogaloo&family=Flavors&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Rancho&family=Style+Script&display=swap" rel="stylesheet">
    <style>
        .search-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }
        .search {
            display: flex;
            align-items: center;
            border: 2px solid #004a54;
            border-radius: 25px;
            padding: 5px 10px;
            flex: 1;
            max-width: 500px;
        }
        .search img {
            width: 20px;
            height: 20px;
            margin-right: 8px;
        }
        .search input {
            border: none;
            outline: none;
            flex: 1;
            font-size: 14px;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .btn.red {
            background: #e74c3c;
            color: white;
        }
        .btn.green {
            background: #27ae60;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- buat bagian kiri -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header"> <br><br>
            <img src="img/logoProfil.png" alt="Profile" class="logo">
            <h3 class="sidebar-title">Admin - <?php echo $_SESSION['username']; ?></h3>
        </div>
        <!-- buat menu dibagian kiri -->
        <div class="menu">
            <a href="dashboard.php" class="active">
                <img src="img/home.png" alt="Home" class="icon"> Beranda
            </a>
            <a href="tambah.php">
                <img src="img/plus.png" alt="Tambah" class="icon"> Tambah
            </a>
            <a href="logout.php">
                <img src="img/logout.png" alt="Logout" class="icon"> Keluar
            </a>
        </div>
    </div>
    
    <div class="content" id="content">
    

        <!-- foto halo -->
        <div class="foto">
            <div class="foto-text">
                <br><br><br><br>
                <h1 style="font-family: 'Style Script', cursive; color:#004a54;">
                    Halo <?php echo $_SESSION['username']; ?>!
                </h1> 
                <p>Selamat datang di Dashboard Admin Gridas Library!</p>
            </div>
        </div>
<br>
<div class="tulisan-daftar">
    <h2>Daftar Buku</h2>
</div>
        <!-- buat search + reset + tambah buku -->
        <div class="search-container">
            
            <form method="GET" class="search">
    <img src="img/search.png" alt="Cari">
    <input type="text" name="search" placeholder="Cari judul, penulis, atau deskripsi..." 
           value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
    <button type="submit" class="btn blue">Cari</button>
    <?php if (isset($_GET['search']) && $_GET['search'] != ""): ?>
        <a href="dashboard.php" class="btn red">Hapus</a>
    <?php endif; ?>
</form>
        </div>
        <!-- buat tabel -->
        <section class="table-section">
            <table>
                <br>
                <tr>
                    <th>Nomor</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
                <?php if ($result->num_rows > 0): ?>
                    <?php $nomor = 1; ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $nomor++; ?></td>
                        <td><?= $row['judul']; ?></td>
                        <td><?= $row['penulis']; ?></td>
                        <td><?= $row['tahun']; ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['deskripsi']; ?></td>
                        <td>
                            <?php if($row['gambar']): ?>
                                <img src="uploads/<?= $row['gambar']; ?>" alt="Buku">
                            <?php else: ?> - <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn blue" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                            <a class="btn red" href="dashboard.php?delete=<?= $row['id']; ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8">Tidak ada data.</td></tr>
                <?php endif; ?>
            </table>
        </section>
    </div>
</div>
<!-- footer  -->
<footer class="footer">
    <p>&copy; <?= date("Y"); ?> Gridas Library. All Rights Reserved.</p>
</footer>
</body>
</html>
