# TechNova · CRUD con PHP y MySQL

UTESA · Diseño y Programación de Páginas Web

Sitio de TechNova con formulario de cotizaciones guardado en MySQL (PDO y consultas
preparadas), listado, edición y eliminación de registros, y mejoras con JavaScript
(buscador en tiempo real, confirmación al eliminar y validación del formulario).

- Base de datos: `technova`
- Tabla: `cotizaciones`
- Sin frameworks: PHP, MySQL, HTML, CSS y JavaScript puros.

Contenido de este README:

1. Práctica 1: guardar formularios en MySQL
2. Práctica 2: tres mejoras con JavaScript para el CRUD
3. Práctica 3: listar los registros (`listar.php`)

# Práctica 1: guardar formularios en MySQL

## Cómo ejecutarla en XAMPP

1. Descarga este repositorio (botón **Code → Download ZIP**) y pon sus archivos en una carpeta
   `C:\xampp\htdocs\technova` (o clónalo ahí con `git clone`).
2. Abre el panel de XAMPP e inicia **Apache** y **MySQL**.
3. Entra a `http://localhost/phpmyadmin`, abre la pestaña **SQL**, pega el contenido de
   `base_de_datos.sql` y pulsa **Continuar**. Eso crea la base de datos y la tabla.
4. Abre `http://localhost/technova/`.
   No abras el archivo con doble clic: PHP solo se ejecuta a través del servidor.
5. Envía el formulario y revisa la tabla en phpMyAdmin.

`conexion.php` usa los valores por defecto de XAMPP (usuario `root`, sin contraseña).
Si tu MySQL tiene otra clave, cámbiala en ese archivo.

## Pruebas obligatorias

| Prueba | Cómo hacerla | Resultado esperado |
|--------|--------------|--------------------|
| Formulario completo | Llenar todos los campos y enviar | Mensaje verde y un registro nuevo en la tabla |
| Campos vacíos | En el navegador, clic derecho → Inspeccionar, quitar `required` de un campo y enviar vacío | Mensaje rojo con los campos faltantes; no se guarda nada |
| Formato del correo | Quitar `type="email"` con el inspector y escribir `abc` como correo | "El correo electrónico no tiene un formato válido." |
| Dos registros | Enviar dos formularios distintos | Dos filas con `id` consecutivos en phpMyAdmin |

## Conceptos que hay que explicar

- **POST**: método HTTP con el que el navegador envía los datos del formulario dentro del
  cuerpo de la petición (no se ven en la URL, a diferencia de GET). Se usa cuando la
  petición va a guardar o modificar información.
- **name**: atributo de cada control que le pone nombre al dato enviado. PHP lo lee con
  esa misma clave: `<input name="correo">` llega como `$_POST['correo']`. Un control sin
  `name` no se envía. (`id` solo sirve para el `label`, CSS y JavaScript.)
- **conexion.php**: abre la conexión con MySQL mediante PDO (servidor, base de datos,
  usuario y clave) y la deja en la variable `$pdo`. Está separado para reutilizarlo y
  tener las credenciales en un solo lugar. Si falla, registra el detalle en el log del
  servidor y no lo muestra en pantalla.
- **guardar.php**: es el `action` del formulario. Comprueba que la solicitud sea POST,
  recibe los datos de `$_POST`, los valida, ejecuta la inserción y muestra un mensaje de
  éxito o de error.
- **INSERT**: sentencia SQL que agrega una fila nueva a una tabla. Aquí se ejecuta como
  **consulta preparada**: el SQL lleva marcadores (`:nombre`, `:correo`…) y los valores se
  envían aparte con `execute()`, así lo que escribe el usuario nunca se interpreta como
  SQL (evita la inyección SQL).

## Notas

- `required`, `type="email"`, `min`, etc. ayudan en el navegador, pero cualquiera puede
  saltárselos; por eso `guardar.php` repite toda la validación en el servidor.
- Al mostrar datos del usuario en la página de resultado se usa `htmlspecialchars()` para
  que no se interpreten como HTML.
- `fecha_registro` se llena con `NOW()` al momento de insertar.

---

# Práctica 2: tres mejoras con JavaScript para el CRUD

La práctica anterior solo guardaba registros, así que primero se completó el CRUD y
después se agregaron las tres mejoras. El proyecto ahora tiene:

| Archivo | Para qué sirve |
|---------|----------------|
| `index.php` | Página principal con el formulario de creación |
| `guardar.php` | Crear: valida en PHP e inserta (`INSERT`) |
| `listar.php` | Leer: tabla con todos los registros, buscador y botones Editar / Eliminar |
| `editar.php` | Editar: GET muestra el formulario lleno, POST valida y ejecuta `UPDATE` |
| `eliminar.php` | Eliminar: solo acepta POST, valida el id y ejecuta `DELETE` |
| `validar.php` | Reglas de validación en PHP, usadas al crear y al editar |
| `formulario.php` | Campos del formulario, compartidos por `index.php` y `editar.php` |
| `encabezado.php` / `pie.php` | Encabezado y pie comunes de las páginas internas |
| `app.js` | Las tres mejoras con JavaScript |

No hace falta cambiar la base de datos: se usa la misma tabla de la práctica anterior.

## Actividad A · Buscador en tiempo real

- **Dónde:** `listar.php` (campo `#buscador`, tabla `#tabla-registros`) y el bloque A de `app.js`.
- **Cómo funciona:** el evento `input` se dispara con cada tecla. `filtrarFilas()` recorre cada
  `tr.fila-registro`, junta el texto de sus celdas (menos la de botones) y lo compara con lo
  escrito usando `includes()`. Si no coincide, pone `fila.hidden = true`. Con el campo vacío,
  `includes('')` es verdadero y todas las filas reaparecen.
- **Extra:** `normalizar()` pasa a minúsculas y quita tildes (`"jose"` encuentra `"José"`).
  Se muestra "Mostrando X de Y registros" y un aviso cuando no hay coincidencias.

## Actividad B · Confirmación de eliminación

- **Dónde:** cada fila de `listar.php` tiene un `<form class="form-eliminar" method="POST">`
  con el id oculto; el bloque B de `app.js` le agrega el evento `submit`.
- **Cómo funciona:** `window.confirm('¿Desea eliminar este registro?')` devuelve `true` o `false`.
  Si es `false`, `event.preventDefault()` cancela el envío y no se borra nada. Si es `true`,
  el formulario sigue normal y llega por POST a `eliminar.php`.
- **Servidor:** `eliminar.php` rechaza GET, valida que el id sea un entero positivo y usa un
  `DELETE` preparado. La confirmación no reemplaza estas comprobaciones.

## Actividad C · Validación sencilla de formulario

- **Dónde:** el formulario tiene la clase `form-registro` (en `index.php` y `editar.php`) y
  un `<div id="errores-js">` vacío donde se muestran los mensajes; la lógica está en el bloque C de `app.js`.
- **Qué valida:** nombre no vacío (`trim() === ''`) y correo con formato razonable
  (`/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/`, o sea algo@algo.algo).
- **Si falla:** `event.preventDefault()`, se listan los errores y los campos se marcan en rojo.
  **Si pasa:** el formulario se envía y PHP vuelve a validar todo (`validar.php`).

## Cómo demostrar cada punto

1. **CRUD original:** crea un registro en `index.php`, míralo en el listado, edítalo con
   "Editar" y bórralo con "Eliminar".
2. **Buscador:** en el listado escribe parte de un nombre; las demás filas se ocultan sin recargar.
   Borra el texto y reaparecen todas.
3. **Cancelar no elimina:** pulsa "Eliminar" y luego "Cancelar"; la fila sigue ahí.
4. **Validación JS:** el atributo `required` del navegador frena los campos totalmente vacíos
   antes que JavaScript. Para ver el mensaje de JavaScript escribe:
   - un nombre con solo espacios (`   `), o
   - un correo como `ana@correo` (el navegador lo acepta, JavaScript no).
5. **Validación PHP conservada:** en F12 → Fuentes, desactiva JavaScript (o quita el `<script>`)
   y envía datos malos: PHP los rechaza igual.
6. **Consola:** abre F12 → Consola y verifica que no haya errores rojos.

## Cambios que el profesor podría pedir en la defensa

| Pedido | Dónde se cambia |
|--------|-----------------|
| Texto de la confirmación | `window.confirm('...')` en el bloque B de `app.js` |
| Texto de un error de JS | `errores.push('...')` en el bloque C de `app.js` |
| Buscar solo por nombre | En `filtrarFilas()`, usar `fila.cells[1].textContent` en vez de todas las celdas |
| Validar otro campo (ej. servicio) | Agregar un `if` en el bloque C usando `document.getElementById('servicio').value === ''` |
| Otro selector para los formularios | Cambiar la clase en el HTML y en `querySelectorAll('.form-eliminar')` / `querySelector('.form-registro')` |

---

# Práctica 3: listar los registros (`listar.php`)

Abre `http://localhost/technova/listar.php`, o pulsa **Cotizaciones** en el menú.

## Qué pide la práctica y dónde está

| Punto | Dónde se cumple |
|-------|-----------------|
| 1. Crear `listar.php` | `listar.php` |
| 2. Consultar con PHP todos los registros | Al inicio de `listar.php`: `$pdo->query('SELECT ... FROM cotizaciones ORDER BY id DESC')->fetchAll()` |
| 3. Tabla HTML con encabezados | `<table>` con `<thead>` (ID, Nombre, Correo, Servicio, Descripción, Fecha de registro, Acciones) y un `<tr>` por registro, generado con `foreach` |
| 4. Columna **Acciones** con Eliminar y Editar | Última columna: botón **Editar** (enlace a `editar.php?id=...`) y botón **Eliminar** (formulario POST a `eliminar.php`) |

## Explicación breve

`listar.php` incluye `conexion.php` para conectarse a la base de datos `technova`. Con
`SELECT` pide todas las filas de la tabla `cotizaciones`, de la más reciente a la más
antigua, y `fetchAll()` las guarda en el arreglo `$registros`. Después, en el HTML, un
`foreach` recorre ese arreglo y escribe una fila `<tr>` por cada cotización, con una celda
`<td>` por columna. Los textos se imprimen con `htmlspecialchars()` para que, si alguien
escribió HTML en el formulario, se vea como texto y no se ejecute. La fecha se muestra en
formato día/mes/año con `date('d/m/Y H:i', ...)`.

La columna **Acciones** tiene dos botones por fila. **Editar** lleva a `editar.php` con
el id del registro en la URL, donde el formulario aparece lleno con los datos actuales.
**Eliminar** es un pequeño formulario con el id oculto que se envía por POST a
`eliminar.php`; antes de enviarlo, JavaScript pregunta "¿Desea eliminar este registro?".

Si la tabla está vacía se muestra "Todavía no hay cotizaciones registradas", y si falla la
conexión aparece un mensaje de error sin mostrar detalles internos de la base de datos.
