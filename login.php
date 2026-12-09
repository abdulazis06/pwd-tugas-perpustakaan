<?php
// login.php - Form login sistem perpustakaan
session_start();

if (isset($_SESSION["user_id"])) {
    header("Location: data_anggota.php");
    exit;
}

$error = isset($_SESSION["login_error"]) ? $_SESSION["login_error"] : "";
unset($_SESSION["login_error"]);

$status = isset($_GET["status"]) ? $_GET["status"] : "";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input { padding: 6px; width: 260px; margin-top: 4px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .sukses { background: #e6f4ea; border-left: 5px solid #2e7d32; padding: 10px; width: 340px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 340px; }
    </style>
</head>
<body>
    <h1>Login Sistem Perpustakaan</h1>

    <?php if ($error !== "") { ?>
        <p class="gagal"><?= htmlspecialchars($error); ?></p>
    <?php } elseif ($status === "logout") { ?>
        <p class="sukses">Anda berhasil logout.</p>
    <?php } elseif ($status === "harus_login") { ?>
        <p class="gagal">Silakan login terlebih dahulu.</p>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" maxlength="50" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" maxlength="100" required>

        <br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>
