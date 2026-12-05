<?php
// listar.php
// Muestra todas las cotizaciones (la R del CRUD), con el buscador y los botones Editar / Eliminar.

require 'conexion.php';

$registros = [];
$errorBD = false;

if ($pdo === null) {
    $errorBD = true;
} else {
    try {
        $registros = $pdo->query(
            'SELECT id, nombre, correo, servicio, descripcion, fecha_registro
             FROM cotizaciones ORDER BY id DESC'
        )->fetchAll();
    } catch (PDOException $e) {
        error_log('Error al consultar cotizaciones: ' . $e->getMessage());
        $errorBD = true;
    }
}

// Mensaje que llega desde editar.php o eliminar.php (listar.php?msg=...).
// Solo se muestran textos fijos de esta lista; nunca se imprime lo que venga en la URL.
$mensajes = [
    'actualizado' => ['exito', 'La cotización se actualizó correctamente.'],
    'eliminado'   => ['exito', 'La cotización se eliminó correctamente.'],
    'noexiste'    => ['error', 'El registro no existe o ya fue eliminado.'],
    'error'       => ['error', 'No se pudo completar la operación. Intente nuevamente.'],
];
$clave = is_string($_GET['msg'] ?? null) ? $_GET['msg'] : '';
$mensaje = $mensajes[$clave] ?? null;

$titulo = 'Cotizaciones registradas';
require 'encabezado.php';
?>

    <main class="seccion">
      <h2>COTIZACIONES REGISTRADAS</h2>

      <?php if ($mensaje): ?>
        <div class="mensaje <?= $mensaje[0] ?>"><?= htmlspecialchars($mensaje[1]) ?></div>
      <?php endif; ?>

      <?php if ($errorBD): ?>
        <div class="mensaje error">No fue posible cargar las cotizaciones. Intente más tarde.</div>
      <?php else: ?>

        <!-- Actividad A: buscador en tiempo real (lo controla app.js) -->
        <div class="herramientas">
          <div class="campo">
            <label for="buscador">Buscar cotización</label>
            <input type="search" id="buscador" placeholder="Nombre, correo, servicio o descripción..."
                   autocomplete="off">
          </div>
          <a class="boton" href="index.php#contacto">+ NUEVA COTIZACIÓN</a>
        </div>

        <div class="tabla-contenedor">
          <table class="tabla" id="tabla-registros">
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Servicio</th>
                <th>Descripción</th>
                <th>Fecha de registro</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($registros as $fila): ?>
                <tr class="fila-registro">
                  <td><?= (int) $fila['id'] ?></td>
                  <td><?= htmlspecialchars($fila['nombre']) ?></td>
                  <td><?= htmlspecialchars($fila['correo']) ?></td>
                  <td><?= htmlspecialchars($fila['servicio']) ?></td>
                  <td class="texto-largo"><?= nl2br(htmlspecialchars($fila['descripcion'])) ?></td>
                  <td class="sin-salto"><?= date('d/m/Y H:i', strtotime($fila['fecha_registro'])) ?></td>
                  <td>
                    <div class="acciones">
                      <a class="boton-peq" href="editar.php?id=<?= (int) $fila['id'] ?>">Editar</a>

                      <!-- Actividad B: app.js pide confirmación antes de enviar este formulario -->
                      <form class="form-eliminar" action="eliminar.php" method="POST">
                        <input type="hidden" name="id" value="<?= (int) $fila['id'] ?>">
                        <button type="submit" class="boton-peq peligro">Eliminar</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>

              <?php if (empty($registros)): ?>
                <tr><td colspan="7" class="sin-resultados">Todavía no hay cotizaciones registradas.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <p id="sin-resultados" class="sin-resultados" hidden>Ninguna cotización coincide con la búsqueda.</p>
        <p id="contador" class="contador"></p>

      <?php endif; ?>
    </main>

<?php require 'pie.php'; ?>
