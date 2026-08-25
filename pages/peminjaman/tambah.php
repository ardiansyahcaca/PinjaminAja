<?php
require_once '../../config/database.php';
include '../../includes/header.php';

$siswa = $pdo->query("SELECT * FROM siswa ORDER BY nama_siswa")->fetchAll();
$barang = $pdo->query("SELECT * FROM barang WHERE jumlah_tersedia > 0 ORDER BY nama_barang")->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_peminjaman = $_POST['no_peminjaman'];
    $nis = $_POST['nis'];
    $tgl_pinjam = $_POST['tgl_pinjam'];
    $tgl_rencana = $_POST['tgl_rencana_kembali'];
    $id_petugas = $_SESSION['petugas']['id_petugas'];
    
    try {
        // Cek apakah no_peminjaman sudah ada
        $cek = $pdo->prepare("SELECT * FROM peminjaman WHERE no_peminjaman = ?");
        $cek->execute([$no_peminjaman]);
        if($cek->rowCount() > 0) {
            $error = "Nomor peminjaman sudah digunakan!";
            throw new Exception($error);
        }
        
        // Cek tgl rencana tidak boleh kurang dari tgl pinjam
        if($tgl_rencana < $tgl_pinjam) {
            $error = "Tanggal rencana kembali tidak boleh kurang dari tanggal pinjam!";
            throw new Exception($error);
        }
        
        // Simpan peminjaman
        $stmt = $pdo->prepare("INSERT INTO peminjaman (no_peminjaman, tgl_pinjam, tgl_rencana_kembali, id_petugas, nis) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$no_peminjaman, $tgl_pinjam, $tgl_rencana, $id_petugas, $nis]);
        
        // Simpan detail dan update stok
        $jumlah_barang = count($_POST['kode_barang']);
        for($i = 0; $i < $jumlah_barang; $i++) {
            $kode = $_POST['kode_barang'][$i];
            $jumlah = $_POST['jumlah'][$i];
            
            if($jumlah > 0) {
                // Cek stok
                $cek_stok = $pdo->prepare("SELECT jumlah_tersedia FROM barang WHERE kode_barang = ?");
                $cek_stok->execute([$kode]);
                $stok = $cek_stok->fetchColumn();
                
                if($jumlah > $stok) {
                    throw new Exception("Stok barang $kode tidak mencukupi! Stok: $stok");
                }
                
                // Simpan detail
                $detail = $pdo->prepare("INSERT INTO detail_peminjaman (no_peminjaman, kode_barang, jumlah_pinjam) VALUES (?, ?, ?)");
                $detail->execute([$no_peminjaman, $kode, $jumlah]);
                
                // Update stok
                $update = $pdo->prepare("UPDATE barang SET jumlah_tersedia = jumlah_tersedia - ? WHERE kode_barang = ?");
                $update->execute([$jumlah, $kode]);
            }
        }
        
        $_SESSION['message'] = "Peminjaman berhasil!";
        header('Location: index.php');
        exit();
        
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<div class="card">
    <h2>Tambah Peminjaman</h2>
    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>
    <form method="POST" id="formPeminjaman">
        <div class="form-group">
            <label>No Peminjaman</label>
            <input type="text" name="no_peminjaman" value="PMJ-<?= date('YmdHis') ?>" required>
        </div>
        <div class="form-group">
            <label>Siswa</label>
            <select name="nis" required>
                <option value="">Pilih Siswa</option>
                <?php foreach($siswa as $s): ?>
                <option value="<?= $s['nis'] ?>"><?= $s['nis'] ?> - <?= $s['nama_siswa'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
            <label>Tanggal Rencana Kembali</label>
            <input type="date" name="tgl_rencana_kembali" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
        </div>
        
        <h3>Detail Barang</h3>
        <div id="detailBarang">
            <div class="form-row" style="display: flex; gap: 10px; margin-bottom: 10px;">
                <div style="flex: 2;">
                    <select name="kode_barang[]" class="kode-barang" required>
                        <option value="">Pilih Barang</option>
                        <?php foreach($barang as $b): ?>
                        <option value="<?= $b['kode_barang'] ?>" data-stok="<?= $b['jumlah_tersedia'] ?>">
                            <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?> (Stok: <?= $b['jumlah_tersedia'] ?>)
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="flex: 1;">
                    <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" required>
                </div>
                <div style="flex: 0.5;">
                    <button type="button" class="btn btn-danger" onclick="hapusBaris(this)">X</button>
                </div>
            </div>
        </div>
        <button type="button" class="btn" onclick="tambahBarang()">+ Tambah Barang</button>
        <br><br>
        <button type="submit" class="btn btn-success">Simpan Peminjaman</button>
        <a href="index.php" class="btn">Batal</a>
    </form>
</div>

<script>
function tambahBarang() {
    const div = document.getElementById('detailBarang');
    const row = document.createElement('div');
    row.className = 'form-row';
    row.style.cssText = 'display: flex; gap: 10px; margin-bottom: 10px;';
    row.innerHTML = `
        <div style="flex: 2;">
            <select name="kode_barang[]" class="kode-barang" required>
                <option value="">Pilih Barang</option>
                <?php foreach($barang as $b): ?>
                <option value="<?= $b['kode_barang'] ?>" data-stok="<?= $b['jumlah_tersedia'] ?>">
                    <?= $b['kode_barang'] ?> - <?= $b['nama_barang'] ?> (Stok: <?= $b['jumlah_tersedia'] ?>)
                </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="flex: 1;">
            <input type="number" name="jumlah[]" placeholder="Jumlah" min="1" required>
        </div>
        <div style="flex: 0.5;">
            <button type="button" class="btn btn-danger" onclick="hapusBaris(this)">X</button>
        </div>
    `;
    div.appendChild(row);
}

function hapusBaris(btn) {
    const row = btn.closest('.form-row');
    if(document.querySelectorAll('.form-row').length > 1) {
        row.remove();
    } else {
        alert('Minimal harus ada 1 barang!');
    }
}
</script>
<?php include '../../includes/footer.php'; ?>