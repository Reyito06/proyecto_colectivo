<?php
$servidor = "localhost";
$base_datos = "proyecto_inf5170";
$usuario = "root";
$clave = "";

try {
    $conexion = new PDO(
        "mysql:host=$servidor;dbname=$base_datos;charset=utf8mb4",
        $usuario,
        $clave
    );

    $conexion->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Error de conexión con la base de datos.");
}
?>



