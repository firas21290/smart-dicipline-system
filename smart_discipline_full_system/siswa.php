<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php'; 
require_login(); 
?>

<!DOCTYPE html>
<html>
<head>
<title>Data Siswa</title>

<style>
/* IMPORT FONT */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Inter', sans-serif;
}

/* BODY */
body {
  background: #f8fafc;
  color: #1e293b;
}

/* NAVBAR */
.nav {
  display: flex;
  justify-content: center;
  gap: 30px;
  padding: 18px;
  background: white;
  border-bottom: 1px solid #e2e8f0;
}

.nav a {
  text-decoration: none;
  color: #64748b;
  font-weight: 500;
}

.nav a:hover {
  color: #6366f1;
}

/* CONTAINER */
.container {
  max-width: 900px;
  margin: 40px auto;
  text-align: center;
}

/* CARD */
.card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
  margin-top: 20px;
}

/* FORM */
input {
  width: 100%;
  padding: 10px;
  margin: 6px 0;
  border-radius: 8px;
  border: 1px solid #e2e8f0;
}

/* BUTTON */
button {
  background: #6366f1;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 8px;
  cursor: pointer;
}

button:hover {
  background: #4f46e5;
}

/* TABLE */
table {
  width: 100%;
  margin-top: 20px;
  border-collapse: collapse;
  background: white;
  border-radius: 12px;
  overflow: hidden;
}

th {
  background: #f1f5f9;
  text-align: left;
}

td, th {
  padding: 12px;
}

tr {
  border-bottom: 1px solid #eee;
}

tr:hover {
  background: #f9fafb;
}
</style>

</head>
<body>

<?php include 'partials/navbar.php'; ?>

<div class="container">

<h1>Data Siswa</h1>
<p>Kelola data siswa & nomor orang tua</p>

<div class="card">
<form method="POST">
  <input name="nama" placeholder="Nama Siswa" required>
  <input name="kelas" placeholder="Kelas" required>
  <input name="no" placeholder="No WA Orang Tua (628xxx)" required>
  <button name="save">Simpan</button>
</form>
</div>

<?php
if(isset($_POST['save'])){
    $pdo->prepare("INSERT INTO siswa(nama,kelas,no_ortu) VALUES(?,?,?)")
        ->execute([$_POST['nama'],$_POST['kelas'],$_POST['no']]);

    echo "<p style='color:green;margin-top:10px;'>✅ Data berhasil disimpan</p>";
}
?>

<div class="card">
<h3>Daftar Siswa</h3>

<table>
<tr>
  <th>Nama</th>
  <th>Kelas</th>
  <th>No Orang Tua</th>
</tr>

<?php
$data = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
foreach($data as $d){
    echo "<tr>
        <td>{$d['nama']}</td>
        <td>{$d['kelas']}</td>
        <td>{$d['no_ortu']}</td>
    </tr>";
}
?>

</table>
</div>

</div>

</body>
</html>