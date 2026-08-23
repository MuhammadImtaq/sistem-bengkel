<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = $_GET['id'];

$query = $pdo->prepare("
DELETE FROM kendaraan
WHERE id_kendaraan=?
");

$query->execute([$id]);

header("Location:index.php");
exit;