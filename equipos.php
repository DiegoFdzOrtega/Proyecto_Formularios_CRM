<?php include 'conexion.php'; ?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <h1>Gestión de Torneos de Fútbol</h1>

    <nav>
        <a href="index.php">Inicio</a> |
        <a href="equipos.php">Equipos</a> |
        <a href="jugadores.php">Jugadores</a> |
        <a href="partidos.php">Partidos</a> |
        <a href="eventos.php">Eventos</a> |
        <a href="estadisticas.php">Estadísticas</a>
    </nav>

    <div class="contenido">

        <h2>➕ Añadir nuevo equipo</h2>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del equipo" required>
            <button type="submit" name="agregar">Agregar</button>
        </form>

        <hr>

        <h2>🏆 Equipos Registrados</h2>

        <?php
        // Agregar equipo
        if (isset($_POST['agregar'])) {
            $nombre = $_POST['nombre'];
            $sql = "INSERT INTO equipos (nombre) VALUES ('$nombre')";
            $conn->query($sql);
            header("Location: equipos.php"); // refresca la página
        }

        // Eliminar equipo
        if (isset($_GET['eliminar'])) {
            $id = $_GET['eliminar'];
            $conn->query("DELETE FROM equipos WHERE id=$id");
            header("Location: equipos.php");
        }

        // Mostrar equipos
        $resultado = $conn->query("SELECT * FROM equipos");

        if ($resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                echo "<div class='equipo'>";
                echo "<h3>⚽ " . htmlspecialchars($fila['nombre']) . "</h3>";
                echo "<a href='?eliminar=" . $fila['id'] . "' class='btn-eliminar'>Eliminar</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No hay equipos registrados aún.</p>";
        }

        $conn->close();
        ?>

    </div>
</body>
</html>
