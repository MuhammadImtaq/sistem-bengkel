<?php

session_start();

require '../config/koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

$query = $pdo->prepare(
"SELECT * FROM admin
WHERE username = ?"
);

$query->execute([$username]);

$admin = $query->fetch();

if($admin){

    if(password_verify(
        $password,
        $admin['password']
    )){

        session_regenerate_id(true);

        $_SESSION['login'] = true;

        $_SESSION['id_admin']
        = $admin['id_admin'];

        $_SESSION['username']
        = $admin['username'];

        header(
            "Location: ../dashboard.php"
        );

        exit;

    }

}

header("Location: login.php?error=1");
exit;