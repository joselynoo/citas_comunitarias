<?php
session_start();
include("../config/conexion.php");
$uid = $_SESSION['user_id'];

$res = $conn->query("SELECT * FROM citas WHERE usuario_id=$uid");
?>

<h2>Mis Citas</h2>
<table>
<tr><th>Fecha</th><th>Hora</th><th>Motivo</th></tr>
<?php while($row = $res->fetch_assoc()): ?>
<tr>
<td><?= $row['fecha'] ?></td>
<td><?= $row['hora'] ?></td>
<td><?= $row['motivo'] ?></td>
</tr>
<?php endwhile; ?>
</table>
