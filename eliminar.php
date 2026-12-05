<?php
// eliminar.php
// La D del CRUD. Solo acepta POST (desde el formulario "Eliminar" de listar.php).
// La confirmación de app.js es una ayuda para el usuario; aquí el servidor vuelve a
// comprobar el método y el id antes de borrar.

require_once 'validar.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: listar.php');
    exit;
}

$id = idValido($_POST['id'] ?? '');
if ($id === false) {
    header('Location: listar.php?msg=noexiste');
    exit;
}

require 'conexion.php';
if ($pdo === null) {
    header('Location: listar.php?msg=error');
    exit;
}

try {
    $consulta = $pdo->prepare('DELETE FROM cotizaciones WHERE id = :id');
    $consulta->execute([':id' => $id]);
    // rowCount() dice cuántas filas se borraron: 0 significa que el id no existía.
    $resultado = $consulta->rowCount() > 0 ? 'eliminado' : 'noexiste';
} catch (PDOException $e) {
    error_log('Error al eliminar cotización: ' . $e->getMessage());
    $resultado = 'error';
}

header('Location: listar.php?msg=' . $resultado);
exit;
