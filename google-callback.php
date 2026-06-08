<?php
session_start();

require 'config.php';
require 'google-config.php';

if (isset($_GET['code'])) {

    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

    $client->setAccessToken($token['access_token']);

    $google_service = new Google_Service_Oauth2($client);

    $data = $google_service->userinfo->get();

    $email = $data['email'];
    $nama = $data['name'];

    // cek user
    $cek = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($cek) == 0) {

        mysqli_query($conn, "INSERT INTO users(nama,email,password,role)
        VALUES('$nama','$email','','guru')");
    }

    $_SESSION['login'] = true;
    $_SESSION['email'] = $email;
    $_SESSION['nama'] = $nama;

    header('Location: dashboard.php');
    exit;
}
?>