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

$query = "SELECT ID_Usuario, User, mail, descripcion FROM usuario";
$resultado = $conexion->query($query);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Usuarios</title>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    
    <?php if ($resultado && $resultado->num_rows > 0): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Descripción</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($fila = $resultado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($fila['ID_Usuario']); ?></td>
                        <td><?php echo htmlspecialchars($fila['User']); ?></td>
                        <td><?php echo htmlspecialchars($fila['mail']); ?></td>
                        <td><?php echo htmlspecialchars($fila['descripcion']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay usuarios registrados en la base de datos.</p>
    <?php endif; ?>

    <br>
    <a href="form.php">Agregar Usuario</a>
    <br>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>
<?php
$conexion->close();
?>
