<?php
$host = "db"; // nombre del servicio en docker
$user = "root";
$password = "root";
$database = "testimonial_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>