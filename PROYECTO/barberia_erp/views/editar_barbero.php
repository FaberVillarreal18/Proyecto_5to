<?php
session_start();
require_once '../config/db.php';

$id = $_GET['id']; // Recibimos el ID del barbero a editar

// Buscamos sus datos actuales para rellenar el formulario
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ?");
$stmt->execute([$id]);
$barbero = $stmt->fetch();

if (!$barbero) {
    die("Barbero no encontrado.");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Barbero</title>
</head>
<body>
    <h1>Editar Datos de: <?php echo $barbero['nombre']; ?></h1>
    
    <form action="../includes/procesar_edicion_barbero.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $barbero['id']; ?>">

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?php echo $barbero['nombre']; ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $barbero['email']; ?>" required><br><br>

        <label>Teléfono:</label><br>
        <input type="text" name="telefono" value="<?php echo $barbero['telefono']; ?>"><br><br>

        <label>Nueva Contraseña:</label>
        <input type="password" name="password" placeholder="Dejar en blanco para no cambiar">
        <p><small>Solo escribe aquí si deseas asignar una nueva clave al barbero.</small></p>

        <button type="submit">Guardar Cambios</button>
        <a href="admin_dashboard.php">Cancelar</a>
    </form>
</body>
</html>