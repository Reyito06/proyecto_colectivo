<?php
require_once "conexion.php";

$usuario = "admin";
$clave = password_hash("12345", PASSWORD_DEFAULT);

$consulta = $conexion->prepare(
    "INSERT INTO usuarios (usuario, clave) VALUES (?, ?)"
);

try {
    $consulta->execute([$usuario, $clave]);
    echo "Administrador creado correctamente.";
} catch (PDOException $e) {
    echo "El administrador ya existe.";
}
?>



