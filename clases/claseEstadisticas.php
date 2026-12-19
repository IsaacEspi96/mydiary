<?php

require_once __DIR__ . '/../includes/conexionBD.php';

class Estadisticas
{
    public $idUsuario;

    // Tablas y columnas de cada tipo de contenido. Son los únicos nombres que se escriben en las consultas: nunca llegan del navegador
    private $tipos = [
        'pelicula' => [
            'tabla' => 'usuariosxpeliculas',
            'contenido' => 'peliculas',
            'id' => 'idUsuarioPelicula',
            'idContenido' => 'idPelicula',
            'nombre' => 'nombrePelicula',
            'ano' => 'anoPelicula',
            'poster' => 'posterPelicula',
            'rating' => 'ratingPelicula',
            'pendiente' => 'pendientePelicula',
            'fecha' => 'fechaPelicula'
        ],
        'serie' => [
            'tabla' => 'usuariosxseries',
            'contenido' => 'series',
            'id' => 'idUsuarioSerie',
            'idContenido' => 'idSerie',
            'nombre' => 'nombreSerie',
            'ano' => 'anoSerie',
            'poster' => 'posterSerie',
            'rating' => 'ratingSerie',
            'pendiente' => 'pendienteSerie',
            'fecha' => 'fechaSerie'
        ],
        'temporada' => [
            'tabla' => 'usuariosxtemporadas',
            'contenido' => 'seriestemporadas',
            'id' => 'idUsuarioTemporada',
            'idContenido' => 'idTemporada',
            'nombre' => 'nombreTemporada',
            'ano' => 'anoTemporada',
            'poster' => 'posterTemporada',
            'rating' => 'ratingTemporada',
            'pendiente' => 'pendienteTemporada',
            'fecha' => 'fechaTemporada'
        ],
        'episodio' => [
            'tabla' => 'usuariosxepisodios',
            'contenido' => 'seriesepisodios',
            'id' => 'idUsuarioEpisodio',
            'idContenido' => 'idEpisodio',
            'nombre' => 'nombreEpisodio',
            'ano' => 'anoEpisodio',
            'poster' => 'posterEpisodio',
            'rating' => 'ratingEpisodio',
            'pendiente' => 'pendienteEpisodio',
            'fecha' => 'fechaEpisodio'
        ],
        'juego' => [
            'tabla' => 'usuariosxjuegos',
            'contenido' => 'juegos',
            'id' => 'idUsuarioJuego',
            'idContenido' => 'idJuego',
            'nombre' => 'nombreJuego',
            'ano' => 'anoJuego',
            'poster' => 'posterJuego',
            'rating' => 'ratingJuego',
            'pendiente' => 'pendienteJuego',
            'fecha' => 'fechaJuego'
        ],
        'libro' => [
            'tabla' => 'usuariosxlibros',
            'contenido' => 'libros',
            'id' => 'idUsuarioLibro',
            'idContenido' => 'idLibro',
            'nombre' => 'nombreLibro',
            'ano' => 'anoLibro',
            'poster' => 'posterLibro',
            'rating' => 'ratingLibro',
            'pendiente' => 'pendienteLibro',
            'fecha' => 'fechaLibro'
        ]
    ];

    function __construct($idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    } // Fin __construct


    /////////////////////////////////////     RESUMEN (tarjetas)     /////////////////////////////////////

    // Registros consumidos de un tipo (los pendientes no cuentan)
    private function contarConsumidos($conexion, $tipo)
    {
        $t = $this->tipos[$tipo];

        $consulta = $conexion->prepare("SELECT COUNT(*) FROM {$t['tabla']} WHERE idUsuario = :idUsuario AND {$t['pendiente']} = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        return (int) $consulta->fetchColumn();
    } // Fin contarConsumidos()

    private function contarPendientes($conexion, $tipo)
    {
        $t = $this->tipos[$tipo];

        $consulta = $conexion->prepare("SELECT COUNT(*) FROM {$t['tabla']} WHERE idUsuario = :idUsuario AND {$t['pendiente']} = 1");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        return (int) $consulta->fetchColumn();
    } // Fin contarPendientes()

    // Datos de la tarjeta de un tipo: total, registros de este año, las 10 barras de valoraciones y su top 5
    private function resumenTipo($conexion, $tipo)
    {
        $t = $this->tipos[$tipo];

        $consulta = $conexion->prepare("SELECT SUM({$t['pendiente']} = 0) AS total, SUM({$t['pendiente']} = 0 AND YEAR({$t['fecha']}) = YEAR(CURDATE())) AS esteAno FROM {$t['tabla']} WHERE idUsuario = :idUsuario");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $fila = $consulta->fetch(PDO::FETCH_ASSOC);

        // Una valoración de 0 estrellas cuenta como sin valorar
        $consulta = $conexion->prepare("SELECT {$t['rating']} AS valoracion, COUNT(*) AS n FROM {$t['tabla']} WHERE idUsuario = :idUsuario AND {$t['pendiente']} = 0 AND {$t['rating']} > 0 GROUP BY {$t['rating']}");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $valoraciones = array_fill(0, 10, 0);

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila2) {
            $posicion = (int) round($fila2['valoracion'] * 2) - 1;

            if ($posicion >= 0 && $posicion <= 9) {
                $valoraciones[$posicion] += (int) $fila2['n'];
            }
        }

        return [
            'total' => (int) $fila['total'],
            'esteAno' => (int) $fila['esteAno'],
            'valoraciones' => $valoraciones,
            'destacados' => $this->leerDestacados($conexion, $tipo)
        ];
    } // Fin resumenTipo()

    // Datos de las cuatro tarjetas de la página de estadísticas
    public function resumen()
    {
        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                $resumen = [];

                foreach (['pelicula', 'serie', 'juego', 'libro'] as $tipo) {
                    $resumen[$tipo] = $this->resumenTipo($conexion, $tipo);
                }

                // En la tarjeta de series se cuentan también las temporadas y los episodios registrados
                $resumen['serie']['temporadas'] = $this->contarConsumidos($conexion, 'temporada');
                $resumen['serie']['episodios'] = $this->contarConsumidos($conexion, 'episodio');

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


    /////////////////////////////////////     MI TOP 5     /////////////////////////////////////

    // Devuelve los 5 huecos del top de un tipo: cada uno es null (vacío) o los datos del registro elegido
    private function leerDestacados($conexion, $tipo)
    {
        $t = $this->tipos[$tipo];

        // Primero quitamos del top los registros que ya no existen (por ejemplo, porque se eliminaron)
        $limpiar = $conexion->prepare("DELETE d FROM destacados d LEFT JOIN {$t['tabla']} up ON up.{$t['id']} = d.idRegistroDestacado AND up.idUsuario = d.idUsuario AND up.{$t['pendiente']} = 0 WHERE d.idUsuario = :idUsuario AND d.tipoDestacado = :tipo AND up.{$t['id']} IS NULL");

        $limpiar->bindParam(':idUsuario', $this->idUsuario);
        $limpiar->bindParam(':tipo', $tipo);
        $limpiar->execute();

        $consulta = $conexion->prepare("SELECT d.posicionDestacado AS posicion, up.{$t['id']} AS id, p.{$t['nombre']} AS nombre, p.{$t['poster']} AS poster, up.{$t['rating']} AS rating FROM destacados d INNER JOIN {$t['tabla']} up ON up.{$t['id']} = d.idRegistroDestacado INNER JOIN {$t['contenido']} p ON p.{$t['idContenido']} = up.{$t['idContenido']} WHERE d.idUsuario = :idUsuario AND d.tipoDestacado = :tipo ORDER BY d.posicionDestacado");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->bindParam(':tipo', $tipo);
        $consulta->execute();

        $huecos = array_fill(0, 5, null);

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $rating = (float) $fila['rating'];

            $huecos[(int) $fila['posicion'] - 1] = [
                'id' => (int) $fila['id'],
                'nombre' => $fila['nombre'],
                'poster' => $fila['poster'],
                'rating' => $rating > 0 ? $rating : null
            ];
        }

        return $huecos;
    } // Fin leerDestacados()

    // Lista de todos los registros de un tipo (sin los pendientes), para elegir en el top 5
    public function registros($tipo)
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

                $consulta = $conexion->prepare("SELECT up.{$t['id']} AS id, p.{$t['nombre']} AS nombre, p.{$t['ano']} AS ano, up.{$t['rating']} AS rating FROM {$t['tabla']} up INNER JOIN {$t['contenido']} p ON p.{$t['idContenido']} = up.{$t['idContenido']} WHERE up.idUsuario = :idUsuario AND up.{$t['pendiente']} = 0 ORDER BY p.{$t['nombre']}");

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();

                $lista = [];

                foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
                    $rating = (float) $fila['rating'];

                    $lista[] = [
                        'id' => (int) $fila['id'],
                        'nombre' => $fila['nombre'],
                        'ano' => $fila['ano'] ? (int) $fila['ano'] : null,
                        'rating' => $rating > 0 ? $rating : null
                    ];
                }

                return $lista;
            } catch (PDOException $error) {
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener tus registros.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin registros()

    // Coloca un registro en un hueco del top. Si ya estaba en otro hueco se mueve, y lo que hubiera en el hueco elegido se sustituye
    public function guardarDestacado($tipo, $posicion, $idRegistro)
    {
        if (!isset($this->tipos[$tipo])) {
            return ['error' => 'La categoría no es válida.'];
        }

        if (!ctype_digit((string) $posicion) || (int) $posicion < 1 || (int) $posicion > 5) {
            return ['error' => 'El hueco elegido no es válido.'];
        }

        if (!ctype_digit((string) $idRegistro) || (int) $idRegistro < 1) {
            return ['error' => 'El registro elegido no es válido.'];
        }

        $posicion = (int) $posicion;
        $idRegistro = (int) $idRegistro;

        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                $t = $this->tipos[$tipo];

                // El registro tiene que ser del usuario con sesión y estar consumido (no pendiente)
                $consulta = $conexion->prepare("SELECT {$t['id']} FROM {$t['tabla']} WHERE {$t['id']} = :idRegistro AND idUsuario = :idUsuario AND {$t['pendiente']} = 0");

                $consulta->bindParam(':idRegistro', $idRegistro);
                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->execute();

                if (!$consulta->fetch()) {
                    return ['error' => 'No se encontró ese registro.'];
                }

                $conexion->beginTransaction();

                $borrar = $conexion->prepare("DELETE FROM destacados WHERE idUsuario = :idUsuario AND tipoDestacado = :tipo AND (posicionDestacado = :posicion OR idRegistroDestacado = :idRegistro)");

                $borrar->bindParam(':idUsuario', $this->idUsuario);
                $borrar->bindParam(':tipo', $tipo);
                $borrar->bindParam(':posicion', $posicion);
                $borrar->bindParam(':idRegistro', $idRegistro);
                $borrar->execute();

                $insertar = $conexion->prepare("INSERT INTO destacados (idUsuario, tipoDestacado, posicionDestacado, idRegistroDestacado) VALUES (:idUsuario, :tipo, :posicion, :idRegistro)");

                $insertar->bindParam(':idUsuario', $this->idUsuario);
                $insertar->bindParam(':tipo', $tipo);
                $insertar->bindParam(':posicion', $posicion);
                $insertar->bindParam(':idRegistro', $idRegistro);
                $insertar->execute();

                $conexion->commit();

                return ['huecos' => $this->leerDestacados($conexion, $tipo)];
            } catch (PDOException $error) {
                if ($conexion->inTransaction()) {
                    $conexion->rollBack();
                }

                $respuesta = [
                    'error' => 'Ocurrió un error al guardar tu favorita.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin guardarDestacado()

    // Vacía un hueco del top
    public function quitarDestacado($tipo, $posicion)
    {
        if (!isset($this->tipos[$tipo])) {
            return ['error' => 'La categoría no es válida.'];
        }

        if (!ctype_digit((string) $posicion) || (int) $posicion < 1 || (int) $posicion > 5) {
            return ['error' => 'El hueco elegido no es válido.'];
        }

        $posicion = (int) $posicion;

        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                $consulta = $conexion->prepare("DELETE FROM destacados WHERE idUsuario = :idUsuario AND tipoDestacado = :tipo AND posicionDestacado = :posicion");

                $consulta->bindParam(':idUsuario', $this->idUsuario);
                $consulta->bindParam(':tipo', $tipo);
                $consulta->bindParam(':posicion', $posicion);
                $consulta->execute();

                return ['huecos' => $this->leerDestacados($conexion, $tipo)];
            } catch (PDOException $error) {
                $respuesta = [
                    'error' => 'Ocurrió un error al quitar tu favorita.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin quitarDestacado()


    /////////////////////////////////////     HERRAMIENTAS COMUNES     /////////////////////////////////////

    // Cuenta cuántos registros tiene cada nombre de una lista separada por comas (directores, géneros...). Devuelve nombre => [n, suma, valoradas]
    private function contarNombres($filas, $campo)
    {
        $cuenta = [];

        foreach ($filas as $fila) {
            if ($fila[$campo] === null || $fila[$campo] === '') {
                continue;
            }

            // Un mismo nombre no cuenta dos veces dentro del mismo registro
            $nombres = array_unique(array_filter(array_map('trim', explode(',', $fila[$campo])), 'strlen'));

            foreach ($nombres as $nombre) {
                if (!isset($cuenta[$nombre])) {
                    $cuenta[$nombre] = ['n' => 0, 'suma' => 0, 'valoradas' => 0];
                }

                $cuenta[$nombre]['n']++;

                if ($fila['rating'] !== null) {
                    $cuenta[$nombre]['suma'] += $fila['rating'];
                    $cuenta[$nombre]['valoradas']++;
                }
            }
        }

        return $cuenta;
    } // Fin contarNombres()

    // Los nombres que más aparecen (al menos $minimo veces), de más a menos y, si empatan, por orden alfabético
    private function masFrecuentes($cuenta, $minimo, $limite = 5)
    {
        $lista = [];

        foreach ($cuenta as $nombre => $datos) {
            if ($datos['n'] >= $minimo) {
                $lista[] = [
                    'nombre' => (string) $nombre,
                    'n' => $datos['n'],
                    'media' => $datos['valoradas'] > 0 ? round($datos['suma'] / $datos['valoradas'], 2) : null
                ];
            }
        }

        usort($lista, function ($a, $b) {
            return [$b['n'], $a['nombre']] <=> [$a['n'], $b['nombre']];
        });

        return array_slice($lista, 0, $limite);
    } // Fin masFrecuentes()

    // Listas de los nombres más frecuentes de varios campos. $campos es campo => mínimo de apariciones. Si ninguna lista tiene datos devuelve null
    private function bloqueListas($filas, $campos)
    {
        $listas = [];

        foreach ($campos as $campo => $minimo) {
            $lista = $this->masFrecuentes($this->contarNombres($filas, $campo), $minimo);

            if (!empty($lista)) {
                $listas[$campo] = $lista;
            }
        }

        return empty($listas) ? null : $listas;
    } // Fin bloqueListas()

    // Deja solo los bloques que tienen datos
    private function devolverBloques($bloques)
    {
        return [
            'bloques' => array_filter($bloques, function ($bloque) {
                return $bloque !== null;
            })
        ];
    } // Fin devolverBloques()


    /////////////////////////////////////     BLOQUES COMUNES     /////////////////////////////////////
    // Cada bloque recibe las filas ya preparadas del tipo de contenido y devuelve sus datos, o null si no tiene nada que mostrar

    // Números generales
    private function bloqueNumeros($filas, $pendientes)
    {
        $total = count($filas);

        $valoradas = array_filter($filas, function ($fila) {
            return $fila['rating'] !== null;
        });

        $favoritos = count(array_filter($filas, function ($fila) {
            return $fila['fav'] == 1;
        }));

        $fechas = array_filter(array_column($filas, 'fecha'));

        return [
            'registros' => $total,
            'media' => count($valoradas) > 0 ? round(array_sum(array_column($valoradas, 'rating')) / count($valoradas), 2) : null,
            'favoritos' => $favoritos,
            'porcentajeFavoritos' => round($favoritos * 100 / $total),
            'pendientes' => $pendientes,
            'sinValorar' => $total - count($valoradas),
            'conNotas' => count(array_filter(array_column($filas, 'notas'))),
            'primerRegistro' => count($fechas) > 0 ? min($fechas) : null,
            'ultimoRegistro' => count($fechas) > 0 ? max($fechas) : null
        ];
    } // Fin bloqueNumeros()

    // Cuántos registros hay con cada valoración, de 0,5 a 5 estrellas (10 barras)
    private function bloqueValoraciones($filas)
    {
        $valores = array_fill(0, 10, 0);

        foreach ($filas as $fila) {
            if ($fila['rating'] !== null) {
                $posicion = (int) round($fila['rating'] * 2) - 1;

                if ($posicion >= 0 && $posicion <= 9) {
                    $valores[$posicion]++;
                }
            }
        }

        if (array_sum($valores) == 0) {
            return null;
        }

        return ['valores' => $valores];
    } // Fin bloqueValoraciones()

    // Registros de los últimos 12 meses y el mes con más registros de toda la historia
    private function bloqueMeses($filas)
    {
        $porMes = [];

        foreach ($filas as $fila) {
            if ($fila['fecha']) {
                $mes = substr($fila['fecha'], 0, 7);
                $porMes[$mes] = ($porMes[$mes] ?? 0) + 1;
            }
        }

        if (empty($porMes)) {
            return null;
        }

        // El mes con más registros (si hay empate, el más reciente)
        ksort($porMes);
        $mejorMes = null;

        foreach ($porMes as $mes => $n) {
            if ($mejorMes === null || $n >= $mejorMes['n']) {
                $mejorMes = ['mes' => $mes, 'n' => $n];
            }
        }

        // Últimos 12 meses, contando el actual
        $etiquetas = [];
        $valores = [];

        for ($i = 11; $i >= 0; $i--) {
            $mes = date('Y-m', strtotime("first day of -$i months"));
            $etiquetas[] = $mes;
            $valores[] = $porMes[$mes] ?? 0;
        }

        return [
            'ultimos12' => array_sum($valores) > 0 ? ['etiquetas' => $etiquetas, 'valores' => $valores] : null,
            'mejorMes' => $mejorMes
        ];
    } // Fin bloqueMeses()

    // Registros de cada año en el que has visto, jugado o leído algo
    private function bloqueAnos($filas)
    {
        $cuenta = [];

        foreach ($filas as $fila) {
            if ($fila['fecha']) {
                $ano = (int) substr($fila['fecha'], 0, 4);
                $cuenta[$ano] = ($cuenta[$ano] ?? 0) + 1;
            }
        }

        if (empty($cuenta)) {
            return null;
        }

        $minimo = min(array_keys($cuenta));
        $maximo = max(array_keys($cuenta));
        $etiquetas = [];
        $valores = [];

        // Incluimos también los años intermedios sin registros, para que la gráfica no los salte
        for ($ano = $minimo; $ano <= $maximo; $ano++) {
            $etiquetas[] = (string) $ano;
            $valores[] = $cuenta[$ano] ?? 0;
        }

        return ['etiquetas' => $etiquetas, 'valores' => $valores];
    } // Fin bloqueAnos()

    // Registros según el año en que salió cada obra. Si abarca más de 25 años se agrupa por décadas
    private function bloqueAnosSalida($filas)
    {
        $cuenta = [];

        foreach ($filas as $fila) {
            if ($fila['ano']) {
                $cuenta[$fila['ano']] = ($cuenta[$fila['ano']] ?? 0) + 1;
            }
        }

        if (empty($cuenta)) {
            return null;
        }

        $minimo = min(array_keys($cuenta));
        $maximo = max(array_keys($cuenta));
        $etiquetas = [];
        $valores = [];

        if ($maximo - $minimo + 1 > 25) {
            $decadas = [];

            foreach ($cuenta as $ano => $n) {
                $decada = (int) (floor($ano / 10) * 10);
                $decadas[$decada] = ($decadas[$decada] ?? 0) + $n;
            }

            for ($decada = (int) (floor($minimo / 10) * 10); $decada <= (int) (floor($maximo / 10) * 10); $decada += 10) {
                $etiquetas[] = $decada . 's';
                $valores[] = $decadas[$decada] ?? 0;
            }

            return ['agrupado' => 'decadas', 'etiquetas' => $etiquetas, 'valores' => $valores];
        }

        for ($ano = $minimo; $ano <= $maximo; $ano++) {
            $etiquetas[] = (string) $ano;
            $valores[] = $cuenta[$ano] ?? 0;
        }

        return ['agrupado' => 'anos', 'etiquetas' => $etiquetas, 'valores' => $valores];
    } // Fin bloqueAnosSalida()

    // Tu valoración media frente a la del público, y dónde has sido más generoso y más exigente
    private function bloquePublico($filas)
    {
        $comparadas = [];

        foreach ($filas as $fila) {
            if ($fila['rating'] !== null && $fila['ratingAvg'] !== null) {
                $comparadas[] = [
                    'nombre' => $fila['nombre'],
                    'ano' => $fila['ano'],
                    'tuNota' => $fila['rating'],
                    'publico' => $fila['ratingAvg'],
                    'diferencia' => round($fila['rating'] - $fila['ratingAvg'], 2)
                ];
            }
        }

        // Con pocos registros comparables la comparación no dice nada
        if (count($comparadas) < 5) {
            return null;
        }

        $generosas = array_filter($comparadas, function ($c) {
            return $c['diferencia'] > 0;
        });

        usort($generosas, function ($a, $b) {
            return [$b['diferencia'], $a['nombre']] <=> [$a['diferencia'], $b['nombre']];
        });

        $exigentes = array_filter($comparadas, function ($c) {
            return $c['diferencia'] < 0;
        });

        usort($exigentes, function ($a, $b) {
            return [$a['diferencia'], $a['nombre']] <=> [$b['diferencia'], $b['nombre']];
        });

        return [
            'tuMedia' => round(array_sum(array_column($comparadas, 'tuNota')) / count($comparadas), 2),
            'publicoMedia' => round(array_sum(array_column($comparadas, 'publico')) / count($comparadas), 2),
            'comparadas' => count($comparadas),
            'generosas' => array_slice($generosas, 0, 3),
            'exigentes' => array_slice($exigentes, 0, 3)
        ];
    } // Fin bloquePublico()

    // Los 5 géneros más registrados y el mejor valorado (con al menos 3 valoradas)
    private function bloqueGeneros($filas)
    {
        $cuenta = $this->contarNombres($filas, 'generos');
        $top = $this->masFrecuentes($cuenta, 1);

        if (empty($top)) {
            return null;
        }

        $mejor = null;

        foreach ($cuenta as $nombre => $datos) {
            if ($datos['valoradas'] >= 3) {
                $media = $datos['suma'] / $datos['valoradas'];

                if ($mejor === null || $media > $mejor['media'] || ($media == $mejor['media'] && $datos['valoradas'] > $mejor['n'])) {
                    $mejor = ['nombre' => (string) $nombre, 'media' => round($media, 2), 'n' => $datos['valoradas']];
                }
            }
        }

        return ['top' => $top, 'mejor' => $mejor];
    } // Fin bloqueGeneros()

    // Tiempo total (películas y videojuegos), duración media y los registros más largo y más corto. La duración va en minutos
    private function bloqueTiempo($filas)
    {
        $conDuracion = array_values(array_filter($filas, function ($fila) {
            return $fila['duracion'] !== null;
        }));

        if (count($conDuracion) == 0) {
            return null;
        }

        $minutos = array_sum(array_column($conDuracion, 'duracion'));

        usort($conDuracion, function ($a, $b) {
            return [$b['duracion'], $a['nombre']] <=> [$a['duracion'], $b['nombre']];
        });

        $largo = $conDuracion[0];
        $corto = $conDuracion[count($conDuracion) - 1];

        return [
            'minutos' => $minutos,
            'media' => (int) round($minutos / count($conDuracion)),
            'registros' => count($conDuracion),
            'largo' => ['nombre' => $largo['nombre'], 'ano' => $largo['ano'], 'minutos' => $largo['duracion']],
            'corto' => ['nombre' => $corto['nombre'], 'ano' => $corto['ano'], 'minutos' => $corto['duracion']]
        ];
    } // Fin bloqueTiempo()

    // Cuánto tardas en terminar cada registro, contando los días entre el comienzo y la finalización (ambos incluidos). Sirve para videojuegos y libros
    private function bloqueRitmo($filas)
    {
        $lista = [];

        foreach ($filas as $fila) {
            if ($fila['inicio'] && $fila['fecha'] && $fila['inicio'] <= $fila['fecha']) {
                $dias = (new DateTime($fila['inicio']))->diff(new DateTime($fila['fecha']))->days + 1;

                $lista[] = ['nombre' => $fila['nombre'], 'ano' => $fila['ano'], 'dias' => $dias, 'paginas' => $fila['paginas'] ?? null];
            }
        }

        if (count($lista) == 0) {
            return null;
        }

        // Páginas al día: solo con los registros que tienen páginas
        $conPaginas = array_filter($lista, function ($item) {
            return $item['paginas'] !== null;
        });

        $paginasPorDia = null;

        if (count($conPaginas) > 0) {
            $paginasPorDia = round(array_sum(array_column($conPaginas, 'paginas')) / array_sum(array_column($conPaginas, 'dias')), 1);
        }

        usort($lista, function ($a, $b) {
            return [$b['dias'], $a['nombre']] <=> [$a['dias'], $b['nombre']];
        });

        $masLento = $lista[0];
        $masRapido = $lista[count($lista) - 1];

        return [
            'registros' => count($lista),
            'media' => round(array_sum(array_column($lista, 'dias')) / count($lista), 1),
            'paginasPorDia' => $paginasPorDia,
            'masLento' => count($lista) > 1 ? ['nombre' => $masLento['nombre'], 'ano' => $masLento['ano'], 'dias' => $masLento['dias']] : null,
            'masRapido' => count($lista) > 1 ? ['nombre' => $masRapido['nombre'], 'ano' => $masRapido['ano'], 'dias' => $masRapido['dias']] : null
        ];
    } // Fin bloqueRitmo()


    /////////////////////////////////////     PELÍCULAS     /////////////////////////////////////

    // Todas las películas vistas con los datos necesarios, con los mismos nombres de campo que usan los demás tipos
    private function filasPeliculas($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioPelicula AS id, p.nombrePelicula AS nombre, p.anoPelicula AS ano, up.ratingPelicula AS rating, up.favPelicula AS fav, up.fechaPelicula AS fecha, (up.notasPelicula IS NOT NULL AND up.notasPelicula <> '') AS notas, p.duracionPelicula AS duracion, p.ratingAvgPelicula AS ratingAvg, p.directorPelicula AS directores, p.actorPelicula AS actores, p.guionistaPelicula AS guionistas, p.generoPelicula AS generos, p.companiaPelicula AS productoras, p.paisPelicula AS paises, p.idiomaPelicula AS idiomas FROM usuariosxpeliculas up INNER JOIN peliculas p ON up.idPelicula = p.idPelicula WHERE up.idUsuario = :idUsuario AND up.pendientePelicula = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $rating = (float) $fila['rating'];
            $ratingAvg = (float) $fila['ratingAvg'];
            $duracion = (int) $fila['duracion'];

            // Una valoración de 0 estrellas cuenta como sin valorar
            $filas[] = [
                'id' => (int) $fila['id'],
                'nombre' => $fila['nombre'],
                'ano' => $fila['ano'] ? (int) $fila['ano'] : null,
                'rating' => $rating > 0 ? $rating : null,
                'fav' => (int) $fila['fav'],
                'fecha' => $fila['fecha'],
                'notas' => (int) $fila['notas'] == 1,
                'duracion' => $duracion > 0 ? $duracion : null,
                'ratingAvg' => $ratingAvg > 0 ? $ratingAvg : null,
                'directores' => $fila['directores'],
                'actores' => $fila['actores'],
                'guionistas' => $fila['guionistas'],
                'generos' => $fila['generos'],
                'productoras' => $fila['productoras'],
                'paises' => $fila['paises'],
                'idiomas' => $fila['idiomas']
            ];
        }

        return $filas;
    } // Fin filasPeliculas()

    // Bloques de la ventana de detalle de películas. Para quitar una estadística basta con borrar su línea
    private function detallePeliculas($conexion)
    {
        $filas = $this->filasPeliculas($conexion);

        if (count($filas) == 0) {
            return ['bloques' => []];
        }

        return $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($filas, $this->contarPendientes($conexion, 'pelicula')),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'pelicula')],
            'valoraciones' => $this->bloqueValoraciones($filas),
            'meses' => $this->bloqueMeses($filas),
            'anos' => $this->bloqueAnos($filas),
            'anosSalida' => $this->bloqueAnosSalida($filas),
            'publico' => $this->bloquePublico($filas),
            'generos' => $this->bloqueGeneros($filas),
            'tiempo' => $this->bloqueTiempo($filas),
            'personas' => $this->bloqueListas($filas, ['directores' => 2, 'actores' => 2, 'guionistas' => 2, 'productoras' => 2]),
            'paisesIdiomas' => $this->bloqueListas($filas, ['paises' => 1, 'idiomas' => 1])
        ]);
    } // Fin detallePeliculas()


    /////////////////////////////////////     VIDEOJUEGOS     /////////////////////////////////////

    private function filasJuegos($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioJuego AS id, p.nombreJuego AS nombre, p.anoJuego AS ano, up.ratingJuego AS rating, up.favJuego AS fav, up.fechaJuego AS fecha, up.fechaInicioJuego AS inicio, up.plataformaJuego AS plataforma, (up.notasJuego IS NOT NULL AND up.notasJuego <> '') AS notas, p.duracionJuego AS duracion, p.ratingAvgJuego AS ratingAvg, p.desarrolladorJuego AS desarrolladores, p.editorJuego AS editores, p.franquiciaJuego AS franquicias, p.generoJuego AS generos FROM usuariosxjuegos up INNER JOIN juegos p ON up.idJuego = p.idJuego WHERE up.idUsuario = :idUsuario AND up.pendienteJuego = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $rating = (float) $fila['rating'];
            $ratingAvg = (float) $fila['ratingAvg'];

            // La duración se guarda como texto en horas ("12.5 h"). La pasamos a minutos
            $horas = (float) $fila['duracion'];

            $filas[] = [
                'id' => (int) $fila['id'],
                'nombre' => $fila['nombre'],
                'ano' => $fila['ano'] ? (int) $fila['ano'] : null,
                'rating' => $rating > 0 ? $rating : null,
                'fav' => (int) $fila['fav'],
                'fecha' => $fila['fecha'],
                'inicio' => $fila['inicio'],
                'plataforma' => $fila['plataforma'],
                'notas' => (int) $fila['notas'] == 1,
                'duracion' => $horas > 0 ? (int) round($horas * 60) : null,
                'ratingAvg' => $ratingAvg > 0 ? $ratingAvg : null,
                'desarrolladores' => $fila['desarrolladores'],
                'editores' => $fila['editores'],
                'franquicias' => $fila['franquicias'],
                'generos' => $fila['generos']
            ];
        }

        return $filas;
    } // Fin filasJuegos()

    // Juegos jugados en cada plataforma (la que elegiste al registrarlos)
    private function bloquePlataformas($filas)
    {
        $lista = $this->masFrecuentes($this->contarNombres($filas, 'plataforma'), 1, 10);

        return empty($lista) ? null : ['lista' => $lista];
    } // Fin bloquePlataformas()

    private function detalleJuegos($conexion)
    {
        $filas = $this->filasJuegos($conexion);

        if (count($filas) == 0) {
            return ['bloques' => []];
        }

        return $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($filas, $this->contarPendientes($conexion, 'juego')),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'juego')],
            'valoraciones' => $this->bloqueValoraciones($filas),
            'meses' => $this->bloqueMeses($filas),
            'anos' => $this->bloqueAnos($filas),
            'anosSalida' => $this->bloqueAnosSalida($filas),
            'publico' => $this->bloquePublico($filas),
            'generos' => $this->bloqueGeneros($filas),
            'plataformas' => $this->bloquePlataformas($filas),
            'tiempo' => $this->bloqueTiempo($filas),
            'ritmo' => $this->bloqueRitmo($filas),
            'empresas' => $this->bloqueListas($filas, ['desarrolladores' => 2, 'editores' => 2, 'franquicias' => 2])
        ]);
    } // Fin detalleJuegos()


    /////////////////////////////////////     LIBROS     /////////////////////////////////////

    private function filasLibros($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioLibro AS id, p.nombreLibro AS nombre, p.anoLibro AS ano, up.ratingLibro AS rating, up.favLibro AS fav, up.fechaLibro AS fecha, up.fechaInicioLibro AS inicio, (up.notasLibro IS NOT NULL AND up.notasLibro <> '') AS notas, p.paginasLibro AS paginas, p.ratingAvgLibro AS ratingAvg, p.autorLibro AS autores, p.generoLibro AS generos, p.temaLibro AS temas, p.idiomaLibro AS idiomas FROM usuariosxlibros up INNER JOIN libros p ON up.idLibro = p.idLibro WHERE up.idUsuario = :idUsuario AND up.pendienteLibro = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $rating = (float) $fila['rating'];
            $ratingAvg = (float) $fila['ratingAvg'];
            $paginas = (int) $fila['paginas'];

            $filas[] = [
                'id' => (int) $fila['id'],
                'nombre' => $fila['nombre'],
                'ano' => $fila['ano'] ? (int) $fila['ano'] : null,
                'rating' => $rating > 0 ? $rating : null,
                'fav' => (int) $fila['fav'],
                'fecha' => $fila['fecha'],
                'inicio' => $fila['inicio'],
                'notas' => (int) $fila['notas'] == 1,
                'paginas' => $paginas > 0 ? $paginas : null,
                'ratingAvg' => $ratingAvg > 0 ? $ratingAvg : null,
                'autores' => $fila['autores'],
                'generos' => $fila['generos'],
                'temas' => $fila['temas'],
                'idiomas' => $fila['idiomas']
            ];
        }

        return $filas;
    } // Fin filasLibros()

    // Páginas leídas en total, páginas por libro y los libros más largo y más corto
    private function bloquePaginas($filas)
    {
        $conPaginas = array_values(array_filter($filas, function ($fila) {
            return $fila['paginas'] !== null;
        }));

        if (count($conPaginas) == 0) {
            return null;
        }

        $total = array_sum(array_column($conPaginas, 'paginas'));

        usort($conPaginas, function ($a, $b) {
            return [$b['paginas'], $a['nombre']] <=> [$a['paginas'], $b['nombre']];
        });

        $largo = $conPaginas[0];
        $corto = $conPaginas[count($conPaginas) - 1];

        return [
            'total' => $total,
            'media' => (int) round($total / count($conPaginas)),
            'registros' => count($conPaginas),
            'largo' => ['nombre' => $largo['nombre'], 'ano' => $largo['ano'], 'paginas' => $largo['paginas']],
            'corto' => ['nombre' => $corto['nombre'], 'ano' => $corto['ano'], 'paginas' => $corto['paginas']]
        ];
    } // Fin bloquePaginas()

    private function detalleLibros($conexion)
    {
        $filas = $this->filasLibros($conexion);

        if (count($filas) == 0) {
            return ['bloques' => []];
        }

        return $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($filas, $this->contarPendientes($conexion, 'libro')),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'libro')],
            'valoraciones' => $this->bloqueValoraciones($filas),
            'meses' => $this->bloqueMeses($filas),
            'anos' => $this->bloqueAnos($filas),
            'anosSalida' => $this->bloqueAnosSalida($filas),
            'publico' => $this->bloquePublico($filas),
            'generos' => $this->bloqueGeneros($filas),
            'paginas' => $this->bloquePaginas($filas),
            'ritmo' => $this->bloqueRitmo($filas),
            'autores' => $this->bloqueListas($filas, ['autores' => 2, 'temas' => 2]),
            'idiomas' => $this->bloqueListas($filas, ['idiomas' => 1])
        ]);
    } // Fin detalleLibros()



    /////////////////////////////////////     SERIES     /////////////////////////////////////

    // Pasa los datos comunes de una fila de la base de datos al formato que usan los bloques. Una valoración de 0 estrellas cuenta como sin valorar
    private function filaComun($fila)
    {
        $rating = (float) $fila['rating'];
        $ratingAvg = (float) $fila['ratingAvg'];

        return [
            'id' => (int) $fila['id'],
            'nombre' => $fila['nombre'],
            'ano' => $fila['ano'] ? (int) $fila['ano'] : null,
            'rating' => $rating > 0 ? $rating : null,
            'fav' => (int) $fila['fav'],
            'fecha' => $fila['fecha'],
            'notas' => (int) $fila['notas'] == 1,
            'ratingAvg' => $ratingAvg > 0 ? $ratingAvg : null
        ];
    } // Fin filaComun()

    private function filasSeries($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioSerie AS id, s.nombreSerie AS nombre, s.anoSerie AS ano, up.ratingSerie AS rating, up.favSerie AS fav, up.fechaSerie AS fecha, up.estadoSerie AS estado, (up.notasSerie IS NOT NULL AND up.notasSerie <> '') AS notas, s.ratingAvgSerie AS ratingAvg, s.creadorSerie AS creadores, s.actorSerie AS actores, s.companiaSerie AS productoras, s.generoSerie AS generos, s.paisSerie AS paises, s.idiomaSerie AS idiomas, s.temporadasSerie AS temporadas, s.episodiosSerie AS episodios FROM usuariosxseries up INNER JOIN series s ON up.idSerie = s.idSerie WHERE up.idUsuario = :idUsuario AND up.pendienteSerie = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $filas[] = $this->filaComun($fila) + [
                'estado' => $fila['estado'],
                'creadores' => $fila['creadores'],
                'actores' => $fila['actores'],
                'productoras' => $fila['productoras'],
                'generos' => $fila['generos'],
                'paises' => $fila['paises'],
                'idiomas' => $fila['idiomas'],
                'temporadas' => (int) $fila['temporadas'],
                'episodios' => (int) $fila['episodios']
            ];
        }

        return $filas;
    } // Fin filasSeries()

    private function filasTemporadas($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioTemporada AS id, t.nombreTemporada AS nombre, t.anoTemporada AS ano, up.ratingTemporada AS rating, up.favTemporada AS fav, up.fechaTemporada AS fecha, (up.notasTemporada IS NOT NULL AND up.notasTemporada <> '') AS notas, t.ratingAvgTemporada AS ratingAvg, t.episodiosTemporada AS episodios, s.idSerie AS idSerie, s.nombreSerie AS serie, s.generoSerie AS generos FROM usuariosxtemporadas up INNER JOIN seriestemporadas t ON up.idTemporada = t.idTemporada INNER JOIN series s ON t.idSerie = s.idSerie WHERE up.idUsuario = :idUsuario AND up.pendienteTemporada = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            $filas[] = $this->filaComun($fila) + [
                'episodios' => (int) $fila['episodios'],
                'idSerie' => (int) $fila['idSerie'],
                'serie' => $fila['serie'],
                'generos' => $fila['generos']
            ];
        }

        return $filas;
    } // Fin filasTemporadas()

    private function filasEpisodios($conexion)
    {
        $consulta = $conexion->prepare("SELECT up.idUsuarioEpisodio AS id, e.nombreEpisodio AS nombre, e.anoEpisodio AS ano, up.ratingEpisodio AS rating, up.favEpisodio AS fav, up.fechaEpisodio AS fecha, (up.notasEpisodio IS NOT NULL AND up.notasEpisodio <> '') AS notas, e.ratingAvgEpisodio AS ratingAvg, e.duracionEpisodio AS duracion, s.idSerie AS idSerie, s.nombreSerie AS serie, s.generoSerie AS generos FROM usuariosxepisodios up INNER JOIN seriesepisodios e ON up.idEpisodio = e.idEpisodio INNER JOIN seriestemporadas t ON e.idTemporada = t.idTemporada INNER JOIN series s ON t.idSerie = s.idSerie WHERE up.idUsuario = :idUsuario AND up.pendienteEpisodio = 0");

        $consulta->bindParam(':idUsuario', $this->idUsuario);
        $consulta->execute();

        $filas = [];

        foreach ($consulta->fetchAll(PDO::FETCH_ASSOC) as $fila) {
            // La duración se guarda como texto ("45 min"). Nos quedamos con los minutos
            $minutos = (int) $fila['duracion'];

            $filas[] = $this->filaComun($fila) + [
                'duracion' => $minutos > 0 ? $minutos : null,
                'idSerie' => (int) $fila['idSerie'],
                'serie' => $fila['serie'],
                'generos' => $fila['generos']
            ];
        }

        return $filas;
    } // Fin filasEpisodios()

    // Números de la pestaña general: lo registrado de cada una de las tres partes, sus pendientes, favoritos, valoración media y fechas
    private function bloqueGeneralSeries($series, $temporadas, $episodios, $pendientes)
    {
        $todas = array_merge($series, $temporadas, $episodios);

        $valoradas = array_filter($todas, function ($fila) {
            return $fila['rating'] !== null;
        });

        $fechas = array_filter(array_column($todas, 'fecha'));

        return [
            'series' => count($series),
            'temporadas' => count($temporadas),
            'episodios' => count($episodios),
            'pendientes' => $pendientes,
            'favoritos' => count(array_filter($todas, function ($fila) {
                return $fila['fav'] == 1;
            })),
            'media' => count($valoradas) > 0 ? round(array_sum(array_column($valoradas, 'rating')) / count($valoradas), 2) : null,
            'conNotas' => count(array_filter(array_column($todas, 'notas'))),
            'primerRegistro' => count($fechas) > 0 ? min($fechas) : null,
            'ultimoRegistro' => count($fechas) > 0 ? max($fechas) : null
        ];
    } // Fin bloqueGeneralSeries()

    // Cuántas series hay en cada estado (terminada, viendo, esperando, abandonada)
    private function bloqueEstados($filas)
    {
        $estados = [];

        foreach (['Terminada', 'Viendo', 'Esperando', 'Abandonada'] as $estado) {
            $n = count(array_filter($filas, function ($fila) use ($estado) {
                return $fila['estado'] === $estado;
            }));

            if ($n > 0) {
                $estados[$estado] = $n;
            }
        }

        // Si ninguna serie tiene estado no hay nada que mostrar
        if (empty($estados)) {
            return null;
        }

        return [
            'estados' => $estados,
            'sinEstado' => count(array_filter($filas, function ($fila) {
                return $fila['estado'] === null || $fila['estado'] === '';
            }))
        ];
    } // Fin bloqueEstados()

    // Temporadas y episodios que tienen las series (no los que has registrado) y la más larga y la más corta
    private function bloqueLongitudSeries($filas)
    {
        $conEpisodios = array_values(array_filter($filas, function ($fila) {
            return $fila['episodios'] > 0;
        }));

        if (count($conEpisodios) == 0) {
            return null;
        }

        $conTemporadas = array_filter($filas, function ($fila) {
            return $fila['temporadas'] > 0;
        });

        usort($conEpisodios, function ($a, $b) {
            return [$b['episodios'], $a['nombre']] <=> [$a['episodios'], $b['nombre']];
        });

        $resumir = function ($serie) {
            return ['nombre' => $serie['nombre'], 'ano' => $serie['ano'], 'temporadas' => $serie['temporadas'], 'episodios' => $serie['episodios']];
        };

        return [
            'mediaTemporadas' => count($conTemporadas) > 0 ? round(array_sum(array_column($conTemporadas, 'temporadas')) / count($conTemporadas), 1) : null,
            'mediaEpisodios' => (int) round(array_sum(array_column($conEpisodios, 'episodios')) / count($conEpisodios)),
            'larga' => $resumir($conEpisodios[0]),
            'corta' => count($conEpisodios) > 1 ? $resumir($conEpisodios[count($conEpisodios) - 1]) : null
        ];
    } // Fin bloqueLongitudSeries()

    // Series de las que más temporadas o episodios has registrado (solo las que tienen 2 o más)
    private function bloqueSeriesTop($filas)
    {
        $porSerie = [];

        foreach ($filas as $fila) {
            $clave = $fila['idSerie'];

            if (!isset($porSerie[$clave])) {
                $porSerie[$clave] = ['nombre' => $fila['serie'], 'n' => 0, 'suma' => 0, 'valoradas' => 0];
            }

            $porSerie[$clave]['n']++;

            if ($fila['rating'] !== null) {
                $porSerie[$clave]['suma'] += $fila['rating'];
                $porSerie[$clave]['valoradas']++;
            }
        }

        $lista = [];

        foreach ($porSerie as $datos) {
            if ($datos['n'] >= 2) {
                $lista[] = [
                    'nombre' => $datos['nombre'],
                    'n' => $datos['n'],
                    'media' => $datos['valoradas'] > 0 ? round($datos['suma'] / $datos['valoradas'], 2) : null
                ];
            }
        }

        if (empty($lista)) {
            return null;
        }

        usort($lista, function ($a, $b) {
            return [$b['n'], $a['nombre']] <=> [$a['n'], $b['nombre']];
        });

        return ['lista' => array_slice($lista, 0, 5)];
    } // Fin bloqueSeriesTop()

    // Episodios que tienen las temporadas registradas (no los que has visto) y la que más tiene
    private function bloqueTamanoTemporadas($filas)
    {
        $conEpisodios = array_values(array_filter($filas, function ($fila) {
            return $fila['episodios'] > 0;
        }));

        if (count($conEpisodios) == 0) {
            return null;
        }

        usort($conEpisodios, function ($a, $b) {
            return [$b['episodios'], $a['nombre']] <=> [$a['episodios'], $b['nombre']];
        });

        $mayor = $conEpisodios[0];

        return [
            'media' => round(array_sum(array_column($conEpisodios, 'episodios')) / count($conEpisodios), 1),
            'mayor' => ['nombre' => $mayor['nombre'], 'ano' => $mayor['ano'], 'episodios' => $mayor['episodios']]
        ];
    } // Fin bloqueTamanoTemporadas()

    // Ventana de detalle de series: una pestaña general y una por cada parte. Para quitar una estadística basta con borrar su línea
    private function detalleSeries($conexion)
    {
        $series = $this->filasSeries($conexion);
        $temporadas = $this->filasTemporadas($conexion);
        $episodios = $this->filasEpisodios($conexion);

        // Sin ninguna serie, temporada ni episodio no hay nada que mostrar
        if (count($series) + count($temporadas) + count($episodios) == 0) {
            return ['pestanas' => []];
        }

        $pendientes = [
            'serie' => $this->contarPendientes($conexion, 'serie'),
            'temporada' => $this->contarPendientes($conexion, 'temporada'),
            'episodio' => $this->contarPendientes($conexion, 'episodio')
        ];

        $todas = array_merge($series, $temporadas, $episodios);

        $pestanas = [];

        $pestanas['general'] = $this->devolverBloques([
            'generalNumeros' => $this->bloqueGeneralSeries($series, $temporadas, $episodios, $pendientes),
            'meses' => $this->bloqueMeses($todas),
            'anos' => $this->bloqueAnos($todas),
            'tiempo' => $this->bloqueTiempo($episodios)
        ]);

        // Las pestañas sin registros se envían vacías y la página dice que no hay
        $pestanas['serie'] = count($series) == 0 ? ['bloques' => []] : $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($series, $pendientes['serie']),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'serie')],
            'estados' => $this->bloqueEstados($series),
            'valoraciones' => $this->bloqueValoraciones($series),
            'meses' => $this->bloqueMeses($series),
            'anos' => $this->bloqueAnos($series),
            'anosSalida' => $this->bloqueAnosSalida($series),
            'publico' => $this->bloquePublico($series),
            'generos' => $this->bloqueGeneros($series),
            'longitud' => $this->bloqueLongitudSeries($series),
            'personas' => $this->bloqueListas($series, ['creadores' => 2, 'actores' => 2, 'productoras' => 2]),
            'paisesIdiomas' => $this->bloqueListas($series, ['paises' => 1, 'idiomas' => 1])
        ]);

        $pestanas['temporada'] = count($temporadas) == 0 ? ['bloques' => []] : $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($temporadas, $pendientes['temporada']),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'temporada')],
            'valoraciones' => $this->bloqueValoraciones($temporadas),
            'meses' => $this->bloqueMeses($temporadas),
            'anos' => $this->bloqueAnos($temporadas),
            'anosSalida' => $this->bloqueAnosSalida($temporadas),
            'publico' => $this->bloquePublico($temporadas),
            'generos' => $this->bloqueGeneros($temporadas),
            'seriesTop' => $this->bloqueSeriesTop($temporadas),
            'tamano' => $this->bloqueTamanoTemporadas($temporadas)
        ]);

        $pestanas['episodio'] = count($episodios) == 0 ? ['bloques' => []] : $this->devolverBloques([
            'numeros' => $this->bloqueNumeros($episodios, $pendientes['episodio']),
            'top' => ['huecos' => $this->leerDestacados($conexion, 'episodio')],
            'valoraciones' => $this->bloqueValoraciones($episodios),
            'meses' => $this->bloqueMeses($episodios),
            'anos' => $this->bloqueAnos($episodios),
            'anosSalida' => $this->bloqueAnosSalida($episodios),
            'publico' => $this->bloquePublico($episodios),
            'generos' => $this->bloqueGeneros($episodios),
            'tiempo' => $this->bloqueTiempo($episodios),
            'seriesTop' => $this->bloqueSeriesTop($episodios)
        ]);

        return ['pestanas' => $pestanas];
    } // Fin detalleSeries()

    /////////////////////////////////////     VENTANA DE DETALLE     /////////////////////////////////////

    // Estadísticas completas de una categoría, para la ventana de detalle
    public function detalle($tipo)
    {
        $conexion = conexionBD();

        if (is_array($conexion)) {
            return $conexion;
        } else {
            try {
                switch ($tipo) {

                    case 'pelicula':
                        return $this->detallePeliculas($conexion);

                    case 'juego':
                        return $this->detalleJuegos($conexion);

                    case 'libro':
                        return $this->detalleLibros($conexion);

                    case 'serie':
                        return $this->detalleSeries($conexion);

                    default:
                        return [
                            'error' => 'Las estadísticas de esta categoría todavía no están disponibles.'
                        ];
                }
            } catch (PDOException $error) {
                $respuesta = [
                    'error' => 'Ocurrió un error al obtener las estadísticas de la categoría.',
                    'error_tecnico' => $error
                ];

                $conexion = null;
                return $respuesta;
            }
        } // Fin else
    } // Fin detalle()

} // Fin clase Estadisticas