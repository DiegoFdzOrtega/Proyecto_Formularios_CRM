<?php 
session_start();
$db = new SQLite3('recortables.db');

$SEO = [
  "title" => "Recortables para imprimir | Juguetes de papel en PDF – recortabl.es",
  "description" => "Descarga, imprime y construye. La mayor colección de juguetes de papel educativos.",
  "og_type" => "website",
];

include "inc/cabecera.php"; 
?>

    <section id="heroe">
      <div class="hero">
        <div class="hero-inner">
          <div>
            <h3>Juguetes que cobran vida</h3>
            <h4>Descarga · Imprime · Recorta · Pega · Juega</h4>
            <div class="actions" style="margin-top:20px;">
              <a class="btn primary" href="catalogo.php">Explorar Catálogo</a>
              <a class="btn secondary" href="sobrenosotros.php">Nuestra Misión</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="categoriasprincipales" style="padding: 60px 5% 20px;">
      <h2 style="text-align:center; margin-bottom:40px; font-size:2rem;">Explora por Categorías</h2>
      <div class="contenedor">
        <?php
            $resultado = $db->query("SELECT * FROM categorias LIMIT 6");
            while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
        ?>
        <article style="text-align:center; padding:20px;">
            <a href="catalogo.php?cat=<?= $fila['Identificador'] ?>" style="text-decoration:none; color:inherit;">
                <img src="<?= $fila['imagen'] ?>" alt="<?= $fila['titulo'] ?>" style="height:120px; width:120px; border-radius:50%; margin-bottom:15px; object-fit:cover;">
                <p style="font-weight:700; font-size:1.1rem;"><?= $fila['titulo'] ?></p>
            </a>
        </article>
        <?php } ?>
      </div>
    </section>

    <section id="recortablesdestacados" style="padding: 40px 5%; background: #fff;">
      <h2 class="title" style="text-align:center; margin-bottom:40px;">Recortables Recientes</h2>
      <div class="grid">
        <?php
            // Traemos los últimos 4 productos añadidos
            $peticion = "
                SELECT productos.Identificador, productos.titulo, productos.imagen, categorias.titulo AS cat_nombre 
                FROM productos 
                LEFT JOIN categorias ON productos.categoria = categorias.Identificador 
                ORDER BY productos.Identificador DESC LIMIT 4";
            $resultado = $db->query($peticion);
            while ($prod = $resultado->fetchArray(SQLITE3_ASSOC)) {
        ?>
        <article>
          <img src="<?= $prod['imagen'] ?>" alt="<?= $prod['titulo'] ?>">
          <div class="card-body">
            <span class="pill" style="margin-bottom:10px;"><?= $prod['cat_nombre'] ?></span>
            <p class="card-title"><?= $prod['titulo'] ?></p>
            <p class="stars" style="color:var(--accent); margin-bottom:15px;">★★★★★</p>
            <a class="btn primary" href="producto.php?id=<?= $prod['Identificador'] ?>" style="width:100%; text-align:center; padding:10px;">Ver Detalles</a>
          </div>
        </article>
        <?php } ?>
      </div>
    </section>

    <section id="informacion" style="padding: 80px 5%; background: var(--light);">
      <div class="card" style="display:flex; align-items:center; gap:40px; padding:40px; border-radius:30px;">
        <div style="flex:1;">
          <h3 style="font-size:2rem; margin-bottom:20px; color:var(--primary);">Para familias y educación</h3>
          <p style="font-size:1.1rem; margin-bottom:10px;">✅ Manualidades que fomentan la psicomotricidad fina.</p>
          <p style="font-size:1.1rem; margin-bottom:10px;">✅ PDFs optimizados para impresoras domésticas.</p>
          <p style="font-size:1.1rem; margin-bottom:10px;">✅ Proyectos listos para el aula en un solo clic.</p>
        </div>
        <div class="info-art" style="flex:1; font-size:5rem; text-align:center;">
          👩‍🏫✂️🎨
        </div>
      </div>
    </section>
  
<?php include "inc/piedepagina.php"; ?>