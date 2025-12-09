<?php

$host = "localhost";
$db_name = "Zapateria"; // Asegúrate de que este nombre coincida con tu BD en phpMyAdmin
$username = "root";       // Usuario por defecto de XAMPP
$password = "";           // Contraseña por defecto de XAMPP (vacía)

try {
    // Cadena de conexión (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$db_name;charset=utf8mb4";
    
    // Opciones de configuración para PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en caso de error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,      // Devuelve los datos como array asociativo
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Usa sentencias preparadas reales (mayor seguridad)
    ];

    // Crear la instancia de PDO
    $pdo = new PDO($dsn, $username, $password, $options);

    // (Opcional) Descomenta la línea de abajo solo para probar si conecta, luego vuelve a comentarla
    //echo "Conexión exitosa a la base de datos.";

} catch (PDOException $e) {
    // Si falla, detenemos todo y mostramos el error (en producción no se debe mostrar el detalle técnico)
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>