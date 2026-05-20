<?php
session_start();
require_once '../config/db.php';

// 1. SEGURIDAD: Verificar que hay una sesión activa
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 2. Recolección de datos del formulario
    $id_barbero  = $_POST['id_barbero'];
    $id_servicio = $_POST['id_servicio'];
    $fecha       = $_POST['fecha'];
    $hora        = $_POST['hora'];
    $notas       = $_POST['notas'];
    
    // El ID del cliente se toma de la sesión activa
    $id_cliente  = $_SESSION['user_id']; 

    try {
        // 3. Preparar la inserción
        // El estado se pone como 'pendiente' por defecto para la lógica FIFO
        $sql = "INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, notas_cliente, estado) 
                VALUES (?, ?, ?, ?, ?, ?, 'pendiente')";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_cliente, $id_barbero, $id_servicio, $fecha, $hora, $notas]);

        // 4. REDIRECCIÓN INTELIGENTE
        // Si el usuario es un cliente, vuelve a su panel para ver su turno
        if ($_SESSION['rol'] === 'cliente') {
            header("Location: ../views/cliente_dashboard.php?msj=cita_creada");
        } else {
            // Si por alguna razón un admin agenda, vuelve al panel de admin
            header("Location: ../views/admin_dashboard.php?msj=cita_creada");
        }
        exit();

    } catch (PDOException $e) {
        // En desarrollo es útil ver el error, en producción se recomienda un log
        die("Error al registrar la cita: " . $e->getMessage());
    }
} else {
    // Si intentan entrar al archivo directamente sin POST
    header("Location: ../index.php");
    exit();
}