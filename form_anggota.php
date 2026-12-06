<?php
require_once "auth.php";
$status = isset($_GET['status']) ? $_GET['status'] : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>FORM PENDAFTARAN ANGGOTA</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Form Pendaftaran Anggota Perpustakaan</h1>

    <?php if ($status === 'pesan-koneksi') { ?>
        <p class="pesan-koneksi">Data berhasil disimpan ke database.</p>
    <?php } ?>

    <form action="proses_anggota.php" method="POST">
        <label for="no_anggota">Nomor Anggota:</label>
            <input type="text" name="no_anggota" id="no_anggota">

        <label for="nama_lengkap">Nama anggota:</label>
            <input type="text" name="nama_lengkap" id="nama_lengkap">

        <label for="email">Alamat email:</label>
            <input type="text" name="email" id="email">

        <label for="no_hp">Nomor telepon seluler:</label>
            <input type="text" name="no_hp" id="no_hp">

        <label>Jenis Anggota:</label>
            <select name="jenis_anggota" id="jenis_anggota">
                <option value="">-- Pilih Jenis Anggota --</option>
                <option value="Mahasiswa">Mahasiswa</option>
                <option value="Dosen">Dosen</option>
                <option value="Tenaga Kependidikan">Tenaga Kependidikan</option>
            </select>

        <label for="alamat">Alamat anggota:</label>
            <textarea name="alamat" id="alamat" rows="4"></textarea><br>
            
            <button type="submit">Daftar</button>
            <button type="kembali" onclick="location='data.php'; return false;">Kembali</button>
        </form>
</body>
</html>