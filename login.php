<?php
include "config/config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $contraseña = $_POST["contraseña"];

    $sql = "SELECT * FROM usuarios WHERE email='$email' AND contraseña='$contraseña'";
    $result = $conn->query($sql);
    if ($row) {
    echo "<script>alert('Inicio de sesión exitoso'); window.location='index.html';</script>";
    exit();
}
    if ($result->num_rows > 0) {
        echo "<script>alert('Ingreso exitoso'); window.location='index.htmlS';</script>";
    } else {
        echo "<script>alert('Email o contraseña incorrectos');</script>";
    }
}
?>
