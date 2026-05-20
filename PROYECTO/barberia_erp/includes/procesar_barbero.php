<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $pass = $_POST['password'];
    $rol = 'barbero'; // Forzamos el rol para que no sea admin por error

    try {
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, telefono) VALUES (?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $email, $password, $rol, $telefono]);

        // Si todo sale bien, volvemos al dashboard
        header("Location: ../views/admin_dashboard.php?msj=usuario_creado");
    } catch (PDOException $e) {
        echo "Error al crear el barbero: " . $e->getMessage();
    }
}