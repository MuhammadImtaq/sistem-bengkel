<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = (int)$_GET['id'];

$query = $pdo->prepare("
    SELECT *
    FROM servis
    WHERE id_servis = ?
");

$query->execute([$id]);

$data = $query->fetch();

if (!$data) {
    die("Data servis tidak ditemukan");
}

$kendaraan = $pdo->query("
    SELECT *
    FROM kendaraan
    ORDER BY nomor_polisi ASC
")->fetchAll();

$mekanik = $pdo->query("
    SELECT *
    FROM mekanik
    ORDER BY nama_mekanik ASC
")->fetchAll();

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Edit Servis</h1>

        <form
            action="update.php"
            method="POST"
            class="form">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id_servis']; ?>">

            <label>Kendaraan</label>

            <select
                name="id_kendaraan"
                required>

                <?php foreach ($kendaraan as $k): ?>

                    <option
                        value="<?= $k['id_kendaraan']; ?>"

                        <?= ($k['id_kendaraan'] == $data['id_kendaraan'])
                            ? 'selected'
                            : ''; ?>>

                        <?= htmlspecialchars($k['nomor_polisi']); ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Mekanik</label>

            <select
                name="id_mekanik"
                required>

                <?php foreach ($mekanik as $m): ?>

                    <option
                        value="<?= $m['id_mekanik']; ?>"

                        <?= ($m['id_mekanik'] == $data['id_mekanik'])
                            ? 'selected'
                            : ''; ?>>

                        <?= htmlspecialchars($m['nama_mekanik']); ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <label>Tanggal Servis</label>

            <input
                type="date"
                name="tanggal_servis"
                value="<?= $data['tanggal_servis']; ?>"
                required>

            <label>Jenis Servis</label>

            <input
                type="text"
                name="jenis_servis"
                value="<?= htmlspecialchars($data['jenis_servis']); ?>"
                required>

            <label>Keluhan</label>

            <textarea
                name="keluhan"
                required><?= htmlspecialchars($data['keluhan']); ?></textarea>

            <label>Biaya Servis</label>

            <input
                type="number"
                name="biaya_servis"
                value="<?= $data['biaya_servis']; ?>"
                required>

            <label>Status Servis</label>

            <select
                name="status_servis"
                required>

                <option
                    value="Menunggu"
                    <?= $data['status_servis'] == 'Menunggu'
                        ? 'selected'
                        : ''; ?>>
                    Menunggu
                </option>

                <option
                    value="Proses"
                    <?= $data['status_servis'] == 'Proses'
                        ? 'selected'
                        : ''; ?>>
                    Proses
                </option>

                <option
                    value="Selesai"
                    <?= $data['status_servis'] == 'Selesai'
                        ? 'selected'
                        : ''; ?>>
                    Selesai
                </option>

            </select>

            <button
                type="submit"
                class="btn btn-warning">

                Update

            </button>

            <a
                href="index.php"
                class="btn btn-danger">

                Batal

            </a>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>