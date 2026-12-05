<?php
// editar.php
// La U del CRUD.
//   GET  editar.php?id=5  -> muestra el formulario con los datos actuales del registro.
//   POST editar.php       -> valida los cambios en el servidor y ejecuta un UPDATE preparado.

require_once 'validar.php';
require 'conexion.php';

if ($pdo === null) {
    header('Location: listar.php?msg=error');
    exit;
}

// Busca una cotización por id; devuelve el registro o false si no existe.
function buscarCotizacion(PDO $pdo, int $id)
{
    $consulta = $pdo->prepare('SELECT id, nombre, correo, servicio, descripcion FROM cotizaciones WHERE id = :id');
    $consulta->execute([':id' => $id]);
    return $consulta->fetch();
}

$errores = [];

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // El id viaja en un campo oculto del formulario.
        $id = idValido($_POST['id'] ?? '');
        if ($id === false || !buscarCotizacion($pdo, $id)) {
            header('Location: listar.php?msg=noexiste');
            exit;
        }

        // Misma validación que al crear (validar.php).
        [$datos, $errores] = validarCotizacion($_POST);

        if (empty($errores)) {
            $consulta = $pdo->prepare(
                'UPDATE cotizaciones
                 SET nombre = :nombre, correo = :correo, servicio = :servicio, descripcion = :descripcion
                 WHERE id = :id'
            );
            $consulta->execute([
                ':nombre'      => $datos['nombre'],
                ':correo'      => $datos['correo'],
                ':servicio'    => $datos['servicio'],
                ':descripcion' => $datos['descripcion'],
                ':id'          => $id,
            ]);
            header('Location: listar.php?msg=actualizado');
            exit;
        }
        // Si hay errores, se vuelve a mostrar el formulario con lo que escribió el usuario.
    } else {
        $id = idValido($_GET['id'] ?? '');
        $datos = $id === false ? false : buscarCotizacion($pdo, $id);
        if (!$datos) {
            header('Location: listar.php?msg=noexiste');
            exit;
        }
    }
} catch (PDOException $e) {
    error_log('Error al editar cotización: ' . $e->getMessage());
    header('Location: listar.php?msg=error');
    exit;
}

$titulo = 'Editar cotización';
require 'encabezado.php';
?>

    <main class="seccion">
      <form class="formulario form-registro" action="editar.php" method="POST">
        <h2>EDITAR COTIZACIÓN #<?= (int) $id ?></h2>

        <?php if ($errores): ?>
          <div class="mensaje error">
            <ul>
              <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <input type="hidden" name="id" value="<?= (int) $id ?>">

        <?php require 'formulario.php'; ?>

        <button type="submit" class="boton">GUARDAR CAMBIOS</button>
        <a class="enlace-secundario" href="listar.php">Cancelar y volver al listado</a>
      </form>
    </main>

<?php require 'pie.php'; ?>
