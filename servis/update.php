<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
UPDATE servis
SET
id_kendaraan=?,
id_mekanik=?,
tanggal_servis=?,
jenis_servis=?,
keluhan=?,
biaya_servis=?,
status_servis=?
WHERE id_servis=?
");

$query->execute([

    $_POST['id_kendaraan'],
    $_POST['id_mekanik'],
    $_POST['tanggal_servis'],
    $_POST['jenis_servis'],
    $_POST['keluhan'],
    $_POST['biaya_servis'],
    $_POST['status_servis'],
    (int)$_POST['id']

]);

header("Location:index.php");
exit;
