<?php
// Datos de la base de datos
$host = 'localhost';
$db   = 'barberia_erp';
$user = 'root';
$pass = ''; // Por defecto en XAMPP está vacío
$charset = 'utf8mb4';

// Data Source Name: Especifica qué motor usamos (mysql) y dónde está la base de datos
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

// Opciones de configuración de la conexión
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Reporta errores de SQL como excepciones
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los datos como arreglos asociativos
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Desactiva la emulación para mayor seguridad
];

try {
    // Creamos la instancia de conexión usando la clase PDO
    $pdo = new PDO($dsn, $user, $pass, $options);
    //echo "Conexión exitosa";
} catch (\PDOException $e) {
    // Si algo falla (ej. XAMPP apagado), muestra el error
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>