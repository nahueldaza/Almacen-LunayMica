<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conexion = new mysqli(
  "sql305.infinityfree.com", 
  "if0_41114453",
  "43919014Nahuel", 
  "if0_41114453_tienda" 
);

if ($conexion->connect_error) {
  die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'] ?? '';
$telefono = $_POST['telefono'] ?? '';
$direccion = $_POST['direccion'] ?? '';
$pedido = $_POST['pedido'] ?? '';

$sql = "INSERT INTO pedidos (nombre, telefono, direccion, pedido)
        VALUES (?, ?, ?, ?)";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ssss", $nombre, $telefono, $direccion, $pedido);
$stmt->execute();

$stmt->close();
$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8">
  <title>Pedido realizado</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
  <h1>✅ Pedido realizado con éxito</h1>
  <p>
    En breve te contactará un vendedor para realizar el pago y coordinar la fecha de entrega.
  </p>

  <a href="index.html">
    <button>Volver al inicio</button>
  </a>
</div>

</body>
</html>
