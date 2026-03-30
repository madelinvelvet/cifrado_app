<?php
session_start();
include "conexion.php";

if ($_POST) {
    $user = $_POST['usuario'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM usuarios WHERE usuario='$user'");
    $data = $res->fetch_assoc();

    if ($data && password_verify($pass, $data['password'])) {
        $_SESSION['id'] = $data['id'];
        header("Location: dashboard.php");
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body {
    background: #f2f2f2;
    font-family: Arial;
}

.container {
    width: 300px;
    margin: 100px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 0px 10px #ccc;
}

input, button {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
}

button {
    background: #4CAF50;
    color: white;
    border: none;
}

a {
    display: block;
    text-align: center;
    margin-top: 10px;
}
</style>
</head>

<body>

<div class="container">
<h2>Login</h2>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form method="POST">
<input name="usuario" placeholder="Usuario" required>
<input type="password" name="password" placeholder="Contraseña" required>
<button>Entrar</button>
</form>

<a href="registro.php">Registrarse</a>
</div>

</body>
</html>