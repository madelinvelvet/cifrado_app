<?php
session_start();
if (!isset($_SESSION['id'])) header("Location: index.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<style>
body {
    font-family: Arial;
    background: #eef2f3;
}

.container {
    width: 600px;
    margin: 50px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
}

textarea, input, button {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
}

button {
    background: #2196F3;
    color: white;
    border: none;
}

h2 {
    border-bottom: 1px solid #ccc;
}

.logout {
    background: red;
}
</style>
</head>

<body>

<div class="container">

<h2>Cifrar Texto</h2>
<form method="POST" action="guardar.php">
<textarea name="texto" placeholder="Escribe tu texto aquí..." required></textarea>
<button>Cifrar</button>
</form>

<h2>Buscar por Token</h2>
<form method="GET" action="ver.php">
<input name="token" placeholder="Ingresa el token" required>
<button>Buscar</button>
</form>

<a href="logout.php"><button class="logout">Cerrar sesión</button></a>

</div>

</body>
</html>