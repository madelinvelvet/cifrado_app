<?php
$conn = new mysqli("localhost", "root", "", "cifrado_app");

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
