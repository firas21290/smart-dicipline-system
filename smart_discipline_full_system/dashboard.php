<?php include 'config.php'; require_login(); ?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<?php include 'partials/navbar.php'; ?>
<div class="container">
<h2>Welcome, <?php echo $_SESSION['user']['username']; ?></h2>
</div>
</body>
</html>