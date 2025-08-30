<?php
session_start();
include "db.php";

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

// encriptar contraseña para mayor seguridad
$hash = password_hash($contrasena, PASSWORD_DEFAULT);

// verificar que no exista ya el usuario
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo=?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Este correo ya está registrado.";
    header("Location: registro.php");
} else {
    $stmt = $conn->prepare("INSERT INTO usuarios (correo, contrasena) VALUES (?, ?)");
    $stmt->bind_param("ss", $correo, $hash);
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "Usuario registrado correctamente. Ahora puedes iniciar sesión.";
        header("Location: registro.php");
    } else {
        $_SESSION['error'] = "Error al registrar usuario.";
        header("Location: registro.php");
    }
}
?>
