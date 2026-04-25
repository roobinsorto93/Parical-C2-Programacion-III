<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: iniciar.php");
}

include("conexion.php");

$id = $_GET['id'];

$sql = "SELECT * FROM vehiculos WHERE id='$id'";
$result = $conexion->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body class="fondo">

<div class="container">

    <div class="card-login" style="width:400px;">

        <h2>🚗 Detalle del Vehículo</h2>

        <img src="img/<?php echo strtolower($row['marca']); ?>.jpg">

        <h3><?php echo $row['marca']." ".$row['modelo']; ?></h3>

        <p><b>Año:</b> <?php echo $row['anio']; ?></p>
        <p><b>Tipo:</b> <?php echo $row['tipo']; ?></p>
        <p><b>Transmisión:</b> <?php echo $row['transmision']; ?></p>
        <p><b>Estado:</b> <?php echo $row['estado']; ?></p>

        <button>Confirmar Renta</button>

        <br><br>

        <a href="dashboard.php" class="link">⬅ Volver al catálogo</a>

    </div>

</div>

</body>
</html>