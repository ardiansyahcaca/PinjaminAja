<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$siswa = $pdo->query("SELECT * FROM siswa ORDER BY nama_siswa")->fetchAll();
?>
<div class="card">
    <div class="card-header-custom">
        <h2>Data Siswa</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Siswa</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>NIS</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Jenis Kelamin</th>
                <th>No Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($siswa as $s): ?>
            <tr>
                <td><?= $s['nis'] ?></td>
                <td><?= $s['nama_siswa'] ?></td>
                <td><?= $s['kelas'] ?></td>
                <td><?= $s['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan' ?></td>
                <td><?= $s['no_telepon'] ?></td>
                <td>
                    <a href="edit.php?nis=<?= $s['nis'] ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus.php?nis=<?= $s['nis'] ?>" class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>