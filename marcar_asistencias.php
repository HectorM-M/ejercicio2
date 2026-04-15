<?php
session_start();
require 'db.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$sql = "INSERT INTO asistencias (usuario_id) VALUES (?)";
$stmt = $pdo->prepare($sql);
$stmt->execute([$_SESSION['usuario_id']]);

header("Location: bienvenida.php");
?>