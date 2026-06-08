<?php include 'config.php'; require_login(); if(!is_admin()) exit; ?>

<?php

// =========================
// TAMBAH DATA
// =========================

if(isset($_POST['add'])){

    $stmt = $pdo->prepare("
        INSERT INTO pelanggaran_master
        (nama_pelanggaran,poin)
        VALUES(?,?)
    ");

    $stmt->execute([
        $_POST['nama'],
        $_POST['poin']
    ]);
}



// =========================
// HAPUS DATA
// =========================

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $stmt = $pdo->prepare("
        DELETE FROM pelanggaran_master
        WHERE id=?
    ");

    $stmt->execute([$id]);

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='master.php';
    </script>
    ";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Master</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container">

<h2>Master Pelanggaran</h2>

<form method="POST">

    <input 
        name="nama" 
        placeholder="Nama Pelanggaran"
        required
    >

    <input 
        name="poin" 
        type="number" 
        placeholder="Poin"
        required
    >

    <button name="add">Tambah</button>

</form>

<br>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

<tr>
    <th>No</th>
    <th>Nama Pelanggaran</th>
    <th>Poin</th>
    <th>Aksi</th>
</tr>

<?php

$no = 1;

foreach($pdo->query("SELECT * FROM pelanggaran_master ORDER BY poin ASC") as $d){

    echo "
    <tr>

        <td>".$no++."</td>

        <td>".$d['nama_pelanggaran']."</td>

        <td>".$d['poin']."</td>

        <td>
            <a 
                href='?hapus=".$d['id']."'
                onclick=\"return confirm('Yakin ingin menghapus data ini?')\"
            >
                Hapus
            </a>
        </td>

    </tr>
    ";
}

?>

</table>

</div>
</body>
</html>