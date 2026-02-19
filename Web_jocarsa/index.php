<!doctype html>
<html lang="es">
<head>
    <title>JOCARSA | Smart Suite</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        /* --- VARIABLES DE COLOR --- */
        :root {
            --bg-body: #f0f2f5;
            --bg-card: #ffffff;
            --text-main: #1a1a1a;
            --text-muted: #666666;
            --border: rgba(0,0,0,0.05);
            --btn-bg: #f8f9fa;
            --btn-text: #333;
        }

        /* Colores cuando el modo oscuro está activo */
        body.dark-mode {
            --bg-body: #0b0f19;
            --bg-card: #161d2f;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --border: rgba(255,255,255,0.05);
            --btn-bg: rgba(255,255,255,0.05);
            --btn-text: #fff;
        }

        * { box-sizing: border-box; transition: all 0.3s ease; }
        
        body { 
            margin: 0; padding: 40px 20px; 
            font-family: 'Inter', system-ui, sans-serif; 
            background: var(--bg-body); 
            color: var(--text-main);
        }

        /* --- CABECERA Y BOTÓN --- */
        header {
            max-width: 1200px; margin: 0 auto 40px;
            display: flex; justify-content: space-between; align-items: center;
        }

        #theme-toggle {
            padding: 10px 20px;
            border-radius: 50px;
            border: 1px solid var(--border);
            background: var(--bg-card);
            color: var(--text-main);
            cursor: pointer;
            font-weight: 600;
            font-size: 0.8rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        #theme-toggle:hover { transform: scale(1.05); }

        /* --- GRID Y TARJETAS --- */
        main {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
            max-width: 1200px;
            margin: 0 auto;
        }

        article {
            background: var(--bg-card);
            border-radius: 24px;
            padding: 30px;
            display: flex; flex-direction: column; align-items: center; text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid var(--border);
        }

        article:hover { transform: translateY(-8px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }

        .icon-box {
            width: 75px; height: 75px; border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 20px;
            background-image: linear-gradient(135deg, rgba(255,255,255,0.3), rgba(0,0,0,0.1));
        }

        article img { width: 40px; height: 40px; object-fit: contain; }

        article strong { font-size: 1.2rem; margin-bottom: 10px; display: block; }

        article em { 
            font-size: 0.9rem; font-style: normal; color: var(--text-muted); 
            line-height: 1.5; margin-bottom: 25px; flex-grow: 1;
        }

        article a {
            background: var(--btn-bg);
            color: var(--btn-text);
            text-decoration: none; padding: 12px; width: 100%;
            border-radius: 14px; font-size: 0.85rem; font-weight: 600;
            border: 1px solid var(--border);
        }

        article a:hover { background: var(--text-main); color: var(--bg-card); }
    </style>
</head>
<body class="dark-mode"> <header>
        <h1 style="margin:0; font-size:1.5rem;">JOCARSA</h1>
        <button id="theme-toggle">🌓 Cambiar Modo</button>
    </header>

    <main>
        <?php
        $archivo = "productos.xml";
        if (file_exists($archivo)) {
            $xml = @simplexml_load_file($archivo);
            if ($xml) {
                foreach ($xml->producto as $producto) {
                    $nombre = (string)$producto->nombre;
                    $color  = trim(str_replace("jocarsa |", "", $nombre));
                    if(empty($color)) { $color = "#64748b"; }

                    echo "<article>";
                    echo "  <div class='icon-box' style='background-color: $color;'>";
                    echo "      <img src='{$producto->logo}' alt='icon'>";
                    echo "  </div>";
                    echo "  <strong>$nombre</strong>";
                    echo "  <em>{$producto->descripcion}</em>";
                    if (!empty($producto->enlace)) {
                        echo "  <a href='{$producto->enlace}'>Ver Detalles</a>";
                    }
                    echo "</article>";
                }
            }
        }
        ?>
    </main>

    <script>
        const btn = document.getElementById('theme-toggle');
        const body = document.body;

        btn.addEventListener('click', () => {
            // Intercambia la clase dark-mode
            body.classList.toggle('dark-mode');
            
            // Cambia el texto del botón según el modo
            if(body.classList.contains('dark-mode')) {
                btn.innerText = "☀️ Modo Claro";
            } else {
                btn.innerText = "🌙 Modo Oscuro";
            }
        });
    </script>
</body>
</html>