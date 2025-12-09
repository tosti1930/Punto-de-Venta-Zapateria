<?php
// Archivo: crear_usuarios.php
require_once 'config/db.php';

// Contraseña para ambos usuarios
$password = "12345"; 
$pass_cifrada = password_hash($password, PASSWORD_DEFAULT);

try {
    // 1. Insertar Administrador
    $sql = "INSERT INTO usuarios (nombre_completo, username, password, id_rol) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    // id_rol 1 es Admin 
    $stmt->execute(['Administrador Principal', 'admin', $pass_cifrada, 1]);
    
    // 2. Insertar Cajero
    // id_rol 2 es Cajero
    $stmt->execute(['Cajero de Prueba', 'cajero', $pass_cifrada, 2]);

    echo "Usuarios creados correctamente. <br>";
    echo "Usuario: <b>admin</b> / Pass: <b>12345</b><br>";
    echo "Usuario: <b>cajero</b> / Pass: <b>12345</b><br>";
    echo "Por favor, borra este archivo después de usarlo.";

} catch (PDOException $e) {
    echo "Error al insertar: " . $e->getMessage();
}
?>