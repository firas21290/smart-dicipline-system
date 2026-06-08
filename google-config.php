<?php
require 'vendor/autoload.php';

$client = new Google_Client();

$client->setClientId('YOUR_CLIENT_ID');
$client->setClientSecret('YOUR_CLIENT_SECRET');

$client->setRedirectUri('http://localhost/smart_discipline_full_system1/google-callback.php');

$client->addScope('email');
$client->addScope('profile');
?>