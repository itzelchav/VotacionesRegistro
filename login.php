<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <h1>Bienvenido</h1>
    <p class="intro-text">
        Este es el sistema de votación de la Academia STEM Iberoamérica.<br>
        Por favor inicia sesión con tu correo y contraseña para poder participar.
    </p>
    <img src="logo-min.png" alt="Logo STEM" class="logo">
    
  <div class="login-container">
    <h1>Iniciar Sesión</h1>
    <form action="verificar.php" method="POST">
      <label for="correo">Correo:</label>
      <input type="email" name="correo" required>

      <label for="contrasena">Contraseña:</label>
      <input type="password" name="contrasena" required>

      <button type="submit">Entrar</button>
    </form>

    <p>¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></p>

    <?php if(isset($_SESSION['error'])): ?>
      <p style="color:red;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>
  </div>
</body>
</html>
