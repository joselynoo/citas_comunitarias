<?php
session_start();

// Proteger la página (solo usuarios logueados)
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="fondo">

<div class="contenedor">
    <h1>Bienvenida al Sistema de Citas Comunitarias</h1>

    <p class="descripcion">
        Desde este panel puedes gestionar tus citas comunitarias de forma rápida
        y sencilla.
    </p>

    <div class="botones">
        <a href="citas/crear_cita.php" class="btn">➕ Nueva Cita</a>
        <a href="logout.php" class="btn btn-secundario">Cerrar Sesión</a>
    </div>
</div>

</body>
</html>

