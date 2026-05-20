<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nombre = $_POST['nombre_servicio'];
    $precio = $_POST['precio'];
    $duracion = $_POST['duracion_minutos'];

    try {
        $sql = "UPDATE servicios SET nombre_servicio = ?, precio = ?, duracion_minutos = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $precio, $duracion, $id]);

        header("Location: ../views/admin_dashboard.php?msj=servicio_actualizado");
    } catch (PDOException $e) {
        echo "Error al actualizar el servicio: " . $e->getMessage();
    }
}