<?php
// conexion.php
// Abre la conexión con MySQL usando PDO y la deja disponible en $pdo.
// Valores por defecto de XAMPP: usuario "root" sin contraseña.

$host     = 'localhost';
$base     = 'technova';
$usuario  = 'root';
$clave    = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$base;charset=utf8mb4",
        $usuario,
        $clave,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // los errores lanzan excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,                  // consultas preparadas reales
        ]
    );
} catch (PDOException $e) {
    // El detalle técnico va al log del servidor, nunca a la pantalla.
    error_log('Error de conexión: ' . $e->getMessage());
    $pdo = null;
}
