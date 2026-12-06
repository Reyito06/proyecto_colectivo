<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

require_once "conexion.php";

$mensaje = "";

// Registrar o modificar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["guardar"])) {

    $id = $_POST["id"] ?? "";
    $nombre = trim($_POST["nombre"]);
    $apellido = trim($_POST["apellido"]);
    $matricula = trim($_POST["matricula"]);
    $correo = trim($_POST["correo"]);
    $carrera = trim($_POST["carrera"]);

    if ($id !== "") {
        $sql = "UPDATE estudiantes SET nombre=?, apellido=?,
                matricula=?, correo=?, carrera=? WHERE id=?";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            $nombre, $apellido, $matricula,
            $correo, $carrera, $id
        ]);

        $mensaje = "Estudiante actualizado.";
    } else {
        $sql = "INSERT INTO estudiantes
                (nombre, apellido, matricula, correo, carrera)
                VALUES (?, ?, ?, ?, ?)";

        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            $nombre, $apellido, $matricula,
            $correo, $carrera
        ]);

        $mensaje = "Estudiante registrado.";
    }
}

// Eliminar
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["eliminar"])) {
    $consulta = $conexion->prepare(
        "DELETE FROM estudiantes WHERE id=?"
    );

    $consulta->execute([$_POST["eliminar"]]);
    $mensaje = "Estudiante eliminado.";
}

// Buscar estudiante para modificar
$editar = null;

if (isset($_GET["editar"])) {
    $consulta = $conexion->prepare(
        "SELECT * FROM estudiantes WHERE id=?"
    );

    $consulta->execute([$_GET["editar"]]);
    $editar = $consulta->fetch(PDO::FETCH_ASSOC);
}

// Consultar todos
$estudiantes = $conexion->query(
    "SELECT * FROM estudiantes ORDER BY id DESC"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Estudiantes INF-5170</title>
<style>
body {
    font-family: Arial;
    background: #edf1f6;
    padding: 20px;
}
main {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
}
input {
    padding: 10px;
    margin: 5px;
    width: 95%;
}
button, .volver {
    padding: 10px 15px;
    background: #003b70;
    color: white;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 25px;
}
th, td {
    border: 1px solid #ddd;
    padding: 9px;
    text-align: left;
}
th {
    background: #003b70;
    color: white;
}
</style>
</head>
<body>

<main>

<h2>Registro de estudiantes</h2>

<p style="color:green">
<?= htmlspecialchars($mensaje) ?>
</p>

<form method="POST">

<input type="hidden" name="id"
value="<?= htmlspecialchars($editar["id"] ?? "") ?>">

<input name="nombre" placeholder="Nombre" required
value="<?= htmlspecialchars($editar["nombre"] ?? "") ?>">

<input name="apellido" placeholder="Apellido" required
value="<?= htmlspecialchars($editar["apellido"] ?? "") ?>">

<input name="matricula" placeholder="Matrícula" required
value="<?= htmlspecialchars($editar["matricula"] ?? "") ?>">

<input name="correo" type="email" placeholder="Correo"
value="<?= htmlspecialchars($editar["correo"] ?? "") ?>">

<input name="carrera" placeholder="Carrera"
value="<?= htmlspecialchars($editar["carrera"] ?? "") ?>">

<button type="submit" name="guardar">Guardar estudiante</button>

</form>

<h3>Estudiantes registrados</h3>

<table>
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Matrícula</th>
<th>Acciones</th>
</tr>

<?php foreach ($estudiantes as $estudiante): ?>
<tr>
<td><?= $estudiante["id"] ?></td>
<td><?= htmlspecialchars($estudiante["nombre"] . " " . $estudiante["apellido"]) ?></td>
<td><?= htmlspecialchars($estudiante["matricula"]) ?></td>
<td>
<a href="?editar=<?= $estudiante["id"] ?>">Editar</a>

<form method="POST" style="display:inline"
onsubmit="return confirm('¿Eliminar estudiante?')">
<button type="submit" name="eliminar"
value="<?= $estudiante["id"] ?>">Eliminar</button>
</form>
</td>
</tr>
<?php endforeach; ?>

</table>

<br>
<a class="volver" href="menu.php">Volver al menú</a>

</main>
</body>
</html>