<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: index.php?mensaje=Usuario eliminado correctamente");
        exit();
    } else {
        echo "Error al eliminar: " . $conexion->error;
    }

    $stmt->close();
} else {
    header("Location: index.php");
    exit();
}
?>