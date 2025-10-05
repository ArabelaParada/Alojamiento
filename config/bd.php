<?php
$servername = "localhost";
$username = "root";  // usuario predeterminado de XAMPP
$password = "";      // sin contraseña por defecto en XAMPP
$dbname = "alojamiento_db";  // nombre de tu base de datos

try {
    // Crear conexión
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    
    // Establecer el modo de error de PDO a excepción
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conexión exitosa!";
} catch(PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>
