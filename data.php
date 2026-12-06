<?php
session_start();
// data.php - Menampilkan seluruh data anggota (READ)
require_once "auth.php";
require_once "koneksi.php";

$status = isset($_GET["status"]) ? $_GET["status"] : "";

$sql = "SELECT id, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota ORDER BY id DESC";
$hasil = mysqli_query($koneksi, $sql);

$pesan_db = "";
$jumlah_data = 0;
if ($hasil) {
    $jumlah_data = mysqli_num_rows($hasil);
} else {
    $pesan_db = "Gagal mengambil data: " . mysqli_error($koneksi);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Anggota Perpustakaan</h1>
    <a href="form_anggota.php">Tambah Anggota</a>
    <form action="logout.php" method="POST"
    onsubmit="return confirm('Yakin ingin logout?');">
        <button type="submit" name="logout">Logout</button>
    </form>
    <p>Jumlah data anggota: <?php echo $jumlah_data; ?></p>
    <table border="1">
        <tr>
            <th>Nomor Anggota</th>
            <th>Nama Anggota</th>
            <th>Alamat email</th>
            <th>Nomor telepon seluler</th>
            <th>Jenis Anggota</th>
            <th>Alamat anggota</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($baris = mysqli_fetch_assoc($hasil)) { ?>
            <tr>
                <td>
                    <?php echo $no++; ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($baris['nama_lengkap']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($baris['email']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($baris['no_hp']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($baris['jenis_anggota']); ?>
                </td>
                <td>
                    <?php echo htmlspecialchars($baris['alamat']); ?>
                </td>                
                <td>
                    <a href="edit_anggota.php?id=<?= $baris['id']; ?>">Edit</a>
                    <form action="hapus_anggota.php" method="POST"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus data anggota ini?');">
                        <input type="hidden" name="id"
                            value="<?= (int)$baris['id']; ?>">
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>
