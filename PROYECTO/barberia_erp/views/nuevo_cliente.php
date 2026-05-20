<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Cliente - Barbería</title>
    <link rel="stylesheet" href="../css/estilos.css">
</head>
<body>
    <div class="contenedor-formulario">
        <h2>Crear Cuenta de Cliente</h2>
        
        <?php if (isset($_GET['error']) && $_GET['error'] == 'email_existe'): ?>
            <p style="color: red; background: #f8d7da; padding: 10px; border: 1px solid #f5c6cb; border-radius: 5px;">
                Error: Este correo electrónico ya está registrado.
            </p>
        <?php endif; ?>

        <form action="../includes/procesar_cliente.php" method="POST">
            <div class="grupo-input">
                <label>Nombre Completo:</label>
                <input type="text" name="nombre" placeholder="Nombre y Apellido" required>
            </div>

            <div class="grupo-input">
                <label>Correo Electrónico:</label>
                <input type="email" name="email" placeholder="ejemplo@correo.com" required>
            </div>

            <div class="grupo-input">
                <label>Teléfono:</label>
                <input type="text" name="telefono" placeholder="3001234567" required>
            </div>

            <div class="grupo-input">
                <label>Contraseña:</label>
                <input type="password" name="password" placeholder="Crea tu contraseña" required>
            </div>

            <button type="submit" class="btn-primario">Registrarme</button>
        </form>
        
        <p>¿Ya tienes una cuenta? <a href="../index.php">Inicia sesión</a></p>
    </div>
</body>
</html>