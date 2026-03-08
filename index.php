<?php

$host = "db";
$user = "root";
$password = "root";
$database = "testdb";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

echo "<h1>Hola Mundo desde PHP con MySQL usando Docker</h1>";
echo "<p>Conexión a la base de datos exitosa</p>";

$conn->close();

?>