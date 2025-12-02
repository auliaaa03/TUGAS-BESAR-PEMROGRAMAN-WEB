<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinikmini";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

if (!isset($_GET['id'])) {
    header("Location: pasien.php");
    exit;
}

$id = $_GET['id'];
$query = $conn->prepare("SELECT * FROM pasien WHERE id_pasien = ?");
$query->bind_param("i", $id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows == 0) {
    echo "Pasien tidak ditemukan.";
    exit;
}

$data = $result->fetch_assoc();
$msg = "";

// Update jika submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama   = $_POST["nama"];
    $umur   = $_POST["umur"];
    $alamat = $_POST["alamat"];
    $nohp   = $_POST["no_hp"];
    $tgl    = $_POST["tanggal_daftar"];

    $upd = $conn->prepare("
        UPDATE pasien 
        SET nama = ?, umur = ?, alamat = ?, no_hp = ?, tanggal_daftar = ?
        WHERE id_pasien = ?
    ");
    $upd->bind_param("sisssi", $nama, $umur, $alamat, $nohp, $tgl, $id);

    if ($upd->execute()) {
        header("Location: pasien.php");
        exit;
    } else {
        $msg = "Gagal mengupdate data pasien!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Pasien</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #0d1b2a;
        color: #e0e1dd;
    }

    .navbar {
        background: #1b263b;
        padding: 15px 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
    .navbar a {
        color: #e0e1dd;
        margin-right: 20px;
        text-decoration: none;
        font-size: 17px;
    }
    .navbar a:hover { color: #a7bed3; }

    .container {
        width: 500px;
        margin: 40px auto;
        background: #1b263b;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0px 0px 12px #00000055;
    }

    h2 { text-align: center; }

    label {
        display: block;
        margin-top: 12px;
        font-size: 14px;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        border: none;
        border-radius: 8px;
        background: #415a77;
        color: #fff;
    }

    textarea { height: 80px; }

    .btn {
        background: #557da1;
        padding: 12px;
        display: block;
        width: 100%;
        margin-top: 20px;
        color: white;
        border-radius: 8px;
        text-align: center;
        cursor: pointer;
        border: none;
        font-size: 15px;
    }
    .btn:hover { background: #769fce; }

    .alert {
        background: #e63946;
        padding: 10px;
        color: white;
        border-radius: 6px;
        margin-bottom: 10px;
        text-align: center;
    }
</style>
</head>

<body>

<div class="navbar">
    <div>
        <a href="dashboard.php"><b>🏥 Klinik Mini</b></a>
        <a href="pasien.php">Kelola Pasien</a>
    </div>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <h2>Edit Data Pasien</h2>

    <?php if ($msg) echo "<div class='alert'>$msg</div>"; ?>

    <form method="POST">

        <label>Nama Pasien</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>

        <label>Umur</label>
        <input type="number" name="umur" value="<?= $data['umur'] ?>" required>

        <label>Alamat</label>
        <textarea name="alamat"><?= htmlspecialchars($data['alamat']) ?></textarea>

        <label>No HP</label>
        <input type="text" name="no_hp" value="<?= $data['no_hp'] ?>">

        <label>Tanggal Daftar</label>
        <input type="date" name="tanggal_daftar" value="<?= $data['tanggal_daftar'] ?>" required>

        <button class="btn" type="submit">Update</button>

    </form>

</div>

</body>
</html>
