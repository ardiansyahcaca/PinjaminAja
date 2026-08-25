<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$no_peminjaman = $_GET['no'];
$stmt = $pdo->prepare("
    SELECT p.*, s.nama_siswa 
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    WHERE p.no_peminjaman = ? AND p.status = 'Dipinjam'
");
$stmt->execute([$no_peminjaman]);
$peminjaman = $stmt->fetch();

if(!$peminjaman) {
    header('Location: index.php');
    exit();
}

// Ambil detail barang
$detail = $pdo->prepare("
    SELECT d.*, b.nama_barang 
    FROM detail_peminjaman d 
    JOIN barang b ON d.kode_barang = b.kode_barang 
    WHERE d.no_peminjaman = ?
");
$detail->execute([$no_peminjaman]);
$items = $detail->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tgl_kembali = $_POST['tgl_kembali'];
    $kondisi = $_POST['kondisi_pengembalian'];
    $id_petugas = $_SESSION['petugas']['id_petugas'];
    
    try {
        // Simpan pengembalian
        $stmt = $pdo->prepare("INSERT INTO pengembalian (no_peminjaman, tgl_kembali, id_petugas, kondisi_pengembalian) VALUES (?, ?, ?, ?)");
        $stmt->execute([$no_peminjaman, $tgl_kembali, $id_petugas, $kondisi]);
        
        // Update status peminjaman
        $update = $pdo->prepare("UPDATE peminjaman SET status = 'Dikembalikan' WHERE no_peminjaman = ?");
        $update->execute([$no_peminjaman]);
        
        // Kembalikan stok
        foreach($items as $item) {
            $update_stok = $pdo->prepare("UPDATE barang SET jumlah_tersedia = jumlah_tersedia + ? WHERE kode_barang = ?");
            $update_stok->execute([$item['jumlah_pinjam'], $item['kode_barang']]);
        }
        
        $_SESSION['message'] = "Pengembalian berhasil!";
        header('Location: index.php');
        exit();
        
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Proses Pengembalian</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    
    <div class="detail-info">
        <p><strong>No Peminjaman:</strong> <?= $peminjaman['no_peminjaman'] ?></p>
        <p><strong>Siswa:</strong> <?= $peminjaman['nama_siswa'] ?></p>
        <p><strong>Tanggal Pinjam:</strong> <?= $peminjaman['tgl_pinjam'] ?></p>
        <p><strong>Rencana Kembali:</strong> <?= $peminjaman['tgl_rencana_kembali'] ?></p>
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
    
    <form method="POST" style="margin-top: 20px;">
        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label>Kondisi Pengembalian</label>
            <textarea name="kondisi_pengembalian" rows="3" placeholder="Catatan kondisi barang saat dikembalikan..."></textarea>
        </div>
        <button type="submit" class="btn btn-success">Konfirmasi Pengembalian</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>
<?php include '../../includes/footer.php'; ?>