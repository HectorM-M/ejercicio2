<?php

session_start();
require 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre_completo, correo, password) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute([$nombre, $correo, $password]);
        header("Location: login.php?success=1");
        exit();
    } catch (PDOException $e) {
        header("Location: registro.php?error=1");
        exit();
    }
}
?>