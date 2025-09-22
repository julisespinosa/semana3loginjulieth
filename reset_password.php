<?php
include("conexion.php");

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $check = $conn->prepare("SELECT * FROM login WHERE reset_token=? AND reset_expiration > NOW()");
    $check->bind_param("s", $token);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 0) {
        die("❌ Token inválido o expirado.");
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nueva_clave = $_POST['nueva_clave'];

        // Actualizar contraseña y limpiar token
        $update = $conn->prepare("UPDATE login SET Clave=?, reset_token=NULL, reset_expiration=NULL WHERE reset_token=?");
        $update->bind_param("ss", $nueva_clave, $token);

        if ($update->execute()) {
            echo "<script>alert('✅ Contraseña actualizada con éxito'); window.location='index.php';</script>";
        } else {
            echo "❌ Error al actualizar.";
        }
    }
} else {
    die("❌ No se proporcionó token.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container mt-5">
    <div class="card shadow p-4">
        <h3 class="text-center mb-3">Nueva Contraseña</h3>
        <form method="POST">
            <div class="mb-3">
                <label>Nueva Contraseña</label>
                <input type="password" class="form-control" name="nueva_clave" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Actualizar</button>
        </form>
    </div>
</div>
</body>
</html>
