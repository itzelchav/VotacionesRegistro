<?php
$host = "localhost";   // o "127.0.0.1"
$user = "root";        // usuario por defecto de XAMPP
$pass = "";            // contraseña vacía en XAMPP (a menos que la cambiaste)
$dbname = "sistema_votos"; // el nombre de tu base de datos

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>



