<?php
require_once __DIR__ . '/validaciones.php';

function generarTokenCSRF()
{

    // Si la sesión aún no tiene token, creamos uno aleatorio
    if (empty($_SESSION['tokenCSRF'])) {
        $_SESSION['tokenCSRF'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['tokenCSRF'];
} // Fin generarTokenCSRF()

function comprobarMetodo()
{

    // Solo aceptamos peticiones POST que traigan una orden
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['orden'])) {
        http_response_code(400);
        echo json_encode([
            'error' => 'Petición no válida.'
        ]);
        exit;
    }
} // Fin comprobarMetodo()

function comprobarToken()
{

    // El token viaja en la cabecera X-CSRF-Token
    $tokenRecibido = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

    // No cambiamos el código de respuesta para que el navegador pueda mostrar el mensaje
    if (empty($_SESSION['tokenCSRF']) || !hash_equals($_SESSION['tokenCSRF'], $tokenRecibido)) {
        echo json_encode([
            'error' => 'La página ha caducado. Recárgala e inténtalo de nuevo.',
            'error_tecnico' => 'Token CSRF incorrecto o inexistente.'
        ]);
        exit;
    }
} // Fin comprobarToken()

function comprobarPeticion()
{

    comprobarMetodo();
    comprobarToken();
} // Fin comprobarPeticion()

function comprobarSesion()
{

    comprobarMetodo();

    // Si no hay un usuario con sesión iniciada, no se ejecuta nada más
    if (!isset($_SESSION['idUsuario'])) {
        echo json_encode([
            'error' => 'Tu sesión ha caducado. Vuelve a iniciar sesión.',
            'error_tecnico' => 'No hay ningún usuario con sesión iniciada.'
        ]);
        exit;
    }

    comprobarToken();
} // Fin comprobarSesion()