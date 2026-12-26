<?php
require_once __DIR__ . '/includes/arranque.php';
require_once __DIR__ . '/includes/comprobarSesion.php';
require_once __DIR__ . '/includes/vistas.php';

if (!isset($_SESSION['idUsuario'])) {
    header("Location: index.php");
    exit;
}

$secciones = [
    'pelicula' => 'Películas',
    'serie' => 'Series',
    'juego' => 'Videojuegos',
    'libro' => 'Libros'
];
$tipo = $_GET['tipo'] ?? '';
if (!is_string($tipo) || !isset($secciones[$tipo])) {
    header("Location: index.php");
    exit;
}
$tokenCSRF = generarTokenCSRF();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo $tokenCSRF; ?>">
    <title><?php echo $secciones[$tipo]; ?> | MyDiary</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- Tabulator -->
    <link href="https://unpkg.com/tabulator-tables@6.5.0/dist/css/tabulator_bootstrap5.min.css" rel="stylesheet">
    <script type="text/javascript" src="https://unpkg.com/tabulator-tables@6.5.0/dist/js/tabulator.min.js"></script>

    <!-- js -->
    <script src="js/jquery-4.0.0.min.js"></script>
    <script src="js/comun.js"></script>
    <script src="js/importar.js"></script>
    <script src="js/configContenido.js"></script>
    <script src="js/funciones.js"></script>
    <script src="js/contenido.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
    <script src="js/estadisticas.js"></script>
    <!-- css -->
    <link rel="stylesheet" href="css/contenido.css" />
    <link rel="stylesheet" href="css/perfil.css" />
    <link rel="stylesheet" href="css/estadisticas.css" />
    <!-- Favicon -->
    <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
</head>

<body>

    <?php include __DIR__ . '/vistas/cabecera.php'; ?>

    <main class="container-fluid">
        <div class="row">

            <div id="controles" class="col-12 col-md-2 d-flex flex-column align-items-center gap-2">

                <div id="botonesVista">
                    <button type="button" class="botVista" data-vista="caratulas" title="Ver como carátulas" aria-label="Ver como carátulas"><i class="bi bi-grid-3x3-gap-fill"></i></button>
                    <button type="button" class="botVista" data-vista="tabla" title="Ver como tabla" aria-label="Ver como tabla"><i class="bi bi-table"></i></button>
                </div>

                <div id="capaHistorial" class="position-relative w-100 mt-2">
                    <button type="button" id="botHistorial" class="btn w-100 py-0" data-bs-toggle="collapse" data-bs-target="#panelHistorial"> Historial </button>

                    <div id="panelHistorial" class="collapse">
                        <div id="contenidoHistorial" class="mt-3 pe-2">
                        </div>
                    </div>
                </div>

                <search>
                    <form id="buscarForm" class="d-flex align-items-center my-4">
                        <div class="input-group input-group-sm" style="width: 180px;">
                            <input type="search" class="form-control" id="cajaBusqueda" placeholder="" aria-label="Buscar en tus registros" required>
                            <button type="submit" class="btn" id="botonBuscar" aria-label="Buscar">
                                <i class="bi bi-search small"></i>
                            </button>
                        </div>
                    </form>
                </search>

                <button type="button" id="botAgregar" data-bs-toggle="modal" data-bs-target="#modalAgregar"></button>

                <button type="button" id="botFav">Favoritas</button>

                <button type="button" id="botPendientes" class="mt-4">Pendientes</button>

                <button type="button" id="botAgregarPend" data-bs-toggle="modal" data-bs-target="#modalPendiente">Agregar Pendiente</button>

                <button type="button" id="botEstadisticas" class="mt-4" data-tipo="<?php echo $tipo; ?>"> Estadísticas</button>

            </div>

            <div class="col-12 col-md-8">
                <div id="nuevosBotones"></div>

                <div class="w-100 d-none" id="tablas"></div>
                <div class="w-100" id="caratulas"></div>
            </div>

            <div id="botones" class="col-12 col-md-2 d-flex flex-column align-items-center gap-4">
                <h1 class="text-center text-white">Búsqueda por valoración:</h1>
                <div class="d-flex justify-content-center gap-4">
                    <button type="button" class="botEstrella" id="botEstrella5" aria-label="Filtrar por valoración 5" title="Valoración 5"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> </button>

                    <button type="button" class="botEstrella" id="botEstrella4.5" aria-label="Filtrar por valoración 4.5" title="Valoración 4.5"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> </button>
                </div>

                <div class="d-flex justify-content-center gap-4">
                    <button type="button" class="botEstrella" id="botEstrella4" aria-label="Filtrar por valoración 4" title="Valoración 4"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> </button>

                    <button type="button" class="botEstrella" id="botEstrella3.5" aria-label="Filtrar por valoración 3.5" title="Valoración 3.5"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> </button>
                </div>
                <div class="d-flex justify-content-center gap-4">
                    <button type="button" class="botEstrella" id="botEstrella3" aria-label="Filtrar por valoración 3" title="Valoración 3"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> </button>

                    <button type="button" class="botEstrella" id="botEstrella2.5" aria-label="Filtrar por valoración 2.5" title="Valoración 2.5"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> </button>
                </div>
                <div class="d-flex justify-content-center gap-4">
                    <button type="button" class="botEstrella" id="botEstrella2" aria-label="Filtrar por valoración 2" title="Valoración 2"> <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i> </button>

                    <button type="button" class="botEstrella" id="botEstrella1.5" aria-label="Filtrar por valoración 1.5" title="Valoración 1.5"> <i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i> </button>
                </div>
                <div class="d-flex justify-content-center gap-4">
                    <button type="button" class="botEstrella" id="botEstrella1" aria-label="Filtrar por valoración 1" title="Valoración 1"> <i class="bi bi-star-fill"></i> </button>

                    <button type="button" class="botEstrella" id="botEstrella0.5" aria-label="Filtrar por valoración 0.5" title="Valoración 0.5"> <i class="bi bi-star-half"></i> </button>
                </div>
                <button type="button" id="botTodos">Todos los registros</button>
            </div>
        </div>
    </main>

    <div id="mensajes"></div>

    <?php include __DIR__ . '/vistas/modalesContenido.php'; ?>
    <?php include __DIR__ . '/vistas/modalesEstadisticas.php'; ?>

    <!-- Scripts -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>