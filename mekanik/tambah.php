<?php

require '../config/auth.php';

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Tambah Mekanik</h1>

        <form
            action="simpan.php"
            method="POST"
            class="form">

            <label>Nama Mekanik</label>

            <input
                type="text"
                name="nama_mekanik"
                required>

            <label>No HP</label>

            <input
                type="text"
                name="no_hp"
                required>

            <label>Spesialisasi</label>

            <input
                type="text"
                name="spesialisasi"
                required>

            <button
                class="btn btn-primary">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>