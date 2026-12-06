<?php
// proses_edit.php - Memvalidasi data form, lalu memperbarui data dengan UPDATE

// Halaman ini hanya boleh dibuka melalui pengiriman form (POST)
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: data.php");
    exit;
}

// 1. Ambil id dan data, lalu bersihkan spasi di awal/akhir
$id            = isset($_POST["id"]) ? (int) $_POST["id"] : "";
$no_anggota    = isset($_POST["no_anggota"])    ? trim($_POST["no_anggota"])    : "";
$nama_lengkap  = isset($_POST["nama_lengkap"])  ? trim($_POST["nama_lengkap"])  : "";
$email         = isset($_POST["email"])         ? trim($_POST["email"])         : "";
$no_hp         = isset($_POST["no_hp"])         ? trim($_POST["no_hp"])         : "";
$jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
$alamat        = isset($_POST["alamat"])        ? trim($_POST["alamat"])        : "";

if ($id < 1) {
    header("Location: data.php?status=gagal");
    exit;
}

// 2. Validasi di sisi server
$daftar_jenis = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");
$errors       = array();

if (empty($no_anggota)) {
    $errors[] = "No. anggota tidak boleh kosong.";
} elseif (!ctype_digit($no_anggota)) {
    $errors[] = "No. anggota hanya boleh berisi angka.";
} elseif (strlen($no_anggota) > 20) {
    $errors[] = "No. anggota maksimal 20 digit.";
}

if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap tidak boleh kosong.";
} elseif (strlen($nama_lengkap) > 100) {
    $errors[] = "Nama lengkap maksimal 100 karakter.";
}

if (empty($email)) {
    $errors[] = "Email tidak boleh kosong.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
} elseif (strlen($email) > 100) {
    $errors[] = "Email maksimal 100 karakter.";
}

if (empty($no_hp)) {
    $errors[] = "No. HP tidak boleh kosong.";
} elseif (!ctype_digit($no_hp)) {
    $errors[] = "No. HP hanya boleh berisi angka.";
} elseif (strlen($no_hp) > 20) {
    $errors[] = "No. HP maksimal 20 digit.";
}

if (empty($jenis_anggota)) {
    $errors[] = "Jenis anggota wajib dipilih.";
} elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
    $errors[] = "Jenis anggota tidak valid.";
}

if (empty($alamat)) {
    $errors[] = "Alamat tidak boleh kosong.";
}

// 3. Bila semua data valid, perbarui data di database
$berhasil = false;
$pesan_db = "";

if (empty($errors)) {
    require_once "koneksi.php";
    require_once "auth.php";

    $sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, "
         . "no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param(
            $stmt, "ssssssi",
            $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id
        );

        if (mysqli_stmt_execute($stmt)) {
            $berhasil = true;
        } else {
            $pesan_db = mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        $pesan_db = mysqli_error($koneksi);
    }
    mysqli_close($koneksi);

    // 4. Bila berhasil, kembali ke daftar anggota dengan notifikasi
    if ($berhasil) {
        header("Location: data.php?status=edit");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Pembaruan Data</title>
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
    <?php if (!empty($errors)) { ?>

        <h1>Data Tidak Valid</h1>
        <p class="gagal">Data belum dapat diperbarui. Perbaiki kesalahan:</p>
        <ul>
            <?php foreach ($errors as $pesan) { ?>
                <li><?php echo htmlspecialchars($pesan); ?></li>
            <?php } ?>
        </ul>

    <?php } else { ?>

        <h1>Data Gagal Diperbarui</h1>
        <p class="gagal">Terjadi kesalahan saat memperbarui data di database.</p>
        <p>Pesan dari MySQL: <?php echo htmlspecialchars($pesan_db); ?></p>

    <?php } ?>

    <p><a href="javascript:history.back()">Kembali dan perbaiki data</a></p>
</body>
</html>
