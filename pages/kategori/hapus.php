<?php
require_once '../../config/database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM kategori WHERE id_kategori = ?");
$stmt->execute([$id]);
$_SESSION['message'] = "Kategori berhasil dihapus!";
header('Location: index.php');
exit();
?>