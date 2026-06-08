<?php 
// 1. Cek session agar tidak muncul error "already active"
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Hubungkan ke database (pastikan file config.php benar)
@include 'config.php'; 

// 3. Jika sudah login, langsung arahkan ke dashboard
if(isset($_SESSION['user'])){
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Akun Anda</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://accounts.google.com/gsi/client" async defer></script>
</head>
<body>

<div class="container">
    <div class="card">
        <div id="login-area">
            <h2>Masuk ke Akun Anda</h2>
            <p>Silakan login untuk melanjutkan</p>
            
            <form method="POST" style="margin-top: 20px;">
                <div style="text-align: left;">
                    <label style="font-size: 13px; color: #94a3b8; display: block; margin-bottom: 5px;">Email / Username</label>
                    <input name="username" placeholder="Masukkan email anda" required style="margin-bottom: 15px;">
                    
                    <label style="font-size: 13px; color: #94a3b8; display: block; margin-bottom: 5px;">Password</label>
                    <input type="password" name="password" placeholder="Masukkan password anda" required>
                </div>
                
                <button name="login" type="submit" style="width: 100%; margin-top: 15px;">Masuk</button>
            </form>

            <a href="../google-login.php" style="text-decoration: none; display: block; margin-top: 15px;">
                <button type="button" style="width: 100%; background: #4285F4; color: #fff; border: none; padding: 12px 0; border-radius: 6px; cursor: pointer;">
                    Login dengan Google
                </button>
            </a>

            <?php
            // Logika Login Manual PHP
            if(isset($_POST['login'])){
                $u = $_POST['username'];
                $p = md5($_POST['password']);
                
                if(isset($pdo)) {
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=? AND password=?");
                    $stmt->execute([$u, $p]);
                    $user = $stmt->fetch();
                    if($user){
                        $_SESSION['user'] = $user;
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        echo "<p style='color:#f87171; font-size: 13px; margin-top:10px;'>Gagal login. Periksa kembali akun anda.</p>";
                    }
                } else {
                    echo "<p style='color:#f87171; font-size: 13px; margin-top:10px;'>Koneksi database bermasalah.</p>";
                }
            }
            ?>

            <div style="margin: 25px 0; color: #64748b; font-size: 13px; display: flex; align-items: center;">
                <hr style="flex: 1; border: 0; border-top: 1px solid rgba(255,255,255,0.1);">
                <span style="padding: 0 15px;">Atau</span>
                <hr style="flex: 1; border: 0; border-top: 1px solid rgba(255,255,255,0.1);">
            </div>

            <div id="buttonDiv" style="display: flex; justify-content: center;"></div>
            
            <p style="margin-top: 25px; font-size: 13px; color: #94a3b8;">
                Belum punya akun? <a href="#" style="color: #22d3ee; text-decoration: none; font-weight: 600;">Daftar disini</a>
            </p>
        </div>

        <div id="profile" class="hidden">
            <h3 style="color: #22d3ee;">Login Berhasil!</h3>
            <img id="userImg" src="" alt="Profil" style="width: 85px; height: 85px; border-radius: 50%; border: 3px solid #22d3ee; margin: 20px 0; object-fit: cover;">
            <p id="userName" style="font-weight: 600; font-size: 18px;"></p>
            <p id="userEmail" style="color: #94a3b8; font-size: 14px; margin-top: 5px;"></p>
            
            <a href="logout.php" style="text-decoration: none;">
                <button type="button" style="background: rgba(239,68,68,0.15); color: #f87171; border: 1px solid #f87171; width: 100%; margin-top: 25px;">Keluar / Logout</button>
            </a>
        </div>
    </div>
</div>

<script src="LOGIN/script.js"></script>
</body>
</html>