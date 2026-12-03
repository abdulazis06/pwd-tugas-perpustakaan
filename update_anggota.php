<?php
// update_anggota.php - Form edit dan pembaruan data anggota perpustakaan
require_once 'auth.php';
require_once 'koneksi.php';

$daftar_jenis = array("Mahasiswa", "Dosen", "Tenaga Kependidikan");
$errors = array();
$pesan_db = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id            = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $no_anggota    = isset($_POST["no_anggota"])    ? trim($_POST["no_anggota"])    : "";
    $nama_lengkap  = isset($_POST["nama_lengkap"])  ? trim($_POST["nama_lengkap"])  : "";
    $email         = isset($_POST["email"])         ? trim($_POST["email"])         : "";
    $no_hp         = isset($_POST["no_hp"])         ? trim($_POST["no_hp"])         : "";
    $jenis_anggota = isset($_POST["jenis_anggota"]) ? trim($_POST["jenis_anggota"]) : "";
    $alamat        = isset($_POST["alamat"])        ? trim($_POST["alamat"])        : "";

    if (!$id || $id <= 0) {
        $errors[] = "ID anggota tidak valid.";
    }

    if (empty($no_anggota)) {
        $errors[] = "Nomor anggota tidak boleh kosong.";
    } elseif (!ctype_digit($no_anggota)) {
        $errors[] = "Nomor anggota hanya boleh berisi angka.";
    } elseif (strlen($no_anggota) > 15) {
        $errors[] = "Nomor anggota maksimal 15 digit.";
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
        $errors[] = "Nomor HP tidak boleh kosong.";
    } elseif (!ctype_digit($no_hp)) {
        $errors[] = "Nomor HP hanya boleh berisi angka.";
    } elseif (strlen($no_hp) < 10 || strlen($no_hp) > 13) {
        $errors[] = "Nomor HP harus terdiri dari 10 sampai 13 digit.";
    }

    if (empty($jenis_anggota)) {
        $errors[] = "Jenis anggota wajib dipilih.";
    } elseif (!in_array($jenis_anggota, $daftar_jenis, true)) {
        $errors[] = "Jenis anggota tidak valid.";
    }

    if (empty($alamat)) {
        $errors[] = "Alamat tidak boleh kosong.";
    }

    if (empty($errors)) {
        $sql = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";
        $stmt = mysqli_prepare($koneksi, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt, "ssssssi",
                $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($koneksi);
                header("Location: data_anggota.php");
                exit;
            } else {
                $pesan_db = mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $pesan_db = mysqli_error($koneksi);
        }
    }
} else {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
    if (!$id || $id <= 0) {
        header("Location: data_anggota.php");
        exit;
    }

    $sql = "SELECT id, no_anggota, nama_lengkap, email, no_hp, jenis_anggota, alamat FROM anggota WHERE id = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$data) {
        mysqli_close($koneksi);
        header("Location: data_anggota.php");
        exit;
    }

    $no_anggota    = $data["no_anggota"];
    $nama_lengkap  = $data["nama_lengkap"];
    $email         = $data["email"];
    $no_hp         = $data["no_hp"];
    $jenis_anggota = $data["jenis_anggota"];
    $alamat        = $data["alamat"];
}

mysqli_close($koneksi);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Anggota Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        h1 { color: #1f3864; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], select, textarea { width: 340px; padding: 6px; }
        button { margin-top: 16px; padding: 8px 20px; }
        .gagal { background: #fdecea; border-left: 5px solid #c0392b; padding: 10px; width: 340px; }
    </style>
</head>
<body>
    <h1>Edit Data Anggota Perpustakaan</h1>

    <?php if (!empty($errors)) { ?>
        <div class="gagal">
            <strong>Perbaiki kesalahan berikut:</strong>
            <ul>
                <?php foreach ($errors as $pesan) { ?>
                    <li><?= htmlspecialchars($pesan); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } elseif (!empty($pesan_db)) { ?>
        <p class="gagal">Gagal memperbarui data: <?= htmlspecialchars($pesan_db); ?></p>
    <?php } ?>

    <form action="update_anggota.php" method="post">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id); ?>">

        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?= htmlspecialchars($no_anggota); ?>">

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?= htmlspecialchars($nama_lengkap); ?>">

        <label for="email">Alamat Email</label>
        <input type="text" id="email" name="email" value="<?= htmlspecialchars($email); ?>">

        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?= htmlspecialchars($no_hp); ?>">

        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <?php foreach ($daftar_jenis as $jenis) { ?>
                <option value="<?= htmlspecialchars($jenis); ?>" <?= ($jenis_anggota === $jenis) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($jenis); ?>
                </option>
            <?php } ?>
        </select>

        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?= htmlspecialchars($alamat); ?></textarea>

        <br>
        <button type="submit">Simpan Perubahan</button>
        <a href="data_anggota.php" style="margin-left: 12px;">Batal</a>
    </form>
</body>
</html>
