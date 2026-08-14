<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "memoriestudio"; // Asegúrate de que este sea el nombre de tu BD

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>