<?php
session_start();

$host = "localhost";
$usuario = "root";
$contraseña = "";
$base_de_datos = "prueba";

$conexion = new mysqli($host, $usuario, $contraseña, $base_de_datos);
if ($conexion->connect_error) {
    die("Error del sistema");
}

if (!isset($_SESSION['intentos'])) {
    $_SESSION['intentos'] = 0;
}

if ($_SESSION['intentos'] >= 5) {
    die("Demasiados intentos fallidos. Intenta más tarde.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $User = trim($_POST['user']);
    $password = trim($_POST['password']);

    $stmt = $conexion->prepare("SELECT * FROM usuario WHERE User = ? AND password = ?");
    $stmt->bind_param("ss", $User, $password);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        session_regenerate_id(true);
        $_SESSION['user'] = $User;
        $_SESSION['intentos'] = 0;

        header("Location: form.php");
        exit();

    } else {
        $_SESSION['intentos']++;
        $error = "Usuario o contraseña incorrectos";
    }

    $stmt->close();
}

$conexion->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>Inicio de sesión</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form action="index.php" method="POST">
    <label>Usuario:</label><br>
    <input type="text" name="user" required><br><br>

    <label>Contraseña:</label><br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Iniciar sesión">
</form>

</body>
</html>
