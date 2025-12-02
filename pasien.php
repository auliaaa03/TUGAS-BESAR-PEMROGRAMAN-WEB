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

$pasien = $conn->query("SELECT * FROM pasien ORDER BY id_pasien DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Pasien</title>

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
        text-decoration: none;
        margin-right: 20px;
        font-size: 17px;
    }
    .navbar a:hover {
        color: #a7bed3;
    }

    .container {
        padding: 30px;
    }

    h2 {
        margin-bottom: 18px;
        color: #e0e1dd;
    }

    .btn {
        display: inline-block;
        padding: 10px 18px;
        background: #415a77;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        margin-bottom: 20px;
    }
    .btn:hover {
        background: #557da1;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: #1b263b;
        border-radius: 12px;
        overflow: hidden;
    }

    th, td {
        padding: 12px;
        border-bottom: 1px solid #415a77;
        text-align: left;
        color: #e0e1dd;
    }

    th {
        background: #16243a;
    }

    tr:hover {
        background: #26354e;
    }

    .aksi a {
        margin-right: 8px;
        color: #a7bed3;
        text-decoration: none;
    }

    .aksi a:hover {
        color: white;
    }
</style>
</head>

<body>

<div class="navbar">
    <div>
        <a href="dashboard.php"><b>🏥 Klinik Mini</b></a>
        <a href="pasien.php">Kelola Pasien</a>
        <a href="pemeriksaan.php">Catat Pemeriksaan</a>
    </div>
    <a href="logout.php">Logout</a>
</div>

<div class="container">

    <a href="dashboard.php" style="
        display:inline-block;
        background:#415a77;
        color:#e0e1dd;
        padding:10px 18px;
        border-radius:10px;
        text-decoration:none;
        margin-bottom:20px;
    ">← Kembali ke Dashboard</a>

    <h2>Kelola Data Pasien</h2>

    <a class="btn" href="patient_add.php">+ Tambah Pasien</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php while ($row = $pasien->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id_pasien'] ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= $row['umur'] ?></td>
            <td><?= $row['no_hp'] ?></td>
            <td class="aksi">
                <a href="patient_edit.php?id=<?= $row['id_pasien'] ?>">Edit</a>
                <a href="patient_delete.php?id=<?= $row['id_pasien'] ?>" onclick="return confirm('Hapus pasien ini?')">Hapus</a>
                <a href="patient_detail.php?id=<?= $row['id_pasien'] ?>">Detail</a>
            </td>
        </tr>
        <?php } ?>
    </table>

</div>

</body>
</html>
