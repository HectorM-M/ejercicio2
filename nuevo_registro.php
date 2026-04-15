<?php session_start(); ?>
<link rel="stylesheet" href="style.css">

<div class="container">
<h2>Registro de estudiantes</h2>

<form method="POST" action="registro.php">
    <input type="text" name="nombre" placeholder="nombre" required>
    <br><br>

    <input type="email" name="correo" placeholder="correo" required>
    <br><br>

    <input type="password" name="password" placeholder="password" required>
    <br><br>

    <button type="submit">Registrarse</button>
</form>

<?php
if (isset($_GET['error'])) {
    echo "<p style='color:red;'>Error al registrarse (correo ya existe)</p>";
}

if (isset($_GET['success'])) {
    echo "<p style='color:green;'>Registro exitoso, ahora puedes iniciar sesión</p>";
}
?>

<br>
<a href="login.php">Ya tengo cuenta → Iniciar sesión</a>