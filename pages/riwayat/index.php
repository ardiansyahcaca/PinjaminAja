<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$riwayat = $pdo->query("
    SELECT p.*, s.nama_siswa, u.nama_petugas, pg.tgl_kembali, pg.kondisi_pengembalian
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    JOIN petugas u ON p.id_petugas = u.id_petugas
    LEFT JOIN pengembalian pg ON p.no_peminjaman = pg.no_peminjaman
    WHERE p.status = 'Dikembalikan'
    ORDER BY pg.tgl_kembali DESC
")->fetchAll();
?>
<div class="card">
    <h2>Riwayat Peminjaman</h2>
    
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
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Detail</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($riwayat as $r): ?>
            <tr>
                <td><?= $r['no_peminjaman'] ?></td>
                <td><?= $r['nama_siswa'] ?></td>
                <td><?= $r['nama_petugas'] ?></td>
                <td><?= $r['tgl_pinjam'] ?></td>
                <td><?= $r['tgl_kembali'] ?? '-' ?></td>
                <td><span class="status-dikembalikan"><?= $r['status'] ?></span></td>
                <td>
                    <a href="detail.php?no=<?= $r['no_peminjaman'] ?>" class="btn">Detail</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include '../../includes/footer.php'; ?>