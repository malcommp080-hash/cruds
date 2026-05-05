<?php
require("conexiondos.php");

$id = $_GET['id'];

$consulta = "SELECT * FROM venta WHERE Id_venta=$id";
$resultado = $mysqli->query($consulta);
$row = $resultado->fetch_assoc();

$clientes = $mysqli->query("SELECT Id_cliente, Nombre, Ap_paterno FROM cliente");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Venta</title>
    <link rel="stylesheet" href="es.css">
</head>
<body>
    <h1>Modificar Venta</h1>
    <form action="actualizar.php" method="post">
        <input type="hidden" name="id" value="<?php echo $id; ?>">

        <label>Fecha:
            <input type="date" name="fecha" value="<?php echo $row['Fecha']; ?>">
        </label><br>

        <label>Realización:
            <input type="text" name="realizacion" value="<?php echo $row['Realizacion']; ?>">
        </label><br>

        <label>Total:
            <input type="number" name="total" step="0.01" value="<?php echo $row['Total']; ?>">
        </label><br>

        <label>Cliente:
            <select name="id_cliente">
                <?php while($c = $clientes->fetch_assoc()){ ?>
                    <option value="<?php echo $c['Id_cliente']; ?>"
                        <?php if($c['Id_cliente'] == $row['Id_cliente']) echo 'selected'; ?>>
                        <?php echo $c['Nombre'] . ' ' . $c['Ap_paterno']; ?>
                    </option>
                <?php } ?>
            </select>
        </label><br>

        <label>Total Piezas:
            <input type="number" name="total_piezas" value="<?php echo $row['Total_piezas']; ?>">
        </label><br>

        <input type="submit" value="Actualizar">
    </form>
</body>
</html>