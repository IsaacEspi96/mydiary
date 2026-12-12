<?php

function comprobarPeticion()
{

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['orden'])) {
        http_response_code(400);
        echo json_encode([
            'error' => 'Petición no válida.'
        ]);
        exit;
    }
} // Fin comprobarPeticion()

function comprobarSesion()
{

    comprobarPeticion();

    if (!isset($_SESSION['idUsuario'])) {
        echo json_encode([
            'error' => 'Tu sesión ha caducado. Vuelve a iniciar sesión.',
            'error_tecnico' => 'No hay ningún usuario con sesión iniciada.'
        ]);
        exit;
    }
} // Fin comprobarSesion()