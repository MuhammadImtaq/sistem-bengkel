<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id =
    (int)$_GET['id'];

$query =
    $pdo->prepare("
SELECT *
FROM pelanggan
WHERE id_pelanggan=?
");

$query->execute([$id]);

$data =
    $query->fetch();

include '../templates/header.php';
include '../templates/sidebar.php';
?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Edit Pelanggan</h1>

        <form
            action="update.php"
            method="POST"
            class="form">

            <input
                type="hidden"
                name="id"
                value="<?= $data['id_pelanggan'] ?>">

            <label>Nama</label>

            <input
                type="text"
                name="nama_pelanggan"
                value="<?= htmlspecialchars(
                            $data['nama_pelanggan']
                        ) ?>"
                required>

            <label>Alamat</label>

            <textarea
                name="alamat"
                required><?= htmlspecialchars(
                                $data['alamat']
                            ) ?></textarea>

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                value="<?= htmlspecialchars(
                            $data['no_hp']
                        ) ?>"
                required>

            <button
                class="btn btn-warning">

                Update

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>