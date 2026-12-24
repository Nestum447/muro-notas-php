<?php
require 'db.php';

// Crear nueva nota (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $titulo    = trim($_POST['titulo']);
    $contenido = trim($_POST['contenido']);
    $color     = $_POST['color'] ?? 'amarillo';
    $fecha     = date('d/m/Y H:i');

    if ($titulo !== '' && $contenido !== '') {
        $stmt = $pdo->prepare("INSERT INTO notas (titulo, contenido, color, fecha) VALUES (?, ?, ?, ?)");
        $stmt->execute([$titulo, $contenido, $color, $fecha]);
    }
}

// Cambiar estado Pendiente / Hecho (GET)
if (isset($_GET['toggle'])) {
    $id = (int)$_GET['toggle'];
    $stmt = $pdo->prepare("UPDATE notas SET completada = 1 - completada WHERE id = ?");
    $stmt->execute([$id]);
}

// Eliminar nota (GET)
if (isset($_GET['borrar'])) {
    $id = (int)$_GET['borrar'];
    $stmt = $pdo->prepare("DELETE FROM notas WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
?>
