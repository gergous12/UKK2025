<?php

include 'fungsi.php';
requireLogin();

if (!isSuperAdmin()) {
    echo "Anda tidak memiliki akses ke halaman ini.";
    exit();
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $koneksi->query("DELETE FROM users WHERE id = $id");
    header("Location: users.php");
    exit();
}
$users = $koneksi->query("SELECT * FROM users")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar User</title>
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

        .users-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .users-table th,
        .users-table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ddd;
        }

        .users-table th {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .users-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .users-table tr:hover {
            background-color: #e1e1e1;
        }

        .btn {
            padding: 5px 10px;
            font-size: 14px;
            border-radius: 5px;
            text-decoration: none;
            margin: 0 5px;
        }

        .btn-edit {
            background-color: #007BFF;
            color: white;
        }

        .btn-delete {
            background-color: #DC3545;
            color: white;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .action-btns {
            display: flex;
            gap: 10px;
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
            <h2>Daftar User</h2>
            <a href="form_user.php" class="add-item-btn">+ Tambah User</a>
        </header>

        <table class="users-table">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= $user['username'] ?></td>
                        <td><?= $user['fullname'] ?></td>
                        <td><?= $user['role'] ?></td>
                        <td class="action-btns">
                            <a href="form_user.php?id=<?= $user['id'] ?>" class="btn btn-edit">Edit</a>
                            <a href="users.php?delete_id=<?= $user['id'] ?>" onclick="return confirm('Hapus?')" class="btn btn-delete">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>
