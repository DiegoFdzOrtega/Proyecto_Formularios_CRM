<?php
$db = new SQLite3('recortables.db');

// 1. Validar y limpiar el ID de entrada
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// 2. Consulta segura usando bindValue
$stmt = $db->prepare("
    SELECT 
        productos.titulo AS tituloproducto,
        categorias.titulo AS categoriaproducto,
        productos.imagen AS imagenproducto,
        productos.descripcion AS descripcionproducto
    FROM productos
    LEFT JOIN categorias ON productos.categoria = categorias.Identificador
    WHERE productos.Identificador = :id
");
$stmt->bindValue(':id', $id, SQLITE3_INTEGER);
$resultado = $stmt->execute();
$fila = $resultado->fetchArray(SQLITE3_ASSOC);

// Si el producto no existe, redirigir al catálogo
if (!$fila) {
    header("Location: catalogo.php");
    exit;
}

$titulo = $fila['tituloproducto'];
$categoria = $fila['categoriaproducto'];
$imagen = $fila['imagenproducto'];

// Configuración SEO
$SEO = [
  "title" => $titulo . " – Para imprimir | recortabl.es",
  "description" => "Descarga el recortable de $titulo. Ideal para actividades escolares.",
  "og_type" => "product",
  "image" => $imagen
];

include "inc/cabecera.php";
?>

<section class="product">
    <div class="card">
        <img src="<?= $imagen ?>" alt="<?= $titulo ?>" style="width:100%; border-radius:15px;">
        <div style="margin-top:20px; display:flex; gap:10px;">
            <img src="<?= $imagen ?>" style="width:70px; height:70px; border-radius:10px; opacity:0.5;">
            <img src="<?= $imagen ?>" style="width:70px; height:70px; border-radius:10px; opacity:0.5;">
        </div>
    </div>

    <div class="card">
        <div class="meta-row" style="margin-bottom:15px;">
            <span class="pill"><?= $categoria ?></span>
            <span class="pill">Dificultad: Media</span>
        </div>
        
        <h1 style="font-size:2.5rem; margin-bottom:10px;"><?= $titulo ?></h1>
        <p style="color:#666; margin-bottom:25px;"><?= $fila['descripcionproducto'] ?></p>

        <div class="actions" style="margin-bottom:30px;">
            <a href="descarga.php?id=<?= $id ?>" class="btn primary">Descargar PDF Gratis</a>
        </div>

        <div style="background:#f9f9f9; padding:20px; border-radius:15px;">
            <h4 style="margin-bottom:10px;">📦 ¿Qué incluye?</h4>
            <ul style="list-style:none; font-size:0.9rem;">
                <li>✅ Plantilla a todo color</li>
                <li>✅ Instrucciones de montaje</li>
                <li>✅ Formato PDF listo para A4</li>
            </ul>
        </div>
    </div>
</section>

<section style="padding: 20px 5%;">
    <h2 class="title">También te puede gustar</h2>
    <div class="grid">
        <?php
        // Recomendados aleatorios
        $recomendados = $db->query("SELECT Identificador, titulo, imagen FROM productos WHERE Identificador != $id ORDER BY RANDOM() LIMIT 4");
        while ($rec = $recomendados->fetchArray(SQLITE3_ASSOC)) {
            echo "
            <article>
                <img src='{$rec['imagen']}' alt='{$rec['titulo']}'>
                <div class='card-body'>
                    <p class='card-title'>{$rec['titulo']}</p>
                    <a href='producto.php?id={$rec['Identificador']}' class='btn primary' style='padding:8px 15px; font-size:0.8rem;'>Ver más</a>
                </div>
            </article>";
        }
        ?>
    </div>
</section>

<?php include "inc/piedepagina.php"; ?>