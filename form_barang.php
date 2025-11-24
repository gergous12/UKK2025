<?php

include 'fungsi.php';
requireLogin();

$id = $_GET['id'] ?? null;
$data = null;

if ($id) {
    $data = $koneksi->query("SELECT * FROM barang WHERE id = $id")->fetch_assoc();
}

// Proses simpan data (Tambah/Edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $jumlah = $_POST['jumlah'];
    $jumlah_tersedia = $_POST['jumlah_tersedia'];
    $lokasi = $_POST['lokasi'];
    $kode = $_POST['kode'];

    if ($id && $data) {
        $stmt = $koneksi->prepare("UPDATE barang SET nama=?, deskripsi=?, jumlah=?, jumlah_tersedia=?, lokasi=?, kode=? WHERE id=?");
        $stmt->bind_param("ssiissi", $nama, $deskripsi, $jumlah, $jumlah_tersedia, $lokasi, $kode, $id);
    } else {
        $stmt = $koneksi->prepare("INSERT INTO barang (nama, deskripsi, jumlah, jumlah_tersedia, lokasi, kode) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssiiss", $nama, $deskripsi, $jumlah, $jumlah_tersedia, $lokasi, $kode);
    }

    $stmt->execute();
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Barang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
            color: #333;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        .navbar {
            display: flex;
            justify-content: flex-start;
            gap: 20px;
            background-color: #0ca311ff;
            padding: 10px 0;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .nav-item {
            color: white;
            text-decoration: none;
            font-weight: bold;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .nav-item:hover {
            background-color: #45a049;
        }

        .nav-item.active {
            background-color: #388e3c;
        }

        .nav-item.logout {
            background-color: #f44336;
        }

        .nav-item.logout:hover {
            background-color: #d32f2f;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            font-size: 24px;
            color: #333;
        }

        .form-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-container h3 {
            font-size: 22px;
            margin-bottom: 20px;
            color: #333;
        }

        .form-container label {
            font-weight: bold;
            margin-bottom: 8px;
            display: block;
        }

        .form-container input,
        .form-container textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 16px;
        }

        .form-container textarea {
            resize: vertical;
            height: 120px;
        }

        .form-container button {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            border: none;
            transition: background-color 0.3s;
            cursor: pointer;
        }

        .form-container button:hover {
            background-color: #45a049;
        }

        .form-container a {
            text-decoration: none;
            color: #333;
            font-weight: bold;
            margin-left: 15px;
            border: 2px solid #ddd;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .form-container a:hover {
            background-color: #f0f0f0;
        }

        .form-container .action-btns {
            display: flex;
            gap: 20px;
            margin-top: 15px;
        }
    </style>
</head>

<body>
    <div class="container">
    

        <header class="header">
            <h2><?= $id ? 'Edit' : 'Tambah' ?> Barang</h2>
        </header>

        <div class="form-container">
            <h3><?= $id ? 'Edit Barang' : 'Tambah Barang' ?></h3>
            <form method="post">
                <label for="nama">Nama Barang</label>
                <input type="text" name="nama" id="nama" value="<?= $data['nama'] ?? '' ?>" required>

                <label for="deskripsi">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" required><?= $data['deskripsi'] ?? '' ?></textarea>

                <label for="jumlah">Jumlah Total</label>
                <input type="number" name="jumlah" id="jumlah" value="<?= $data['jumlah'] ?? '' ?>" required>

                <label for="jumlah_tersedia">Jumlah Tersedia</label>
                <input type="number" name="jumlah_tersedia" id="jumlah_tersedia" value="<?= $data['jumlah_tersedia'] ?? '' ?>" required>

                <label for="lokasi">Lokasi</label>
                <input type="text" name="lokasi" id="lokasi" value="<?= $data['lokasi'] ?? '' ?>" required>

                <label for="kode">Kode Barang</label>
                <input type="text" name="kode" id="kode" value="<?= $data['kode'] ?? '' ?>" required>

                <div class="action-btns">
                    <button type="submit">Simpan</button>
                    <a href="index.php">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
