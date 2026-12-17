<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Estadisticas
{
    public $idUsuario;

    function __construct($idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    } // Fin __construct

    // Para un tipo de contenido cuenta los registros consumidos, los favoritos, los pendientes y los de este año, y suma las valoraciones.
    // Los nombres de tabla y de columnas los escribe esta misma clase, nunca llegan del navegador
    private function datosTipo($conexion, $tabla, $rating, $fav, $pendiente, $fecha)
    {
        $consulta = $conexion->prepare("SELECT SUM($pendiente = 0) AS total, SUM($pendiente = 0 AND $rating > 0) AS valoradas, SUM(CASE WHEN $pendiente = 0 AND $rating > 0 THEN $rating ELSE 0 END) AS sumaValoraciones, SUM($pendiente = 0 AND $fav = 1) AS favoritos, SUM($pendiente = 1) AS pendientes, SUM($pendiente = 0 AND YEAR($fecha) = YEAR(CURDATE())) AS esteAno FROM $tabla WHERE idUsuario = :idUsuario");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        // Si no hay ningún registro las sumas salen vacías, y las convertimos en 0
        return [
            'total' => (int) $fila['total'],
            'valoradas' => (int) $fila['valoradas'],
            'sumaValoraciones' => (float) $fila['sumaValoraciones'],
            'favoritos' => (int) $fila['favoritos'],
            'pendientes' => (int) $fila['pendientes'],
            'esteAno' => (int) $fila['esteAno']
        ];
    } // Fin datosTipo()

    // Suma varios resultados de datosTipo(), que se usa en series para reunir series, temporadas y episodios
    private function sumar($lista)
    {
        $suma = ['total' => 0, 'valoradas' => 0, 'sumaValoraciones' => 0, 'favoritos' => 0, 'pendientes' => 0, 'esteAno' => 0];

        foreach ($lista as $datos) {
            foreach ($suma as $clave => $valor) {
                $suma[$clave] += $datos[$clave];
            }
        }

        return $suma;
    } // Fin sumar()

    // Deja los datos como los usa la página. La valoración media sale de las valoradas (las de 0 estrellas cuentan como sin valorar)
    private function resumir($datos)
    {
        return [
            'total' => $datos['total'],
            'media' => $datos['valoradas'] > 0 ? round($datos['sumaValoraciones'] / $datos['valoradas'], 2) : null,
            'favoritos' => $datos['favoritos'],
            'pendientes' => $datos['pendientes'],
            'esteAno' => $datos['esteAno']
        ];
    } // Fin resumir()

    // Números clave de las cuatro categorías, para las tarjetas de la página de estadísticas
    public function resumen()
    {
        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                $resumen = [];

                $resumen['pelicula'] = $this->resumir($this->datosTipo($conexion, 'usuariosxpeliculas', 'ratingPelicula', 'favPelicula', 'pendientePelicula', 'fechaPelicula'));

                $resumen['juego'] = $this->resumir($this->datosTipo($conexion, 'usuariosxjuegos', 'ratingJuego', 'favJuego', 'pendienteJuego', 'fechaJuego'));

                $resumen['libro'] = $this->resumir($this->datosTipo($conexion, 'usuariosxlibros', 'ratingLibro', 'favLibro', 'pendienteLibro', 'fechaLibro'));

                // En series se reúnen las series, las temporadas y los episodios. El total son solo las series, y los otros dos se cuentan aparte
                $series = $this->datosTipo($conexion, 'usuariosxseries', 'ratingSerie', 'favSerie', 'pendienteSerie', 'fechaSerie');
                $temporadas = $this->datosTipo($conexion, 'usuariosxtemporadas', 'ratingTemporada', 'favTemporada', 'pendienteTemporada', 'fechaTemporada');
                $episodios = $this->datosTipo($conexion, 'usuariosxepisodios', 'ratingEpisodio', 'favEpisodio', 'pendienteEpisodio', 'fechaEpisodio');

                $conjunto = $this->sumar([$series, $temporadas, $episodios]);
                $conjunto['total'] = $series['total'];

                $resumen['serie'] = $this->resumir($conjunto);
                $resumen['serie']['temporadas'] = $temporadas['total'];
                $resumen['serie']['episodios'] = $episodios['total'];

                return $resumen;
            } catch (PDOException $error) {
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener las estadísticas.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin resumen()

} // Fin clase Estadisticas