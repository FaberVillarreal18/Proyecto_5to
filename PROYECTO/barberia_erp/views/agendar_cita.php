<?php
session_start();
require_once '../config/db.php';

// 1. SEGURIDAD
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../index.php");
    exit();
}

// 2. CARGAR DATOS PARA LOS SELECTS
// Traemos solo los que tienen rol de barbero
$stmtBarberos = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol = 'barbero'");
$barberos = $stmtBarberos->fetchAll();

// Traemos todos los servicios disponibles
$stmtServicios = $pdo->query("SELECT id, nombre_servicio, precio FROM servicios");
$servicios = $stmtServicios->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Turno - Barbería</title>
    <style>
        body { font-family: sans-serif; padding: 20px; background-color: #f4f4f4; }
        .form-container { background: white; padding: 30px; border-radius: 8px; max-width: 500px; margin: auto; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .campo { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-enviar { background: #28a745; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; cursor: pointer; font-size: 16px; }
        .btn-enviar:hover { background: #218838; }
        .btn-volver { display: block; text-align: center; margin-top: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Solicitar Nuevo Turno</h2>
    <form action="../includes/procesar_cita.php" method="POST">
        
        <div class="campo">
            <label>Selecciona tu Barbero:</label>
            <select name="id_barbero" required>
                <option value="">-- Seleccionar --</option>
                <?php foreach($barberos as $b): ?>
                    <option value="<?php echo $b['id']; ?>"><?php echo $b['nombre']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label>Servicio deseado:</label>
            <select name="id_servicio" required>
                <option value="">-- Seleccionar --</option>
                <?php foreach($servicios as $s): ?>
                    <option value="<?php echo $s['id']; ?>">
                        <?php echo $s['nombre_servicio']; ?> ($<?php echo number_format($s['precio'], 0, ',', '.'); ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="campo">
            <label>Fecha:</label>
            <input type="date" name="fecha" value="<?php echo date('Y-m-d'); ?>" min="<?php echo date('Y-m-d'); ?>" required>
        </div>

        <div class="campo">
            <label>Hora aproximada:</label>
            <input type="time" name="hora" required>
        </div>

        <div class="campo">
            <label>Notas adicionales (opcional):</label>
            <textarea name="notas" placeholder="Ej: Quiero un degradado bajo..."></textarea>
        </div>

        <button type="submit" class="btn-enviar">Confirmar mi Turno</button>
        <a href="cliente_dashboard.php" class="btn-volver">Cancelar y volver</a>
    </form>
</div>

</body>
</html>