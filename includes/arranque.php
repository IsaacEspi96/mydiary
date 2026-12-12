<?php

// Los errores de PHP no se muestran en pantalla (estropearían las respuestas JSON), se guardan en un archivo
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// El log va fuera de la carpeta pública, al mismo nivel que el .env, para que no se pueda leer desde el navegador
$carpetaLogs = __DIR__ . '/../../../logs';

if (!is_dir($carpetaLogs)) {
    @mkdir($carpetaLogs, 0755, true);
}

ini_set('error_log', $carpetaLogs . '/MyDiary-errores.log');

// Sesión: la cookie no es accesible desde JavaScript y no se envía desde otras webs
if (session_status() === PHP_SESSION_NONE) {

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    // Solo se aceptan ids de sesión que haya creado el propio servidor
    ini_set('session.use_strict_mode', 1);

    session_start();
}
