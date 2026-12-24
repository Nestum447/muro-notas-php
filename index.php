<?php
require 'db.php';
$stmt = $pdo->query("SELECT * FROM notas ORDER BY completada ASC, id DESC");
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muro de Notas</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 20px;
            color: #1f2937;
        }
        .contenedor {
            max-width: 900px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 1.6rem;
        }
        .formulario {
            background: white;
            padding: 16px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            margin-bottom: 24px;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        input, textarea, select, button {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 15px;
            font-family: inherit;
        }
        textarea {
            resize: vertical;
            min-height: 70px;
        }
        button {
            background-color: #2563eb;
            color: white;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #1d4ed8;
        }
        .muro {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 16px;
        }
        .nota {
            padding: 16px;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.15s;
        }
        .nota:hover {
            transform: translateY(-2px);
        }
        .amarillo { background-color: #fef08a; }
        .azul     { background-color: #bae6fd; }
        .verde    { background-color: #bbf7d0; }
        .rosa     { background-color: #fbcfe8; }

        .nota.hecha {
            opacity: 0.65;
        }
        .nota.hecha h3, .nota.hecha p {
            text-decoration: line-through;
        }
        .nota h3 {
            margin: 0 0 8px 0;
            font-size: 1.1rem;
        }
        .nota p {
            margin: 0 0 14px 0;
            font-size: 0.95rem;
            white-space: pre-wrap;
            word-break: break-word;
        }
        .pie-nota {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid rgba(0,0,0,0.1);
            padding-top: 8px;
            font-size: 12px;
        }
        .acciones a {
            text-decoration: none;
            font-weight: bold;
            margin-left: 8px;
            padding: 4px 8px;
            border-radius: 4px;
            background: rgba(255,255,255,0.6);
            color: #111827;
        }
        .acciones a.borrar {
            color: #dc2626;
        }
        .vacio {
            text-align: center;
            color: #6b7280;
            grid-column: 1 / -1;
            padding: 30px;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>Muro de Notas</h1>

        <form class="formulario" action="acciones.php" method="POST">
            <input type="text" name="titulo" placeholder="Título de la nota" required>
            <textarea name="contenido" placeholder="Escribe aquí tu idea o recordatorio..." required></textarea>
            <select name="color">
                <option value="amarillo">Color: Amarillo</option>
                <option value="azul">Color: Azul</option>
                <option value="verde">Color: Verde</option>
                <option value="rosa">Color: Rosa</option>
            </select>
            <button type="submit" name="crear">Pegar Nota</button>
        </form>

        <div class="muro">
            <?php if (empty($notas)): ?>
                <div class="vacio">Aún no hay notas en el muro. ¡Crea la primera arriba!</div>
            <?php endif; ?>

            <?php foreach ($notas as $nota): ?>
                <div class="nota <?= htmlspecialchars($nota['color']) ?> <?= $nota['completada'] ? 'hecha' : '' ?>">
                    <div>
                        <h3><?= htmlspecialchars($nota['titulo']) ?></h3>
                        <p><?= htmlspecialchars($nota['contenido']) ?></p>
                    </div>
                    <div class="pie-nota">
                        <span><?= htmlspecialchars($nota['fecha']) ?></span>
                        <div class="acciones">
                            <a href="acciones.php?toggle=<?= $nota['id'] ?>" title="Marcar como hecha/pendiente">
                                <?= $nota['completada'] ? '↩' : '✓' ?>
                            </a>
                            <a href="acciones.php?borrar=<?= $nota['id'] ?>" class="borrar" title="Eliminar nota" onclick="return confirm('¿Borrar esta nota?')">✕</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
