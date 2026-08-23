<?php

require '../config/auth.php';
require '../config/koneksi.php';

$kendaraan = $pdo->query("
SELECT *
FROM kendaraan
ORDER BY nomor_polisi
")->fetchAll();

$mekanik = $pdo->query("
SELECT *
FROM mekanik
ORDER BY nama_mekanik
")->fetchAll();

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Tambah Servis</h1>

        <form
            action="simpan.php"
            method="POST"
            class="form">

            <label>Kendaraan</label>

            <select
                name="id_kendaraan"
                required>

                <option value="">
                    -- Pilih Kendaraan --
                </option>

                <?php foreach ($kendaraan as $k): ?>

                    <option
                        value="<?= $k['id_kendaraan'] ?>">

                        <?= $k['nomor_polisi'] ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Mekanik</label>

            <select
                name="id_mekanik"
                required>

                <option value="">
                    -- Pilih Mekanik --
                </option>

                <?php foreach ($mekanik as $m): ?>

                    <option
                        value="<?= $m['id_mekanik'] ?>">

                        <?= $m['nama_mekanik'] ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Tanggal Servis</label>

            <input
                type="date"
                name="tanggal_servis"
                required>

            <label>Jenis Servis</label>

            <input
                type="text"
                name="jenis_servis"
                required>

            <label>Keluhan</label>

            <textarea
                name="keluhan"
                required></textarea>

            <label>Biaya Servis</label>

            <input
                type="number"
                name="biaya_servis"
                required>

            <label>Status</label>

            <select
                name="status_servis"
                required>

                <option value="Menunggu">
                    Menunggu
                </option>

                <option value="Proses">
                    Proses
                </option>

                <option value="Selesai">
                    Selesai
                </option>

            </select>

            <button
                class="btn btn-simpan">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>