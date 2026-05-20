<?php
session_start();
require_once '../config/db.php';

// SEGURIDAD: Solo el admin puede borrar
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado.");
}

// Verificamos que el ID venga en la URL (Método GET)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Ejecutamos la eliminación
        $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ? AND rol = 'barbero'");
        $stmt->execute([$id]);

        // Redirigimos al dashboard con un mensaje de éxito
        header("Location: ../views/admin_dashboard.php?msj=borrado_exitoso");
    } catch (PDOException $e) {
        echo "Error al eliminar: " . $e->getMessage();
    }
} else {
    header("Location: ../views/admin_dashboard.php");
}