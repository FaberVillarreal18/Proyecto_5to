<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// 1. Obtener todos los barberos
$stmtB = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'barbero'");
$barberos = $stmtB->fetchAll();

// 2. Obtener todos los servicios
$stmtS = $pdo->query("SELECT id, nombre_servicio, precio FROM servicios");
$servicios = $stmtS->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita</title>
</head>
<body>
    <h1>Agendar Nueva Cita</h1>
    <form action="../includes/procesar_cita.php" method="POST">
        
        <label>Barbero:</label><br>
        <select name="id_barbero" required>
            <option value="">Seleccione un barbero</option>
            <?php foreach($barberos as $b): ?>
                <option value="<?php echo $b['id']; ?>"><?php echo $b['nombre']; ?></option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Servicio:</label><br>
        <select name="id_servicio" required>
            <option value="">Seleccione un servicio</option>
            <?php foreach($servicios as $s): ?>
                <option value="<?php echo $s['id']; ?>">
                    <?php echo $s['nombre_servicio']; ?> ($<?php echo $s['precio']; ?>)
                </option>
            <?php endforeach; ?>
        </select><br><br>

        <label>Fecha:</label><br>
        <input type="date" name="fecha" required><br><br>

        <label>Hora:</label><br>
        <input type="time" name="hora" required><br><br>

        <label>Notas para el barbero:</label><br>
        <textarea name="notas" rows="4"></textarea><br><br>

        <button type="submit">Agendar Cita</button>
        <a href="admin_dashboard.php">Cancelar</a>
    </form>
</body>
</html>