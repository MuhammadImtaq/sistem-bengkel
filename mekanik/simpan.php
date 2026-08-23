<?php

require '../config/auth.php';
require '../config/koneksi.php';

$query = $pdo->prepare("
INSERT INTO mekanik
(
nama_mekanik,
no_hp,
spesialisasi
)
VALUES
(
?,
?,
?
)
");

$query->execute([

    htmlspecialchars(
        $_POST['nama_mekanik']
    ),

    htmlspecialchars(
        $_POST['no_hp']
    ),

    htmlspecialchars(
        $_POST['spesialisasi']
    )

]);

header("Location:index.php");
exit;
