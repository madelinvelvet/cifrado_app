<?php
session_start();
include "conexion.php";

$texto = $_POST['texto'];
$cifrado = base64_encode($texto); // simple
$token = bin2hex(random_bytes(8));
$fecha = date("Y-m-d H:i:s");

$conn->query("INSERT INTO textos (usuario_id, texto_original, texto_cifrado, token, fecha)
VALUES ({$_SESSION['id']}, '$texto', '$cifrado', '$token', '$fecha')");

echo "Token generado: " . $token . "<br>";
echo "<a href='dashboard.php'>Volver</a>";
?>