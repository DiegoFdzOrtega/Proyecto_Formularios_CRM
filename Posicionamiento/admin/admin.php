<?php
session_start();
// Seguridad: solo admin (suponiendo id=1 o un flag)
if (!isset($_SESSION['user']) || $_SESSION['user']['id'] != 1) {
    header("Location: login.php");
    exit;
}

$db = new SQLite3('recortables.db');
$mensaje = "";

// Lógica de borrado rápida
if (isset($_GET['borrar'])) {
    $stmt = $db->prepare("DELETE FROM productos WHERE Identificador = :id");
    $stmt->bindValue(':id', $_GET['borrar'], SQLITE3_INTEGER);
    $stmt->execute();
    $mensaje = "Producto eliminado correctamente.";
}

include "inc/cabecera.php";
?>

<section style="padding: 40px 5%;">
    <div class="card" style="padding: 30px; background: white; margin-bottom: 30px;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <h1 style="margin:0;">Panel de Administración</h1>
            <a href="logout.php" class="btn secondary" style="font-size: 0.8rem;">Cerrar Sesión</a>
        </div>
        <?php if ($mensaje): ?>
            <p style="background: #d4edda; color: #155724; padding: 15px; border-radius: 10px; margin-top: 20px;"><?= $mensaje ?></p>
        <?php endif; ?>
    </div>

    <div class="grid">
        <article style="background: #f0f4f8; border: 2px dashed #cbd5e0;">
            <div class="card-body">
                <h3 style="margin-bottom: 20px;">➕ Nuevo Recortable</h3>
                <form action="admin_add.php" method="post" enctype="multipart/form-data">
                    <input type="text" name="titulo" placeholder="Título del producto" required style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ddd;">
                    <select name="categoria" style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px;">
                        <?php
                        $cats = $db->query("SELECT * FROM categorias");
                        while($c = $cats->fetchArray()) echo "<option value='{$c['Identificador']}'>{$c['titulo']}</option>";
                        ?>
                    </select>
                    <textarea name="descripcion" placeholder="Descripción..." style="width:100%; padding:10px; margin-bottom:10px; border-radius:8px; border:1px solid #ddd; height:80px;"></textarea>
                    <button type="submit" class="btn primary" style="width:100%;">Publicar Recortable</button>
                </form>
            </div>
        </article>

        <?php
        $res = $db->query("SELECT p.*, c.titulo as cat FROM productos p LEFT JOIN categorias c ON p.categoria = c.Identificador ORDER BY p.Identificador DESC");
        while ($p = $res->fetchArray(SQLITE3_ASSOC)):
        ?>
        <article>
            <img src="<?= $p['imagen'] ?>" alt="">
            <div class="card-body">
                <span class="pill"><?= $p['cat'] ?></span>
                <p class="card-title" style="font-size: 1rem; margin: 10px 0;"><?= $p['titulo'] ?></p>
                <div style="display: flex; gap: 10px;">
                    <a href="producto.php?id=<?= $p['Identificador'] ?>" class="btn" style="background:#eee; flex:1; text-align:center; padding:5px; font-size:0.8rem;">Ver</a>
                    <a href="?borrar=<?= $p['Identificador'] ?>" class="btn" onclick="return confirm('¿Seguro?')" style="background:#fff5f5; color:#c53030; flex:1; text-align:center; padding:5px; font-size:0.8rem;">Borrar</a>
                </div>
            </div>
        </article>
        <?php endwhile; ?>
    </div>
</section>

<?php include "inc/piedepagina.php"; ?>