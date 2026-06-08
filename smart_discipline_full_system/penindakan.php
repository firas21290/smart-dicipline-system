<?php 
require_once __DIR__ . '/config.php'; 
require_login(); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Penindakan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container">
<h2>Penindakan</h2>

<table>
<tr>
    <th>Nama</th>
    <th>Pelanggaran</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>

<?php
$q = $pdo->query("
    SELECT p.*, m.nama_pelanggaran 
    FROM pelanggaran p 
    LEFT JOIN pelanggaran_master m ON p.pelanggaran_id = m.id
");

foreach($q as $d){
    echo "<tr>
        <td>{$d['nama_siswa']}</td>
        <td>{$d['nama_pelanggaran']}</td>
        <td>{$d['status']}</td>
        <td>";

    if(is_admin()){
        echo "
        <a href='update.php?id={$d['id']}'>Ubah</a> | 
        <a href='delete.php?id={$d['id']}'>Hapus</a>
        ";
    } else {
        // untuk USER
        if(empty($d['status']) || strtolower($d['status']) == 'belum'){
            echo "<a href='tindak.php?id={$d['id']}'>Tindak</a>";
        } else {
            echo "Selesai";
        }
    }

    echo "</td></tr>";
}
?>

</table>
</div>

</body>
</html>