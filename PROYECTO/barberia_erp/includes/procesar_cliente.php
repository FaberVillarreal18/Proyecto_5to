<?php
// 1. Requerimos la conexión
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // 2. Limpieza de datos (quitamos espacios extras)
    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password']; // TEXTO PLANO
    $rol      = 'cliente';          // Asignación automática de rol

    try {
        // 3. Verificamos que el email no esté en uso
        $check = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            // Si el correo existe, volvemos con error
            header("Location: ../views/nuevo_cliente.php?error=email_existe");
            exit();
        }

        // 4. Inserción del nuevo cliente
        // Nota: Al usar texto plano, guardamos la variable $password directamente
        $sql = "INSERT INTO usuarios (nombre, email, password, rol, telefono) 
                VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $email, $password, $rol, $telefono]);

        // 5. Redirección al index (login) con mensaje de éxito
        header("Location: ../index.php?msj=registro_exitoso");
        exit();

    } catch (PDOException $e) {
        die("Error en la base de datos: " . $e->getMessage());
    }

} else {
    // Si intentan entrar sin enviar el formulario
    header("Location: ../views/nuevo_cliente.php");
    exit();
}