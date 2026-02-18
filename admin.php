<?php
session_start();

/* ===== CONFIGURACIÓN ===== */
$USUARIO = "lunamica";
$CLAVE = "1234";
/* ===== LOGIN ===== */
if (isset($_POST['usuario']) && isset($_POST['clave'])) {
    if ($_POST['usuario'] === $USUARIO && $_POST['clave'] === $CLAVE) {
        $_SESSION['admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Usuario o clave incorrectos";
    }
}

if (!isset($_SESSION['admin'])) {
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0" charset="UTF-8">
<title>Acceso admin</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #111827;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.login {
  background: white;
  padding: 30px;
  border-radius: 8px;
  width: 300px;
}
input, button {
  width: 100%;
  padding: 10px;
  margin-top: 10px;
}
button {
  background: #111827;
  color: white;
  border: none;
  cursor: pointer;
}
.error {
  color: red;
  text-align: center;
}
</style>
</head>
<body>

<div class="login">
  <h2>🔐 Admin</h2>
  <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
  <form method="POST">
    <input type="text" name="usuario" placeholder="Usuario" required>
    <input type="password" name="clave" placeholder="Clave" required>
    <button type="submit">Ingresar</button>
  </form>
</div>

</body>
</html>
<?php
exit;
}

/* ===== PANEL DE PEDIDOS ===== */

$conexion = new mysqli(
  "sql305.infinityfree.com", 
  "if0_41114453",
  "43919014Nahuel", 
  "if0_41114453_tienda" 
);

if ($conexion->connect_error) {
    die("Error de conexión");
}

$resultado = $conexion->query("SELECT * FROM pedidos ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pedidos</title>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f6f8;
}
.container {
  width: 90%;
  margin: 40px auto;
}
table {
  width: 100%;
  border-collapse: collapse;
  background: white;
}
th, td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}
th {
  background: #111827;
  color: white;
}
.logout {
  text-align: right;
  margin-bottom: 10px;
}
</style>
</head>
<body>

<div class="container">
  <div class="logout">
    <a href="logout.php">Cerrar sesión</a>
  </div>

  <h1>📦 Pedidos recibidos</h1>

  <table>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Teléfono</th>
      <th>Dirección</th>
      <th>Pedido</th>
      <th>Fecha</th>
    </tr>

    <?php while ($fila = $resultado->fetch_assoc()) { ?>
    <tr>
      <td><?= $fila['id'] ?></td>
      <td><?= htmlspecialchars($fila['nombre']) ?></td>
      <td><?= htmlspecialchars($fila['telefono']) ?></td>
      <td><?= htmlspecialchars($fila['direccion']) ?></td>
      <td><?= nl2br(htmlspecialchars($fila['pedido'])) ?></td>
      <td><?= $fila['fecha'] ?></td>
    </tr>
    <?php } ?>
  </table>
</div>

</body>
</html>
