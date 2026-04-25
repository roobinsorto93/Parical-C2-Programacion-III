<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: iniciar.php");
}
include("conexion.php");
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="header">
    <h1>🚗 Rentacar</h1>
    <a href="logout.php">Cerrar sesión</a>
</div>

<h2>Bienvenido <?php echo $_SESSION['usuario']; ?></h2>

<div class="contenedor">

<?php
$result = $conexion->query("SELECT * FROM vehiculos");

while ($row = $result->fetch_assoc()) {
echo "<div class='card'>";
echo "<img src='img/" . strtolower($row['marca']) . ".jpg'>";
echo "<h3>".$row['marca']." ".$row['modelo']."</h3>";
echo "<p>".$row['tipo']."</p>";
echo "<span>".$row['transmision']."</span>";
echo "<a href='detalle.php?id=".$row['id']."' class='btn'>Rentar</a>";
echo "</div>";
}
?>

</div>

</body>
</html>