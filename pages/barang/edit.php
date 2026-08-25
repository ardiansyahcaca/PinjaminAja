<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$kode = $_GET['kode'];
$stmt = $pdo->prepare("SELECT * FROM barang WHERE kode_barang = ?");
$stmt->execute([$kode]);
$barang = $stmt->fetch();

if(!$barang) {
    header('Location: index.php');
    exit();
}

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_barang'];
    $id_kategori = $_POST['id_kategori'];
    $jumlah = $_POST['jumlah_tersedia'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi_penyimpanan'];
    
    try {
        $stmt = $pdo->prepare("UPDATE barang SET nama_barang=?, id_kategori=?, jumlah_tersedia=?, kondisi=?, lokasi_penyimpanan=? WHERE kode_barang=?");
        $stmt->execute([$nama, $id_kategori, $jumlah, $kondisi, $lokasi, $kode]);
        $_SESSION['message'] = "Barang berhasil diupdate!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Edit Barang</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" value="<?= $barang['kode_barang'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" value="<?= $barang['nama_barang'] ?>" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" required>
                <?php foreach($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>" <?= $k['id_kategori'] == $barang['id_kategori'] ? 'selected' : '' ?>>
                    <?= $k['nama_kategori'] ?>
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Tersedia</label>
            <input type="number" name="jumlah_tersedia" value="<?= $barang['jumlah_tersedia'] ?>" required min="0">
        </div>
        <div class="form-group">
            <label>Kondisi</label>
            <select name="kondisi" required>
                <option value="Baik" <?= $barang['kondisi'] == 'Baik' ? 'selected' : '' ?>>Baik</option>
                <option value="Rusak Ringan" <?= $barang['kondisi'] == 'Rusak Ringan' ? 'selected' : '' ?>>Rusak Ringan</option>
                <option value="Rusak Berat" <?= $barang['kondisi'] == 'Rusak Berat' ? 'selected' : '' ?>>Rusak Berat</option>
            </select>
        </div>
        <div class="form-group">
            <label>Lokasi Penyimpanan</label>
            <input type="text" name="lokasi_penyimpanan" value="<?= $barang['lokasi_penyimpanan'] ?>">
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>