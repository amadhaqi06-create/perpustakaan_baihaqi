<?php
if (isset($_GET["id"]) && !empty($_GET["id"])) {
    require_once "koneksi.php";

    // Perbaikan: kurung siku, bukan kurung kurawal
    $id = $_GET["id"];

    $sql  = "DELETE FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        // Binding parameter sebagai integer
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            // Perbaikan: tidak ada spasi sebelum titik dua / setelah tanda tanya
            header("Location: data.php?status=hapus_sukses");
            exit;
        } else {
            mysqli_stmt_close($stmt);
            mysqli_close($koneksi);
            header("Location: data.php?status=hapus_gagal");
            exit;
        }
    } else {
        // Jika prepare gagal
        mysqli_close($koneksi);
        header("Location: data.php?status=hapus_gagal");
        exit;
    }
} else {
    // Jika tidak ada id yang dikirim
    header("Location: data.php");
    exit;
}
?>
