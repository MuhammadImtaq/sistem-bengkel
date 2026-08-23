<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
INSERT INTO kendaraan
(
id_pelanggan,
nomor_polisi,
merk,
tipe,
tahun
)
VALUES
(
?,
?,
?,
?,
?
)
");

$query->execute([

    $_POST['id_pelanggan'],

    htmlspecialchars(
        $_POST['nomor_polisi']
    ),

    htmlspecialchars(
        $_POST['merk']
    ),

    htmlspecialchars(
        $_POST['tipe']
    ),

    $_POST['tahun']

]);

header("Location:index.php");
