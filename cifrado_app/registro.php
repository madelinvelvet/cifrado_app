<?php
include "conexion.php";

if ($_POST) {
    $user = $_POST['usuario'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $conn->query("INSERT INTO usuarios (usuario, password)
                  VALUES ('$user', '$pass')");
    echo "Usuario registrado <a href='index.php'>Login</a>";
}
?>

<form method="POST">
<input name="usuario" placeholder="Usuario">
<input type="password" name="password" placeholder="Password">
<button>Registrar</button>
</form>