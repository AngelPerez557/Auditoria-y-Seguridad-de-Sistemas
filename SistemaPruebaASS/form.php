<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

$host = "localhost";
$usuario = "root";
$contraseña = "";
$base_de_datos = "prueba";

$conexion = new mysqli($host, $usuario, $contraseña, $base_de_datos);
if ($conexion->connect_error) {
    die("Error del sistema");
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $User = trim($_POST['user']);
    $mail = trim($_POST['mail']);
    $password = trim($_POST['password']);
    $descripcion = trim($_POST['descripcion']);

    if (!empty($User) && !empty($mail) && !empty($password) && !empty($descripcion)) {

        $stmt = $conexion->prepare(
            "INSERT INTO usuario (User, mail, password, descripcion) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $User, $mail, $password, $descripcion);

        if ($stmt->execute()) {
            $mensaje = "Usuario guardado correctamente";
        } else {
            $mensaje = "Error al guardar el usuario";
        }

        $stmt->close();
    } else {
        $mensaje = "Todos los campos son obligatorios";
    }
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario</title>
</head>
<body>

<h2>Registro de usuario</h2>
<p>Sesión iniciada como: <b><?php echo $_SESSION['user']; ?></b></p>

<?php
if ($mensaje != "") {
    echo "<p style='color:green;'>$mensaje</p>";
}
?>

<form action="form.php" method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="user" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="mail" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <label>Descripción:</label><br>
    <input type="text" name="descripcion" required><br><br>

    <input type="submit" value="Guardar">
</form>

<br>
<a href="logout.php">Cerrar sesión</a>
<br>
<a href="usuarios.php">Ver usuarios</a>

</body>
</html>
