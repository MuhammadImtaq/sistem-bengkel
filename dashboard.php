<?php

require 'config/auth.php';
require 'config/koneksi.php';

/* TOTAL DATA */

$totalPelanggan =
    $pdo->query(
        "SELECT COUNT(*) FROM pelanggan"
    )->fetchColumn();

$totalKendaraan =
    $pdo->query(
        "SELECT COUNT(*) FROM kendaraan"
    )->fetchColumn();

$totalMekanik =
    $pdo->query(
        "SELECT COUNT(*) FROM mekanik"
    )->fetchColumn();

$totalServis =
    $pdo->query(
        "SELECT COUNT(*) FROM servis"
    )->fetchColumn();

$totalSparepart =
    $pdo->query(
        "SELECT COUNT(*) FROM sparepart"
    )->fetchColumn();

$totalSelesai = $pdo->query("
SELECT COUNT(*)
FROM servis
WHERE status_servis='Selesai'
")->fetchColumn();

$totalProses = $pdo->query("
SELECT COUNT(*)
FROM servis
WHERE status_servis='Proses'
")->fetchColumn();

$totalMenunggu = $pdo->query("
SELECT COUNT(*)
FROM servis
WHERE status_servis='Menunggu'
")->fetchColumn();

// Pendapatan

$sqlPendapatan = $pdo->query("
SELECT
    MONTH(tanggal_servis) AS bulan,
    SUM(biaya_servis) AS pendapatan
FROM servis
WHERE status_servis='Selesai'
GROUP BY MONTH(tanggal_servis)
ORDER BY MONTH(tanggal_servis)
");

$label = [];
$data = [];

$namaBulan = [
    1 => "Jan",
    2 => "Feb",
    3 => "Mar",
    4 => "Apr",
    5 => "Mei",
    6 => "Jun",
    7 => "Jul",
    8 => "Agu",
    9 => "Sep",
    10 => "Okt",
    11 => "Nov",
    12 => "Des"
];

while ($row = $sqlPendapatan->fetch(PDO::FETCH_ASSOC)) {

    $label[] = $namaBulan[$row['bulan']];
    $data[] = $row['pendapatan'];
}

// Statistik
$totalPelanggan = $pdo->query("SELECT COUNT(*) FROM pelanggan")->fetchColumn();
$totalKendaraan = $pdo->query("SELECT COUNT(*) FROM kendaraan")->fetchColumn();
$totalMekanik = $pdo->query("SELECT COUNT(*) FROM mekanik")->fetchColumn();
$totalServis = $pdo->query("SELECT COUNT(*) FROM servis")->fetchColumn();
$totalSparepart = $pdo->query("SELECT COUNT(*) FROM sparepart")->fetchColumn();

// Servis terbaru
$servisTerbaru = $pdo->query("
    SELECT s.*, k.nomor_polisi, m.nama_mekanik
    FROM servis s
    JOIN kendaraan k ON s.id_kendaraan = k.id_kendaraan
    JOIN mekanik m ON s.id_mekanik = m.id_mekanik
    ORDER BY s.id_servis DESC
    LIMIT 3
")->fetchAll();
include 'templates/header.php';
include 'templates/sidebar.php';
?>

<div class="main-content">

    <?php include 'templates/navbar.php'; ?>

    <main>
        <h1>Dashboard</h1>
        <div class="insight">
            <div class="pelanggan">
                <span class="material-symbols-sharp">person</span>
                <div class="middle">
                    <div class="left">
                        <h3>Total Pelanggan</h3>
                        <h1><?= $totalPelanggan ?></h1>
                    </div>
                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!-- END OF PETANI -->
            <div class="kendaraan">
                <span class="material-symbols-sharp">moped</span>
                <div class="middle">
                    <div class="left">
                        <h3>Total Kendaraan</h3>
                        <h1><?= $totalKendaraan ?></h1>
                    </div>
                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!-- END OF PETANI -->
            <div class="mekanik">
                <span class="material-symbols-sharp">engineering</span>
                <div class="middle">
                    <div class="left">
                        <h3>Total Mekanik</h3>
                        <h1><?= $totalMekanik ?></h1>
                    </div>
                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!-- END OF PETANI -->
            <div class="servis">
                <span class="material-symbols-sharp">construction</span>
                <div class="middle">
                    <div class="left">
                        <h3>Total Servis</h3>
                        <h1><?= $totalServis ?></h1>
                    </div>
                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!-- END OF PETANI -->
            <div class="sparepart">
                <span class="material-symbols-sharp">service_toolbox</span>
                <div class="middle">
                    <div class="left">
                        <h3>Total Sparepart</h3>
                        <h1><?= $totalSparepart ?></h1>
                    </div>
                </div>
                <small class="text-muted">Last 24 Hours</small>
            </div>
            <!-- END OF PETANI -->
        </div>
        <!-- STATISTIK -->
        <div class="chart">
            <div class="bar-chart">
                <div class="bar-chart-card">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
            <div class="table-container">
                <div class="table-header">
                    <h2>Servis Terbaru</h2>

                    <a href="servis/index.php" class="btn btn-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Kendaraan</th>
                                <th>Mekanik</th>
                                <th>Jenis Servis</th>
                                <th>Biaya</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            foreach ($servisTerbaru as $row):
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['tanggal_servis'] ?></td>
                                    <td><?= $row['nomor_polisi'] ?></td>
                                    <td><?= $row['nama_mekanik'] ?></td>
                                    <td><?= $row['jenis_servis'] ?></td>
                                    <td>
                                        Rp <?= number_format($row['biaya_servis'], 0, ',', '.') ?>
                                    </td>
                                    <td class="status">
                                        <?= $row['status_servis'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <?php include 'templates/footer.php'; ?>