<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Servicio</title>
</head>
<body>
    <h1>Configurar Nuevo Servicio</h1>
    <form action="../includes/procesar_servicio.php" method="POST">
        <label>Nombre del Servicio (ej. Corte Clásico):</label><br>
        <input type="text" name="nombre_servicio" required><br><br>

        <label>Precio ($):</label><br>
        <input type="number" name="precio" step="0.01" required><br><br>

        <label>Duración estimada (minutos):</label><br>
        <input type="number" name="duracion" placeholder="30" required><br><br>

        <button type="submit">Crear Servicio</button>
        <a href="admin_dashboard.php">Volver</a>
    </form>
</body>
</html>