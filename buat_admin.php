<?php
//JALANKAN SEKALI saja lewat browser, lalu hapus file ini!
require_once "koneksi.php";

$username = "admin";
$password = "admin123";     // ganti sesuai keinginan
$nama_lengkap = "Administrator";

$hash = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO admin (username, password, nama_lengkap) VALUES (?, ?, ?)";
$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "ssss", $username, $hash, $nama_lengkap);

if (mysqli_stmt_execute($stmt)) {
    echo "User '". htmlspecialchars($username) ."' berhasil dibuat.'". htmlspecialchars($password) ."'.";
} else {
    echo "Gagal: " . htmlspecialchars(mysqli_stmt_error($stmt));
}
?>