<?php
session_start();
session_unset();
session_destroy();
// Menambahkan parameter 'logout=success' untuk memastikan browser tidak caching
header("Location: login.php?logout=success");
exit();
?>