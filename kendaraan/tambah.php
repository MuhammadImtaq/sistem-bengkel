<?php

require '../config/auth.php';
require '../config/koneksi.php';

$pelanggan = $pdo->query(
    "SELECT * FROM pelanggan
ORDER BY nama_pelanggan ASC"
)->fetchAll();

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Tambah Kendaraan</h1>

        <form
            action="simpan.php"
            method="POST"
            class="form">

            <label>Pelanggan</label>

            <select
                name="id_pelanggan"
                required>

                <option value="">
                    -- Pilih Pelanggan --
                </option>

                <?php foreach ($pelanggan as $p): ?>

                    <option
                        value="<?= $p['id_pelanggan'] ?>">

                        <?= htmlspecialchars(
                            $p['nama_pelanggan']
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Nomor Polisi</label>

            <input
                type="text"
                name="nomor_polisi"
                required>

            <label>Merk</label>

            <input
                type="text"
                name="merk"
                required>

            <label>Tipe</label>

            <input
                type="text"
                name="tipe"
                required>

            <label>Tahun</label>

            <input
                type="number"
                name="tahun"
                required>

            <button
                class="btn btn-simpan">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>