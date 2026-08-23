<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
INSERT INTO servis
(
id_kendaraan,
id_mekanik,
tanggal_servis,
jenis_servis,
keluhan,
biaya_servis,
status_servis
)
VALUES
(
?,
?,
?,
?,
?,
?,
?
)
");

$query->execute([

    $_POST['id_kendaraan'],
    $_POST['id_mekanik'],
    $_POST['tanggal_servis'],

    htmlspecialchars(
        $_POST['jenis_servis']
    ),

    htmlspecialchars(
        $_POST['keluhan']
    ),

    $_POST['biaya_servis'],
    $_POST['status_servis']

]);

header("Location:index.php");
exit;
