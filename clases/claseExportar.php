<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Exportar
{
    public $idUsuario;

    // Qué se exporta de cada tipo: el nombre del archivo, de dónde salen los datos, cómo se ordenan y las columnas (título, expresión SQL y, si hace falta, un formato).
    // Todos los nombres de tabla y de columnas están escritos aquí: nunca llegan del navegador
    private $tipos = [

        'pelicula' => [
            'archivo' => 'peliculas',
            'desde' => 'usuariosxpeliculas up INNER JOIN peliculas p ON up.idPelicula = p.idPelicula',
            'orden' => 'up.fechaPelicula DESC, up.idUsuarioPelicula DESC',
            'columnas' => [
                ['Nombre', 'p.nombrePelicula'],
                ['Año de estreno', 'p.anoPelicula'],
                ['Director', 'p.directorPelicula'],
                ['Guion', 'p.guionistaPelicula'],
                ['Reparto', 'p.actorPelicula'],
                ['Géneros', 'p.generoPelicula'],
                ['Productoras', 'p.companiaPelicula'],
                ['Duración (min)', 'p.duracionPelicula'],
                ['País', 'p.paisPelicula'],
                ['Idiomas', 'p.idiomaPelicula'],
                ['Valoración del público', 'p.ratingAvgPelicula', 'decimal'],
                ['Mi valoración', 'up.ratingPelicula', 'decimal'],
                ['Favorita', 'up.favPelicula', 'si'],
                ['Pendiente', 'up.pendientePelicula', 'si'],
                ['Fecha de visionado', 'up.fechaPelicula'],
                ['Notas', 'up.notasPelicula']
            ]
        ],

        'serie' => [
            'archivo' => 'series',
            'desde' => 'usuariosxseries up INNER JOIN series s ON up.idSerie = s.idSerie',
            'orden' => 'up.fechaSerie DESC, up.idUsuarioSerie DESC',
            'columnas' => [
                ['Nombre', 's.nombreSerie'],
                ['Año de estreno', 's.anoSerie'],
                ['Creador', 's.creadorSerie'],
                ['Director', 's.directorSerie'],
                ['Guion', 's.guionistaSerie'],
                ['Reparto', 's.actorSerie'],
                ['Géneros', 's.generoSerie'],
                ['Productoras', 's.companiaSerie'],
                ['País', 's.paisSerie'],
                ['Idiomas', 's.idiomaSerie'],
                ['Temporadas', 's.temporadasSerie'],
                ['Episodios', 's.episodiosSerie'],
                ['Valoración del público', 's.ratingAvgSerie', 'decimal'],
                ['Mi valoración', 'up.ratingSerie', 'decimal'],
                ['Estado', 'up.estadoSerie'],
                ['Favorita', 'up.favSerie', 'si'],
                ['Pendiente', 'up.pendienteSerie', 'si'],
                ['Fecha de visionado', 'up.fechaSerie'],
                ['Notas', 'up.notasSerie']
            ]
        ],

        'temporada' => [
            'archivo' => 'temporadas',
            'desde' => 'usuariosxtemporadas up INNER JOIN seriestemporadas t ON up.idTemporada = t.idTemporada INNER JOIN series s ON t.idSerie = s.idSerie',
            'orden' => 'up.fechaTemporada DESC, up.idUsuarioTemporada DESC',
            'columnas' => [
                ['Nombre', 't.nombreTemporada'],
                ['Serie', 's.nombreSerie'],
                ['Número de temporada', 't.numeroTemporada'],
                ['Año de estreno', 't.anoTemporada'],
                ['Director', 't.directorTemporada'],
                ['Guion', 't.guionistaTemporada'],
                ['Reparto', 't.actorTemporada'],
                ['Episodios', 't.episodiosTemporada'],
                ['Valoración del público', 't.ratingAvgTemporada', 'decimal'],
                ['Mi valoración', 'up.ratingTemporada', 'decimal'],
                ['Favorita', 'up.favTemporada', 'si'],
                ['Pendiente', 'up.pendienteTemporada', 'si'],
                ['Fecha de visionado', 'up.fechaTemporada'],
                ['Notas', 'up.notasTemporada']
            ]
        ],

        'episodio' => [
            'archivo' => 'episodios',
            'desde' => 'usuariosxepisodios up INNER JOIN seriesepisodios e ON up.idEpisodio = e.idEpisodio INNER JOIN seriestemporadas t ON e.idTemporada = t.idTemporada INNER JOIN series s ON t.idSerie = s.idSerie',
            'orden' => 'up.fechaEpisodio DESC, up.idUsuarioEpisodio DESC',
            'columnas' => [
                ['Nombre', 'e.nombreEpisodio'],
                ['Serie', 's.nombreSerie'],
                ['Temporada', 't.numeroTemporada'],
                ['Episodio', 'e.numeroEpisodio'],
                ['Año de emisión', 'e.anoEpisodio'],
                ['Director', 'e.directorEpisodio'],
                ['Guion', 'e.guionistaEpisodio'],
                ['Reparto', 'e.actorEpisodio'],
                ['Duración', 'e.duracionEpisodio'],
                ['Valoración del público', 'e.ratingAvgEpisodio', 'decimal'],
                ['Mi valoración', 'up.ratingEpisodio', 'decimal'],
                ['Favorito', 'up.favEpisodio', 'si'],
                ['Pendiente', 'up.pendienteEpisodio', 'si'],
                ['Fecha de visionado', 'up.fechaEpisodio'],
                ['Notas', 'up.notasEpisodio']
            ]
        ],

        'juego' => [
            'archivo' => 'videojuegos',
            'desde' => 'usuariosxjuegos up INNER JOIN juegos p ON up.idJuego = p.idJuego',
            'orden' => 'up.fechaJuego DESC, up.idUsuarioJuego DESC',
            'columnas' => [
                ['Nombre', 'p.nombreJuego'],
                ['Año de lanzamiento', 'p.anoJuego'],
                ['Desarrollador', 'p.desarrolladorJuego'],
                ['Editor', 'p.editorJuego'],
                ['Franquicia', 'p.franquiciaJuego'],
                ['Géneros', 'p.generoJuego'],
                ['Plataformas disponibles', 'p.plataformasJuego'],
                ['Plataforma en la que lo jugué', 'up.plataformaJuego'],
                ['Duración estimada', 'p.duracionJuego'],
                ['Valoración del público', 'p.ratingAvgJuego', 'decimal'],
                ['Mi valoración', 'up.ratingJuego', 'decimal'],
                ['Favorito', 'up.favJuego', 'si'],
                ['Pendiente', 'up.pendienteJuego', 'si'],
                ['Fecha de comienzo', 'up.fechaInicioJuego'],
                ['Fecha de finalización', 'up.fechaJuego'],
                ['Notas', 'up.notasJuego']
            ]
        ],

        'libro' => [
            'archivo' => 'libros',
            'desde' => 'usuariosxlibros up INNER JOIN libros p ON up.idLibro = p.idLibro',
            'orden' => 'up.fechaLibro DESC, up.idUsuarioLibro DESC',
            'columnas' => [
                ['Nombre', 'p.nombreLibro'],
                ['Autor', 'p.autorLibro'],
                ['Año de publicación', 'p.anoLibro'],
                ['Géneros', 'p.generoLibro'],
                ['Temas', 'p.temaLibro'],
                ['Páginas', 'p.paginasLibro'],
                ['Ediciones', 'p.edicionesLibro'],
                ['Idiomas', 'p.idiomaLibro'],
                ['Valoración del público', 'p.ratingAvgLibro', 'decimal'],
                ['Mi valoración', 'up.ratingLibro', 'decimal'],
                ['Favorito', 'up.favLibro', 'si'],
                ['Pendiente', 'up.pendienteLibro', 'si'],
                ['Fecha de comienzo', 'up.fechaInicioLibro'],
                ['Fecha de finalización', 'up.fechaLibro'],
                ['Notas', 'up.notasLibro']
            ]
        ]

    ];

    function __construct($idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    } // Fin __construct

    // Deja un valor listo para el CSV
    private function formatear($valor, $formato)
    {
        // Valoraciones: con coma decimal, y una valoración de 0 estrellas cuenta como sin valorar
        if ($formato == 'decimal') {
            return ($valor === null || (float) $valor == 0) ? '' : number_format((float) $valor, 1, ',', '');
        }

        if ($formato == 'si') {
            return (int) $valor == 1 ? 'Sí' : 'No';
        }

        if ($valor === null) {
            return '';
        }

        // Si un texto empieza por = + - o @ Excel podría ejecutarlo como una fórmula, así que le ponemos un apóstrofe delante
        if (preg_match('/^[=+\-@\t\r]/', (string) $valor)) {
            return "'" . $valor;
        }

        return $valor;
    } // Fin formatear()

    // Devuelve el nombre del archivo y su contenido en CSV con todos los registros de un tipo
    public function exportar($tipo)
    {
        if (!isset($this->tipos[$tipo])) {
            return ['error' => 'La categoría no es válida.'];
        }

        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                $t = $this->tipos[$tipo];

                $expresiones = array_column($t['columnas'], 1);

                $consulta = $conexion->prepare("SELECT " . implode(', ', $expresiones) . " FROM " . $t['desde'] . " WHERE up.idUsuario = :idUsuario ORDER BY " . $t['orden']);

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();

                $filas = $consulta->fetchAll(PDO::FETCH_NUM);

                if (count($filas) == 0) {
                    return ['error' => 'No hay registros que descargar.'];
                }

                // Escribimos el CSV en memoria, separado por punto y coma
                $salida = fopen('php://temp', 'r+');

                fputcsv($salida, array_column($t['columnas'], 0), ';', '"', '');

                foreach ($filas as $fila) {
                    $linea = [];

                    foreach ($t['columnas'] as $posicion => $columna) {
                        $linea[] = $this->formatear($fila[$posicion], $columna[2] ?? '');
                    }

                    fputcsv($salida, $linea, ';', '"', '');
                }

                rewind($salida);
                $csv = stream_get_contents($salida);
                fclose($salida);

                return [
                    'archivo' => 'mydiary-' . $t['archivo'] . '-' . date('Y-m-d') . '.csv',
                    'csv' => $csv
                ];
            } catch (PDOException $error) {
                $respuesta = [
                    'error' => 'Ocurrió un error al preparar el archivo.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin exportar()

} // Fin clase Exportar