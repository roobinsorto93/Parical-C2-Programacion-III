<!DOCTYPE html>
<html>
<head>
    <title>Registro - Rentacar</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="fondo">

<div class="container">
    <div class="card-login">

        <h1>🚗 Crear Cuenta</h1>

        <form method="POST" action="login.php">
            <input type="text" name="nombre" placeholder="Nombre" required>
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <button type="submit" name="accion" value="registro">Registrarse</button>
        </form>

        <p>¿Ya tienes cuenta?</p>
        <a href="iniciar.php" class="link">Iniciar sesión</a>

    </div>
</div>

</body>
</html>