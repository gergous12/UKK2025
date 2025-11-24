<?php

include 'fungsi.php';
requireLogin();

if (!isSuperAdmin()) {
    echo "Anda tidak memiliki akses ke halaman ini.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    $stmt = $koneksi->prepare("INSERT INTO users (username, fullname, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $fullname, $password, $role);
    $stmt->execute();

    header("Location: users.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form User</title>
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
        .form-container select {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            font-size: 16px;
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
        <nav class="navbar">
            <a href="index.php" class="nav-item">📦 Barang</a>
            <a href="transaksi.php" class="nav-item">📝 Transaksi</a>
            <?php if (isSuperAdmin()): ?>
                <a href="users.php" class="nav-item">👥 Users</a>
            <?php endif; ?>
            <a href="logout.php" class="nav-item logout">🚪 Logout</a>
        </nav>

        <header class="header">
            <h2>Tambah User</h2>
        </header>

        <div class="form-container">
            <h3>Tambah User Baru</h3>
            <form method="post">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>

                <label for="fullname">Full Name</label>
                <input type="text" name="fullname" id="fullname" required>

                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>

                <label for="role">Role</label>
                <select name="role" id="role" required>
                    <option value="admin">Admin</option>
                    <option value="superadmin">Super Admin</option>
                </select>

                <div class="action-btns">
                    <button type="submit">Simpan</button>
                    <a href="users.php">Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>
