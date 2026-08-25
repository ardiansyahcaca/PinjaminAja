<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $id_kategori = $_POST['id_kategori'];
    $jumlah = $_POST['jumlah_tersedia'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi_penyimpanan'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO barang (kode_barang, nama_barang, id_kategori, jumlah_tersedia, kondisi, lokasi_penyimpanan) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$kode, $nama, $id_kategori, $jumlah, $kondisi, $lokasi]);
        $_SESSION['message'] = "Barang berhasil ditambahkan!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal menambahkan: " . $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Tambah Barang</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" required>
        </div>
        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>
                <?php foreach($kategori as $k): ?>
                <option value="<?= $k['id_kategori'] ?>"><?= $k['nama_kategori'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Jumlah Tersedia</label>
            <input type="number" name="jumlah_tersedia" required min="0">
        </div>
        <div class="form-group">
            <label>Kondisi</label>
            <select name="kondisi" required>
                <option value="Baik">Baik</option>
                <option value="Rusak Ringan">Rusak Ringan</option>
                <option value="Rusak Berat">Rusak Berat</option>
            </select>
        </div>
        <div class="form-group">
            <label>Lokasi Penyimpanan</label>
            <input type="text" name="lokasi_penyimpanan">
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>