<?php
try {
    $pdo = new PDO('sqlite:' . __DIR__ . '/notas.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE TABLE IF NOT EXISTS notas (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titulo TEXT NOT NULL,
        contenido TEXT NOT NULL,
        color TEXT NOT NULL DEFAULT 'amarillo',
        completada INTEGER NOT NULL DEFAULT 0,
        fecha TEXT NOT NULL
    )");
} catch (PDOException $e) {
    die("Error de base de datos: " . $e->getMessage());
}
?>
