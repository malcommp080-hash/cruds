<?php
require("conexiondos.php");

$id = $_GET['id'];

$consulta = "SELECT * FROM cliente WHERE Id_cliente=$id";
$resultado = $mysqli->query($consulta);
$row = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Cliente</title>
    <link rel="stylesheet" href="es.css">
</head>
<body>
    <h1>Modificar Datos del Cliente</h1>
    <form action="actualizar.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <label>Nombre:          <input type="text"     name="nombre"     value="<?php echo $row['Nombre']; ?>"></label><br>
        <label>Ap. Paterno:     <input type="text"     name="ap_paterno" value="<?php echo $row['Ap_paterno']; ?>"></label><br>
        <label>Teléfono:        <input type="text"     name="telefono"   value="<?php echo $row['Telefono']; ?>"></label><br>
        <label>Nueva Contraseña:<input type="password" name="contrasena" placeholder="Dejar vacío para no cambiar"></label><br>
        <label>Dirección:       <input type="text"     name="direccion"  value="<?php echo $row['Direccion']; ?>"></label><br>
        <label>CP:              <input type="text"     name="cp"         value="<?php echo $row['CP']; ?>"></label><br>
        <input type="submit" value="Actualizar">
    </form>
</body>
</html>