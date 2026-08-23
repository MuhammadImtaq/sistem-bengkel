<?php
session_start();

if(isset($_SESSION['login'])){
    header("Location: ../dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Sistem Bengkel</title>

    <link rel="stylesheet" href="../assets/css/style.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>

<body>

<div class="login-page">

    <!-- LEFT -->

    <div class="login-left">

        <div class="brand">

            <div class="login-logo">
                <img src="/sistem_manajemen_bengkel/assets/img/mylogo.png">
            </div>

            <div>
                <h3>Sistem Bengkel Motor</h3>
                <p>Manajemen Servis & Pelanggan</p>
            </div>

        </div>

        <div class="hero">

            <h1>Sistem Informasi Bengkel</h1>

            <p>
                Kelola data pelanggan, kendaraan,
                servis, mekanik, dan laporan
                dalam satu dashboard terpadu.
            </p>

            <div class="feature">

                <div class="feature-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <h4>Data Pelanggan</h4>
                    <span>Kelola pelanggan dengan mudah</span>
                </div>

            </div>

            <div class="feature">

                <div class="feature-icon">
                    <i class="fas fa-motorcycle"></i>
                </div>

                <div>
                    <h4>Data Kendaraan</h4>
                    <span>Pencatatan kendaraan pelanggan</span>
                </div>

            </div>

            <div class="feature">

                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div>
                    <h4>Laporan Servis</h4>
                    <span>Riwayat dan laporan servis lengkap</span>
                </div>

            </div>

        </div>

        <div class="copyright">
            © <?= date('Y'); ?> Sistem Bengkel
        </div>

    </div>

    <!-- RIGHT -->

    <div class="login-right">

        <div class="login-box">

            <h2>Selamat Datang</h2>

            <p class="subtitle">
                Silakan login untuk mengakses sistem bengkel.
            </p>

            <?php if(isset($_GET['error'])) : ?>
                <div class="alert-danger">
                    Username atau Password Salah
                </div>
            <?php endif; ?>

            <form
                action="proses_login.php"
                method="POST"
                class="login-form">

                <label>Username</label>

                <div class="input-group">

                    <i class="fas fa-user"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan Username"
                        required>

                </div>

                <label>Password</label>

                <div class="input-group">

                    <i class="fas fa-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan Password"
                        required>

                </div>

                <button type="submit" class="login-btn">

                    <i class="fas fa-right-to-bracket"></i>
                    Login

                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>