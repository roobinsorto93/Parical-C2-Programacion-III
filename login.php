<?php
session_start();
include("conexion.php");

if ($_POST['accion'] == "registro") {

    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO usuarios (nombre, correo, password, rol)
            VALUES ('$nombre','$correo','$password','user')";

    if ($conexion->query($sql)) {
        header("Location: iniciar.php");
    }

}

if ($_POST['accion'] == "login") {

    $correo = $_POST['correo'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE correo='$correo'";
    $res = $conexion->query($sql);

    if ($res->num_rows > 0) {
        $user = $res->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['usuario'] = $user['nombre'];
            header("Location: dashboard.php");
        } else {
            echo "❌ Contraseña incorrecta";
        }
    } else {
        echo "❌ Usuario no encontrado";
    }
}
?>