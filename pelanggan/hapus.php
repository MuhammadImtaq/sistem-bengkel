<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id =
(int)$_GET['id'];

$query =
$pdo->prepare("
DELETE FROM pelanggan
WHERE id_pelanggan=?
");

$query->execute([$id]);

header(
"Location:index.php"
);