<?php
session_start();
include "db.php";

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['institucion'])) {
    $institucion = $_POST['institucion'];

    // Buscar ID del usuario logueado
    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE correo=?");
    $stmt->bind_param("s", $_SESSION['usuario']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $usuario_id = $user['id'];

    // Verificar si ya votó por esta institución
    $stmt = $conn->prepare("SELECT * FROM votos_usuarios WHERE usuario_id=? AND institucion=?");
    $stmt->bind_param("is", $usuario_id, $institucion);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['mensaje'] = "Ya votaste por $institucion.";
    } else {
        // Registrar el voto en votos_usuarios
        $stmt = $conn->prepare("INSERT INTO votos_usuarios (usuario_id, institucion) VALUES (?, ?)");
        $stmt->bind_param("is", $usuario_id, $institucion);
        if ($stmt->execute()) {
            // Sumar voto en tabla principal
            $stmt = $conn->prepare("UPDATE votos SET cantidad = cantidad + 1 WHERE institucion = ?");
            $stmt->bind_param("s", $institucion);
            $stmt->execute();
            $_SESSION['mensaje'] = "Tu voto por $institucion ha sido registrado.";
        } else {
            $_SESSION['mensaje'] = "Error al registrar el voto.";
        }
    }
}

header("Location: votos.php");
exit();
?>

