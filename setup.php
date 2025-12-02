<?php
// setup.php - JALANKAN SEKALI lalu hapus
$host = 'localhost';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass);
if ($conn->connect_error) die("Koneksi gagal: " . $conn->connect_error);

$dbname = "klinikmini";
$conn->query("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
$conn->select_db($dbname);

// Tabel admin
$conn->query("
CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

// Tabel pasien
$conn->query("
CREATE TABLE IF NOT EXISTS pasien (
  id_pasien INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  umur INT,
  alamat TEXT,
  no_hp VARCHAR(30),
  tanggal_daftar DATE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
");

// Tabel pemeriksaan
$conn->query("
CREATE TABLE IF NOT EXISTS pemeriksaan (
  id_periksa INT AUTO_INCREMENT PRIMARY KEY,
  id_pasien INT NOT NULL,
  tanggal DATE NOT NULL,
  keluhan TEXT,
  diagnosa TEXT,
  tindakan TEXT,
  obat TEXT,
  jadwal_kontrol DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pasien) REFERENCES pasien(id_pasien) ON DELETE CASCADE
) ENGINE=InnoDB;
");

// buat admin jika belum ada
$defaultAdmin = 'admin';
$stmt = $conn->prepare("SELECT id FROM admin WHERE username = ?");
$stmt->bind_param("s",$defaultAdmin);
$stmt->execute();
$stmt->store_result();
if($stmt->num_rows == 0){
    if($_SERVER['REQUEST_METHOD'] === 'POST'){
        $pw = $_POST['password'] ?? '';
        if(strlen($pw) < 6){
            $msg = "Password minimal 6 karakter.";
        } else {
            $hash = password_hash($pw, PASSWORD_DEFAULT);
            $ins = $conn->prepare("INSERT INTO admin (username,password) VALUES (?,?)");
            $ins->bind_param("ss",$defaultAdmin,$hash);
            $ins->execute();
            echo "<p style='color:green'>Admin dibuat: <strong>admin</strong>. Silakan hapus setup.php setelah ini.</p>";
            echo "<p><a href='index.php'>Pergi ke Login</a></p>";
            exit;
        }
    }
    ?>
    <!doctype html><html><head><meta charset="utf-8"><title>Setup Klinik Mini</title></head><body>
    <h2>Setup Admin (user = admin)</h2>
    <?php if(!empty($msg)) echo "<p style='color:red'>$msg</p>"; ?>
    <form method="post">
      Password admin (min 6):<br>
      <input type="password" name="password" required><br><br>
      <button type="submit">Buat Admin</button>
    </form>
    </body></html>
    <?php
} else {
    echo "<p>Admin sudah ada. Hapus atau rename setup.php.</p>";
    echo "<p><a href='index.php'>Menuju Login</a></p>";
}
?>
