<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = (int) $_POST['id'];
    $nombre = trim($_POST['nombre']);
    $edad = (int) $_POST['edad'];

    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, edad = ? WHERE id = ?");
    $stmt->bind_param("sii", $nombre, $edad, $id);

    if ($stmt->execute()) {
        header("Location: index.php?mensaje=Usuario actualizado correctamente");
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }

    $stmt->close();
}
?>