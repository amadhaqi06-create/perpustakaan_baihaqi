<?php
// hapus_anggota.php - Menghapus data anggota (DELETE)
require_once "auth.php";

// Hanya boleh dibuka melalui pengiriman form POST
if ($_SERVER ["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}
    // 1. Ambil dan periksa data
    $id = isset($_POST['id']) ? trim($_POST['id']) : "";

    if ($id === "" || !ctype_digit($id)) {
        header("Location: data.php?status=id_tidak_valid");
        exit;
    }
    $id_angka = (int) $id;

    // 2. Hapus dengan prepared statement
    require_once "koneksi.php";
    
    $status = "gagal";
    $pesan_db = "";
    $sql = "DELETE FROM anggota WHERE id = ?"; 
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        // Binding parameter sebagai integer
        mysqli_stmt_bind_param($stmt, "i", $id_angka);

        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $status = "Terhapus";
            } else {
                $status = "Tidak_ditemkan";
            }
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);

    // 3. bila query berjalan, kembali ke daftar dengan notifikasi
    if ($status !== "gagal") {
        header("Location: data.php?status=" . $status);
        exit;
    } 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Penghapusan Data</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Gagal Dihapus</h1>
    <p class="gagal">Terjadi kesalahan saat menghapus data anggota dari database</p>
    <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>
</body>
</html>
