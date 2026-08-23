<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
UPDATE sparepart
SET
nama_sparepart=?,
stok=?,
harga=?
WHERE id_sparepart=?
");

$query->execute([

    htmlspecialchars(
        $_POST['nama_sparepart']
    ),

    $_POST['stok'],

    $_POST['harga'],

    (int)$_POST['id']

]);

header("Location:index.php");
exit;
