<?php
// formulario.php
// Campos del formulario de cotización. Lo incluyen index.php (crear) y editar.php (editar).
// Antes de incluirlo, la página define $datos con: nombre, correo, servicio y descripcion.
require_once 'validar.php'; // trae la lista SERVICIOS
?>
<!-- Aquí app.js muestra los errores de la validación con JavaScript (Actividad C) -->
<div id="errores-js" class="mensaje error" role="alert" hidden></div>

<div class="campo">
  <label for="nombre">Nombre completo</label>
  <input type="text" id="nombre" name="nombre" maxlength="100" required
         value="<?= htmlspecialchars($datos['nombre']) ?>">
</div>

<div class="campo">
  <label for="correo">Correo electrónico</label>
  <input type="email" id="correo" name="correo" maxlength="150" required
         value="<?= htmlspecialchars($datos['correo']) ?>">
</div>

<div class="campo">
  <label for="servicio">Servicio requerido</label>
  <select id="servicio" name="servicio" required>
    <option value="">Seleccione un servicio</option>
    <?php foreach (SERVICIOS as $opcion): ?>
      <option value="<?= htmlspecialchars($opcion) ?>" <?= $datos['servicio'] === $opcion ? 'selected' : '' ?>>
        <?= htmlspecialchars($opcion) ?>
      </option>
    <?php endforeach; ?>
  </select>
</div>

<div class="campo">
  <label for="descripcion">Descripción del proyecto</label>
  <textarea id="descripcion" name="descripcion" maxlength="2000" required><?= htmlspecialchars($datos['descripcion']) ?></textarea>
</div>
