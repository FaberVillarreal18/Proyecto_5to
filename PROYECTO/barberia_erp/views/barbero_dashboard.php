<?php
session_start();
require_once '../config/db.php';

// SEGURIDAD: Si no es barbero, para afuera.
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'barbero') {
    header("Location: ../index.php");
    exit();
}

$id_barbero = $_SESSION['user_id'];
$nombre_barbero = $_SESSION['nombre'];

// CONSULTA: Traer solo sus citas que no estén canceladas ni terminadas aún
// Usamos INNER JOIN para saber qué servicio le toca hacer
$sql = "SELECT c.id, s.nombre_servicio, c.fecha, c.hora, c.estado, c.notas_cliente 
        FROM citas c
        INNER JOIN servicios s ON c.id_servicio = s.id
        WHERE c.id_barbero = ? AND c.estado NOT IN ('realizado', 'cancelado')
        ORDER BY c.fecha ASC, c.hora ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_barbero]);
$mis_citas = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Barbero - <?php echo $nombre_barbero; ?></title>
    <style>
        .estado-pendiente { color: orange; font-weight: bold; }
        .estado-proceso { color: blue; font-weight: bold; }
        .notas { font-style: italic; color: #555; font-size: 0.9em; }
    </style>
</head>
<body>
    <header>
        <h1>Panel de Trabajo: <?php echo $nombre_barbero; ?></h1>
        <nav>
            <a href="../includes/logout.php">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <h2>Mi Agenda de Turnos</h2>

        <?php if (isset($_GET['msj']) && $_GET['msj'] == 'estado_actualizado'): ?>
            <p style="color: green;">✔ Estado del turno actualizado.</p>
        <?php endif; ?>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Hora/Fecha</th>
                    <th>Servicio</th>
                    <th>Notas del Cliente</th>
                    <th>Estado Actual</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($mis_citas) > 0): ?>
                    <?php foreach($mis_citas as $cita): ?>
                    <tr>
                        <td><?php echo $cita['fecha'] . " " . $cita['hora']; ?></td>
                        <td><?php echo $cita['nombre_servicio']; ?></td>
                        <td class="notas"><?php echo $cita['notas_cliente'] ? $cita['notas_cliente'] : 'Sin notas'; ?></td>
                        <td class="estado-<?php echo $cita['estado']; ?>">
                            <?php echo strtoupper($cita['estado']); ?>
                        </td>
                        <td>
                            <?php if($cita['estado'] == 'pendiente'): ?>
                                <a href="../includes/actualizar_estado_cita.php?id=<?php echo $cita['id']; ?>&nuevo=en_proceso">Empezar Corte</a>
                            <?php elseif($cita['estado'] == 'en_proceso'): ?>
                                <a href="../includes/actualizar_estado_cita.php?id=<?php echo $cita['id']; ?>&nuevo=realizado" style="color: green;">Finalizar</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" style="text-align: center;">No tienes turnos pendientes por ahora. ¡Buen trabajo!</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>