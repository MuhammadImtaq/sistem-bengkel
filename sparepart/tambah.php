<?php

require '../config/auth.php';

include '../templates/header.php';
include '../templates/sidebar.php';

?>

<div class="main-content">

    <?php include '../templates/navbar.php'; ?>

    <div class="content">

        <h1>Tambah Sparepart</h1>

        <form
            action="simpan.php"
            method="POST"
            class="form">

            <label>Nama Sparepart</label>

            <input
                type="text"
                name="nama_sparepart"
                required>

            <label>Stok</label>

            <input
                type="number"
                name="stok"
                required>

            <label>Harga</label>

            <input
                type="number"
                name="harga"
                required>

            <button
                class="btn btn-simpan">

                Simpan

            </button>

        </form>

    </div>

</div>

<?php include '../templates/footer.php'; ?>