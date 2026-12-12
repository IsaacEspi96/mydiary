<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseHistorial.php';

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case 'listarPelicula':
        $historial = new Historial();
        $historial->idUsuario = $_SESSION['idUsuario'];

        echo json_encode($historial->listarPelicula());
        break;

    case 'listarSerie':
        $historial = new Historial();
        $historial->idUsuario = $_SESSION['idUsuario'];

        echo json_encode($historial->listarSerie());
        break;

    case 'listarJuego':
        $historial = new Historial();
        $historial->idUsuario = $_SESSION['idUsuario'];

        echo json_encode($historial->listarJuego());
        break;

    case 'listarLibro':
        $historial = new Historial();
        $historial->idUsuario = $_SESSION['idUsuario'];

        echo json_encode($historial->listarLibro());
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch