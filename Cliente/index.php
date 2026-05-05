<?php
require("conexiondos.php");

if(isset($_POST["nombre"], $_POST["ap_paterno"], $_POST["telefono"], $_POST["contrasena"], $_POST["direccion"], $_POST["cp"])){
    $nombre     = $_POST["nombre"];
    $ap_paterno = $_POST["ap_paterno"];
    $telefono   = $_POST["telefono"];
    $contrasena = password_hash($_POST["contrasena"], PASSWORD_DEFAULT);
    $direccion  = $_POST["direccion"];
    $cp         = $_POST["cp"];

    $consulta = "INSERT INTO cliente(Nombre, Ap_paterno, Telefono, Contrasena, Direccion, CP) 
                 VALUES ('$nombre', '$ap_paterno', '$telefono', '$contrasena', '$direccion', '$cp')";
    $mysqli->query($consulta);
}

$sql = 'SELECT * FROM cliente';
$impresion = $mysqli->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Clientes</title>
    <link rel="stylesheet" href="es.css">
</head>
<body>
    <h1>Registro de Clientes</h1>
    <div class="logo">
        <img src="logo.jpeg" alt="Logo de Ventas">
    </div>

    <form action="index.php" method="post">
        <input type="text"     name="nombre"     placeholder="Nombre"          required>
        <input type="text"     name="ap_paterno" placeholder="Apellido Paterno" required>
        <input type="text"     name="telefono"   placeholder="Teléfono"        required>
        <input type="password" name="contrasena" placeholder="Contraseña"      required>
        <input type="text"     name="direccion"  placeholder="Dirección"       required>
        <input type="text"     name="cp"         placeholder="Código Postal"   required>
        <input type="submit" value="Guardar">
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Ap. Paterno</th>
                <th>Teléfono</th>
                <th>Dirección</th>
                <th>CP</th>
                <th>Eliminar</th>
                <th>Modificar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $impresion->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $row['Id_cliente']; ?></td>
                    <td><?php echo $row['Nombre']; ?></td>
                    <td><?php echo $row['Ap_paterno']; ?></td>
                    <td><?php echo $row['Telefono']; ?></td>
                    <td><?php echo $row['Direccion']; ?></td>
                    <td><?php echo $row['CP']; ?></td>
                    <td><a href="eliminar.php?id=<?php echo $row['Id_cliente']; ?>">❌</a></td>
                    <td><a href="modificar.php?id=<?php echo $row['Id_cliente']; ?>">✏️</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>