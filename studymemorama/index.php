<?php
session_start();
include("config/database.php");

if ($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['nombre'];
        header("Location: dashboard.php");
    } else {
        $error = "Credenciales incorrectas";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/styles.css">
</head>
<body>
<h2>Iniciar Sesión</h2>
<form method="POST">
    <input type="email" name="email" placeholder="Correo" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button>Entrar</button>
</form>

<hr>

<p>
    ¿No tienes cuenta aún?
    <a href="registro.php">Crear usuario</a>
</p>

<?= $error ?? "" ?>
</body>
</html>
