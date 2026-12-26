<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseImportar.php';

comprobarSesion();

// Guardamos el usuario y soltamos la sesión: así varias tandas pueden ejecutarse a la vez sin esperarse unas a otras
$idUsuario = $_SESSION['idUsuario'];
session_write_close();

set_time_limit(120);

$letterboxd = new Importar($idUsuario);

try {
    switch ($_POST['orden']) {

        case 'analizar':

            if (!isset($_FILES['zip']) || $_FILES['zip']['error'] !== UPLOAD_ERR_OK) {
                $codigo = $_FILES['zip']['error'] ?? UPLOAD_ERR_NO_FILE;

                echo json_encode([
                    'error' => ($codigo == UPLOAD_ERR_INI_SIZE || $codigo == UPLOAD_ERR_FORM_SIZE) ? 'El archivo supera el tamaño que permite el servidor (upload_max_filesize en php.ini).' : 'No se pudo subir el archivo.'
                ]);
                break;
            }

            if ($_FILES['zip']['size'] > 20 * 1024 * 1024 || !is_uploaded_file($_FILES['zip']['tmp_name'])) {
                echo json_encode(['error' => 'El archivo no es válido o es demasiado grande.']);
                break;
            }

            echo json_encode($letterboxd->analizarZip($_FILES['zip']['tmp_name']), JSON_INVALID_UTF8_SUBSTITUTE);
            break;

        case 'procesar':
        case 'elegir':

            $items = json_decode($_POST['items'] ?? '', true);

            // Cada petición lleva pocas películas para no pasar del tiempo máximo del servidor
            if (!is_array($items) || count($items) < 1 || count($items) > 10) {
                echo json_encode(['error' => 'Los datos enviados no son válidos.']);
                break;
            }

            $resultados = [];

            foreach ($items as $item) {
                $limpio = $letterboxd->validarItem($item);

                if ($limpio === null) {
                    $resultados[] = ['estado' => 'error', 'mensaje' => 'Los datos de esta película no son válidos.'];
                    continue;
                }

                if ($_POST['orden'] == 'procesar') {
                    $resultados[] = $letterboxd->procesar($limpio);
                    continue;
                }

                // Elegida por el usuario: lleva el número de TMDB
                $idApi = isset($item['idApi']) ? (string) $item['idApi'] : '';

                if (!ctype_digit($idApi) || (int) $idApi < 1) {
                    $resultados[] = ['estado' => 'error', 'mensaje' => 'El número de TMDB no es válido.'];
                    continue;
                }

                $resultados[] = $letterboxd->procesarElegida($limpio, (int) $idApi);
            }

            echo json_encode(['resultados' => $resultados], JSON_INVALID_UTF8_SUBSTITUTE);
            break;

        case 'corregir':

            $items = json_decode($_POST['items'] ?? '', true);

            if (!is_array($items) || count($items) != 1 || !is_array($items[0])) {
                echo json_encode(['error' => 'Los datos enviados no son válidos.']);
                break;
            }

            $item = $items[0];
            $limpio = $letterboxd->validarItem($item);
            $idApi = isset($item['idApi']) ? (string) $item['idApi'] : '';
            $idPeliculaMal = isset($item['idPeliculaMal']) ? (string) $item['idPeliculaMal'] : '';

            if ($limpio === null || !ctype_digit($idApi) || (int) $idApi < 1 || !ctype_digit($idPeliculaMal) || (int) $idPeliculaMal < 1) {
                echo json_encode(['resultados' => [['estado' => 'error', 'mensaje' => 'Los datos enviados no son válidos.']]]);
                break;
            }

            echo json_encode(['resultados' => [$letterboxd->corregir($limpio, (int) $idApi, (int) $idPeliculaMal)]], JSON_INVALID_UTF8_SUBSTITUTE);
            break;

        case 'quitar':

            $idRegistro = (string) ($_POST['idUsuarioPelicula'] ?? '');

            if (!ctype_digit($idRegistro) || (int) $idRegistro < 1) {
                echo json_encode(['error' => 'El registro no es válido.']);
                break;
            }

            echo json_encode($letterboxd->quitarRegistro((int) $idRegistro));
            break;

        default:
            echo json_encode([
                'error' => 'Orden no válida.'
            ]);
            break;
    } // Fin de switch
} catch (Throwable $error) {
    error_log('Importación de Letterboxd: ' . $error->getMessage());

    echo json_encode([
        'error' => 'Ocurrió un error inesperado durante la importación.'
    ]);
}
