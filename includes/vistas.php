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
    return escapar(!empty($_SESSION['avatar']) ? $_SESSION['avatar'] : 'images/noAvatar.jpg');
} // Fin avatarMostrar()