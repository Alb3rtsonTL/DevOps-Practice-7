<?php
$host = "db"; // nombre del servicio en docker
$user = "root";
$password = "root";
$database = "landing_app";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>