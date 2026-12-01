<?php
// edit.php - UPDATE: menampilkan form berisi data lama (dikirim ke proses_edit.php)
require_once "koneksi.php";

// Ambil id dari alamat (?id=...)
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$data = null;
if ($id > 0) {
    $sql  = "SELECT no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat "
          . "FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        if (mysqli_stmt_execute($stmt)) {
            $hasil = mysqli_stmt_get_result($stmt);
            $data  = mysqli_fetch_assoc($hasil);
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($koneksi);

// Apabila data tidak ditemukan, kembali ke daftar anggota
if (!$data) {
    header("Location: data.php?status=gagal");
    exit;
}

$daftar_jenis = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h1 {
            color: #1f3864
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }
        label.pilihan {
            display: block;
            margin-top: 12px;
            font-weight: normal;
            margin-right: 16px;
        }
        input 
            [type="text"], select, textarea {
                width: 320px;
                padding: 6px;
            }
        button {
            margin-top: 16px; padding: 8px 20px;
        }
        .sukses {
            background-color: #e6f4ea;
            border-left: 5px solid #2e7d32;
            padding: 10px;
            width: 320px;
        }
    </style>
</head>
<body>
    <h1>Edit Anggota</h1>

    <form action="proses_update.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label for="no_anggota">No. Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota"
               value="<?php echo htmlspecialchars($data["no_anggota"]); ?>">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap"
               value="<?php echo htmlspecialchars($data["nama_lengkap"]); ?>">

        <label for="email">Email</label>
        <input type="text" id="email" name="email"
               value="<?php echo htmlspecialchars($data["email"]); ?>">

        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp"
               value="<?php echo htmlspecialchars($data["no_hp"]); ?>">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <?php foreach ($daftar_jenis as $jenis) { ?>
                <option value="<?php echo $jenis; ?>"
                    <?php if ($data["jenis_anggota"] === $jenis) { echo "selected"; } ?>>
                    <?php echo $jenis; ?>
                </option>
            <?php } ?>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?php
            echo htmlspecialchars($data["alamat"]);
        ?></textarea>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>
