<?php

require '../config/auth.php';

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Tambah Pelanggan</h1>

        <form
            action="simpan.php"
            method="POST"
            class="form">

            <label>Nama Pelanggan</label>

            <input
                type="text"
                name="nama_pelanggan"
                required>

            <label>Alamat</label>

            <textarea
                name="alamat"
                required></textarea>

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                required>

            <button
                class="btn btn-simpan">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>