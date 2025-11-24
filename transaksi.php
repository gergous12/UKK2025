<?php

include 'db.php';
include 'fungsi.php';

// Cek login
requireLogin();

$transaksi = $koneksi->query("SELECT t.*, b.nama FROM transaksi t JOIN barang b ON t.id_barang = b.id ORDER BY t.tanggal DESC")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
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

        .transactions-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .transactions-table th,
        .transactions-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .transactions-table th {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .transactions-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .transactions-table tr:hover {
            background-color: #e1e1e1;
        }

        .status-pinjam {
            color: red;
        }

        .status-kembali {
            color: green;
        }
    </style>
</head>

<body>
    <div class="container">
        <nav class="navbar">
            <a href="index.php" class="nav-item">📦 Barang</a>
            <a href="transaksi.php" class="nav-item">📝 Transaksi</a>
            <?php if (isSuperAdmin()): ?>
                <a href="users.php" class="nav-item">👥 Users</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-item logout">🚪 Logout</a>
        </nav>

        <header class="header">
            <h2>Riwayat Transaksi</h2>
        </header>

        <table class="transactions-table">
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Peminjam</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transaksi as $t): ?>
                    <tr>
                        <td><?= $t['nama'] ?></td>
                        <td><?= $t['peminjam'] ?></td>
                        <td><?= $t['jumlah'] ?></td>
                        <td class="<?= $t['kategori'] == 'pinjam' ? 'status-pinjam' : 'status-kembali' ?>">
                            <?= ucfirst($t['kategori']) ?>
                        </td>
                        <td><?= $t['catatan'] ?></td>
                        <td><?= $t['tanggal'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
