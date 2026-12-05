// app.js - Tres mejoras con JavaScript para el CRUD de TechNova.
// Se carga con "defer": se ejecuta cuando el HTML ya está listo.
// Cada bloque revisa primero si los elementos existen, porque el mismo archivo
// se usa en todas las páginas (index, listar, editar...).


// ============================================================
// Actividad A · Buscador en tiempo real (listar.php)
// ============================================================
const buscador = document.getElementById('buscador');

if (buscador) {
  const filas = document.querySelectorAll('#tabla-registros tbody tr.fila-registro');
  const sinResultados = document.getElementById('sin-resultados');
  const contador = document.getElementById('contador');

  // Pasa a minúsculas y quita tildes, para que "jose" encuentre "José".
  function normalizar(texto) {
    return texto.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
  }

  function filtrarFilas() {
    const busqueda = normalizar(buscador.value.trim());
    let visibles = 0;

    filas.forEach(function (fila) {
      // Se busca en todas las celdas menos la última (la de los botones).
      const celdas = Array.from(fila.cells).slice(0, -1);
      const contenido = normalizar(celdas.map(celda => celda.textContent).join(' '));
      const coincide = contenido.includes(busqueda); // texto vacío = coinciden todas

      fila.hidden = !coincide;
      if (coincide) visibles++;
    });

    sinResultados.hidden = visibles > 0 || filas.length === 0;
    contador.textContent = 'Mostrando ' + visibles + ' de ' + filas.length + ' registros';
  }

  // "input" se dispara con cada tecla, al pegar y al borrar: no hace falta recargar la página.
  buscador.addEventListener('input', filtrarFilas);
  filtrarFilas();
}


// ============================================================
// Actividad B · Confirmación de eliminación (listar.php)
// ============================================================
document.querySelectorAll('.form-eliminar').forEach(function (formulario) {
  formulario.addEventListener('submit', function (event) {
    const confirmado = window.confirm('¿Desea eliminar este registro?');

    if (!confirmado) {
      event.preventDefault(); // Canceló: el formulario no se envía y no se borra nada.
    }
    // Si aceptó, el formulario sigue su camino normal: POST a eliminar.php.
  });
});


// ============================================================
// Actividad C · Validación sencilla de formulario (index.php y editar.php)
// ============================================================
const formRegistro = document.querySelector('.form-registro');

if (formRegistro) {
  const cajaErrores = document.getElementById('errores-js');
  const campoNombre = document.getElementById('nombre');
  const campoCorreo = document.getElementById('correo');

  // Correo razonable: algo@algo.algo (sin espacios y con al menos 2 letras al final).
  const patronCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

  formRegistro.addEventListener('submit', function (event) {
    const errores = [];

    // Quitar las marcas rojas de un intento anterior.
    campoNombre.classList.remove('campo-invalido');
    campoCorreo.classList.remove('campo-invalido');

    if (campoNombre.value.trim() === '') {
      errores.push('Escriba su nombre completo.');
      campoNombre.classList.add('campo-invalido');
    }

    if (!patronCorreo.test(campoCorreo.value.trim())) {
      errores.push('Escriba un correo válido, por ejemplo: nombre@empresa.com');
      campoCorreo.classList.add('campo-invalido');
    }

    if (errores.length > 0) {
      event.preventDefault(); // Hay errores: no se envía a PHP.
      mostrarErrores(errores);
    } else {
      cajaErrores.hidden = true; // Todo bien: el formulario se envía y PHP vuelve a validar.
    }
  });

  function mostrarErrores(errores) {
    const lista = document.createElement('ul');
    errores.forEach(function (texto) {
      const elemento = document.createElement('li');
      elemento.textContent = texto;
      lista.appendChild(elemento);
    });

    cajaErrores.replaceChildren(lista);
    cajaErrores.hidden = false;
    formRegistro.querySelector('.campo-invalido').focus();
  }
}
