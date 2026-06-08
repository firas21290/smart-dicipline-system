<div class="nav">
<a href="dashboard.php">Dashboard</a>
<a href="input.php">Input</a>
<a href="penindakan.php">Penindakan</a>
<a href="laporan.php">Laporan</a>
<?php if(is_admin()): ?>
<a href="master.php">Master Pelanggaran</a>
<?php endif; ?>
<a href="logout.php">Logout</a>
</div>