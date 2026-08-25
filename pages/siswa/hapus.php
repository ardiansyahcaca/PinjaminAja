<?php
require_once '../../config/database.php';

if(!isset($_SESSION['petugas'])) {
    header('Location: ../../index.php');
    exit();
}

$nis = $_GET['nis'];

try {
    $stmt = $pdo->prepare("DELETE FROM siswa WHERE nis = ?");
    $stmt->execute([$nis]);
    $_SESSION['message'] = "Data siswa berhasil dihapus!";
} catch(PDOException $e) {
    $_SESSION['message'] = "Gagal menghapus: " . $e->getMessage();
}

header('Location: index.php');
exit();
?>