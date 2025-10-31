<?php
include('conexion.php');

// Añadir evento
if(isset($_POST['agregar'])){
    $partido_id = $_POST['partido_id'];
    $jugador_id = $_POST['jugador_id'];
    $tipo_evento = $_POST['tipo_evento'];
    $minuto = $_POST['minuto'];

    $sql = "INSERT INTO eventos (partido_id, jugador_id, tipo_evento, minuto) 
            VALUES ('$partido_id', '$jugador_id', '$tipo_evento', '$minuto')";
    $conn->query($sql);
}

// Borrar evento
if(isset($_GET['borrar'])){
    $id = $_GET['borrar'];
    $sql = "DELETE FROM eventos WHERE id=$id";
    $conn->query($sql);
}

// Obtener eventos
$result = $conn->query("SELECT e.id, p.fecha, j.nombre AS jugador, e.tipo_evento, e.minuto
                        FROM eventos e
                        JOIN jugadores j ON e.jugador_id = j.id
                        JOIN partidos p ON e.partido_id = p.id");

// Obtener partidos y jugadores para el formulario
$partidos = $conn->query("SELECT p.id, e1.nombre AS local, e2.nombre AS visitante, p.fecha
                          FROM partidos p
                          JOIN equipos e1 ON p.equipo_local = e1.id
                          JOIN equipos e2 ON p.equipo_visitante = e2.id");

$jugadores = $conn->query("SELECT * FROM jugadores");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Eventos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Registro de Eventos</h1>
    <a href="index.php">Volver al inicio</a>

    <h2>Agregar evento</h2>
    <form method="post">
        Partido:
        <select name="partido_id" required>
            <?php while($p = $partidos->fetch_assoc()) { ?>
                <option value="<?php echo $p['id']; ?>">
                    <?php echo $p['local'].' vs '.$p['visitante'].' ('.$p['fecha'].')'; ?>
                </option>
            <?php } ?>
        </select>

        Jugador:
        <select name="jugador_id" required>
            <?php while($j = $jugadores->fetch_assoc()) { ?>
                <option value="<?php echo $j['id']; ?>"><?php echo $j['nombre']; ?></option>
            <?php } ?>
        </select>

        Tipo de evento:
        <select name="tipo_evento" required>
            <option value="gol">Gol</option>
            <option value="asistencia">Asistencia</option>
            <option value="amarilla">Tarjeta Amarilla</option>
            <option value="roja">Tarjeta Roja</option>
        </select>

        Minuto: <input type="number" name="minuto" min="0" required>
        <button type="submit" name="agregar">Agregar</button>
    </form>

    <h2>Lista de eventos</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Partido (Fecha)</th>
            <th>Jugador</th>
            <th>Tipo</th>
            <th>Minuto</th>
            <th>Acción</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['fecha']; ?></td>
            <td><?php echo $row['jugador']; ?></td>
            <td><?php echo $row['tipo_evento']; ?></td>
            <td><?php echo $row['minuto']; ?></td>
            <td><a href="eventos.php?borrar=<?php echo $row['id']; ?>">Borrar</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>