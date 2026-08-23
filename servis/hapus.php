<?php

require '../config/auth.php';
require '../config/koneksi.php';

$id = (int)$_GET['id'];

$query = $pdo->prepare("
DELETE FROM servis
WHERE id_servis=?
");

$query->execute([$id]);

header("Location:index.php");
exit;
