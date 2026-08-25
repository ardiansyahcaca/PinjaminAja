<?php
require_once '../config/database.php';
include '../includes/header.php';

// Hitung total data
$total_siswa = $pdo->query("SELECT COUNT(*) FROM siswa")->fetchColumn();
$total_kategori = $pdo->query("SELECT COUNT(*) FROM kategori")->fetchColumn();
$total_barang = $pdo->query("SELECT COUNT(*) FROM barang")->fetchColumn();
$total_dipinjam = $pdo->query("SELECT COUNT(*) FROM peminjaman WHERE status = 'Dipinjam'")->fetchColumn();
$total_tersedia = $pdo->query("SELECT SUM(jumlah_tersedia) FROM barang")->fetchColumn();

// Transaksi terbaru
$transaksi = $pdo->query("
    SELECT p.*, s.nama_siswa 
    FROM peminjaman p 
    JOIN siswa s ON p.nis = s.nis 
    WHERE p.status = 'Dipinjam' 
    ORDER BY p.tgl_pinjam DESC LIMIT 5
")->fetchAll();

// Barang hampir habis (stok <= 2)
$stok_menipis = $pdo->query("
    SELECT * FROM barang WHERE jumlah_tersedia <= 2 ORDER BY jumlah_tersedia ASC
")->fetchAll();
?>

<div class="fade-in">

<!-- STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
        <div class="stat-label">Total Siswa</div>
        <div class="stat-number"><?= $total_siswa ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-tags"></i></div>
        <div class="stat-label">Total Kategori</div>
        <div class="stat-number"><?= $total_kategori ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-boxes"></i></div>
        <div class="stat-label">Total Barang</div>
        <div class="stat-number"><?= $total_barang ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-label">Barang Tersedia</div>
        <div class="stat-number"><?= $total_tersedia ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-label">Sedang Dipinjam</div>
        <div class="stat-number"><?= $total_dipinjam ?></div>
    </div>
</div>

<!-- 2 COLUMN: Transaksi Aktif + Stok Menipis -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header-custom">
                <h5><i class="fas fa-clock"></i> Transaksi Aktif</h5>
                <a href="../peminjaman/" class="btn-custom btn-custom-primary btn-custom-sm">
                    <i class="fas fa-plus"></i> Peminjaman Baru
                </a>
            </div>
            
            <?php if(count($transaksi) > 0): ?>
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>No Peminjaman</th>
                        <th>Siswa</th>
                        <th>Tgl Pinjam</th>
                        <th>Rencana Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($transaksi as $t): ?>
                    <tr>
                        <td><strong><?= $t['no_peminjaman'] ?></strong></td>
                        <td><?= $t['nama_siswa'] ?></td>
                        <td><?= date('d/m/Y', strtotime($t['tgl_pinjam'])) ?></td>
                        <td><?= date('d/m/Y', strtotime($t['tgl_rencana_kembali'])) ?></td>
                        <td><span class="badge-status dipinjam">Dipinjam</span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-muted" style="padding: 20px; text-align: center;">
                <i class="fas fa-inbox" style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Tidak ada transaksi aktif
            </p>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header-custom">
                <h5><i class="fas fa-exclamation-triangle"></i> Stok Menipis</h5>
            </div>
            
            <?php if(count($stok_menipis) > 0): ?>
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th style="text-align: center;">Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($stok_menipis as $b): ?>
                    <tr>
                        <td><?= $b['nama_barang'] ?></td>
                        <td style="text-align: center;">
                            <span class="badge <?= $b['jumlah_tersedia'] <= 0 ? 'bg-danger' : 'bg-warning' ?>">
                                <?= $b['jumlah_tersedia'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <p class="text-muted" style="padding: 20px; text-align: center;">
                <i class="fas fa-check-circle" style="font-size: 40px; display: block; margin-bottom: 10px; opacity: 0.3;"></i>
                Semua stok aman
            </p>
            <?php endif; ?>
        </div>
    </div>
</div>

</div>

<?php include '../includes/footer.php'; ?>