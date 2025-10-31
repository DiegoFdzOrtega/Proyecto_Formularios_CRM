<?php
include('conexion.php');

// Goles por jugador
$goles = $conn->query("
    SELECT j.nombre, COUNT(*) AS total
    FROM eventos e
    JOIN jugadores j ON e.jugador_id = j.id
    WHERE e.tipo_evento='gol'
    GROUP BY j.id
    ORDER BY total DESC
");

// Asistencias por jugador
$asistencias = $conn->query("
    SELECT j.nombre, COUNT(*) AS total
    FROM eventos e
    JOIN jugadores j ON e.jugador_id = j.id
    WHERE e.tipo_evento='asistencia'
    GROUP BY j.id
    ORDER BY total DESC
");

// Tarjetas amarillas por jugador
$amarillas = $conn->query("
    SELECT j.nombre, COUNT(*) AS total
    FROM eventos e
    JOIN jugadores j ON e.jugador_id = j.id
    WHERE e.tipo_evento='amarilla'
    GROUP BY j.id
    ORDER BY total DESC
");

// Tarjetas rojas por jugador
$rojas = $conn->query("
    SELECT j.nombre, COUNT(*) AS total
    FROM eventos e
    JOIN jugadores j ON e.jugador_id = j.id
    WHERE e.tipo_evento='roja'
    GROUP BY j.id
    ORDER BY total DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estadísticas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Estadísticas de Jugadores</h1>
    <a href="index.php">Volver al inicio</a>

    <h2>Goles</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr><th>Jugador</th><th>Goles</th></tr>
        <?php while($row = $goles->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['total']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Asistencias</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr><th>Jugador</th><th>Asistencias</th></tr>
        <?php while($row = $asistencias->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['total']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Tarjetas Amarillas</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr><th>Jugador</th><th>Amarillas</th></tr>
        <?php while($row = $amarillas->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['total']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <h2>Tarjetas Rojas</h2>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr><th>Jugador</th><th>Rojas</th></tr>
        <?php while($row = $rojas->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['nombre']; ?></td>
            <td><?php echo $row['total']; ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
