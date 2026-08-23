<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = $_POST['id_kendaraan'];
$id_pelanggan = $_POST['id_pelanggan'];
$nomor_polisi = htmlspecialchars($_POST['nomor_polisi']);
$merk = htmlspecialchars($_POST['merk']);
$tipe = htmlspecialchars($_POST['tipe']);
$tahun = $_POST['tahun'];

$query = $pdo->prepare("
UPDATE kendaraan
SET
id_pelanggan=?,
nomor_polisi=?,
merk=?,
tipe=?,
tahun=?
WHERE id_kendaraan=?
");

$query->execute([
$id_pelanggan,
$nomor_polisi,
$merk,
$tipe,
$tahun,
$id
]);

header("Location:index.php");
exit;