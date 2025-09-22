<?php
session_start();


if (!isset($_SESSION['correo'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio</title>
<link rel="stylesheet" href="css/style.css">

</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="alert alert-success">
        <h3>Bienvenido, <?php echo $_SESSION['nombre'] . " " . $_SESSION['apellido']; ?> 👋</h3>
        <p>Has iniciado sesión con el correo: <b><?php echo $_SESSION['correo']; ?></b></p>
        <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
    </div>
</div>
<footer class="footer">
    ✅ Conexión exitosa a la base de datos
</footer>

</body>
</html>
