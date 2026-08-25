<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$peminjaman = $pdo->query("
    SELECT p.*, s.nama_siswa, u.nama_petugas 
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    JOIN petugas u ON p.id_petugas = u.id_petugas 
    WHERE p.status = 'Dipinjam'
    ORDER BY p.tgl_pinjam DESC
")->fetchAll();
?>
<div class="card">
    <div class="card-header-custom">
        <h2>Transaksi Peminjaman</h2>
        <a href="tambah.php" class="btn btn-success">+ Peminjaman Baru</a>
    </div>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No Peminjaman</th>
                <th>Siswa</th>
                <th>Petugas</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($peminjaman as $p): ?>
            <tr>
                <td><?= $p['no_peminjaman'] ?></td>
                <td><?= $p['nama_siswa'] ?></td>
                <td><?= $p['nama_petugas'] ?></td>
                <td><?= $p['tgl_pinjam'] ?></td>
                <td><?= $p['tgl_rencana_kembali'] ?></td>
                <td><span class="status-dipinjam"><?= $p['status'] ?></span></td>
                <td>
                    <a href="../pengembalian/proses.php?no=<?= $p['no_peminjaman'] ?>" class="btn btn-success">Kembalikan</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>