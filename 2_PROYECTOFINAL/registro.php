<?php

$genero = isset($_POST['genero']) ? implode(", ", $_POST['genero']) : "No seleccionado";
$torneo = $_POST['torneo'] ?? "No indicado";
$lista = $_POST['lista'] ?? "";
$usuario = $_POST['usuario'] ?? "";
$correo = $_POST['correo'] ?? "";

echo `
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mana Base</title>
</head>
<body>

<h1>Datos recogidos correctamente</h1>

<p><strong>Usuario:</strong> <?php echo $usuario; ?></p>
<p><strong>Correo:</strong> <?php echo $correo; ?></p>
<p><strong>Género(s):</strong> <?php echo $genero; ?></p>
<p><strong>Torneo elegido:</strong> <?php echo $torneo; ?></p>

<p><strong>Lista enviada:</strong></p>
<pre><?php echo $lista; ?></pre>

<br>
<a href="index.html">Volver a la página</a>

</body>
</html>
`
