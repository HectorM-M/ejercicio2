<?php
session_start();
require 'db.php';

$usuario = trim($_POST['usuario']);
$password = trim($_POST['password']);

$sql = "SELECT * FROM usuarios WHERE correo = ? OR nombre_completo = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario, $usuario]);



$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user && password_verify($password, $user['password'])) {
    $_SESSION['usuario_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre_completo'];

    header("Location: bienvenida.php");
} else {
    header("Location: login.php?error=1");
}