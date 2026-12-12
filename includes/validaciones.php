<?php

// Cierra la petición con un error de validación
function rechazarPeticion($mensaje, $campo)
{

    echo json_encode([
        'error' => $mensaje,
        'error_tecnico' => 'Campo no válido: ' . $campo
    ]);
    exit;
} // Fin rechazarPeticion()

function esFechaValida($valor)
{

    $fecha = DateTime::createFromFormat('Y-m-d', $valor);

    // createFromFormat acepta fechas imposibles (como el 30 de febrero) y las ajusta, así que comparamos el resultado con lo recibido
    return $fecha !== false && $fecha->format('Y-m-d') === $valor && (int) $fecha->format('Y') >= 1900;
} // Fin esFechaValida()

function esRatingValido($valor)
{

    if (!is_numeric($valor)) {
        return false;
    }

    $numero = (float) $valor;

    // Entre 0 y 5, y de medio en medio punto
    return $numero >= 0 && $numero <= 5 && fmod($numero * 2, 1) == 0;
} // Fin esRatingValido()

function validarPeticion()
{

    $estadosPermitidos = ['Terminada', 'Viendo', 'Esperando', 'Abandonada'];

    // Campos que en la Base de Datos son números enteros
    $camposEnteros = ['temporadasSerie', 'episodiosSerie', 'episodiosTemporada', 'paginasLibro', 'edicionesLibro', 'numeroTemporada', 'numeroEpisodio', 'idApiSerie', 'idApiTemporada', 'idApiEpisodio'];

    foreach ($_POST as $campo => $valor) {

        // Solo aceptamos valores de texto, nunca listas (campo[]=...)
        if (!is_string($valor)) {
            rechazarPeticion('Los datos enviados no son válidos.', $campo);
        }

        // Ningún dato necesita ser tan largo
        if (mb_strlen($valor) > 20000) {
            rechazarPeticion('Alguno de los datos enviados es demasiado largo.', $campo);
        }

        // Un campo vacío es válido, los controladores ya lo convierten en NULL
        if ($valor === '') {
            continue;
        }

        // Valoración personal (ratingPelicula...) y filtro por estrellas (i)
        if ($campo === 'i' || (strpos($campo, 'rating') === 0 && strpos($campo, 'ratingAvg') !== 0)) {
            if (!esRatingValido($valor)) {
                rechazarPeticion('La valoración no es válida.', $campo);
            }
            continue;
        }

        // Valoración media que viene de la API
        if (strpos($campo, 'ratingAvg') === 0) {
            if (!is_numeric($valor) || $valor < 0 || $valor > 5) {
                rechazarPeticion('La valoración media no es válida.', $campo);
            }
            continue;
        }

        // Favorita: solo 0 o 1
        if (strpos($campo, 'fav') === 0) {
            if ($valor !== '0' && $valor !== '1') {
                rechazarPeticion('El estado de favorita no es válido.', $campo);
            }
            continue;
        }

        // Fechas (fechaPelicula, fechaInicioJuego...)
        if (strpos($campo, 'fecha') === 0) {
            if (!esFechaValida($valor)) {
                rechazarPeticion('La fecha no es válida.', $campo);
            }
            continue;
        }

        // Notas personales
        if (strpos($campo, 'notas') === 0) {
            if (mb_strlen($valor) > 10000) {
                rechazarPeticion('Las notas no pueden superar los 10000 caracteres.', $campo);
            }
            continue;
        }

        if ($campo === 'estadoSerie') {
            if (!in_array($valor, $estadosPermitidos, true)) {
                rechazarPeticion('El estado no es válido.', $campo);
            }
            continue;
        }

        // En la Base de Datos son 50 caracteres como máximo
        if ($campo === 'plataformaJuego') {
            if (mb_strlen($valor) > 50) {
                rechazarPeticion('La plataforma no es válida.', $campo);
            }
            continue;
        }

        if ($campo === 'busqueda') {
            if (mb_strlen($valor) > 100) {
                rechazarPeticion('La búsqueda es demasiado larga.', $campo);
            }
            continue;
        }

        // Identificadores de la Base de Datos (idUsuarioPelicula, idSerie...)
        if (preg_match('/^id(Usuario)?(Pelicula|Serie|Temporada|Episodio|Juego|Libro)$/', $campo)) {
            if (!ctype_digit($valor) || (int) $valor < 1) {
                rechazarPeticion('El identificador no es válido.', $campo);
            }
            continue;
        }

        // Identificador de la API: un número (TMDB, IGDB) o el de Open Library (OL123W, con o sin /works/)
        if ($campo === 'idApi') {
            if (!preg_match('#^(\d+|(/works/)?OL\d+W)$#', $valor)) {
                rechazarPeticion('El identificador no es válido.', $campo);
            }
            continue;
        }

        // Campos numéricos enteros y años (anoPelicula, anoSerie...)
        if (in_array($campo, $camposEnteros, true)) {
            if (!ctype_digit($valor)) {
                rechazarPeticion('Alguno de los datos numéricos no es válido.', $campo);
            }
            continue;
        }

        if (strpos($campo, 'ano') === 0) {
            if (!preg_match('/^\d{1,4}$/', $valor)) {
                rechazarPeticion('El año no es válido.', $campo);
            }
            continue;
        }
    }

    // La fecha de comienzo no puede ser posterior a la de finalización (videojuegos y libros)
    foreach ($_POST as $campo => $valor) {

        if (strpos($campo, 'fechaInicio') === 0 && $valor !== '') {

            $campoFin = 'fecha' . substr($campo, strlen('fechaInicio'));

            if (!empty($_POST[$campoFin]) && $valor > $_POST[$campoFin]) {
                rechazarPeticion('La fecha de comienzo no puede ser posterior a la de finalización.', $campo);
            }
        }
    }
} // Fin validarPeticion()