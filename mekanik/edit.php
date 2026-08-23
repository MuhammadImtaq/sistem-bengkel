<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = (int)$_GET['id'];

$query = $pdo->prepare("
SELECT *
FROM mekanik
WHERE id_mekanik=?
");

$query->execute([$id]);

$data = $query->fetch();

include '../templates/header.php';
include '../templates/sidebar.php';
?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Edit Mekanik</h1>

        <form
            action="update.php"
            method="POST"
            class="form">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id_mekanik'] ?>">

            <label>Nama Mekanik</label>

            <input
                type="text"
                name="nama_mekanik"
                value="<?= htmlspecialchars($data['nama_mekanik']) ?>"
                required>

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                value="<?= htmlspecialchars($data['no_hp']) ?>"
                required>

            <label>Spesialisasi</label>

            <input
                type="text"
                name="spesialisasi"
                value="<?= htmlspecialchars($data['spesialisasi']) ?>"
                required>

            <button
                class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>