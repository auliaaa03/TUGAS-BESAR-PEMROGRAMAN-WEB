<?php
require "config.php";

if (!isset($_GET['id'])) {
    echo "ID pasien tidak ditemukan!";
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM pasien WHERE id_pasien = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: pasien.php?msg=deleted");
    exit;
} else {
    echo "Gagal menghapus pasien!";
}
?>
