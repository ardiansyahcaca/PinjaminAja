<?php
require_once '../../config/database.php';
include '../../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
        $stmt->execute([$nama, $keterangan]);
        $_SESSION['message'] = "Kategori berhasil ditambahkan!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal menambahkan: " . $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Tambah Kategori</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" required>
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"></textarea>
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>