<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = $_POST['correo'];

    
    $check = $conn->prepare("SELECT * FROM login WHERE Correo = ?");
    $check->bind_param("s", $correo);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        
        $token = bin2hex(random_bytes(16));
        $expiracion = date("Y-m-d H:i:s", strtotime("+1 hour"));

        
        $update = $conn->prepare("UPDATE login SET reset_token=?, reset_expiration=? WHERE Correo=?");
        $update->bind_param("sss", $token, $expiracion, $correo);
        $update->execute();

        $resetLink = "http://localhost/login/reset_password.php?token=" . $token;
        echo "<script>alert('📩 Copia este link para restablecer tu contraseña: $resetLink');</script>";
    } else {
        echo "<script>alert('⚠️ No existe una cuenta con ese correo');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar contraseña</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">Recuperar Contraseña</h3>
        <form action="forgot_password.php" method="POST">
            <div class="mb-3">
                <label>Correo</label>
                <input type="email" class="form-control" name="correo" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Enviar link</button>
        </form>
        <div class="text-center mt-3">
            <a href="index.php">Volver al login</a>
        </div>
    </div>
</div>
</body>
</html>
