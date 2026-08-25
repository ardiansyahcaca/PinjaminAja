<?php
require_once '../../config/database.php';
include '../../includes/header.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jenis_kelamin'];
    $telepon = $_POST['no_telepon'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama_siswa, kelas, jenis_kelamin, no_telepon) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nis, $nama, $kelas, $jk, $telepon]);
        $_SESSION['message'] = "Data siswa berhasil ditambahkan!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal menambahkan: " . $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Tambah Siswa</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>NIS</label>
            <input type="text" name="nis" required>
        </div>
        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" required>
        </div>
        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="no_telepon">
        </div>
        <button type="submit" class="btn">Simpan</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>