<?php
// 1. Iniciamos la sesión para poder guardar los datos del usuario
session_start();

// 2. Importamos la conexión a la base de datos
require_once '../config/db.php';

// 3. Verificamos que los datos vengan por el método POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Limpiamos los datos de entrada por seguridad básica
    $email = trim($_POST['email']);
    $password_ingresada = $_POST['password'];

    try {
        // 4. Buscamos al usuario por su email
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // 5. VERIFICACIÓN SIN HASH (Texto Plano)
        // Comparamos directamente la contraseña de la DB con la ingresada
        if ($user && $password_ingresada === $user['password']) {
            
            // Regeneramos el ID de sesión por seguridad
            session_regenerate_id();

            // 6. Guardamos los datos clave en variables de sesión
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];
            $_SESSION['rol']     = $user['rol']; 

            // 7. REDIRECCIÓN SEGÚN EL ROL
            switch ($user['rol']) {
                case 'admin':
                    header("Location: ../views/admin_dashboard.php");
                    break;
                case 'barbero':
                    header("Location: ../views/barbero_dashboard.php");
                    break;
                case 'cliente':
                    header("Location: ../views/cliente_dashboard.php");
                    break;
                default:
                    // Rol no reconocido
                    session_destroy();
                    header("Location: ../index.php?error=rol_desconocido");
                    break;
            }
            exit(); 

        } else {
            // Credenciales incorrectas
            header("Location: ../index.php?error=datos_invalidos");
            exit();
        }

    } catch (PDOException $e) {
        die("Error en el sistema: " . $e->getMessage());
    }

} else {
    header("Location: ../index.php");
    exit();
}