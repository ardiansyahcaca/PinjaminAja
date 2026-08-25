<?php
if(!isset($_SESSION['petugas'])) {
    header('Location: ../index.php');
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));

// Determine the relative path to root based on current directory depth
$path_to_root = '';
if ($current_dir == 'pages') {
    $path_to_root = '../';
} else {
    $path_to_root = '../../';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Peminjaman Peralatan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= $path_to_root ?>assets/style.css">
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h3> PinjaminAja</h3>
        <small>Sistem Informasi Peralatan Sekolah</small>
    </div>
    
    <nav>
        <a href="<?= $path_to_root ?>pages/dashboard.php" class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="<?= $path_to_root ?>pages/siswa/" class="nav-link <?= $current_dir == 'siswa' ? 'active' : '' ?>">
            <i class="fas fa-user-graduate"></i> Siswa
        </a>
        <a href="<?= $path_to_root ?>pages/kategori/" class="nav-link <?= $current_dir == 'kategori' ? 'active' : '' ?>">
            <i class="fas fa-tags"></i> Kategori
        </a>
        <a href="<?= $path_to_root ?>pages/barang/" class="nav-link <?= $current_dir == 'barang' ? 'active' : '' ?>">
            <i class="fas fa-boxes"></i> Barang
        </a>
        <a href="<?= $path_to_root ?>pages/peminjaman/" class="nav-link <?= $current_dir == 'peminjaman' ? 'active' : '' ?>">
            <i class="fas fa-hand-holding"></i> Peminjaman
        </a>
        <a href="<?= $path_to_root ?>pages/pengembalian/" class="nav-link <?= $current_dir == 'pengembalian' ? 'active' : '' ?>">
            <i class="fas fa-undo-alt"></i> Pengembalian
        </a>
        <a href="<?= $path_to_root ?>pages/riwayat/" class="nav-link <?= $current_dir == 'riwayat' ? 'active' : '' ?>">
            <i class="fas fa-history"></i> Riwayat
        </a>
        <a href="<?= $path_to_root ?>logout.php" class="nav-link logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </nav>
</div>

<!-- MAIN CONTENT -->
<div class="main-content">
    <!-- TOPBAR -->
    <div class="topbar">
        <div style="display: flex; align-items: center; gap: 15px;">
            <button class="hamburger" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <h4><i class="fas fa-<?= 
                $current_dir == 'siswa' ? 'user-graduate' : 
                ($current_dir == 'kategori' ? 'tags' : 
                ($current_dir == 'barang' ? 'boxes' : 
                ($current_dir == 'peminjaman' ? 'hand-holding' : 
                ($current_dir == 'pengembalian' ? 'undo-alt' : 
                ($current_dir == 'riwayat' ? 'history' : 'th-large'))))) 
            ?>"></i> <?= ucfirst($current_dir == '' ? 'Dashboard' : $current_dir) ?></h4>
        </div>
        <div class="user-info">
            <span style="color: #888; font-size: 14px;">
                <i class="fas fa-user"></i> <?= $_SESSION['petugas']['nama_petugas'] ?>
            </span>
            <div class="avatar">
                <?= strtoupper(substr($_SESSION['petugas']['nama_petugas'], 0, 1)) ?>
            </div>
        </div>
    </div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}

// Tutup sidebar saat klik di luar (mobile)
document.addEventListener('click', function(e) {
    if (window.innerWidth <= 768) {
        const sidebar = document.getElementById('sidebar');
        const hamburger = document.querySelector('.hamburger');
        if (!sidebar.contains(e.target) && !hamburger.contains(e.target)) {
            sidebar.classList.remove('show');
        }
    }
});
</script>