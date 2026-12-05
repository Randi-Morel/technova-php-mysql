<?php
// encabezado.php
// Parte superior común de las páginas internas (guardar, listar, editar).
// Antes de incluirlo, cada página define $titulo.
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechNova - <?= htmlspecialchars($titulo) ?></title>
  <link rel="stylesheet" href="estilos.css">
  <script src="app.js" defer></script>
</head>
<body>
  <div class="contenedor">

    <header class="encabezado">
      <div class="barra">
        <div class="logo">[ ] TechNova</div>
        <nav>
          <ul class="menu">
            <li><a href="index.php#inicio">Inicio</a></li>
            <li><a href="index.php#servicios">Servicios</a></li>
            <li><a href="index.php#contacto">Contacto</a></li>
            <li><a href="listar.php">Cotizaciones</a></li>
          </ul>
        </nav>
      </div>
    </header>
