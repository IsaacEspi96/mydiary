<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseEstadisticas.php';

comprobarSesion();
validarPeticion();

$estadisticas = new Estadisticas($_SESSION['idUsuario']);

switch ($_POST['orden']) {

    case 'resumen':
        echo json_encode($estadisticas->resumen());
        break;

    case 'detalle':
        echo json_encode($estadisticas->detalle($_POST['tipo'] ?? ''));
        break;

    case 'registros':
        echo json_encode($estadisticas->registros($_POST['tipo'] ?? ''));
        break;

    case 'guardarDestacado':
        echo json_encode($estadisticas->guardarDestacado($_POST['tipo'] ?? '', $_POST['posicion'] ?? '', $_POST['idRegistro'] ?? ''));
        break;

    case 'quitarDestacado':
        echo json_encode($estadisticas->quitarDestacado($_POST['tipo'] ?? '', $_POST['posicion'] ?? ''));
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch