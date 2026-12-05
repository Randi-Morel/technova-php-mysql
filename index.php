<?php
// Datos vacíos para el formulario de creación (formulario.php los usa para los value).
$datos = ['nombre' => '', 'correo' => '', 'servicio' => '', 'descripcion' => ''];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechNova - Soluciones tecnológicas</title>
  <link rel="stylesheet" href="estilos.css">
  <script src="app.js" defer></script>
</head>
<body>
  <div class="contenedor">

    <header class="encabezado" id="inicio">
      <div class="barra">
        <div class="logo">[ ] TechNova</div>
        <nav>
          <ul class="menu">
            <li><a href="#inicio">Inicio</a></li>
            <li><a href="#servicios">Servicios</a></li>
            <li><a href="#contacto">Contacto</a></li>
            <li><a href="listar.php">Cotizaciones</a></li>
          </ul>
        </nav>
      </div>
      <div class="hero">
        <h1>SOLUCIONES TECNOLÓGICAS</h1>
        <p>Innovación para tu negocio</p>
      </div>
    </header>

    <main>
      <section class="seccion" id="servicios">
        <h2>NUESTROS SERVICIOS</h2>
        <div class="tarjetas">
          <article class="tarjeta">
            <div class="icono">[ + ]</div>
            <h3>DESARROLLO WEB</h3>
            <p>Sitios y aplicaciones</p>
          </article>
          <article class="tarjeta">
            <div class="icono">[ + ]</div>
            <h3>SOPORTE TÉCNICO</h3>
            <p>Asistencia empresarial</p>
          </article>
          <article class="tarjeta">
            <div class="icono">[ + ]</div>
            <h3>REDES</h3>
            <p>Conectividad segura</p>
          </article>
        </div>
      </section>

      <section class="seccion" id="contacto">
        <!-- method="POST": los datos viajan en el cuerpo de la petición.
             action="guardar.php": archivo del servidor que los recibe. -->
        <form class="formulario form-registro" action="guardar.php" method="POST">
          <h2>SOLICITA UNA COTIZACIÓN</h2>

          <?php require 'formulario.php'; ?>

          <button type="submit" class="boton">ENVIAR SOLICITUD</button>
        </form>
      </section>
    </main>

    <footer class="pie">
      2026 TechNova - Todos los derechos reservados
    </footer>

  </div>
</body>
</html>
