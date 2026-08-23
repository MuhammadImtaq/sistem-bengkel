<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
UPDATE mekanik
SET
nama_mekanik=?,
no_hp=?,
spesialisasi=?
WHERE id_mekanik=?
");

$query->execute([

    htmlspecialchars($_POST['nama_mekanik']),
    htmlspecialchars($_POST['no_hp']),
    htmlspecialchars($_POST['spesialisasi']),
    (int)$_POST['id']

]);

header("Location:index.php");
exit;
