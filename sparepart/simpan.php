<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
INSERT INTO sparepart
(
nama_sparepart,
stok,
harga
)
VALUES
(
?,
?,
?
)
");

$query->execute([

    htmlspecialchars(
        $_POST['nama_sparepart']
    ),

    $_POST['stok'],

    $_POST['harga']

]);

header("Location:index.php");
exit;
