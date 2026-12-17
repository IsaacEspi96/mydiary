<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseEstadisticas.php';

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case 'resumen':
        $estadisticas = new Estadisticas($_SESSION['idUsuario']);
        echo json_encode($estadisticas->resumen());
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch