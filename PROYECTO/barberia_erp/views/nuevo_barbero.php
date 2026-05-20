<?php
session_start();
// Seguridad: Solo el admin puede entrar aquí
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Nuevo Barbero</title>
</head>
<body>
    <h1>Registrar Nuevo Barbero</h1>
    <form action="../includes/procesar_barbero.php" method="POST">
      <label>Nombre:</label><br>
      <input type="text" name="nombre" required><br><br>

      <label>Email:</label><br>
      <input type="email" name="email" required><br><br>

      <label>Teléfono:</label><br>
      <input type="text" name="telefono"><br><br>

      <label>Contraseña para el Barbero:</label><br>
      <input type="password" name="password" required> 
      <small>(Esta es la clave que usará para loguearse)</small><br><br>

      <button type="submit">Guardar Barbero</button>
    </form>
</body>
</html>