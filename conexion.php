<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "torneos_futbol";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $database);

// Comprobar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
