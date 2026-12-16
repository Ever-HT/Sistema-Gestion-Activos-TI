<?php
/*
// Reglas HTTP defensivas globales
header("X-Frame-Options: SAMEORIGIN");
header("Content-Security-Policy: default-src 'self';");
header_remove("X-Powered-By");

$host = "localhost";
$port = "3306";
$db   = "tecnoeco_activosfijos"; 
$user = "root"; // Cambiar al migrar a producción
$pass = "";     // Cambiar al migrar a producción

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch (PDOException $e) {
    // Guardar el error real de forma invisible para el usuario
    error_log("Fallo en BD: " . $e->getMessage());
    // Mostrar un mensaje seguro que no exponga la infraestructura
    die("Error interno de conexión. Por favor, intente nuevamente más tarde.");
}*/
// Reglas HTTP defensivas globales
header("X-Frame-Options: SAMEORIGIN");
header("Content-Security-Policy: default-src 'self';");
header_remove("X-Powered-By");

$host = getenv('DB_HOST') ?: "localhost";
$port = getenv('DB_PORT') ?: "3306";
$db   = getenv('DB_NAME') ?: "tecnoeco_activosfijos";
$user = getenv('DB_USER') ?: "root";
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : "";

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Guardar el error real de forma invisible para el usuario
    error_log("Fallo en BD: " . $e->getMessage());
    // Mostrar un mensaje seguro que no exponga la infraestructura
    die("Error interno de conexión. Por favor, intente nuevamente más tarde.");
}
?>

