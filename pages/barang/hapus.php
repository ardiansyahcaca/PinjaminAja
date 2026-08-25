<?php
require_once '../../config/database.php';

$kode = $_GET['kode'];
$stmt = $pdo->prepare("DELETE FROM barang WHERE kode_barang = ?");
$stmt->execute([$kode]);
$_SESSION['message'] = "Barang berhasil dihapus!";
header('Location: index.php');
exit();
?>