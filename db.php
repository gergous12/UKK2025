<?php
$koneksi = mysqli_connect("localhost", "root", "", "peminjaman");

if (!$koneksi) {
    die("Database connection failed: " . mysqli_connect_error());
}
