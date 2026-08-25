<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$no_peminjaman = $_GET['no'];

$stmt = $pdo->prepare("
    SELECT p.*, s.nama_siswa, s.kelas, u.nama_petugas, pg.tgl_kembali, pg.kondisi_pengembalian
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    JOIN petugas u ON p.id_petugas = u.id_petugas
    LEFT JOIN pengembalian pg ON p.no_peminjaman = pg.no_peminjaman
    WHERE p.no_peminjaman = ?
");
$stmt->execute([$no_peminjaman]);
$peminjaman = $stmt->fetch();

if(!$peminjaman) {
    header('Location: index.php');
    exit();
}

$detail = $pdo->prepare("
    SELECT d.*, b.nama_barang 
    FROM detail_peminjaman d 
    JOIN barang b ON d.kode_barang = b.kode_barang 
    WHERE d.no_peminjaman = ?
");
$detail->execute([$no_peminjaman]);
$items = $detail->fetchAll();
?>
<div class="card">
    <h2>Detail Peminjaman</h2>
    
    <div class="detail-grid">
        <div class="item">
            <label>No Peminjaman</label>
            <span><?= $peminjaman['no_peminjaman'] ?></span>
        </div>
        <div class="item">
            <label>Status</label>
            <span><?= $peminjaman['status'] ?></span>
        </div>
        <div class="item">
            <label>Siswa</label>
            <span><?= $peminjaman['nama_siswa'] ?></span>
        </div>
        <div class="item">
            <label>Kelas</label>
            <span><?= $peminjaman['kelas'] ?></span>
        </div>
        <div class="item">
            <label>Petugas</label>
            <span><?= $peminjaman['nama_petugas'] ?></span>
        </div>
        <div class="item">
            <label>Tanggal Pinjam</label>
            <span><?= $peminjaman['tgl_pinjam'] ?></span>
        </div>
        <div class="item">
            <label>Rencana Kembali</label>
            <span><?= $peminjaman['tgl_rencana_kembali'] ?></span>
        </div>
        <?php if($peminjaman['tgl_kembali']): ?>
        <div class="item">
            <label>Tanggal Kembali</label>
            <span><?= $peminjaman['tgl_kembali'] ?></span>
        </div>
        <div class="item">
            <label>Kondisi Pengembalian</label>
            <span><?= $peminjaman['kondisi_pengembalian'] ?></span>
        </div>
        <?php endif; ?>
    </div>
    
    <h4>Barang yang Dipinjam:</h4>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($items as $item): ?>
            <tr>
                <td><?= $item['kode_barang'] ?></td>
                <td><?= $item['nama_barang'] ?></td>
                <td><?= $item['jumlah_pinjam'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <br>
    <a href="index.php" class="btn">Kembali</a>
</div>
<?php include '../../includes/footer.php'; ?>