<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = (int)$_POST['id'];

$query = $pdo->prepare("
UPDATE pelanggan
SET
nama_pelanggan=?,
alamat=?,
no_hp=?
WHERE id_pelanggan=?
");

$query->execute([

    htmlspecialchars(
        $_POST['nama_pelanggan']
    ),

    htmlspecialchars(
        $_POST['alamat']
    ),

    htmlspecialchars(
        $_POST['no_hp']
    ),

    $id

]);

header(
    "Location:index.php"
);
