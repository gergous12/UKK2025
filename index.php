<?php
include 'fungsi.php';
requireLogin();

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $koneksi->query("DELETE FROM barang WHERE id = $id");
    header("Location: index.php");
    exit();
}

$items = $koneksi->query("SELECT * FROM barang")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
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

.add-item-btn {
    background-color: #4CAF50;
    color: white;
    padding: 8px 16px;
    text-decoration: none;
    border-radius: 5px;
    font-weight: bold;
    transition: background-color 0.3s;
}

.add-item-btn:hover {
    background-color: #45a049;
}

.items-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

.items-table th,
.items-table td {
    padding: 12px;
    text-align: center;
    border: 1px solid #ddd;
}

.items-table th {
    background-color: #f1f1f1;
    font-weight: bold;
}

.items-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.items-table tr:hover {
    background-color: #e1e1e1;
}

.btn {
    padding: 3px 4px;
    font-size: 12px;
    border-radius: 5px;
    text-decoration: none;
    margin: 0 2px;
}

.btn:hover {
    opacity: 0.8;
}

.btn-edit {
    background-color: #007BFF;
    color: white;
}

.btn-pinjam {
    background-color: #FFC107;
    color: black;
}

.btn-kembali {
    background-color: #28A745;
    color: white;
}

.btn-delete {
    background-color: #DC3545;
    color: white;
}

    </style>
</head>

<body>
    <div class="container">
        <nav class="navbar">
            <a href="index.php" class="nav-item">📦 Barang</a>
            <a href="transaksi.php" class="nav-item ">📝 Transaksi</a>
            <?php if (isSuperAdmin()): ?>
                <a href="users.php" class="nav-item">👥 Users</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-item logout">🚪 Logout</a>
        </nav>

        <header class="header">
            <h2>Daftar Barang</h2>
            <a href="form_barang.php" class="add-item-btn">+ Tambah Barang</a>
        </header>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Stok</th>
                    <th>Tersedia</th>
                    <th>Lokasi</th>
                    <th>Kode</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= $item['nama'] ?></td>
                        <td><?= $item['deskripsi'] ?></td>
                        <td><?= $item['jumlah'] ?></td>
                        <td><?= $item['jumlah_tersedia'] ?></td>
                        <td><?= $item['lokasi'] ?></td>
                        <td><?= $item['kode'] ?></td>
                        <td>
                            <a href="form_barang.php?id=<?= $item['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="peminjaman.php?action=pinjam&id=<?= $item['id'] ?>" class="btn btn-pinjam">Pinjam</a>
                            <?php if ($item['jumlah_tersedia'] < $item['jumlah']): ?>
                                <a href="peminjaman.php?action=kembali&id=<?= $item['id'] ?>" class="btn btn-kembali">Kembalikan</a>
                            <?php endif; ?>
                            <a href="index.php?delete_id=<?= $item['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-delete">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
