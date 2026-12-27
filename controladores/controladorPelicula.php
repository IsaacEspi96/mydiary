<?php
require_once __DIR__ . '/../includes/arranque.php';
require_once __DIR__ . '/../includes/comprobarSesion.php';
require_once __DIR__ . '/../clases/clasePelicula.php';
require_once __DIR__ . '/../clases/claseUsuarioxPelicula.php';
require_once __DIR__ . '/../clases/claseApiPelicula.php';
require_once __DIR__ . '/../clases/claseHistorial.php';

function guardarHistorial($accion, $idUsuarioPelicula, $nombre = null)
{

    if ($nombre === null) {
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $idUsuarioPelicula;
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $nombre = $usuarioxPelicula->nombre();
    }

    // Si no se encuentra el nombre o hubo un error, no se guarda nada en el historial
    if (!$nombre || is_array($nombre)) {
        return false;
    }

    $historial = new Historial();
    $historial->idUsuario = $_SESSION['idUsuario'];
    $historial->accionHistorial = $accion;
    $historial->idUsuarioPelicula = $idUsuarioPelicula;
    $historial->nombreHistorial = $nombre;

    return $historial->agregarPelicula();
} // Fin guardarHistorial()

comprobarSesion();
validarPeticion();

switch ($_POST['orden']) {

    case "agregar":

        // La metemos en la tabla películas, exista o no, devolverá su idPelicula.
        $pelicula = new Pelicula();

        $pelicula->idApi = $_POST['idApi'];
        $pelicula->nombrePelicula = empty($_POST['nombrePelicula']) ? null : $_POST['nombrePelicula'];
        $pelicula->directorPelicula = empty($_POST['directorPelicula']) ? null : $_POST['directorPelicula'];
        $pelicula->actorPelicula = empty($_POST['actorPelicula']) ? null : $_POST['actorPelicula'];
        $pelicula->guionistaPelicula = empty($_POST['guionistaPelicula']) ? null : $_POST['guionistaPelicula'];
        $pelicula->generoPelicula = empty($_POST['generoPelicula']) ? null : $_POST['generoPelicula'];
        $pelicula->anoPelicula = empty($_POST['anoPelicula']) ? null : $_POST['anoPelicula'];
        $pelicula->companiaPelicula = empty($_POST['companiaPelicula']) ? null : $_POST['companiaPelicula'];
        $pelicula->duracionPelicula = empty($_POST['duracionPelicula']) ? null : $_POST['duracionPelicula'];
        $pelicula->ratingAvgPelicula = empty($_POST['ratingAvgPelicula']) ? null : $_POST['ratingAvgPelicula'];
        $pelicula->paisPelicula = empty($_POST['paisPelicula']) ? null : $_POST['paisPelicula'];
        $pelicula->idiomaPelicula = empty($_POST['idiomaPelicula']) ? null : $_POST['idiomaPelicula'];
        $pelicula->posterPelicula = empty($_POST['posterPelicula']) ? null : $_POST['posterPelicula'];
        $pelicula->sinopsisPelicula = empty($_POST['sinopsisPelicula']) ? null : $_POST['sinopsisPelicula'];

        $idPelicula = $pelicula->agregar();

        if (isset($idPelicula['error'])) {
            echo json_encode($idPelicula);
            break;
        }

        // Usamos ese idPelicula para agregarla a la tabla usuariosxpeliculas
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->idPelicula = $idPelicula;

        // Comprobamos si ya está registrada, si no se agrega
        $resultado = $usuarioxPelicula->existe();
        if (!$resultado) {
            $usuarioxPelicula->fechaPelicula = empty($_POST['fechaPelicula']) ? null : $_POST['fechaPelicula'];
            $usuarioxPelicula->ratingPelicula = empty($_POST['ratingPelicula']) ? null : $_POST['ratingPelicula'];
            $usuarioxPelicula->notasPelicula = empty($_POST['notasPelicula']) ? null : $_POST['notasPelicula'];
            $usuarioxPelicula->favPelicula = $_POST['favPelicula'];
            $resultado = $usuarioxPelicula->agregar();

            // agregar() devuelve el id del nuevo registro, o un array si hubo un error
            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadir', $resultado);

            echo json_encode([
                'idPelicula' => $idPelicula,
                'idUsuarioPelicula' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }
        break;

    case "buscarApi":
        $api = new ApiPelicula();
        $resultado = $api->buscar($_POST['nombrePelicula']);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $peliculas = [];
        foreach ($resultado["results"] as $item) {
            $peliculas[] = $api->transformarDatos($item);
        }

        echo json_encode($peliculas);
        break;

    case "detallesApi":

        $api = new ApiPelicula();
        $resultado = $api->detalles($_POST["idApi"]);

        if (isset($resultado['error'])) {
            echo json_encode($resultado);
            break;
        }

        $resultado = $api->transformarDatos($resultado);

        echo json_encode($resultado);

        break;

    case 'listarTodo':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxPelicula->listarTodo();
        echo json_encode($lista);
        break;

    case 'listarEstrellas':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->ratingPelicula = $_POST['i'];
        $lista = $usuarioxPelicula->listarEstrellas();
        echo json_encode($lista);
        break;

    case 'listarFav':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxPelicula->listarFav();
        echo json_encode($lista);
        break;

    case 'listarPendientes':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxPelicula->listarPendientes();
        echo json_encode($lista);
        break;

    case 'agregarPend':

        // La metemos en la tabla películas, exista o no, devolverá su idPelicula.
        $pelicula = new Pelicula();

        $pelicula->idApi = $_POST['idApi'];
        $pelicula->nombrePelicula = empty($_POST['nombrePelicula']) ? null : $_POST['nombrePelicula'];
        $pelicula->directorPelicula = empty($_POST['directorPelicula']) ? null : $_POST['directorPelicula'];
        $pelicula->actorPelicula = empty($_POST['actorPelicula']) ? null : $_POST['actorPelicula'];
        $pelicula->guionistaPelicula = empty($_POST['guionistaPelicula']) ? null : $_POST['guionistaPelicula'];
        $pelicula->generoPelicula = empty($_POST['generoPelicula']) ? null : $_POST['generoPelicula'];
        $pelicula->anoPelicula = empty($_POST['anoPelicula']) ? null : $_POST['anoPelicula'];
        $pelicula->companiaPelicula = empty($_POST['companiaPelicula']) ? null : $_POST['companiaPelicula'];
        $pelicula->duracionPelicula = empty($_POST['duracionPelicula']) ? null : $_POST['duracionPelicula'];
        $pelicula->ratingAvgPelicula = empty($_POST['ratingAvgPelicula']) ? null : $_POST['ratingAvgPelicula'];
        $pelicula->paisPelicula = empty($_POST['paisPelicula']) ? null : $_POST['paisPelicula'];
        $pelicula->idiomaPelicula = empty($_POST['idiomaPelicula']) ? null : $_POST['idiomaPelicula'];
        $pelicula->posterPelicula = empty($_POST['posterPelicula']) ? null : $_POST['posterPelicula'];
        $pelicula->sinopsisPelicula = empty($_POST['sinopsisPelicula']) ? null : $_POST['sinopsisPelicula'];

        $idPelicula = $pelicula->agregar();

        if (isset($idPelicula['error'])) {
            echo json_encode($idPelicula);
            break;
        }

        // Usamos ese idPelicula para agregarla como pendiente a la tabla usuariosxpeliculas
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->idPelicula = $idPelicula;

        // Comprobamos si ya está registrada, si no se agrega
        $resultado = $usuarioxPelicula->existe();
        if (!$resultado) {
            $resultado = $usuarioxPelicula->agregarPend();

            if (is_array($resultado)) {
                echo json_encode($resultado);
                break;
            }

            guardarHistorial('añadirPend', $resultado);

            echo json_encode([
                'idPelicula' => $idPelicula,
                'idUsuarioPelicula' => $resultado
            ]);
        } else {
            echo json_encode($resultado);
        }
        break;

    case 'buscar':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $lista = $usuarioxPelicula->buscar(trim($_POST['busqueda'] ?? ''));
        echo json_encode($lista);
        break;

    case 'favorita':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->favPelicula = $_POST['favPelicula'];
        $resultado = $usuarioxPelicula->favorita();

        if (!isset($resultado['error'])) {
            guardarHistorial($_POST['favPelicula'] == 1 ? 'fav' : 'desfav', $_POST['idUsuarioPelicula']);
        }

        echo json_encode($resultado);
        break;

    case 'comprobar':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $resultado = $usuarioxPelicula->comprobar();
        echo json_encode($resultado);
        break;

    case 'comprobarContenido':
        $pelicula = new Pelicula();
        $pelicula->idPelicula = $_POST['idPelicula'];

        echo json_encode($pelicula->comprobar());
        break;

    case 'editarVal':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->ratingPelicula = empty($_POST['ratingPelicula']) ? null : $_POST['ratingPelicula'];
        $resultado = $usuarioxPelicula->editarVal();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarVal', $_POST['idUsuarioPelicula']);
        }

        echo json_encode($resultado);
        break;

    case 'editarFecha':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->fechaPelicula = empty($_POST['fechaPelicula']) ? null : $_POST['fechaPelicula'];

        $resultado = $usuarioxPelicula->editarFecha();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarFecha', $_POST['idUsuarioPelicula']);
        }

        echo json_encode($resultado);
        break;

    case 'editarNotas':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];
        $usuarioxPelicula->notasPelicula = empty($_POST['notasPelicula']) ? null : $_POST['notasPelicula'];

        $resultado = $usuarioxPelicula->editarNotas();

        if (!isset($resultado['error'])) {
            guardarHistorial('editarNotas', $_POST['idUsuarioPelicula']);
        }

        echo json_encode($resultado);
        break;

    case 'agregarPendTabla':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->fechaPelicula = empty($_POST['fechaPelicula']) ? null : $_POST['fechaPelicula'];
        $usuarioxPelicula->ratingPelicula = empty($_POST['ratingPelicula']) ? null : $_POST['ratingPelicula'];
        $usuarioxPelicula->notasPelicula = empty($_POST['notasPelicula']) ? null : $_POST['notasPelicula'];
        $usuarioxPelicula->favPelicula = $_POST['favPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];

        $resultado = $usuarioxPelicula->agregarPendTabla();

        if (!isset($resultado['error'])) {
            guardarHistorial('añadir', $_POST['idUsuarioPelicula']);
        }

        echo json_encode($resultado);
        break;

    case 'eliminar':
        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuarioPelicula = $_POST['idUsuarioPelicula'];
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];

        // Guardamos el nombre antes de eliminar, porque después ya no se podrá consultar
        $nombre = $usuarioxPelicula->nombre();

        if (is_array($nombre)) {
            echo json_encode($nombre);
            break;
        }

        $resultado = $usuarioxPelicula->eliminar();

        // Solo se guarda en el historial si realmente se eliminó
        if (!isset($resultado['error']) && $nombre) {
            guardarHistorial('eliminar', $_POST['idUsuarioPelicula'], $nombre);
        }

        echo json_encode($resultado);
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch
