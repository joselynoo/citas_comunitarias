<?php
session_start();
require_once "../config/conexion.php";

if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $servicio = trim($_POST["servicio"]);
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];
    $observacion = trim($_POST["observacion"]);
    $usuario_id = $_SESSION["usuario_id"];

    if (!empty($servicio) && !empty($fecha) && !empty($hora)) {

        $sql = "INSERT INTO citas (usuario_id, servicio, fecha, hora, observacion)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("issss", $usuario_id, $servicio, $fecha, $hora, $observacion);

        if ($stmt->execute()) {
            $mensaje = "✅ Cita registrada correctamente.";
        } else {
            $mensaje = "❌ Error al registrar la cita.";
        }

    } else {
        $mensaje = "❌ Todos los campos obligatorios deben llenarse.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Cita</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body class="fondo">

<div class="contenedor">
    <h2>Registrar Cita Comunitaria</h2>

    <?php if ($mensaje): ?>
        <p class="mensaje"><?php echo $mensaje; ?></p>
    <?php endif; ?>

    <form method="POST" action="crear_cita.php">
        <label>Servicio</label>
        <select name="servicio" required>
            <option value="">Seleccione un servicio</option>
            <option>Atención médica</option>
            <option>Asesoría legal</option>
            <option>Psicología comunitaria</option>
            <option>Trabajo social</option>
            <option>Atención al ciudadano</option>
        </select>

        <label>Fecha</label>
        <input type="date" name="fecha" required>

        <label>Hora</label>
        <input type="time" name="hora" required>

        <label>Observación</label>
        <textarea name="observacion" placeholder="Observaciones (opcional)"></textarea>

        <button type="submit" class="btn">Guardar Cita</button>
    </form>

    <p class="link">
        <a href="../dashboard.php">⬅ Volver al panel</a>
    </p>
</div>

</body>
</html>
