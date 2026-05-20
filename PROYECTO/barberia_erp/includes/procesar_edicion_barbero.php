<?php
session_start();
require_once '../config/db.php';

// Seguridad: Solo el administrador puede editar
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado.");
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recibimos los datos del formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $password_nueva = $_POST['password']; // Este es el campo nuevo del formulario

    try {
        // LÓGICA DE ACTUALIZACIÓN
        // Busca la parte donde actualizas con contraseña y déjala así:
        if (!empty($password_nueva)) {
        // YA NO usamos password_hash, pasamos la clave directa
        $sql = "UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, password = ? 
        WHERE id = ? AND rol = 'barbero'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $email, $telefono, $password_nueva, $id]);
        } else {
            // SI EL CAMPO ESTÁ VACÍO: Actualizamos todo EXCEPTO la contraseña
            $sql = "UPDATE usuarios SET nombre = ?, email = ?, telefono = ? 
                    WHERE id = ? AND rol = 'barbero'";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nombre, $email, $telefono, $id]);
        }

        // Redirigimos al dashboard con un mensaje de éxito
        header("Location: ../views/admin_dashboard.php?msj=actualizado");
        exit();

    } catch (PDOException $e) {
        echo "Error al actualizar los datos: " . $e->getMessage();
    }
} else {
    header("Location: ../views/admin_dashboard.php");
    exit();
}