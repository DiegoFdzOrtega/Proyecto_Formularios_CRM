<?php
session_start();
$db = new SQLite3('recortables.db');

// Capturamos la categoría si existe en la URL
$cat_id = isset($_GET['cat']) ? (int)$_GET['cat'] : 0;

$SEO = [
  "title" => "Catálogo de Recortables | Imprime y Juega – recortabl.es",
  "description" => "Explora nuestra colección completa de recortables en PDF organizados por categorías.",
];

include "inc/cabecera.php";
?>

<section style="padding: 40px 5%;">
    <div style="text-align: center; margin-bottom: 50px;">
        <h1 class="title">Nuestro Catálogo</h1>
        <p class="sub">Busca entre todos nuestros diseños y encuentra tu próxima manualidad.</p>
    </div>

    <div style="display: flex; justify-content: center; gap: 10px; margin-bottom: 40px; flex-wrap: wrap;">
        <a href="catalogo.php" class="pill <?= ($cat_id == 0) ? 'active' : '' ?>" style="text-decoration:none; <?= ($cat_id == 0) ? 'background:var(--primary); color:white;' : '' ?>">Todos</a>
        <?php
        $cats = $db->query("SELECT * FROM categorias");
        while ($c = $cats->fetchArray(SQLITE3_ASSOC)) {
            $selected = ($cat_id == $c['Identificador']) ? 'background:var(--primary); color:white;' : '';
            echo "<a href='catalogo.php?cat={$c['Identificador']}' class='pill' style='text-decoration:none; $selected'>{$c['titulo']}</a>";
        }
        ?>
    </div>

    <div class="grid">
        <?php
        // Consulta segura con filtro
        if ($cat_id > 0) {
            $stmt = $db->prepare("SELECT * FROM productos WHERE categoria = :cat ORDER BY Identificador DESC");
            $stmt->bindValue(':cat', $cat_id, SQLITE3_INTEGER);
            $resultado = $stmt->execute();
        } else {
            $resultado = $db->query("SELECT * FROM productos ORDER BY Identificador DESC");
        }

        $hay_productos = false;
        while ($fila = $resultado->fetchArray(SQLITE3_ASSOC)) {
            $hay_productos = true;
        ?>
        <article>
            <img src="<?= $fila['imagen'] ?>" alt="<?= $fila['titulo'] ?>">
            <div class="card-body">
                <p class="card-title"><?= $fila['titulo'] ?></p>
                <p class="stars" style="color:var(--accent); font-size: 0.8rem; margin-bottom: 10px;">★★★★☆</p>
                <a href="producto.php?id=<?= $fila['Identificador'] ?>" class="btn primary" style="width:100%; text-align:center; padding:10px; font-size: 0.9rem;">Ver Recortable</a>
            </div>
        </article>
        <?php } 
        
        if (!$hay_productos) {
            echo "<p style='grid-column: 1/-1; text-align:center; padding: 50px; color: #666;'>No hay recortables en esta categoría todavía. ✂️</p>";
        }
        ?>
    </div>
</section>

<?php include "inc/piedepagina.php"; ?>