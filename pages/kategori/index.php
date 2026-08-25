<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
?>
<div class="card">
    <div class="card-header-custom">
        <h2>Data Kategori</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Kategori</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($kategori as $k): ?>
            <tr>
                <td><?= $k['id_kategori'] ?></td>
                <td><?= $k['nama_kategori'] ?></td>
                <td><?= $k['keterangan'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $k['id_kategori'] ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus.php?id=<?= $k['id_kategori'] ?>" class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>