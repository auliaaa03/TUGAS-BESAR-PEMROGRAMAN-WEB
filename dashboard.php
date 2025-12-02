<?php
session_start();

// Jika belum login, arahkan ke halaman login
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

// Koneksi database
$host = "localhost";
$user = "root";
$pass = "";
$db   = "klinikmini";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

// Ambil total pasien
$jml_pasien = $conn->query("SELECT COUNT(*) AS total FROM pasien")->fetch_assoc()['total'];

// Ambil total pemeriksaan
$jml_periksa = $conn->query("SELECT COUNT(*) AS total FROM pemeriksaan")->fetch_assoc()['total'];

// ======== DATA GRAFIK ========

// Pasien per bulan
$q1 = $conn->query("
    SELECT MONTH(tanggal_daftar) AS bulan, COUNT(*) AS total
    FROM pasien
    GROUP BY MONTH(tanggal_daftar)
");
$pasien_bulan = [];
while ($row = $q1->fetch_assoc()) {
    $pasien_bulan[$row['bulan']] = $row['total'];
}

// Pemeriksaan per bulan
$q2 = $conn->query("
    SELECT MONTH(tanggal) AS bulan, COUNT(*) AS total
    FROM pemeriksaan
    GROUP BY MONTH(tanggal)
");
$periksa_bulan = [];
while ($row = $q2->fetch_assoc()) {
    $periksa_bulan[$row['bulan']] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard - Klinik Mini</title>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
        margin-bottom: 25px;
        color: #e0e1dd;
    }

    .cards {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .card {
        background: #1b263b;
        padding: 25px;
        border-radius: 18px;
        width: 260px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
    }

    .card h3 {
        margin: 0;
        font-size: 22px;
        color: #e0e1dd;
    }

    .card p {
        font-size: 35px;
        font-weight: bold;
        margin-top: 10px;
        color: #a7bed3;
    }

    /* Kartu grafik */
    .chart-card {
        background: #1b263b;
        padding: 25px;
        margin-top: 40px;
        border-radius: 18px;
        box-shadow: 0px 0px 20px rgba(0,0,0,0.3);
        width: 95%;
        max-width: 1000px;
    }
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div>
        <a href="dashboard.php"><b>🏥 Klinik Mini</b></a>
        <a href="pasien.php">Kelola Pasien</a>
        <a href="pemeriksaan.php">Catat Pemeriksaan</a>
    </div>
    <a href="logout.php">Logout</a>
</div>

<!-- DASHBOARD -->
<div class="container">
    <h2>Dashboard Admin</h2>

    <div class="cards">
        <div class="card">
            <h3>Total Pasien</h3>
            <p><?= $jml_pasien ?></p>
        </div>

        <div class="card">
            <h3>Total Pemeriksaan</h3>
            <p><?= $jml_periksa ?></p>
        </div>
    </div>

    <!-- GRAFIK -->
    <div class="chart-card">
        <h3>Grafik Pasien & Pemeriksaan per Bulan</h3>
        <canvas id="grafikBulanan" style="margin-top: 25px;"></canvas>
    </div>

</div>

<!-- SCRIPT GRAFIK -->
<script>
    const pasienData = <?= json_encode($pasien_bulan); ?>;
    const periksaData = <?= json_encode($periksa_bulan); ?>;

    const labels = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];

    function mapData(data) {
        let arr = [];
        for (let i = 1; i <= 12; i++) {
            arr.push(data[i] ? data[i] : 0);
        }
        return arr;
    }

    new Chart(document.getElementById('grafikBulanan'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: "Pasien Baru",
                    data: mapData(pasienData),
                    borderColor: "#4cc9f0",
                    backgroundColor: "transparent",
                    borderWidth: 3
                },
                {
                    label: "Pemeriksaan",
                    data: mapData(periksaData),
                    borderColor: "#f72585",
                    backgroundColor: "transparent",
                    borderWidth: 3
                }
            ]
        },
        options: {
            plugins: {
                legend: { labels: { color: "#e0e1dd" } }
            },
            scales: {
                x: { ticks: { color: "#e0e1dd" } },
                y: { ticks: { color: "#e0e1dd" } }
            }
        }
    });
</script>

</body>
</html>
