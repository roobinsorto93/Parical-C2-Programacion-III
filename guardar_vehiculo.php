<?php
include("conexion.php");

$marca = $_POST['marca'];
$modelo = $_POST['modelo'];
$anio = $_POST['anio'];
$tipo = $_POST['tipo'];
$transmision = $_POST['transmision'];

if (empty($marca) || empty($modelo)) {
    echo "Campos obligatorios";
    exit;
}

$sql = "INSERT INTO vehiculos (marca, modelo, anio, tipo, transmision, estado)
VALUES ('$marca','$modelo','$anio','$tipo','$transmision','Disponible')";

if ($conexion->query($sql)) {
    header("Location: dashboard.php");
} else {
    echo "Error al guardar";
}
?>