<?php
/**
 * Archivo de conexión a la base de datos
 * Ruta: /config/conexion.php
 */

$host = 'localhost';
$db   = 'sistema_bancario'; // <-- Nombre de la nueva BD
$user = 'root';
$pass = '';

$pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);

try {
    // Definimos el DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    
    // Creamos la conexión PDO pasando las variables correctamente
    $pdo = new PDO($dsn, $user, $pass);
    
    // Configuramos el manejo de errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Opcional: Descomenta la siguiente línea para verificar que funciona
    // echo "Conectado exitosamente a la base de datos.";

} catch (PDOException $e) {
    // Si hay un error, mostramos el mensaje y detenemos la ejecución
    die("Error de conexión: " . $e->getMessage());
}
?>