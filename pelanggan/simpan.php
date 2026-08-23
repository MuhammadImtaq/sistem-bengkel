<?php

require '../config/auth.php';
require '../config/koneksi.php';

$nama =
    htmlspecialchars(
        trim($_POST['nama_pelanggan'])
    );

$alamat =
    htmlspecialchars(
        trim($_POST['alamat'])
    );

$no_hp =
    htmlspecialchars(
        trim($_POST['no_hp'])
    );

$query = $pdo->prepare("
INSERT INTO pelanggan
(nama_pelanggan,alamat,no_hp)VALUES(?,?,?)");

$query->execute([
    $nama,
    $alamat,
    $no_hp
]);

header(
    "Location:index.php"
);
