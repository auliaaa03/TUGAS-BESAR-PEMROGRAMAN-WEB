<?php
session_start();
require "config.php";

// Cek apakah ID ada
if (!isset($_GET['id'])) {
    echo "ID pasien tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);

// Ambil data pasien
$stmt = $conn->prepare("SELECT * FROM pasien WHERE id_pasien = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    echo "Pasien tidak ditemukan!";
    exit;
}
$pasien = $res->fetch_assoc();

// Ambil riwayat pemeriksaan pasien
$q = $conn->prepare("SELECT * FROM pemeriksaan WHERE id_pasien = ? ORDER BY tanggal DESC");
$q->bind_param("i", $id);
$q->execute();
$riwayat = $q->get_result();
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Pasien</title>
<style>
    body { background:#0b1e33; color:white; font-family:Arial; }
    .box { width:700px; margin:50px auto; background:#10263f; padding:25px; border-radius:12px; }
    table { width:100%; border-collapse: collapse; margin-top:15px; }
    th, td { padding:10px; border-bottom:1px solid #35516a; }
    th { background:#1b3550; }
    .btn { background:#1e90ff; padding:8px 15px; color:white; border-radius:8px; text-decoration:none; }
</style>
</head>
<body>

<div class="box">
    <h2>Detail Pasien</h2>
    <p><strong>Nama:</strong> <?= $pasien['nama'] ?></p>
    <p><strong>Umur:</strong> <?= $pasien['umur'] ?></p>
    <p><strong>Alamat:</strong> <?= $pasien['alamat'] ?></p>
    <p><strong>No HP:</strong> <?= $pasien['no_hp'] ?></p>
    <p><strong>Tanggal Daftar:</strong> <?= $pasien['tanggal_daftar'] ?></p>

    <hr><br>

    <h3>Riwayat Pemeriksaan</h3>

    <!-- FILTER TANGGAL -->
    <label>Dari Tanggal:</label>
    <input type="date" id="awal">
    <label>Ke Tanggal:</label>
    <input type="date" id="akhir">

    <button onclick="filterTanggal()" class="btn">Filter</button>

    <!-- TABEL RIWAYAT -->
    <table id="tabelRiwayat">
        <tr>
            <th>Tanggal</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
        </tr>

        <?php while ($row = $riwayat->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['tanggal'] ?></td>
            <td><?= $row['diagnosa'] ?></td>
            <td><?= $row['tindakan'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="pasien.php" class="btn">Kembali</a>
</div>


<!-- JAVASCRIPT FILTER -->
<script>
function filterTanggal() {
    let awal = document.getElementById("awal").value;
    let akhir = document.getElementById("akhir").value;
    let table = document.getElementById("tabelRiwayat");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let td = tr[i].getElementsByTagName("td")[0];
        if (td) {
            let tgl = td.innerText;
            if ((awal === "" || tgl >= awal) && (akhir === "" || tgl <= akhir)) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}
</script>

</body>
</html>
