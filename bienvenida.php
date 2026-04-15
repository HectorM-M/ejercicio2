<?php
session_start();
require 'db.php';


if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "SELECT COUNT(*) as total FROM asistencias WHERE usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['usuario_id']]);
$result = $stmt->fetch();
?>
<link rel="stylesheet" href="style.css">
<div class="container">

<h1>Bienvenido <?php echo $_SESSION['nombre']; ?></h1>

<p>Total de asistencias: <?php echo $result['total']; ?></p>

<form method="POST" action="marcar_asistencias.php">
    <button type="submit">Marcar asistencia</button>
</form>

<a href="logout.php">Cerrar sesión</a>