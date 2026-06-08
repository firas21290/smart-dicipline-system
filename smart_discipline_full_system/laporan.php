<?php include 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html>
<head><title>Laporan</title><link rel="stylesheet" href="assets/style.css"></head>
<body>
<?php include 'partials/navbar.php'; ?>
<div class="container">
<h2>Laporan</h2>
<table>
<tr><th>Nama</th><th>Pelanggaran</th><th>Status</th></tr>
<?php
$q = $pdo->query("SELECT p.*, m.nama_pelanggaran FROM pelanggaran p LEFT JOIN pelanggaran_master m ON p.pelanggaran_id=m.id");
foreach($q as $d){
    echo "<tr>
    <td>{$d['nama_siswa']}</td>
    <td>{$d['nama_pelanggaran']}</td>
    <td>{$d['status']}</td>
    </tr>";
}
?>
</table>
</div>
</body>
</html>