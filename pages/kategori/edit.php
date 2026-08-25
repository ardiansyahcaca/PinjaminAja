<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM kategori WHERE id_kategori = ?");
$stmt->execute([$id]);
$kategori = $stmt->fetch();

if(!$kategori) {
    header('Location: index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_kategori'];
    $keterangan = $_POST['keterangan'];
    
    try {
        $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori=?, keterangan=? WHERE id_kategori=?");
        $stmt->execute([$nama, $keterangan, $id]);
        $_SESSION['message'] = "Kategori berhasil diupdate!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Edit Kategori</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Nama Kategori</label>
            <input type="text" name="nama_kategori" value="<?= $kategori['nama_kategori'] ?>" required>
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="3"><?= $kategori['keterangan'] ?></textarea>
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>