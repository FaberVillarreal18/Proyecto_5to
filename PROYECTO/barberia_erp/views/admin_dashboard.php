<?php
session_start();
require_once '../config/db.php'; // Necesitamos la conexión

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

// Consulta para traer los servicios
$stmtServicios = $pdo->prepare("SELECT * FROM servicios");
$stmtServicios->execute();
$servicios = $stmtServicios->fetchAll();

// Consultar todos los barberos registrados
$stmt = $pdo->prepare("SELECT id, nombre, email, telefono FROM usuarios WHERE rol = 'barbero'");
$stmt->execute();
$barberos = $stmt->fetchAll();

$sqlCitas = "SELECT c.id, u.nombre AS barbero, s.nombre_servicio AS servicio, c.fecha, c.hora, c.estado 
             FROM citas c
             INNER JOIN usuarios u ON c.id_barbero = u.id
             INNER JOIN servicios s ON c.id_servicio = s.id
             ORDER BY c.fecha ASC, c.hora ASC";
$stmtCitas = $pdo->query($sqlCitas);
$citas = $stmtCitas->fetchAll();
$totalCitas = count($citas);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Administrativo - Barbería</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Bienvenido, <?php echo $_SESSION['nombre']; ?> (Administrador)</h1>
        <nav>
            <a href="admin_dashboard.php">Inicio</a>
            <a href="gestion_barberos.php">Barberos</a>
            <a href="gestion_servicios.php">Servicios</a>
            <a href="reportes.php">Reportes de Dinero</a>
            <a href="../includes/logout.php">Cerrar Sesión</a>
        </nav>
    </header>

    <main>
        <?php if (isset($_GET['msj'])): ?>
            <div style="background: #d4edda; color: #155724; padding: 10px; margin-bottom: 20px; border: 1px solid #c3e6cb; border-radius: 5px;">
                <?php 
                    if($_GET['msj'] == 'servicio_creado') echo "¡Servicio guardado con éxito!";
                    if($_GET['msj'] == 'servicio_actualizado') echo "¡El servicio se actualizó correctamente!";
                    if($_GET['msj'] == 'servicio_eliminado') echo "Servicio eliminado de la base de datos.";
                    if($_GET['msj'] == 'borrado_exitoso') echo "Barbero eliminado con éxito.";
                    if($_GET['msj'] == 'usuario_creado') echo "¡Nuevo barbero registrado!";
                    if($_GET['msj'] == 'cita_creada') echo "¡Cita agendada correctamente!";
                ?>
            </div>
        <?php endif; ?>

        <section class="stats-grid">
         <div class="card">
    <h3>Citas de Hoy</h3>
    <p><?php echo $totalCitas; ?></p>
</div>

<section class="gestion-seccion">
    <h2>Barberos Activos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($barberos as $b): ?>
            <tr>
                <td><?php echo $b['nombre']; ?></td>
                <td><?php echo $b['email']; ?></td>
                <td><?php echo $b['telefono']; ?></td>
                <td>
                    <a href="editar_barbero.php?id=<?php echo $b['id']; ?>">Editar</a>
                    <a href="../includes/eliminar_barbero.php?id=<?php echo $b['id']; ?>" 
                    onclick="return confirm('¿Estás seguro de eliminar a este barbero?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="nuevo_barbero.php" class="btn">+ Agregar Nuevo Barbero</a>
</section>
<section class="gestion-seccion">
    <h2>Servicios Disponibles</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Servicio</th>
                <th>Precio</th>
                <th>Duración</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($servicios as $s): ?>
            <tr>
                <td><?php echo $s['nombre_servicio']; ?></td>
                <td>$<?php echo number_format($s['precio'], 2); ?></td>
                <td><?php echo $s['duracion_minutos']; ?> min</td>
                <td>
                    <a href="editar_servicio.php?id=<?php echo $s['id']; ?>">Editar</a> |
                    <a href="../includes/eliminar_servicio.php?id=<?php echo $s['id']; ?>" 
                    onclick="return confirm('¿Eliminar servicio?');">Eliminar</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <br>
    <a href="nuevo_servicio.php">+ Agregar Nuevo Servicio</a>
</section>
<section>
    <h2>Agenda de Hoy / Próximos Turnos</h2>
    <table border="1">
        <thead>
            <tr>
                <th>Barbero</th>
                <th>Servicio</th>
                <th>Fecha</th>
                <th>Hora</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($citas as $cita): ?>
            <tr>
                <td><?php echo $cita['barbero']; ?></td>
                <td><?php echo $cita['servicio']; ?></td>
                <td><?php echo $cita['fecha']; ?></td>
                <td><?php echo $cita['hora']; ?></td>
                <td><strong><?php echo strtoupper($cita['estado']); ?></strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
    </main>
</body>
</html>