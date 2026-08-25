<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$peminjaman = $pdo->query("
    SELECT p.*, s.nama_siswa 
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    WHERE p.status = 'Dipinjam'
    ORDER BY p.tgl_pinjam
")->fetchAll();
?>
<div class="card">
    <h2>Proses Pengembalian</h2>
    
    <?php if(isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>No Peminjaman</th>
                <th>Siswa</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($peminjaman as $p): ?>
            <tr>
                <td><?= $p['no_peminjaman'] ?></td>
                <td><?= $p['nama_siswa'] ?></td>
                <td><?= $p['tgl_pinjam'] ?></td>
                <td><?= $p['tgl_rencana_kembali'] ?></td>
                <td>
                    <a href="proses.php?no=<?= $p['no_peminjaman'] ?>" class="btn btn-success">Proses Kembali</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>