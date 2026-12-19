<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseExportar.php';

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case 'exportar':
        $exportar = new Exportar($_SESSION['idUsuario']);
        echo json_encode($exportar->exportar($_POST['tipo'] ?? ''), JSON_INVALID_UTF8_SUBSTITUTE);
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch