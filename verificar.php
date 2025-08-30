<?php
session_start();
include "db.php";

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$stmt = $conn->prepare("SELECT * FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($contrasena, $user['contrasena'])) {
        $_SESSION['usuario'] = $correo;
        header("Location: votos.php");
        exit();
    } else {
        $_SESSION['error'] = "Contraseña incorrecta.";
        header("Location: login.php");
        exit();
    }
} else {
    $_SESSION['error'] = "No existe una cuenta con ese correo.";
    header("Location: login.php");
    exit();
}
?>
