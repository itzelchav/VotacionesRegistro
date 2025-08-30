<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro de Usuario</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <img src="logo-min.png" alt="Logo STEM" class="logo">
    <h1>Crear Cuenta</h1>
    <p class="intro-text">
        Completa el siguiente formulario para registrarte y poder participar en la votación.
    </p>

    <div class="login-container">
    <h1>Registro</h1>
    <form action="registrar.php" method="POST">
      <label for="correo">Correo:</label>
      <input type="email" name="correo" required>

      <label for="contrasena">Contraseña:</label>
      <input type="password" name="contrasena" required>

      <button type="submit">Registrarse</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>

    <?php if(isset($_SESSION['mensaje'])): ?>
      <p style="color:green;"><?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?></p>
    <?php endif; ?>
    <?php if(isset($_SESSION['error'])): ?>
      <p style="color:red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
