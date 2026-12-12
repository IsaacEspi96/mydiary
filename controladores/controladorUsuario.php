<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/includes/comprobarSesion.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/clases/claseUsuario.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/clases/claseUsuarioxPelicula.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/clases/claseUsuarioxSerie.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/clases/claseUsuarioxJuego.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/MyDiary/clases/claseUsuarioxLibro.php';

comprobarPeticion();

switch ($_POST['orden']) {

    case 'validar':

        $usuario = new Usuario();

        $usuario->identificador = $_POST['identificador'];
        $usuario->contrasena = $_POST['contrasena'];
        $validacion = $usuario->validar();
        echo json_encode($validacion);

        break;

    case 'insertar':
        $usuario = new Usuario();
        $usuario->username = trim($_POST['username'] ?? '');
        $usuario->email = trim($_POST['email'] ?? '');
        $usuario->contrasena = $_POST['contrasena'] ?? '';

        // Validamos los datos en el servidor, no solo en el navegador
        $resultado = $usuario->validarDatos($_POST['contrasena2'] ?? '');

        if ($resultado === null) {
            $resultado = $usuario->insertar();
        }

        echo json_encode($resultado);
        break;

    case 'editarNombre':
        comprobarSesion();

        $nombre = trim($_POST['nombreUsuario'] ?? '');

        if ($nombre === '' || mb_strlen($nombre) > 50) {
            echo json_encode(['error' => 'El nombre debe tener entre 1 y 50 caracteres.']);
            break;
        }

        // El id sale de la sesión, nunca del navegador
        $usuario = new Usuario();
        $usuario->idUsuario = $_SESSION['idUsuario'];
        $usuario->nombreUsuario = $nombre;

        $resultado = $usuario->editarNombre();
        echo json_encode($resultado);

        break;

    case 'editarAvatar':
        comprobarSesion();

        $usuario = new Usuario();
        $usuario->idUsuario = $_SESSION['idUsuario'];

        $resultado = $usuario->editarAvatar();
        echo json_encode($resultado);

        break;

    case 'cerrarSesion':
        $usuario = new Usuario();
        $respuesta = $usuario->cerrarSesion();

        echo json_encode($respuesta);
        break;

    case 'numeroTotal':

        comprobarSesion();

        $usuarioxPelicula = new UsuarioxPelicula();
        $usuarioxPelicula->idUsuario = $_SESSION['idUsuario'];

        $usuarioxSerie = new UsuarioxSerie();
        $usuarioxSerie->idUsuario = $_SESSION['idUsuario'];

        $usuarioxJuego = new UsuarioxJuego();
        $usuarioxJuego->idUsuario = $_SESSION['idUsuario'];

        $usuarioxLibro = new UsuarioxLibro();
        $usuarioxLibro->idUsuario = $_SESSION['idUsuario'];

        echo json_encode([
            'peliculas' => $usuarioxPelicula->listarTodo(),
            'series' => $usuarioxSerie->listarTodo(),
            'juegos' => $usuarioxJuego->listarTodo(),
            'libros' => $usuarioxLibro->listarTodo()
        ]);
        break;

    default:
        echo json_encode([
            'error' => 'Orden no válida.'
        ]);
        break;
} // Fin de switch
