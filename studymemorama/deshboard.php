<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h2>Bienvenido <?= $_SESSION['user'] ?></h2>
<a href="memorama/memorama.php">Jugar Memorama</a>
<br>
<a href="logout.php">Cerrar sesión</a>
</body>
</html>

