<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre_servicio'];
    $precio = $_POST['precio'];
    $duracion = $_POST['duracion'];

    try {
        $stmt = $pdo->prepare("INSERT INTO servicios (nombre_servicio, precio, duracion_minutos) VALUES (?, ?, ?)");
        $stmt->execute([$nombre, $precio, $duracion]);

        header("Location: ../views/admin_dashboard.php?msj=servicio_creado");
    } catch (PDOException $e) {
        echo "Error al crear el servicio: " . $e->getMessage();
    }
}