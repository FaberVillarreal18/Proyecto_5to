<?php
session_start();
require_once '../config/db.php';

if (isset($_GET['id']) && isset($_GET['nuevo'])) {
    $id = $_GET['id'];
    $nuevo_estado = $_GET['nuevo'];

    $sql = "UPDATE citas SET estado = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$nuevo_estado, $id]);

    // Redirección inteligente: si es admin vuelve al dashboard de admin, si es barbero al suyo
    if ($_SESSION['rol'] == 'admin') {
        header("Location: ../views/admin_dashboard.php?msj=estado_actualizado");
    } else {
        header("Location: ../views/barbero_dashboard.php?msj=estado_actualizado");
    }
}