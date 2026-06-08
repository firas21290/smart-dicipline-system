<?php
require_once __DIR__ . '/config.php';

$id = $_GET['id'] ?? null;

if($id){
    $stmt = $pdo->prepare("UPDATE pelanggaran SET status='Sudah' WHERE id=?");
    $stmt->execute([$id]);
}

header("Location: penindakan.php");
exit;