<?php

$current_page = basename($_SERVER['PHP_SELF']);

$current_folder = basename(dirname($_SERVER['PHP_SELF']));

?>
<aside>
    <div class="top">
        <div class="logo">
            <img src="/sistem_manajemen_bengkel/assets/img/mylogo.png">
            <h2>My<span class="primary">Bengkel.</span></h2>
        </div>
        <div class="close" id="close-btn">
            <span class="material-symbols-sharp">close</span>
        </div>
    </div>
    <div class="sidebar">
        <a href="<?= $base_url ?>dashboard.php"
            class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">dashboard</span>
            <h3>Dashboard</h3>
        </a>
        <a href="<?= $base_url ?>pelanggan/index.php"
            class="<?= ($current_folder == 'pelanggan') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">person</span>
            <h3>Pelanggan</h3>
        </a>
        <a href="<?= $base_url ?>kendaraan/index.php"
            class="<?= ($current_folder == 'kendaraan') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">moped</span>
            <h3>Kendaraan</h3>
        </a>
        <a href="<?= $base_url ?>mekanik/index.php"
            class="<?= ($current_folder == 'mekanik') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">engineering</span>
            <h3>Mekanik</h3>
        </a>
        <a href="<?= $base_url ?>servis/index.php"
            class="<?= ($current_folder == 'servis') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">construction</span>
            <h3>Servis</h3>
        </a>
        <a href="<?= $base_url ?>sparepart/index.php"
            class="<?= ($current_folder == 'sparepart') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">service_toolbox</span>
            <h3>Sparepart</h3>
        </a>
        <a href="<?= $base_url ?>laporan/index.php"
            class="<?= ($current_folder == 'laporan') ? 'active' : '' ?>">
            <span class="material-symbols-sharp">assignment</span>
            <h3>Laporan</h3>
        </a>
        <a href="<?= $base_url ?>auth/logout.php">
            <span class="material-symbols-sharp">logout</span>
            <h3>Logout</h3>
        </a>
    </div>
</aside>