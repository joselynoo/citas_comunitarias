<?php
session_start();
include("../config/conexion.php");

if ($_POST) {
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];
    $motivo = $_POST['motivo'];
    $uid = $_SESSION['user_id'];

    $sql = "INSERT INTO citas(usuario_id,fecha,hora,motivo)
            VALUES ($uid,'$fecha','$hora','$motivo')";
    $conn->query($sql);
    header("Location: listar.php");
}
?>

<form method="POST">
<input type="date" name="fecha" required>
<input type="time" name="hora" required>
<input type="text" name="motivo" placeholder="Motivo" required>
<button>Guardar Cita</button>
</form>
