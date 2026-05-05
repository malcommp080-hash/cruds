<?php
require("conexiondos.php");

if(isset($_POST["fecha"], $_POST["realizacion"], $_POST["total"], $_POST["id_cliente"], $_POST["total_piezas"])){
    $fecha        = $_POST["fecha"];
    $realizacion  = $_POST["realizacion"];
    $total        = $_POST["total"];
    $id_cliente   = $_POST["id_cliente"];
    $total_piezas = $_POST["total_piezas"];

    $consulta = "INSERT INTO venta(Fecha, Realizacion, Total, Id_cliente, Total_piezas) 
                 VALUES ('$fecha', '$realizacion', '$total', '$id_cliente', '$total_piezas')";
    $mysqli->query($consulta);
}

$sql = 'SELECT v.*, c.Nombre, c.Ap_paterno 
        FROM venta v 
        INNER JOIN cliente c ON v.Id_cliente = c.Id_cliente';
$impresion = $mysqli->query($sql);

$clientes = $mysqli->query("SELECT Id_cliente, Nombre, Ap_paterno FROM cliente");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Ventas</title>
    <link rel="stylesheet" href="es.css">
</head>
<body>
    <h1>Registro de Ventas</h1>

    <form action="index.php" method="post">

        <input type="date"   name="fecha"        required>

        <input type="text"   name="realizacion"  placeholder="Realización"  required>

        <input type="number" name="total"         placeholder="Total" step="0.01" required>

        <select name="id_cliente" required>
            <option value="">-- Selecciona Cliente --</option>
            <?php while($c = $clientes->fetch_assoc()){ ?>
                <option value="<?php echo $c['Id_cliente']; ?>">
                    <?php echo $c['Id_cliente'] . ' - ' . $c['Nombre'] . ' ' . $c['Ap_paterno']; ?>
                </option>
            <?php } ?>
        </select>

        <input type="number" name="total_piezas"  placeholder="Total Piezas" required>

        <input type="submit" value="Guardar">
    </form>

    <table>
        <thead>
            <tr>
                <th>ID Venta</th>
                <th>Fecha</th>
                <th>Realización</th>
                <th>Total</th>
                <th>Cliente</th>
                <th>Total Piezas</th>
                <th>Eliminar</th>
                <th>Modificar</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $impresion->fetch_assoc()){ ?>
                <tr>
                    <td><?php echo $row['Id_venta']; ?></td>
                    <td><?php echo $row['Fecha']; ?></td>
                    <td><?php echo $row['Realizacion']; ?></td>
                    <td>$<?php echo number_format($row['Total'], 2); ?></td>
                    <td><?php echo $row['Nombre'] . ' ' . $row['Ap_paterno']; ?></td>
                    <td><?php echo $row['Total_piezas']; ?></td>
                    <td><a href="eliminar.php?id=<?php echo $row['Id_venta']; ?>">❌</a></td>
                    <td><a href="modificar.php?id=<?php echo $row['Id_venta']; ?>">✏️</a></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>