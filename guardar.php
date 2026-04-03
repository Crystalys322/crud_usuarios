<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $edad = (int) $_POST['edad'];

    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, edad) VALUES (?, ?)");
    $stmt->bind_param("si", $nombre, $edad);

    if ($stmt->execute()) {
        header("Location: index.php?mensaje=Usuario registrado correctamente");
        exit();
    } else {
        echo "Error al guardar: " . $conexion->error;
    }

    $stmt->close();
}
?>