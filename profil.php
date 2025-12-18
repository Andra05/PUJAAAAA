<?php
include_once('auth.php');
require_login();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
</head>
<body>
    <h1>Selamat datang, <?php echo $_SESSION['user']['name']; ?></h1>
    <a href="logout.php">Logout</a>
</body>
</html>
