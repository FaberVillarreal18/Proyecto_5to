<?php
session_start();
require_once '../config/db.php';

// Seguridad: Solo el admin puede borrar servicios
if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    die("Acceso denegado.");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        // Ejecutamos la eliminación en la tabla servicios
        $stmt = $pdo->prepare("DELETE FROM servicios WHERE id = ?");
        $stmt->execute([$id]);

        // Regresamos al dashboard con un mensaje en la URL
        header("Location: ../views/admin_dashboard.php?msj=servicio_eliminado");
    } catch (PDOException $e) {
        // Si el servicio ya está amarrado a una cita, MySQL nos dará un error de Llave Foránea
        echo "No se puede eliminar el servicio porque ya tiene citas registradas: " . $e->getMessage();
    }
} else {
    header("Location: ../views/admin_dashboard.php");
}