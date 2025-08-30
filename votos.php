<?php
session_start();
include "db.php";

// Si no hay sesión, redirige a login
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

// Obtener votos desde DB
$sql = "SELECT * FROM votos";
$result = $conn->query($sql);
$votos = [];
while ($row = $result->fetch_assoc()) {
    $votos[$row['institucion']] = $row['cantidad'];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Votación Universidades</title>
  <link rel="stylesheet" href="estilo.css">
</head>
<body>
  <h1>Sistema de Votación</h1>
  <p>Elige tu universidad favorita (solo puedes votar una vez por cada una).</p>

  <img src="logo-min.png" alt="Academia STEM Iberoamérica" class="logo">

  <div class="container">
    <?php foreach ($votos as $institucion => $cantidad): ?>
      <div class="card">
        <img src="<?php echo $institucion; ?>_LOGO.png" alt="Logo <?php echo $institucion; ?>" class="card-logo">
        <h2><?php echo $institucion; ?></h2>
        <p>Votos: <span><?php echo $cantidad; ?></span></p>
        <form action="votar.php" method="POST">
          <input type="hidden" name="institucion" value="<?php echo $institucion; ?>">
          <button type="submit">Votar</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</body>
<?php if(isset($_SESSION['mensaje'])): ?>
  <p style="color:blue; font-weight:bold; text-align:center;">
    <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
  </p>
<?php endif; ?>
</html>
