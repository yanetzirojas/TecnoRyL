<?php

// Iniciar sesión para manejar tokens de seguridad
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) &&
                   $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax'
    ]);

    session_start();
}

// Conectar con la base de datos
require_once __DIR__ . "/db.php";


// Limpiar texto para mostrarlo en HTML
function limpiarTexto($dato) {

    return htmlspecialchars(
        trim((string)$dato),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


// Obtener datos enviados por POST
function obtenerPost($campo) {

    $dato = $_POST[$campo] ?? '';

    if (!is_string($dato)) {
        return '';
    }

    return trim($dato);
}


// Comprobar campos vacíos
function campoVacio($dato) {

    return trim((string)$dato) === '';
}


// Validar correo electrónico
function validarCorreo($correo) {

    return filter_var(
        trim((string)$correo),
        FILTER_VALIDATE_EMAIL
    );
}


// Validar longitud de texto
function validarLongitud($dato, $min, $max) {

    $longitud = mb_strlen(
        trim((string)$dato),
        'UTF-8'
    );

    return $longitud >= $min && $longitud <= $max;
}


// Generar token CSRF
function generarToken() {

    if (empty($_SESSION['token_seguridad'])) {

        $_SESSION['token_seguridad'] =
            bin2hex(random_bytes(32));
    }

    return $_SESSION['token_seguridad'];
}


// Verificar token CSRF
function verificarToken() {

    return isset(
        $_POST['token_seguridad'],
        $_SESSION['token_seguridad']
    ) &&
    is_string($_POST['token_seguridad']) &&
    hash_equals(
        $_SESSION['token_seguridad'],
        $_POST['token_seguridad']
    );
}


// Mensaje de error
function respuestaError($mensaje) {

    http_response_code(400);

    exit(limpiarTexto($mensaje));
}

?>