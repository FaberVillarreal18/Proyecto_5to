<?php
session_start();
require_once '../config/db.php';

// Seguridad
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM servicios WHERE id = ?");
$stmt->execute([$id]);
$servicio = $stmt->fetch();

if (!$servicio) {
    die("Servicio no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Servicio</title>
</head>
<body>
    <h1>Editar Servicio: <?php echo $servicio['nombre_servicio']; ?></h1>
    
    <form action="../includes/procesar_edicion_servicio.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $servicio['id']; ?>">

        <label>Nombre del Servicio:</label><br>
        <input type="text" name="nombre_servicio" value="<?php echo $servicio['nombre_servicio']; ?>" required><br><br>

        <label>Precio ($):</label><br>
        <input type="number" name="precio" step="0.01" value="<?php echo $servicio['precio']; ?>" required><br><br>

        <label>Duración (minutos):</label><br>
        <input type="number" name="duracion_minutos" value="<?php echo $servicio['duracion_minutos']; ?>" required><br><br>

        <button type="submit">Actualizar Servicio</button>
        <a href="admin_dashboard.php">Cancelar</a>
    </form>
</body>
</html>