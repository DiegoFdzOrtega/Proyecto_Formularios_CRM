<?php
include('conexion.php');

// Añadir jugador
if(isset($_POST['agregar'])){
    $nombre = $_POST['nombre'];
    $posicion = $_POST['posicion'];
    $equipo_id = $_POST['equipo_id'];

    $sql = "INSERT INTO jugadores (nombre, posicion, equipo_id) VALUES ('$nombre', '$posicion', '$equipo_id')";
    $conn->query($sql);
}

// Borrar jugador
if(isset($_GET['borrar'])){
    $id = $_GET['borrar'];
    $sql = "DELETE FROM jugadores WHERE id=$id";
    $conn->query($sql);
}

// Obtener todos los jugadores
$result = $conn->query("SELECT jugadores.id, jugadores.nombre, jugadores.posicion, equipos.nombre AS equipo
                        FROM jugadores
                        JOIN equipos ON jugadores.equipo_id = equipos.id");
                        
// Obtener equipos para el formulario
$equipos = $conn->query("SELECT * FROM equipos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Jugadores</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Gestión de Jugadores</h1>
    <a href="index.php">Volver al inicio</a>

    <h2>Agregar jugador</h2>
    <form method="post">
        Nombre: <input type="text" name="nombre" required>
        Posición: <input type="text" name="posicion" required>
        Equipo: 
        <select name="equipo_id" required>
            <?php while($eq = $equipos->fetch_assoc()) { ?>
                <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option>
            <?php } ?>
        </select>
        <button type="submit" name="agregar">Agregar</button>
    </form>

    <h2>Lista de jugadores</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Posición</th>
            <th>Equipo</th>
            <th>Acción</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['posicion']; ?></td>
            <td><?php echo $row['equipo']; ?></td>
            <td><a href="jugadores.php?borrar=<?php echo $row['id']; ?>">Borrar</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
