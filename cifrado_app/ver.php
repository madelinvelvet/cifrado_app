<?php
session_start();
include "conexion.php";

$token = $_GET['token'];
$id = $_SESSION['id'];

$res = $conn->query("SELECT textos.*, usuarios.usuario 
FROM textos 
JOIN usuarios ON textos.usuario_id = usuarios.id
WHERE token='$token' AND usuario_id=$id");
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: #f4f4f4;
}

.box {
    width: 500px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}
</style>
</head>

<body>

<div class="box">

<h2>Resultado</h2>

<?php
while ($row = $res->fetch_assoc()) {
    echo "Usuario: " . $row['usuario'] . "<br>";
    echo "Texto original: " . $row['texto_original'] . "<br>";
    echo "Cifrado: " . $row['texto_cifrado'] . "<br>";
    echo "Descifrado: " . base64_decode($row['texto_cifrado']) . "<br>";
    echo "Fecha: " . $row['fecha'] . "<br><hr>";
}
?>

<a href="dashboard.php">Volver</a>

</div>

</body>
</html>