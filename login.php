<?php
// login.php - Form login
session_start();

// Jika sudah login, langsung ke halaman data
if (isset($_SESSION["user_id"])) {
    header("Location: data.php");
    exit();
}

// Pesan kesalahan dari proses_login.php (hanya tampil sekali)
$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
unset($_SESSION["status"]);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>FORM LOGIN ANGGOTA</h1>

    <?php if ($error !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>  
    <?php if ($status === "logout") { ?>
        <p class="success">Anda telah berhasil logout.</p>
    <?php } elseif ($status === "harus_login") { ?>
        <p class="error">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <label for="username">Username:</label>
        <input type="text" name="username" maxlength="50" required autofocus><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" maxlength="100" required><br><br>
        <label for="nama lengkap">Nama Lengkap:</label>
        <input type="text" name="nama_lengkap" maxlength="100" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>