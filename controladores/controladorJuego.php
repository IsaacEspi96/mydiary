<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/claseJuego.php';
require_once __DIR__ . '/../clases/claseUsuarioxJuego.php';
require_once __DIR__ . '/../clases/claseApiJuego.php';
require_once __DIR__ . '/../clases/claseHistorial.php';

function guardarHistorial($accion, $idUsuarioJuego, $nombre = null)
{

    if ($nombre === null) {
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $idUsuarioJuego;
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $nombre = $usuarioxJuego->nombre();
    }

    // Si no se encuentra el nombre o hubo un error, no se guarda nada en el historial
    if (!$nombre || is_array($nombre)) {
        return false;
    }

    $historial = new Historial();
    $historial->idUsuario = $_SESSION['idUsuario'];
    $historial->accionHistorial = $accion;
    $historial->idUsuarioJuego = $idUsuarioJuego;
    $historial->nombreHistorial = $nombre;

    return $historial->agregarJuego();
} // Fin guardarHistorial()

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case "agregar":

        // La metemos en la tabla juegos, exista o no, devolverá su idJuego.
        $juego = new Juego();

        $juego->idApi = $_POST['idApi'];
        $juego->nombreJuego = empty($_POST['nombreJuego']) ? null : $_POST['nombreJuego'];
        $juego->desarrolladorJuego = empty($_POST['desarrolladorJuego']) ? null : $_POST['desarrolladorJuego'];
        $juego->editorJuego = empty($_POST['editorJuego']) ? null : $_POST['editorJuego'];
        $juego->anoJuego = empty($_POST['anoJuego']) ? null : $_POST['anoJuego'];
        $juego->franquiciaJuego = empty($_POST['franquiciaJuego']) ? null : $_POST['franquiciaJuego'];
        $juego->generoJuego = empty($_POST['generoJuego']) ? null : $_POST['generoJuego'];
        $juego->plataformasJuego = empty($_POST['plataformasJuego']) ? null : $_POST['plataformasJuego'];
        $juego->dlcJuego = empty($_POST['dlcJuego']) ? null : $_POST['dlcJuego'];
        $juego->expansionJuego = empty($_POST['expansionJuego']) ? null : $_POST['expansionJuego'];
        $juego->duracionJuego = empty($_POST['duracionJuego']) ? null : $_POST['duracionJuego'];
        $juego->ratingAvgJuego = empty($_POST['ratingAvgJuego']) ? null : $_POST['ratingAvgJuego'];
        $juego->posterJuego = empty($_POST['posterJuego']) ? null : $_POST['posterJuego'];
        $juego->sinopsisJuego = empty($_POST['sinopsisJuego']) ? null : $_POST['sinopsisJuego'];

        $idJuego = $juego->agregar();

        if (isset($idJuego['error'])) {
            echo json_encode($idJuego);
            break;
        }

        // Usamos ese idJuego para agregarla a la tabla usuariosxjuegos
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->idJuego = $idJuego;

        // Comprobamos si ya está registrada, si no se agrega
        $resultado = $usuarioxJuego->existe();

        if (!$resultado) {
            $usuarioxJuego->fechaJuego = empty($_POST['fechaJuego']) ? null : $_POST['fechaJuego'];
            $usuarioxJuego->fechaInicioJuego = empty($_POST['fechaInicioJuego']) ? null : $_POST['fechaInicioJuego'];
            $usuarioxJuego->plataformaJuego = empty($_POST['plataformaJuego']) ? null : $_POST['plataformaJuego'];
            $usuarioxJuego->ratingJuego = empty($_POST['ratingJuego']) ? null : $_POST['ratingJuego'];
            $usuarioxJuego->notasJuego = empty($_POST['notasJuego']) ? null : $_POST['notasJuego'];
            $usuarioxJuego->favJuego = $_POST['favJuego'];
            $resultado = $usuarioxJuego->agregar();

            // agregar() devuelve el id del nuevo registro, o un array si hubo un error
            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadir', $resultado);

            echo json_encode([
                'idJuego' => $idJuego,
                'idUsuarioJuego' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }

        break;

    case "buscarApi":
        $api = new ApiJuego();
        $resultado = $api->buscar($_POST['nombreJuego']);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $juegos = [];
        foreach ($resultado as $item) {
            $juegos[] = $api->transformarDatos($item);
        }

        echo json_encode($juegos);
        break;

    case "detallesApi":

        $api = new ApiJuego();
        $resultado = $api->detalles($_POST["idApi"]);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $resultado = $api->transformarDatos($resultado);

        echo json_encode($resultado);

        break;

    case 'listarTodo':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxJuego->listarTodo();
        echo json_encode($lista);
        break;

    case 'listarEstrellas':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->ratingJuego = $_POST['i'];
        $lista = $usuarioxJuego->listarEstrellas();
        echo json_encode($lista);
        break;

    case 'listarFav':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxJuego->listarFav();
        echo json_encode($lista);
        break;

    case 'listarPendientes':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxJuego->listarPendientes();
        echo json_encode($lista);
        break;

    case 'agregarPend':

        // La metemos en la tabla juegos, exista o no, devolverá su idJuego.
        $juego = new Juego();

        $juego->idApi = $_POST['idApi'];
        $juego->nombreJuego = empty($_POST['nombreJuego']) ? null : $_POST['nombreJuego'];
        $juego->desarrolladorJuego = empty($_POST['desarrolladorJuego']) ? null : $_POST['desarrolladorJuego'];
        $juego->editorJuego = empty($_POST['editorJuego']) ? null : $_POST['editorJuego'];
        $juego->anoJuego = empty($_POST['anoJuego']) ? null : $_POST['anoJuego'];
        $juego->franquiciaJuego = empty($_POST['franquiciaJuego']) ? null : $_POST['franquiciaJuego'];
        $juego->generoJuego = empty($_POST['generoJuego']) ? null : $_POST['generoJuego'];
        $juego->plataformasJuego = empty($_POST['plataformasJuego']) ? null : $_POST['plataformasJuego'];
        $juego->dlcJuego = empty($_POST['dlcJuego']) ? null : $_POST['dlcJuego'];
        $juego->expansionJuego = empty($_POST['expansionJuego']) ? null : $_POST['expansionJuego'];
        $juego->duracionJuego = empty($_POST['duracionJuego']) ? null : $_POST['duracionJuego'];
        $juego->ratingAvgJuego = empty($_POST['ratingAvgJuego']) ? null : $_POST['ratingAvgJuego'];
        $juego->posterJuego = empty($_POST['posterJuego']) ? null : $_POST['posterJuego'];
        $juego->sinopsisJuego = empty($_POST['sinopsisJuego']) ? null : $_POST['sinopsisJuego'];

        $idJuego = $juego->agregar();

        if (isset($idJuego['error'])) {
            echo json_encode($idJuego);
            break;
        }

        // Usamos ese idJuego para agregarla como pendiente a la tabla usuariosxjuegos
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->idJuego = $idJuego;

        // Comprobamos si ya está registrada, si no se agrega
        $resultado = $usuarioxJuego->existe();
        if (!$resultado) {
            $resultado = $usuarioxJuego->agregarPend();

            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadirPend', $resultado);

            echo json_encode([
                'idJuego' => $idJuego,
                'idUsuarioJuego' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }
        break;

    case 'buscar':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxJuego->buscar(trim($_POST['busqueda'] ?? ''));
        echo json_encode($lista);
        break;

    case 'favorita':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->favJuego = $_POST['favJuego'];
        $resultado = $usuarioxJuego->favorita();

        if (!isset($resultado['error'])) {
            guardarHistorial($_POST['favJuego'] == 1 ? 'fav' : 'desfav', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'comprobar':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $resultado = $usuarioxJuego->comprobar();
        echo json_encode($resultado);
        break;

    case 'comprobarContenido':
        $juego = new Juego();
        $juego->idJuego = $_POST['idJuego'];

        echo json_encode($juego->comprobar());
        break;

    case 'editarVal':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->ratingJuego = empty($_POST['ratingJuego']) ? null : $_POST['ratingJuego'];
        $resultado = $usuarioxJuego->editarVal();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarVal', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'editarFecha':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->fechaJuego = empty($_POST['fechaJuego']) ? null : $_POST['fechaJuego'];
        $usuarioxJuego->fechaInicioJuego = empty($_POST['fechaInicioJuego']) ? null : $_POST['fechaInicioJuego'];

        $resultado = $usuarioxJuego->editarFecha();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarFecha', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'editarPlataforma':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->plataformaJuego = empty($_POST['plataformaJuego']) ? null : $_POST['plataformaJuego'];

        $resultado = $usuarioxJuego->editarPlataforma();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarPlataforma', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'editarNotas':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];
        $usuarioxJuego->notasJuego = empty($_POST['notasJuego']) ? null : $_POST['notasJuego'];

        $resultado = $usuarioxJuego->editarNotas();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarNotas', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'agregarPendTabla':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->fechaJuego = empty($_POST['fechaJuego']) ? null : $_POST['fechaJuego'];
        $usuarioxJuego->fechaInicioJuego = empty($_POST['fechaInicioJuego']) ? null : $_POST['fechaInicioJuego'];
        $usuarioxJuego->plataformaJuego = empty($_POST['plataformaJuego']) ? null : $_POST['plataformaJuego'];
        $usuarioxJuego->ratingJuego = empty($_POST['ratingJuego']) ? null : $_POST['ratingJuego'];
        $usuarioxJuego->notasJuego = empty($_POST['notasJuego']) ? null : $_POST['notasJuego'];
        $usuarioxJuego->favJuego = $_POST['favJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];

        $resultado = $usuarioxJuego->agregarPendTabla();

        if (!isset($resultado['error'])) {
            guardarHistorial('añadir', $_POST['idUsuarioJuego']);
        }

        echo json_encode($resultado);
        break;

    case 'eliminar':
        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuarioJuego = $_POST['idUsuarioJuego'];
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];

        // Guardamos el nombre antes de eliminar, porque después ya no se podrá consultar
        $nombre = $usuarioxJuego->nombre();

        if (is_array($nombre)) {
            echo json_encode($nombre);
            break;
        }

        $resultado = $usuarioxJuego->eliminar();

        // Solo se guarda en el historial si realmente se eliminó
        if (!isset($resultado['error']) && $nombre) {
            guardarHistorial('eliminar', $_POST['idUsuarioJuego'], $nombre);
        }

        echo json_encode($resultado);
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch
