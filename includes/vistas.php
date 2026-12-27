<?php

function escapar($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
} // Fin escapar()

function nombreMostrar()
{
    if (!isset($_SESSION['idUsuario'])) {
        return '';
    }
    return escapar(!empty($_SESSION['nombreUsuario']) ? $_SESSION['nombreUsuario'] : $_SESSION['username']);
} // Fin nombreMostrar()

function avatarMostrar()
{
    $ruta = !empty($_SESSION['avatar']) ? $_SESSION['avatar'] : '';

    // Si el archivo del avatar ya no está en la carpeta, se usa el avatar por defecto
    if ($ruta !== '' && is_file(__DIR__ . '/../' . $ruta)) {
        return escapar($ruta);
    }

    return 'images/noAvatar.jpg';
} // Fin avatarMostrar()



function usernameMostrar()
{
    if (!isset($_SESSION['idUsuario'])) {
        return '';
    }
    return escapar($_SESSION['username'] ?? '');
} // Fin usernameMostrar()

function emailMostrar()
{
    if (!isset($_SESSION['idUsuario'])) {
        return '';
    }
    return escapar($_SESSION['email'] ?? '');
} // Fin emailMostrar()