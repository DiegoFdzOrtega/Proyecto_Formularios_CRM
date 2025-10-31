<?php
include('conexion.php');

// Añadir partido
if(isset($_POST['agregar'])){
    $equipo_local = $_POST['equipo_local'];
    $equipo_visitante = $_POST['equipo_visitante'];
    $fecha = $_POST['fecha'];
    $goles_local = $_POST['goles_local'];
    $goles_visitante = $_POST['goles_visitante'];

    $sql = "INSERT INTO partidos (equipo_local, equipo_visitante, fecha, goles_local, goles_visitante) 
            VALUES ('$equipo_local','$equipo_visitante','$fecha','$goles_local','$goles_visitante')";
    $conn->query($sql);
}

// Borrar partido
if(isset($_GET['borrar'])){
    $id = $_GET['borrar'];
    $sql = "DELETE FROM partidos WHERE id=$id";
    $conn->query($sql);
}

// Obtener partidos
$result = $conn->query("SELECT p.id, e1.nombre AS local, e2.nombre AS visitante, p.fecha, p.goles_local, p.goles_visitante
                        FROM partidos p
                        JOIN equipos e1 ON p.equipo_local = e1.id
                        JOIN equipos e2 ON p.equipo_visitante = e2.id");

// Obtener equipos para el formulario
$equipos = $conn->query("SELECT * FROM equipos");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Partidos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Gestión de Partidos</h1>
    <a href="index.php">Volver al inicio</a>

    <h2>Agregar partido</h2>
    <form method="post">
        Local: 
        <select name="equipo_local" required>
            <?php while($eq = $equipos->fetch_assoc()) { ?>
                <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option>
            <?php } ?>
        </select>

        Visitante: 
        <select name="equipo_visitante" required>
            <?php 
            // Resetear el puntero del resultado para reutilizarlo
            $equipos->data_seek(0);
            while($eq = $equipos->fetch_assoc()) { ?>
                <option value="<?php echo $eq['id']; ?>"><?php echo $eq['nombre']; ?></option>
            <?php } ?>
        </select>

        Fecha: <input type="date" name="fecha" required>
        Goles local: <input type="number" name="goles_local" value="0" required>
        Goles visitante: <input type="number" name="goles_visitante" value="0" required>
        <button type="submit" name="agregar">Agregar</button>
    </form>

    <h2>Lista de partidos</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Local</th>
            <th>Visitante</th>
            <th>Fecha</th>
            <th>Goles Local</th>
            <th>Goles Visitante</th>
            <th>Acción</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['local']; ?></td>
            <td><?php echo $row['visitante']; ?></td>
            <td><?php echo $row['fecha']; ?></td>
            <td><?php echo $row['goles_local']; ?></td>
            <td><?php echo $row['goles_visitante']; ?></td>
            <td><a href="partidos.php?borrar=<?php echo $row['id']; ?>">Borrar</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
