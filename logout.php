<?php
// Archivo: logout.php
session_start();
session_destroy(); // Destruye todas las variables de sesión
header("Location: index.php"); // Redirige al login
exit;
?>