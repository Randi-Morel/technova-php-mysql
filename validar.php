<?php
// validar.php
// Validación del lado del servidor. La usan guardar.php (crear) y editar.php (editar),
// así las reglas están en un solo lugar. La validación con JavaScript es solo una ayuda:
// esta es la que realmente protege la base de datos.

const SERVICIOS = ['Desarrollo web', 'Soporte técnico', 'Redes'];

// Devuelve el valor como texto sin espacios a los lados ('' si no llegó o no es texto).
function texto($valor): string
{
    return is_string($valor) ? trim($valor) : '';
}

// Recibe $_POST y devuelve [datos limpios, lista de errores].
function validarCotizacion(array $entrada): array
{
    $datos = [
        'nombre'      => texto($entrada['nombre'] ?? ''),
        'correo'      => texto($entrada['correo'] ?? ''),
        'servicio'    => texto($entrada['servicio'] ?? ''),
        'descripcion' => texto($entrada['descripcion'] ?? ''),
    ];
    $errores = [];

    if ($datos['nombre'] === '') {
        $errores[] = 'El nombre completo es obligatorio.';
    } elseif (mb_strlen($datos['nombre']) > 100) {
        $errores[] = 'El nombre no puede superar los 100 caracteres.';
    }

    if ($datos['correo'] === '') {
        $errores[] = 'El correo electrónico es obligatorio.';
    } elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El correo electrónico no tiene un formato válido.';
    } elseif (mb_strlen($datos['correo']) > 150) {
        $errores[] = 'El correo no puede superar los 150 caracteres.';
    }

    if ($datos['servicio'] === '') {
        $errores[] = 'Debe seleccionar un servicio.';
    } elseif (!in_array($datos['servicio'], SERVICIOS, true)) {
        $errores[] = 'El servicio seleccionado no es válido.';
    }

    if ($datos['descripcion'] === '') {
        $errores[] = 'La descripción del proyecto es obligatoria.';
    } elseif (mb_strlen($datos['descripcion']) > 2000) {
        $errores[] = 'La descripción no puede superar los 2000 caracteres.';
    }

    return [$datos, $errores];
}

// Convierte el id recibido en un entero positivo, o false si no es válido.
function idValido($valor)
{
    return filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
}
