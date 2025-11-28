<?php
include "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($nombre) || empty($email) || empty($password)) {
        echo "<script>alert('Faltan datos');</script>";
        exit;
    }

    $sql = "INSERT INTO usuarios (nombre, email, password) 
            VALUES ('$nombre', '$email', '$password')";

    if ($conexion->query($sql) === TRUE) {
        echo "<script>
                alert('Registrado con éxito');
                window.location.href='index.html';
              </script>";
    } else {
        echo "Error SQL: " . $conexion->error;
    }
}
?>
