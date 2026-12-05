<?php
// guardar.php
// Recibe el formulario de cotización, valida los datos y los inserta en MySQL (la C del CRUD).

require_once 'validar.php';

// 1. Solo se aceptan solicitudes POST (si alguien abre guardar.php directo, vuelve al formulario).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// 2 y 3. Recibir los datos de $_POST (las claves son los atributos name) y validarlos en el servidor.
[$datos, $errores] = validarCotizacion($_POST);
$guardado = false;

// 4. Si todo es válido, conectar e insertar con una consulta preparada.
if (empty($errores)) {
    require 'conexion.php';

    if ($pdo === null) {
        $errores[] = 'No fue posible conectar con la base de datos. Intente más tarde.';
    } else {
        try {
            // Los :marcadores se sustituyen por los valores de forma segura:
            // nunca se concatena la entrada del usuario dentro del SQL.
            $sql = 'INSERT INTO cotizaciones (nombre, correo, servicio, descripcion, fecha_registro)
                    VALUES (:nombre, :correo, :servicio, :descripcion, NOW())';
            $consulta = $pdo->prepare($sql);
            $consulta->execute([
                ':nombre'      => $datos['nombre'],
                ':correo'      => $datos['correo'],
                ':servicio'    => $datos['servicio'],
                ':descripcion' => $datos['descripcion'],
            ]);
            $guardado = true;
        } catch (PDOException $e) {
            error_log('Error al guardar cotización: ' . $e->getMessage());
            $errores[] = 'Ocurrió un error al guardar la solicitud. Intente nuevamente.';
        }
    }
}

$titulo = 'Resultado de la solicitud';
require 'encabezado.php';
?>

    <main class="seccion">
      <?php if ($guardado): ?>
        <div class="mensaje exito">
          <h2>¡Solicitud enviada!</h2>
          <p>Gracias, <?= htmlspecialchars($datos['nombre']) ?>. Registramos tu solicitud de
             <strong><?= htmlspecialchars($datos['servicio']) ?></strong> y te contactaremos al correo
             <?= htmlspecialchars($datos['correo']) ?>.</p>
        </div>
      <?php else: ?>
        <div class="mensaje error">
          <h2>No se pudo guardar la solicitud</h2>
          <ul>
            <?php foreach ($errores as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <a class="boton" href="index.php#contacto">VOLVER AL FORMULARIO</a>
      <a class="enlace-secundario" href="listar.php">Ver cotizaciones registradas</a>
    </main>

<?php require 'pie.php'; ?>
