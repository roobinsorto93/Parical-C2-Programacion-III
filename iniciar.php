<!DOCTYPE html>
<html>
<head>
    <title>Login - Rentacar</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body class="fondo">

<div class="container">
    <div class="card-login">

        <h1>🔐 Iniciar Sesión</h1>

        <form method="POST" action="login.php">
            <input type="email" name="correo" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>

            <button type="submit" name="accion" value="login">Entrar</button>
        </form>

        <p>¿No tienes cuenta?</p>
        <a href="index.php" class="link">Registrarse</a>

    </div>
</div>

</body>
</html>