<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseLibro.php';
require_once __DIR__ . '/../clases/claseUsuarioxLibro.php';
require_once __DIR__ . '/../clases/claseApiLibro.php';
require_once __DIR__ . '/../clases/claseHistorial.php';

function guardarHistorial($accion, $idUsuarioLibro, $nombre = null)
{

    if ($nombre === null) {
        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $idUsuarioLibro;
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $nombre = $usuarioxLibro->nombre();
    }

    // Si no se encuentra el nombre o hubo un error, no se guarda nada en el historial
    if (!$nombre || is_array($nombre)) {
        return false;
    }

    $historial = new Historial();
    $historial->idUsuario = $_SESSION['idUsuario'];
    $historial->accionHistorial = $accion;
    $historial->idUsuarioLibro = $idUsuarioLibro;
    $historial->nombreHistorial = $nombre;

    return $historial->agregarLibro();
} // Fin guardarHistorial()

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case "agregar":

        // La metemos en la tabla libros, exista o no, devolverá su idLibro.
        $libro = new Libro();

        $libro->idApi = $_POST['idApi'];
        $libro->nombreLibro = empty($_POST['nombreLibro']) ? null : $_POST['nombreLibro'];
        $libro->autorLibro = empty($_POST['autorLibro']) ? null : $_POST['autorLibro'];
        $libro->anoLibro = empty($_POST['anoLibro']) ? null : $_POST['anoLibro'];
        $libro->generoLibro = empty($_POST['generoLibro']) ? null : $_POST['generoLibro'];
        $libro->temaLibro = empty($_POST['temaLibro']) ? null : $_POST['temaLibro'];
        $libro->paginasLibro = empty($_POST['paginasLibro']) ? null : $_POST['paginasLibro'];
        $libro->edicionesLibro = empty($_POST['edicionesLibro']) ? null : $_POST['edicionesLibro'];
        $libro->idiomaLibro = empty($_POST['idiomaLibro']) ? null : $_POST['idiomaLibro'];
        $libro->ratingAvgLibro = empty($_POST['ratingAvgLibro']) ? null : $_POST['ratingAvgLibro'];
        $libro->posterLibro = empty($_POST['posterLibro']) ? null : $_POST['posterLibro'];
        $libro->sinopsisLibro = empty($_POST['sinopsisLibro']) ? null : $_POST['sinopsisLibro'];

        // Exista o no, agregar() devolverá su idLibro
        $idLibro = $libro->agregar();

        if (isset($idLibro['error'])) {
            echo json_encode($idLibro);
            break;
        }

        // Usamos ese idLibro para agregarlo a la tabla usuariosxlibros
        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->idLibro = $idLibro;

        // Comprobamos si ya está registrado, si no se agrega
        $resultado = $usuarioxLibro->existe();

        if (!$resultado) {
            $usuarioxLibro->fechaLibro = empty($_POST['fechaLibro']) ? null : $_POST['fechaLibro'];
            $usuarioxLibro->fechaInicioLibro = empty($_POST['fechaInicioLibro']) ? null : $_POST['fechaInicioLibro'];
            $usuarioxLibro->ratingLibro = empty($_POST['ratingLibro']) ? null : $_POST['ratingLibro'];
            $usuarioxLibro->notasLibro = empty($_POST['notasLibro']) ? null : $_POST['notasLibro'];
            $usuarioxLibro->favLibro = $_POST['favLibro'];
            $resultado = $usuarioxLibro->agregar();

            // agregar() devuelve el id del nuevo registro, o un array si hubo un error
            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadir', $resultado);

            echo json_encode([
                'idLibro' => $idLibro,
                'idUsuarioLibro' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }

        break;

    case 'descargarPoster':

        $libro = new Libro();
        $api = new ApiLibro();

        $libro->idLibro = $_POST['idLibro'] ?? 0;

        // Usamos la portada guardada en la Base de Datos, no la que llegue desde el navegador
        $datosLibro = $libro->comprobar();

        if (isset($datosLibro['error'])) {
            echo json_encode($datosLibro);
            break;
        }

        if (empty($datosLibro)) {
            echo json_encode([
                'error' => 'No se encontró el libro.'
            ]);
            break;
        }

        $poster = $datosLibro[0]['posterLibro'] ?? '';

        // Si la portada ya está descargada, no hay nada más que hacer
        if (strpos($poster, 'images/libros/') === 0) {
            echo json_encode($poster);
            break;
        }

        // Descargamos la portada desde Open Library.
        $posterLocal = $api->descargarPortada($poster);

        if (empty($posterLocal)) {
            echo json_encode([
                'error' => 'No se pudo descargar la portada del libro.'
            ]);
            break;
        }

        $libro->posterLibro = $posterLocal;
        $resultado = $libro->actualizarPoster();
        echo json_encode($resultado);

        break;

    case "buscarApi":

        $api = new ApiLibro();

        $resultado = $api->buscar($_POST['nombreLibro']);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $libros = [];
        foreach ($resultado as $item) {
            $libros[] = $api->transformarDatos($item);
        }

        echo json_encode($libros);

        break;

    case "detallesApi":

        $api = new ApiLibro();

        $resultado = $api->detalles($_POST["idApi"]);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $resultado = $api->transformarDatos($resultado);

        echo json_encode($resultado);

        break;

    case 'listarTodo':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxLibro->listarTodo();

        echo json_encode($lista);

        break;

    case 'listarEstrellas':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->ratingLibro = $_POST['i'];
        $lista = $usuarioxLibro->listarEstrellas();

        echo json_encode($lista);

        break;

    case 'listarFav':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxLibro->listarFav();

        echo json_encode($lista);

        break;

    case 'listarPendientes':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxLibro->listarPendientes();

        echo json_encode($lista);

        break;

    case 'agregarPend':

        // La metemos en la tabla libros, exista o no, devolverá su idLibro.
        $libro = new Libro();

        $libro->idApi = $_POST['idApi'];
        $libro->nombreLibro = empty($_POST['nombreLibro']) ? null : $_POST['nombreLibro'];
        $libro->autorLibro = empty($_POST['autorLibro']) ? null : $_POST['autorLibro'];
        $libro->anoLibro = empty($_POST['anoLibro']) ? null : $_POST['anoLibro'];
        $libro->generoLibro = empty($_POST['generoLibro']) ? null : $_POST['generoLibro'];
        $libro->temaLibro = empty($_POST['temaLibro']) ? null : $_POST['temaLibro'];
        $libro->paginasLibro = empty($_POST['paginasLibro']) ? null : $_POST['paginasLibro'];
        $libro->edicionesLibro = empty($_POST['edicionesLibro']) ? null : $_POST['edicionesLibro'];
        $libro->idiomaLibro = empty($_POST['idiomaLibro']) ? null : $_POST['idiomaLibro'];
        $libro->ratingAvgLibro = empty($_POST['ratingAvgLibro']) ? null : $_POST['ratingAvgLibro'];
        $libro->posterLibro = empty($_POST['posterLibro']) ? null : $_POST['posterLibro'];
        $libro->sinopsisLibro = empty($_POST['sinopsisLibro']) ? null : $_POST['sinopsisLibro'];

        $idLibro = $libro->agregar();

        if (isset($idLibro['error'])) {
            echo json_encode($idLibro);
            break;
        }

        // Usamos ese idLibro para agregarlo como pendiente a la tabla usuariosxlibros
        $usuarioxLibro = new UsuarioxLibro();

        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->idLibro = $idLibro;

        // Comprobamos si ya está registrado, si no se agrega
        $resultado = $usuarioxLibro->existe();

        if (!$resultado) {
            $resultado = $usuarioxLibro->agregarPend();

            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadirPend', $resultado);

            echo json_encode([
                'idLibro' => $idLibro,
                'idUsuarioLibro' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }

        break;

    case 'buscar':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxLibro->buscar(trim($_POST['busqueda'] ?? ''));

        echo json_encode($lista);

        break;

    case 'favorita':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->favLibro = $_POST['favLibro'];

        $resultado = $usuarioxLibro->favorita();

        if (!isset($resultado['error'])) {
            guardarHistorial($_POST['favLibro'] == 1 ? 'fav' : 'desfav', $_POST['idUsuarioLibro']);
        }

        echo json_encode($resultado);

        break;

    case 'comprobar':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $resultado = $usuarioxLibro->comprobar();

        echo json_encode($resultado);

        break;

    case 'comprobarContenido':

        $libro = new Libro();
        $libro->idLibro = $_POST['idLibro'];

        echo json_encode($libro->comprobar());

        break;

    case 'editarVal':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->ratingLibro = empty($_POST['ratingLibro']) ? null : $_POST['ratingLibro'];

        $resultado = $usuarioxLibro->editarVal();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarVal', $_POST['idUsuarioLibro']);
        }

        echo json_encode($resultado);

        break;

    case 'editarFecha':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->fechaLibro = empty($_POST['fechaLibro']) ? null : $_POST['fechaLibro'];
        $usuarioxLibro->fechaInicioLibro = empty($_POST['fechaInicioLibro']) ? null : $_POST['fechaInicioLibro'];

        $resultado = $usuarioxLibro->editarFecha();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarFecha', $_POST['idUsuarioLibro']);
        }

        echo json_encode($resultado);

        break;

    case 'editarNotas':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];
        $usuarioxLibro->notasLibro = empty($_POST['notasLibro']) ? null : $_POST['notasLibro'];

        $resultado = $usuarioxLibro->editarNotas();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarNotas', $_POST['idUsuarioLibro']);
        }

        echo json_encode($resultado);

        break;

    case 'agregarPendTabla':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->fechaLibro = empty($_POST['fechaLibro']) ? null : $_POST['fechaLibro'];
        $usuarioxLibro->fechaInicioLibro = empty($_POST['fechaInicioLibro']) ? null : $_POST['fechaInicioLibro'];
        $usuarioxLibro->ratingLibro = empty($_POST['ratingLibro']) ? null : $_POST['ratingLibro'];
        $usuarioxLibro->notasLibro = empty($_POST['notasLibro']) ? null : $_POST['notasLibro'];
        $usuarioxLibro->favLibro = $_POST['favLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];

        $resultado = $usuarioxLibro->agregarPendTabla();

        if (!isset($resultado['error'])) {
            guardarHistorial('añadir', $_POST['idUsuarioLibro']);
        }

        echo json_encode($resultado);

        break;

    case 'eliminar':

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuarioLibro = $_POST['idUsuarioLibro'];
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];

        // Guardamos el nombre antes de eliminar, porque después ya no se podrá consultar
        $nombre = $usuarioxLibro->nombre();

        if (is_array($nombre)) {
            echo json_encode($nombre);
            break;
        }

        $resultado = $usuarioxLibro->eliminar();

        // Solo se guarda en el historial si realmente se eliminó
        if (!isset($resultado['error']) && $nombre) {
            guardarHistorial('eliminar', $_POST['idUsuarioLibro'], $nombre);
        }

        echo json_encode($resultado);

        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch
