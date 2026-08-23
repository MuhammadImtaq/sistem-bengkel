<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = (int)$_GET['id'];

$query = $pdo->prepare("
SELECT *
FROM sparepart
WHERE id_sparepart=?
");

$query->execute([$id]);

$data = $query->fetch();

include '../templates/header.php';
include '../templates/sidebar.php';
?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Edit Sparepart</h1>

        <form
            action="update.php"
            method="POST"
            class="form">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id_sparepart'] ?>">

            <label>Nama Sparepart</label>

            <input
                type="text"
                name="nama_sparepart"
                value="<?= htmlspecialchars($data['nama_sparepart']) ?>"
                required>

            <label>Stok</label>

            <input
                type="number"
                name="stok"
                value="<?= $data['stok'] ?>"
                required>

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                value="<?= $data['harga'] ?>"
                required>

            <button
                class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>