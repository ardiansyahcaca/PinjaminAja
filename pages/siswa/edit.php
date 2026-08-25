<?php
require_once '../../config/database.php';

if(!isset($_SESSION['petugas'])) {
    header('Location: ../../index.php');
    exit();
}

$nis = $_GET['nis'];
$stmt = $pdo->prepare("SELECT * FROM siswa WHERE nis = ?");
$stmt->execute([$nis]);
$siswa = $stmt->fetch();

if(!$siswa) {
    header('Location: index.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama_siswa'];
    $kelas = $_POST['kelas'];
    $jk = $_POST['jenis_kelamin'];
    $telepon = $_POST['no_telepon'];
    
    try {
        $stmt = $pdo->prepare("UPDATE siswa SET nama_siswa=?, kelas=?, jenis_kelamin=?, no_telepon=? WHERE nis=?");
        $stmt->execute([$nama, $kelas, $jk, $telepon, $nis]);
        $_SESSION['message'] = "Data siswa berhasil diupdate!";
        header('Location: index.php');
        exit();
    } catch(PDOException $e) {
        $error = "Gagal update: " . $e->getMessage();
    }
}

include '../../includes/header.php';
?>
<div class="card">
    <h2>Edit Siswa</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>NIS</label>
            <input type="text" value="<?= $siswa['nis'] ?>" disabled>
        </div>
        <div class="form-group">
            <label>Nama Siswa</label>
            <input type="text" name="nama_siswa" value="<?= $siswa['nama_siswa'] ?>" required>
        </div>
        <div class="form-group">
            <label>Kelas</label>
            <input type="text" name="kelas" value="<?= $siswa['kelas'] ?>" required>
        </div>
        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : '' ?>>Perempuan</option>
            </select>
        </div>
        <div class="form-group">
            <label>No Telepon</label>
            <input type="text" name="no_telepon" value="<?= $siswa['no_telepon'] ?>">
        </div>
        <button type="submit" class="btn">Update</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>