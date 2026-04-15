<?php session_start(); ?>
<link rel="stylesheet" href="style.css">

<div class="container">

<h1>Iniciar sesión</h1>
<form method="POST" action="login_proceso.php">
    <input type="text" name="usuario" placeholder="Correo o nombre" required>
    <input type="password" name="password" placeholder="Contraseña" required>
    <button type="submit">Iniciar sesión</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red;'>Credenciales incorrectas</p>";
}
?>
<br>
<a href="nuevo_registro.php">Regresar a inicio</a>