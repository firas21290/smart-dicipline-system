<?php include 'config.php'; require_login(); if(!is_admin()) exit;
$id = $_GET['id'];
$pdo->query("UPDATE pelanggaran SET status='Sudah' WHERE id=$id");
header("Location: penindakan.php");
?>