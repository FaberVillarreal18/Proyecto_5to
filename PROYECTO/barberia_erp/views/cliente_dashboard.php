<?php
session_start();
require_once '../config/db.php';

// 1. SEGURIDAD: Solo clientes autorizados
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../index.php");
    exit();
}

$id_cliente = $_SESSION['user_id'];
$nombre_cliente = $_SESSION['nombre'];

// 2. CONSULTA: Buscar la cita activa del cliente (Pendiente o En Proceso)
$sqlCita = "SELECT c.id, u.nombre AS barbero, s.nombre_servicio, c.fecha, c.hora, c.estado 
            FROM citas c
            INNER JOIN usuarios u ON c.id_barbero = u.id
            INNER JOIN servicios s ON c.id_servicio = s.id
            WHERE c.id_cliente = ? AND c.estado IN ('pendiente', 'en_proceso')
            ORDER BY c.fecha ASC, c.hora ASC LIMIT 1";

$stmt = $pdo->prepare($sqlCita);
$stmt->execute([$id_cliente]);
$mi_cita = $stmt->fetch();

// 3. LÓGICA FIFO: ¿Cuántas personas hay antes que yo?
$espera = 0;
if ($mi_cita) {
    // Contamos citas del mismo día, con el mismo barbero, que tengan una hora menor
    $sqlEspera = "SELECT COUNT(*) FROM citas 
                  WHERE fecha = ? 
                  AND hora < ? 
                  AND estado = 'pendiente' 
                  AND id_barbero = (SELECT id_barbero FROM citas WHERE id = ?)";
    $stmtE = $pdo->prepare($sqlEspera);
    $stmtE->execute([$mi_cita['fecha'], $mi_cita['hora'], $mi_cita['id']]);
    $espera = $stmtE->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Turno - Barbería</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; padding: 20px; }
        .container { max-width: 600px; margin: auto; }
        .card { 
            background: #fff; border: 1px solid #ddd; padding: 20px; 
            border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); 
        }
        .status-badge { 
            padding: 5px 10px; border-radius: 5px; font-weight: bold; font-size: 0.9em;
        }
        .pendiente { background: #fff3cd; color: #856404; }
        .en_proceso { background: #d1ecf1; color: #0c5460; }
        .fifo-info { 
            margin-top: 15px; padding: 15px; background: #e2e3e5; 
            border-radius: 5px; text-align: center;
        }
        .btn { 
            display: inline-block; padding: 10px 20px; background: #007bff; 
            color: white; text-decoration: none; border-radius: 5px; margin-top: 10px;
        }
        .btn-danger { background: #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1>Bienvenido, <?php echo $nombre_cliente; ?></h1>
            <nav>
                <a href="../includes/logout.php" class="btn btn-danger">Cerrar Sesión</a>
            </nav>
        </header>

        <hr>

        <main>
            <?php if ($mi_cita): ?>
                <div class="card">
                    <h2>Tu Cita Agendada</h2>
                    <p><strong>Barbero:</strong> <?php echo $mi_cita['barbero']; ?></p>
                    <p><strong>Servicio:</strong> <?php echo $mi_cita['nombre_servicio']; ?></p>
                    <p><strong>Fecha y Hora:</strong> <?php echo $mi_cita['fecha'] . " | " . $mi_cita['hora']; ?></p>
                    <p><strong>Estado:</strong> 
                        <span class="status-badge <?php echo $mi_cita['estado']; ?>">
                            <?php echo strtoupper($mi_cita['estado']); ?>
                        </span>
                    </p>

                    <div class="fifo-info">
                        <?php if ($espera > 0): ?>
                            <p style="font-size: 1.2em;">Tienes <strong><?php echo $espera; ?></strong> personas por delante en la fila.</p>
                            <small>Por favor, llega 10 minutos antes de tu hora.</small>
                        <?php else: ?>
                            <p style="color: #155724; font-weight: bold; font-size: 1.2em;">¡Eres el siguiente en la fila!</p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="card" style="text-align: center;">
                    <h3>No tienes turnos pendientes</h3>
                    <p>¿Necesitas un corte hoy?</p>
                    <a href="agendar_cita.php" class="btn">Solicitar mi Turno</a>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>