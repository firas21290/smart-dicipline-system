<?php include 'config.php'; require_login(); if(!is_admin()) exit;
$id = $_GET['id'];
$pdo->query("DELETE FROM pelanggaran WHERE id=$id");
header("Location: penindakan.php");
?>