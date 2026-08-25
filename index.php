<?php
require_once 'config/database.php';

if(isset($_SESSION['petugas'])) {
    header('Location: pages/dashboard.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM petugas WHERE username = ?");
    $stmt->execute([$username]);
    $petugas = $stmt->fetch();
    
    if($petugas && password_verify($password, $petugas['password'])) {
        $_SESSION['petugas'] = [
            'id_petugas' => $petugas['id_petugas'],
            'nama_petugas' => $petugas['nama_petugas'],
            'username' => $petugas['username']
        ];
        header('Location: pages/dashboard.php');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Peminjaman Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box fade-in">
            <div class="login-logo">
                <h2>PinjaminAja</h2>
                <p>Peralatan Sekolah</p>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="form-custom">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>
                <div class="form-custom">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn" style="width: 100%; justify-content: center; padding: 12px;">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <div style="margin-top: 20px; text-align: center; font-size: 13px; color: #999;">
                <i class="fas fa-info-circle"></i> Gunakan akun yang sudah diberikan oleh admin
            </div>
        </div>
    </div>
</body>
</html>