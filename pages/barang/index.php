<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$barang = $pdo->query("
    SELECT b.*, k.nama_kategori 
    FROM barang b 
    JOIN kategori k ON b.id_kategori = k.id_kategori 
    ORDER BY b.nama_barang
")->fetchAll();
?>
<div class="card">
    <div class="card-header-custom">
        <h2>Data Barang</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Barang</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($barang as $b): ?>
            <tr>
                <td><?= $b['kode_barang'] ?></td>
                <td><?= $b['nama_barang'] ?></td>
                <td><?= $b['nama_kategori'] ?></td>
                <td><?= $b['jumlah_tersedia'] ?></td>
                <td><?= $b['kondisi'] ?></td>
                <td><?= $b['lokasi_penyimpanan'] ?></td>
                <td>
                    <a href="edit.php?kode=<?= $b['kode_barang'] ?>" class="btn btn-warning">Edit</a>
                    <a href="hapus.php?kode=<?= $b['kode_barang'] ?>" class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>