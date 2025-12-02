<?php
// pemeriksaan.php - FIXED SESSION + CRUD
session_start();

// ✔ Samakan dengan dashboard (pakai admin)
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit;
}

require "config.php";

// --- helper: cari kolom PK tabel pemeriksaan ---
function detect_primary_key($conn, $table = "pemeriksaan") {
    $res = $conn->query("SHOW COLUMNS FROM `$table`");
    if (!$res) return null;

    while ($col = $res->fetch_assoc()) {
        if (!empty($col['Key']) && strtoupper($col['Key']) === 'PRI') return $col['Field'];
        if (!empty($col['Extra']) && stripos($col['Extra'], 'auto_increment') !== false) return $col['Field'];
    }

    $candidates = ['id_pemeriksaan','id_periksa','id','idp'];
    foreach ($candidates as $cand) {
        $check = $conn->query("SHOW COLUMNS FROM `$table` LIKE '".$conn->real_escape_string($cand)."'");
        if ($check && $check->num_rows) return $cand;
    }
    return null;
}

$pk = detect_primary_key($conn, 'pemeriksaan');

// =====================
// ACTION: HAPUS 
// =====================
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['pk'])) {
    $id = $_GET['pk'];
    if ($pk) {
        $stmt = $conn->prepare("DELETE FROM pemeriksaan WHERE `$pk` = ?");
        $stmt->bind_param("s", $id);
        $stmt->execute();
    }
    header("Location: pemeriksaan.php");
    exit;
}

// =====================
// ACTION: SIMPAN
// =====================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {

    $id_pasien = $_POST['id_pasien'];
    $tanggal   = $_POST['tanggal'];
    $diagnosa  = $_POST['diagnosa'];
    $tindakan  = $_POST['tindakan'];
    $edit_pk   = $_POST['edit_pk'] ?? '';

    if ($edit_pk !== '') {
        // UPDATE
        $stmt = $conn->prepare("
            UPDATE pemeriksaan
            SET id_pasien = ?, tanggal = ?, diagnosa = ?, tindakan = ?
            WHERE `$pk` = ?
        ");
        $stmt->bind_param("sssss", $id_pasien, $tanggal, $diagnosa, $tindakan, $edit_pk);
        $stmt->execute();

    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO pemeriksaan (id_pasien, tanggal, diagnosa, tindakan) VALUES (?,?,?,?)");
        $stmt->bind_param("isss", $id_pasien, $tanggal, $diagnosa, $tindakan);
        $stmt->execute();
    }

    header("Location: pemeriksaan.php");
    exit;
}

// =====================
// DATA PASIEN
// =====================
$pasienRes = $conn->query("SELECT id_pasien, nama FROM pasien ORDER BY nama ASC");

// =====================
// MODE EDIT
// =====================
$editing = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['pk']) && $pk) {
    $id = $_GET['pk'];
    $stmt = $conn->prepare("SELECT * FROM pemeriksaan WHERE `$pk` = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();

    $res = $stmt->get_result();
    if ($res->num_rows) $editing = $res->fetch_assoc();
}

// =====================
// LIST DATA
// =====================
$sql = "SELECT pemeriksaan.*, pasien.nama 
        FROM pemeriksaan
        LEFT JOIN pasien ON pemeriksaan.id_pasien = pasien.id_pasien
        ORDER BY pemeriksaan.tanggal DESC";
$data = $conn->query($sql);

?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Daftar Pemeriksaan</title>
<style>
body{font-family:Arial,Helvetica,sans-serif;background:#0a1a2a;color:#e7eef6;padding:24px;}
.container{max-width:1100px;margin:0 auto;}
.header{display:flex;align-items:center;gap:12px}
.card-btn{display:inline-block;background:#08f0df;color:#002028;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:700;}
.table{width:100%;border-collapse:collapse;margin-top:18px}
.table th, .table td{border:1px solid #1dbfcf;padding:12px;text-align:left}
.table th{background:#042033;color:#dff6fb}
.form-box{margin-top:20px;padding:18px;border:1px solid #1dbfcf;border-radius:8px;background:#062430}
.input, textarea, select{width:100%;padding:10px;border-radius:6px;border:1px solid #0f3342;background:white;color:black}
.btn-save{background:#08f0df;color:#002028;padding:10px 14px;border-radius:8px;border:none;font-weight:700;cursor:pointer}
.btn-cancel{background:#0b7fa3;color:#fff;padding:10px 12px;border-radius:6px;text-decoration:none;display:inline-block}
.bad{background:#ff5050;color:#fff;padding:6px 8px;border-radius:6px}
</style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>📋 Daftar Pemeriksaan Pasien</h1>
    </div>

    <a class="card-btn" href="#form">➕ Tambah Pemeriksaan</a>

    <!-- ✔ Kembali ke Dashboard -->
    <a href="dashboard.php" class="card-btn" style="background:#82e9ff;color:#002028;margin-left:8px">⬅ Kembali</a>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Tanggal</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
            <?php if ($pk): ?><th>Aksi</th><?php endif; ?>
        </tr>

        <?php $no = 1; while ($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama'] ?? '-') ?></td>
            <td><?= htmlspecialchars($row['tanggal']) ?></td>
            <td><?= htmlspecialchars($row['diagnosa']) ?></td>
            <td><?= htmlspecialchars($row['tindakan']) ?></td>

            <?php if ($pk): ?>
            <td>
                <a class="card-btn" style="background:#ffd86b;color:#002028" 
                   href="pemeriksaan.php?action=edit&pk=<?= $row[$pk] ?>">Edit</a>

                <a class="bad" 
                   href="pemeriksaan.php?action=delete&pk=<?= $row[$pk] ?>" 
                   onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>

    <div id="form" class="form-box">
        <h3><?= $editing ? "✏ Edit Pemeriksaan" : "➕ Tambah Pemeriksaan" ?></h3>

        <form method="post">
            <input type="hidden" name="edit_pk" value="<?= $editing ? $editing[$pk] : '' ?>">

            <label>Nama Pasien</label>
            <select name="id_pasien" class="input" required>
                <option value="">-- Pilih Pasien --</option>

                <?php 
                $pasienRes2 = $conn->query("SELECT id_pasien,nama FROM pasien ORDER BY nama ASC");
                while ($p = $pasienRes2->fetch_assoc()): ?>
                    <option value="<?= $p['id_pasien'] ?>"
                        <?= ($editing && $editing['id_pasien'] == $p['id_pasien']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nama']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <br><br>

            <label>Tanggal</label>
            <input type="date" name="tanggal" class="input"
                   value="<?= $editing ? $editing['tanggal'] : '' ?>" required>

            <br><br>

            <label>Diagnosa</label>
            <textarea name="diagnosa" class="input" required><?= $editing ? $editing['diagnosa'] : '' ?></textarea>

            <br><br>

            <label>Tindakan</label>
            <textarea name="tindakan" class="input" required><?= $editing ? $editing['tindakan'] : '' ?></textarea>

            <br><br>

            <button class="btn-save" type="submit" name="simpan">💾 Simpan</button>
            <?php if ($editing): ?>
                <a href="pemeriksaan.php" class="btn-cancel">Batal</a>
            <?php endif; ?>

        </form>
    </div>

</div>
</body>
</html>
