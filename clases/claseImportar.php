<?php

require_once __DIR__ . '/../includes/conexionBD.php';
require_once __DIR__ . '/clasePelicula.php';
require_once __DIR__ . '/claseUsuarioxPelicula.php';
require_once __DIR__ . '/claseApiPelicula.php';

class Importar
{
    public $idUsuario;

    function __construct($idUsuario = null)
    {
        $this->idUsuario = $idUsuario;
    } // Fin __construct


    /////////////////////////////////////     LEER EL ZIP     /////////////////////////////////////

    // Convierte el contenido de un CSV en una lista de filas, cada una con los nombres de columna de la primera línea
    private function leerCsv($contenido)
    {
        // Quitamos la marca BOM del principio, si la tiene
        $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido);

        $flujo = fopen('php://temp', 'r+');
        fwrite($flujo, $contenido);
        rewind($flujo);

        $cabecera = fgetcsv($flujo, 0, ',', '"', '');

        if ($cabecera === false || $cabecera === [null]) {
            fclose($flujo);
            return [];
        }

        $cabecera = array_map('trim', $cabecera);
        $filas = [];

        while (($fila = fgetcsv($flujo, 0, ',', '"', '')) !== false) {
            // Líneas vacías
            if ($fila === [null]) {
                continue;
            }

            $fila = array_pad($fila, count($cabecera), '');
            $filas[] = array_combine($cabecera, array_slice($fila, 0, count($cabecera)));
        }

        fclose($flujo);

        return $filas;
    } // Fin leerCsv()

    // Busca en el zip uno de los archivos de Letterboxd. Vale el de la raíz o el de una única carpeta que lo contenga todo, nunca los de deleted, orphaned, lists o likes
    private function buscarEntrada($nombres, $objetivo)
    {
        foreach ($nombres as $nombre) {
            if ($nombre === $objetivo) {
                return $nombre;
            }
        }

        $esperado = explode('/', $objetivo);

        foreach ($nombres as $nombre) {
            $partes = explode('/', $nombre);

            if (count($partes) == count($esperado) + 1 && !in_array($partes[0], ['deleted', 'orphaned', 'lists', 'likes', ''], true) && array_slice($partes, 1) === $esperado) {
                return $nombre;
            }
        }

        return null;
    } // Fin buscarEntrada()

    // Fecha del tipo 2022-06-26, o null si está vacía o no es válida
    private function fechaValida($texto)
    {
        $texto = trim((string) $texto);

        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $texto, $partes) || !checkdate((int) $partes[2], (int) $partes[3], (int) $partes[1])) {
            return null;
        }

        return $texto;
    } // Fin fechaValida()

    // Valoración de 0,5 a 5 de medio en medio punto, o null si está vacía o no es válida
    private function valoracionValida($texto)
    {
        $texto = trim((string) $texto);

        if (!is_numeric($texto)) {
            return null;
        }

        $valor = (float) $texto;

        if ($valor < 0.5 || $valor > 5 || fmod($valor * 2, 1) != 0) {
            return null;
        }

        return $valor;
    } // Fin valoracionValida()

    // Pasa una reseña de Letterboxd (que puede llevar HTML) a texto normal
    private function limpiarReview($html)
    {
        $texto = str_replace(["\r\n", "\r"], "\n", (string) $html);

        // Las citas pasan a líneas que empiezan por "> "
        $texto = preg_replace_callback('/<\s*blockquote[^>]*>(.*?)<\s*\/\s*blockquote\s*>/is', function ($coincidencia) {
            $interior = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $coincidencia[1]);
            $interior = preg_replace('/<\s*\/\s*p\s*>/i', "\n", $interior);
            $interior = trim(strip_tags($interior));

            $lineas = array_filter(array_map('trim', explode("\n", $interior)), 'strlen');

            return "\n\n> " . implode("\n> ", $lineas) . "\n\n";
        }, $texto);

        // Saltos de línea y de párrafo, y elementos de lista
        $texto = preg_replace('/<\s*br\s*\/?\s*>/i', "\n", $texto);
        $texto = preg_replace('/<\s*\/\s*(p|div|ul|ol)\s*>/i', "\n\n", $texto);
        $texto = preg_replace('/<\s*li[^>]*>/i', "\n• ", $texto);

        // El resto de etiquetas (negrita, cursiva, enlaces...) se quitan y se deja su texto
        $texto = strip_tags($texto);
        $texto = html_entity_decode($texto, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $texto = str_replace("\xC2\xA0", ' ', $texto);

        // Quitamos espacios y líneas en blanco de más
        $texto = preg_replace('/[ \t]+\n/', "\n", $texto);
        $texto = preg_replace('/\n{3,}/', "\n\n", $texto);
        $texto = trim($texto);

        return mb_substr($texto, 0, 10000);
    } // Fin limpiarReview()

    // Ordena las entradas de una misma película (visionados o reseñas): primero las que no son rewatch y, entre ellas, la fecha más antigua
    private function ordenarEntradas($entradas)
    {
        usort($entradas, function ($a, $b) {
            return [$a['rewatch'] ? 1 : 0, $a['fecha'] ?? '9999-99-99'] <=> [$b['rewatch'] ? 1 : 0, $b['fecha'] ?? '9999-99-99'];
        });

        return $entradas;
    } // Fin ordenarEntradas()

    // Une los archivos de Letterboxd en una única lista de películas, cada una con lo que hay que registrar
    private function unir($archivos)
    {
        $peliculas = [];

        // Devuelve la clave de la película de esa fila (nombre y año), creándola si todavía no estaba
        $obtener = function ($fila) use (&$peliculas) {
            $nombre = trim($fila['Name'] ?? '');

            if ($nombre === '') {
                return null;
            }

            $ano = ctype_digit(trim($fila['Year'] ?? '')) ? (int) trim($fila['Year']) : null;
            $clave = $nombre . '|' . $ano;

            if (!isset($peliculas[$clave])) {
                $peliculas[$clave] = ['nombre' => $nombre, 'ano' => $ano, 'diario' => [], 'reviews' => [], 'rating' => null, 'visto' => false, 'pendiente' => false, 'like' => false];
            }

            return $clave;
        };

        foreach ($archivos['diary'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['visto'] = true;
                $peliculas[$clave]['diario'][] = [
                    'rating' => $this->valoracionValida($fila['Rating'] ?? ''),
                    'rewatch' => strtolower(trim($fila['Rewatch'] ?? '')) == 'yes',
                    'fecha' => $this->fechaValida($fila['Watched Date'] ?? '')
                ];
            }
        }

        foreach ($archivos['ratings'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['visto'] = true;
                $peliculas[$clave]['rating'] = $this->valoracionValida($fila['Rating'] ?? '');
            }
        }

        foreach ($archivos['watched'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['visto'] = true;
            }
        }

        foreach ($archivos['reviews'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['visto'] = true;
                $peliculas[$clave]['reviews'][] = [
                    'rewatch' => strtolower(trim($fila['Rewatch'] ?? '')) == 'yes',
                    'fecha' => $this->fechaValida($fila['Watched Date'] ?? ''),
                    'texto' => $this->limpiarReview($fila['Review'] ?? '')
                ];
            }
        }

        foreach ($archivos['watchlist'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['pendiente'] = true;
            }
        }

        foreach ($archivos['likes'] as $fila) {
            $clave = $obtener($fila);

            if ($clave !== null) {
                $peliculas[$clave]['like'] = true;
            }
        }

        $items = [];
        $resumen = ['vistas' => 0, 'conFecha' => 0, 'conValoracion' => 0, 'favoritas' => 0, 'conNotas' => 0, 'pendientes' => 0, 'rewatchs' => 0, 'likesSinVer' => 0];

        foreach ($peliculas as $pelicula) {

            if ($pelicula['visto']) {
                $entradas = $this->ordenarEntradas($pelicula['diario']);

                // El primer registro: la visualización original
                $fecha = $entradas[0]['fecha'] ?? null;

                // La valoración es la de ratings.csv (la actual) y, si no está, la primera que haya en el diario
                $rating = $pelicula['rating'];

                if ($rating === null) {
                    foreach ($entradas as $entrada) {
                        if ($entrada['rating'] !== null) {
                            $rating = $entrada['rating'];
                            break;
                        }
                    }
                }

                // Las notas son la reseña del primer registro (si no tiene, la primera que haya)
                $notas = null;

                foreach ($this->ordenarEntradas($pelicula['reviews']) as $review) {
                    if ($review['texto'] !== '') {
                        $notas = $review['texto'];
                        break;
                    }
                }

                $items[] = [
                    'nombre' => $pelicula['nombre'],
                    'ano' => $pelicula['ano'],
                    'estado' => 'vista',
                    'rating' => $rating,
                    'fecha' => $fecha,
                    'fav' => $pelicula['like'] ? 1 : 0,
                    'notas' => $notas
                ];

                $resumen['vistas']++;
                $resumen['conFecha'] += $fecha !== null ? 1 : 0;
                $resumen['conValoracion'] += $rating !== null ? 1 : 0;
                $resumen['favoritas'] += $pelicula['like'] ? 1 : 0;
                $resumen['conNotas'] += $notas !== null ? 1 : 0;
                $resumen['rewatchs'] += max(0, count($pelicula['diario']) - 1);
            } elseif ($pelicula['pendiente']) {
                $items[] = [
                    'nombre' => $pelicula['nombre'],
                    'ano' => $pelicula['ano'],
                    'estado' => 'pendiente',
                    'rating' => null,
                    'fecha' => null,
                    'fav' => 0,
                    'notas' => null
                ];

                $resumen['pendientes']++;
                $resumen['likesSinVer'] += $pelicula['like'] ? 1 : 0;
            } else {
                // Solo aparece en los likes: no está vista ni pendiente, así que no se importa
                $resumen['likesSinVer'] += $pelicula['like'] ? 1 : 0;
            }
        }

        // Primero las vistas, de la más antigua a la más reciente (las que no tienen fecha, al final de las vistas) y luego las pendientes
        usort($items, function ($a, $b) {
            return [$a['estado'] == 'vista' ? 0 : 1, $a['fecha'] === null ? 1 : 0, $a['fecha'] ?? '', $a['nombre']] <=> [$b['estado'] == 'vista' ? 0 : 1, $b['fecha'] === null ? 1 : 0, $b['fecha'] ?? '', $b['nombre']];
        });

        return ['peliculas' => $items, 'resumen' => $resumen];
    } // Fin unir()

    // Lee el zip de Letterboxd y devuelve las películas que hay que importar y un resumen. No escribe nada en la Base de Datos
    public function analizarZip($ruta)
    {
        if (!class_exists('ZipArchive')) {
            return ['error' => 'Tu PHP no tiene activada la extensión zip, que hace falta para leer el archivo.'];
        }

        $zip = new ZipArchive();

        if ($zip->open($ruta) !== true) {
            return ['error' => 'El archivo no es un zip válido.'];
        }

        if ($zip->numFiles > 2000) {
            $zip->close();
            return ['error' => 'El zip tiene demasiados archivos.'];
        }

        $nombres = [];

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $nombres[] = $zip->getNameIndex($i);
        }

        $archivos = ['diary' => [], 'ratings' => [], 'watched' => [], 'watchlist' => [], 'reviews' => [], 'likes' => []];
        $objetivos = ['diary' => 'diary.csv', 'ratings' => 'ratings.csv', 'watched' => 'watched.csv', 'watchlist' => 'watchlist.csv', 'reviews' => 'reviews.csv', 'likes' => 'likes/films.csv'];
        $encontrados = [];

        foreach ($objetivos as $clave => $objetivo) {
            $entrada = $this->buscarEntrada($nombres, $objetivo);

            if ($entrada === null) {
                continue;
            }

            $informacion = $zip->statName($entrada);

            if ($informacion === false || $informacion['size'] > 20 * 1024 * 1024) {
                $zip->close();
                return ['error' => 'El archivo ' . $objetivo . ' es demasiado grande.'];
            }

            $contenido = $zip->getFromName($entrada);

            if ($contenido !== false) {
                $archivos[$clave] = $this->leerCsv($contenido);
                $encontrados[] = $objetivo;
            }
        }

        $zip->close();

        // Tiene que traer al menos uno de los cuatro archivos principales
        if (count(array_intersect($encontrados, ['diary.csv', 'ratings.csv', 'watched.csv', 'watchlist.csv'])) == 0) {
            return ['error' => 'Este zip no parece una exportación de Letterboxd: no tiene diary.csv, ratings.csv, watched.csv ni watchlist.csv.'];
        }

        $resultado = $this->unir($archivos);
        $resultado['resumen']['archivos'] = $encontrados;

        return $resultado;
    } // Fin analizarZip()


    /////////////////////////////////////     IMPORTAR UNA PELÍCULA     /////////////////////////////////////

    // Comprueba los datos de una película que llegan del navegador y los deja limpios. Si algo no es válido devuelve null
    public function validarItem($item)
    {
        if (!is_array($item)) {
            return null;
        }

        $nombre = isset($item['nombre']) && is_string($item['nombre']) ? trim($item['nombre']) : '';

        if ($nombre === '' || mb_strlen($nombre) > 300) {
            return null;
        }

        $ano = null;

        if (isset($item['ano']) && $item['ano'] !== '') {
            if (!is_numeric($item['ano']) || (int) $item['ano'] < 1870 || (int) $item['ano'] > 2100) {
                return null;
            }

            $ano = (int) $item['ano'];
        }

        $estado = $item['estado'] ?? '';

        if (!in_array($estado, ['vista', 'pendiente'], true)) {
            return null;
        }

        $rating = null;
        $fecha = null;
        $fav = 0;
        $notas = null;

        if ($estado == 'vista') {
            if (isset($item['rating']) && $item['rating'] !== '') {
                $rating = $this->valoracionValida($item['rating']);

                if ($rating === null) {
                    return null;
                }
            }

            if (!empty($item['fecha'])) {
                $fecha = $this->fechaValida($item['fecha']);

                if ($fecha === null) {
                    return null;
                }
            }

            $fav = !empty($item['fav']) ? 1 : 0;

            if (isset($item['notas']) && is_string($item['notas']) && trim($item['notas']) !== '') {
                $notas = mb_substr(trim($item['notas']), 0, 10000);
            }
        }

        return ['nombre' => $nombre, 'ano' => $ano, 'estado' => $estado, 'rating' => $rating, 'fecha' => $fecha, 'fav' => $fav, 'notas' => $notas];
    } // Fin validarItem()

    // Pasa un texto a minúsculas, sin acentos ni signos, para comparar títulos
    private function normalizar($texto)
    {
        $acentos = ['á' => 'a', 'à' => 'a', 'â' => 'a', 'ä' => 'a', 'ã' => 'a', 'å' => 'a', 'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i', 'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'ö' => 'o', 'õ' => 'o', 'ø' => 'o', 'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u', 'ñ' => 'n', 'ç' => 'c', 'ý' => 'y', 'ÿ' => 'y', 'ß' => 'ss', 'æ' => 'ae', 'œ' => 'oe'];

        $texto = strtr(mb_strtolower((string) $texto, 'UTF-8'), $acentos);

        return preg_replace('/[^\p{L}\p{N}]+/u', '', $texto);
    } // Fin normalizar()

    // Si TMDB ha rechazado la petición por exceso de peticiones por segundo
    private function esLimiteTmdb($respuesta)
    {
        return ($respuesta['error_tecnico']['status_code'] ?? null) == 25;
    } // Fin esLimiteTmdb()

    // Busca en TMDB y, si ha superado su límite de peticiones, espera un poco y lo intenta una vez más
    private function buscarConReintento($api, $nombre, $ano)
    {
        $resultados = $api->buscarPorNombreAno($nombre, $ano);

        if (isset($resultados['error']) && $this->esLimiteTmdb($resultados)) {
            sleep(2);
            $resultados = $api->buscarPorNombreAno($nombre, $ano);
        }

        return $resultados;
    } // Fin buscarConReintento()

    // Datos de una candidata para enseñarlos al usuario
    private function candidata($resultado)
    {
        $titulo = $resultado['title'] ?? '';
        $original = $resultado['original_title'] ?? '';

        return [
            'id' => (int) $resultado['id'],
            'titulo' => $titulo,
            'original' => $original !== '' && $this->normalizar($original) !== $this->normalizar($titulo) ? $original : null,
            'ano' => !empty($resultado['release_date']) ? (int) substr($resultado['release_date'], 0, 4) : null,
            'poster' => !empty($resultado['poster_path']) ? 'https://image.tmdb.org/t/p/w92' . $resultado['poster_path'] : null,
            'sinopsis' => !empty($resultado['overview']) ? mb_substr($resultado['overview'], 0, 220) : null
        ];
    } // Fin candidata()

    // Decide con los resultados de TMDB si hay una película segura, varias entre las que elegir o ninguna
    private function evaluar($resultados, $nombre, $ano)
    {
        $buscado = $this->normalizar($nombre);

        $parecidos = [];
        $mismoTitulo = [];
        $resto = [];

        foreach ($resultados as $resultado) {
            $anoResultado = !empty($resultado['release_date']) ? (int) substr($resultado['release_date'], 0, 4) : null;

            $titulo = $this->normalizar($resultado['title'] ?? '');
            $original = $this->normalizar($resultado['original_title'] ?? '');
            $igual = $buscado !== '' && ($buscado === $titulo || $buscado === $original);

            // Parecidos: mismo título y el mismo año o con un año de diferencia
            if ($igual && ($ano === null || ($anoResultado !== null && abs($anoResultado - $ano) <= 1))) {
                $parecidos[] = $resultado;
            } elseif ($igual) {
                $mismoTitulo[] = $resultado;
            } else {
                $resto[] = $resultado;
            }
        }

        // Una única película parecida: es esa. Si el año no coincide exactamente o tiene muy pocas valoraciones lo dejamos anotado para revisar
        if (count($parecidos) == 1) {
            $unico = $parecidos[0];
            $anoUnico = (int) substr($unico['release_date'] ?? '', 0, 4);

            return [
                'estado' => 'seguro',
                'resultado' => $unico,
                'aviso' => ($ano !== null && $anoUnico !== $ano) ? 'En Letterboxd es de ' . $ano . ' y en TMDB de ' . $anoUnico . '.' : null,
                'pocosVotos' => ($unico['vote_count'] ?? 0) < 10
            ];
        }

        if (count($parecidos) > 1) {
            // Si una tiene muchísimas más valoraciones que las demás, es casi seguro la que se busca
            usort($parecidos, function ($a, $b) {
                return ($b['vote_count'] ?? 0) <=> ($a['vote_count'] ?? 0);
            });

            $votosPrimera = $parecidos[0]['vote_count'] ?? 0;
            $votosSegunda = $parecidos[1]['vote_count'] ?? 0;

            if ($votosPrimera >= 100 && $votosPrimera >= 5 * $votosSegunda) {
                return [
                    'estado' => 'seguro',
                    'resultado' => $parecidos[0],
                    'aviso' => 'Había varias películas con ese título y un año parecido: se eligió la que más valoraciones tiene en TMDB (' . $votosPrimera . ').',
                    'pocosVotos' => false
                ];
            }

            return ['estado' => 'elegir', 'candidatas' => $parecidos, 'motivo' => 'Hay varias películas con ese nombre y un año parecido.'];
        }

        $candidatas = array_slice(array_merge($mismoTitulo, $resto), 0, 5);

        if (empty($candidatas)) {
            return ['estado' => 'noEncontrada'];
        }

        return ['estado' => 'elegir', 'candidatas' => $candidatas, 'motivo' => 'No hay ninguna coincidencia exacta con el nombre y el año.'];
    } // Fin evaluar()

    // Busca la película en TMDB por nombre y año
    private function buscarEnTmdb($nombre, $ano)
    {
        $api = new ApiPelicula();

        $resultados = $this->buscarConReintento($api, $nombre, null);

        if (isset($resultados['error'])) {
            return ['estado' => 'reintentar', 'mensaje' => $resultados['error']];
        }

        $evaluacion = $this->evaluar($resultados, $nombre, $ano);

        // Si la coincidencia es clara (mismo año, una sola película y con muchas valoraciones en TMDB) no hace falta más. Si no, buscamos también con el año y juntamos los resultados, porque Letterboxd y TMDB no siempre coinciden en el año
        $esClara = $evaluacion['estado'] == 'seguro' && $evaluacion['aviso'] === null && ($evaluacion['resultado']['vote_count'] ?? 0) >= 300;

        if ($ano !== null && !$esClara) {
            $conAno = $this->buscarConReintento($api, $nombre, $ano);

            if (isset($conAno['error'])) {
                return ['estado' => 'reintentar', 'mensaje' => $conAno['error']];
            }

            $todos = [];

            foreach (array_merge($resultados, $conAno) as $resultado) {
                $todos[$resultado['id']] = $resultado;
            }

            $evaluacion = $this->evaluar(array_values($todos), $nombre, $ano);
        }

        return $evaluacion;
    } // Fin buscarEnTmdb()

    // Devuelve el id de la película en nuestra tabla peliculas y, si todavía no está, la añade con todos sus detalles
    private function obtenerIdPelicula($idApi)
    {
        $pelicula = new Pelicula();
        $pelicula->idApi = $idApi;

        $id = $pelicula->existe();

        if (is_array($id)) {
            return ['estado' => 'error', 'mensaje' => $id['error']];
        }

        if ($id) {
            return ['id' => (int) $id];
        }

        $api = new ApiPelicula();
        $detalles = $api->detalles($idApi);

        if (isset($detalles['error'])) {
            if ($this->esLimiteTmdb($detalles) || is_string($detalles['error_tecnico'] ?? null)) {
                return ['estado' => 'reintentar', 'mensaje' => $detalles['error']];
            }

            return ['estado' => 'error', 'mensaje' => 'TMDB no tiene una película con el número ' . $idApi . '.'];
        }

        $datos = $api->transformarDatos($detalles);

        $valor = function ($clave) use ($datos) {
            return empty($datos[$clave]) ? null : $datos[$clave];
        };

        $pelicula->nombrePelicula = $valor('nombrePelicula');
        $pelicula->directorPelicula = $valor('directorPelicula');
        $pelicula->actorPelicula = $valor('actorPelicula');
        $pelicula->guionistaPelicula = $valor('guionistaPelicula');
        $pelicula->generoPelicula = $valor('generoPelicula');
        $pelicula->anoPelicula = $valor('anoPelicula');
        $pelicula->companiaPelicula = $valor('companiaPelicula');
        $pelicula->duracionPelicula = $valor('duracionPelicula');
        $pelicula->ratingAvgPelicula = $valor('ratingAvgPelicula');
        $pelicula->paisPelicula = $valor('paisPelicula');
        $pelicula->idiomaPelicula = $valor('idiomaPelicula');
        $pelicula->posterPelicula = $valor('posterPelicula');
        $pelicula->sinopsisPelicula = $valor('sinopsisPelicula');

        $nuevo = $pelicula->agregar();

        // Si otra tanda la ha añadido justo ahora, usamos esa
        if (is_array($nuevo)) {
            $id = $pelicula->existe();

            if ($id && !is_array($id)) {
                return ['id' => (int) $id];
            }

            return ['estado' => 'error', 'mensaje' => $nuevo['error']];
        }

        return ['id' => (int) $nuevo];
    } // Fin obtenerIdPelicula()

    // Añade la película al usuario. Si ya la tenía no la toca, salvo que estuviera como pendiente y ahora llegue como vista
    private function registrar($idPelicula, $item)
    {
        $registro = new UsuarioxPelicula();
        $registro->idUsuario = $this->idUsuario;
        $registro->idPelicula = $idPelicula;

        $existente = $registro->buscarRegistro();

        if (isset($existente['error'])) {
            return ['estado' => 'error', 'mensaje' => $existente['error']];
        }

        $registro->fechaPelicula = $item['fecha'];
        $registro->ratingPelicula = $item['rating'];
        $registro->favPelicula = $item['fav'];
        $registro->notasPelicula = $item['notas'];

        if ($existente) {
            if ($existente['pendientePelicula'] == 1 && $item['estado'] == 'vista') {
                $registro->idUsuarioPelicula = $existente['idUsuarioPelicula'];
                $actualizado = $registro->agregarPendTabla();

                if (is_array($actualizado)) {
                    return ['estado' => 'error', 'mensaje' => $actualizado['error']];
                }

                return ['estado' => 'actualizada'];
            }

            return ['estado' => 'existente'];
        }

        $id = $item['estado'] == 'pendiente' ? $registro->agregarPend() : $registro->agregar();

        if (is_array($id)) {
            // Puede que otra tanda la haya añadido justo ahora
            $otra = $registro->buscarRegistro();

            if ($otra && !isset($otra['error'])) {
                return ['estado' => 'existente'];
            }

            return ['estado' => 'error', 'mensaje' => $id['error']];
        }

        return $this->conHomonimas(['estado' => 'importada'], $idPelicula, $item);
    } // Fin registrar()

    // Si el usuario ya tenía otra película distinta con el mismo título y el mismo año (o uno de diferencia), lo añadimos al resultado para avisarle
    private function conHomonimas($resultado, $idPelicula, $item)
    {
        if ($item['ano'] === null) {
            return $resultado;
        }

        $registro = new UsuarioxPelicula();
        $registro->idUsuario = $this->idUsuario;

        $homonimas = $registro->buscarHomonimas($item['nombre'], $item['ano'] - 1, $item['ano'] + 1, $idPelicula);

        // Si no se puede comprobar no frenamos la importación: simplemente no se avisa
        if (isset($homonimas['error']) || empty($homonimas)) {
            return $resultado;
        }

        $pelicula = new Pelicula();
        $pelicula->idPelicula = $idPelicula;
        $datos = $pelicula->comprobar();

        $resultado['homonimas'] = array_map(function ($fila) {
            return [
                'idUsuarioPelicula' => (int) $fila['idUsuarioPelicula'],
                'idApi' => (int) $fila['idApi'],
                'nombre' => $fila['nombrePelicula'],
                'ano' => $fila['anoPelicula'] ? (int) $fila['anoPelicula'] : null
            ];
        }, $homonimas);

        $resultado['nueva'] = null;

        if (!isset($datos['error']) && !empty($datos)) {
            $resultado['nueva'] = [
                'idApi' => (int) $datos[0]['idApi'],
                'nombre' => $datos[0]['nombrePelicula'],
                'ano' => $datos[0]['anoPelicula'] ? (int) $datos[0]['anoPelicula'] : null
            ];
        }

        return $resultado;
    } // Fin conHomonimas()

    // Importa una película que viene del zip: la busca en TMDB, la añade al catálogo si hace falta y la registra al usuario
    public function procesar($item)
    {
        // Siempre se pregunta a TMDB: el nombre y el año por sí solos no bastan para saber de qué película se trata
        $busqueda = $this->buscarEnTmdb($item['nombre'], $item['ano']);

        if ($busqueda['estado'] == 'reintentar') {
            return $busqueda;
        }

        if ($busqueda['estado'] == 'noEncontrada') {
            return ['estado' => 'noEncontrada'];
        }

        if ($busqueda['estado'] == 'elegir') {
            return [
                'estado' => 'elegir',
                'motivo' => $busqueda['motivo'],
                'candidatas' => array_map([$this, 'candidata'], $busqueda['candidatas'])
            ];
        }

        $elegida = $busqueda['resultado'];
        $motivos = [];

        if ($busqueda['aviso'] !== null) {
            $motivos[] = $busqueda['aviso'];
        }

        if ($busqueda['pocosVotos']) {
            $motivos[] = 'Tiene muy pocas valoraciones en TMDB: comprueba que es la película que viste.';
        }

        $obtenida = $this->obtenerIdPelicula((int) $elegida['id']);

        if (isset($obtenida['estado'])) {
            return $obtenida;
        }

        $idPelicula = $obtenida['id'];

        $resultado = $this->registrar($idPelicula, $item);

        // Si se ha importado con alguna duda lo anotamos, para que el usuario pueda revisarla y cambiarla
        if ($resultado['estado'] == 'importada' && !empty($motivos)) {
            $resultado['revisar'] = [
                'motivo' => implode(' ', $motivos),
                'idPelicula' => $idPelicula,
                'tmdb' => [
                    'id' => (int) $elegida['id'],
                    'titulo' => $elegida['title'] ?? '',
                    'ano' => !empty($elegida['release_date']) ? (int) substr($elegida['release_date'], 0, 4) : null
                ]
            ];
        }

        return $resultado;
    } // Fin procesar()

    // Importa una película con el identificador de TMDB que ha elegido el usuario
    public function procesarElegida($item, $idApi)
    {
        $obtenida = $this->obtenerIdPelicula((int) $idApi);

        if (isset($obtenida['estado'])) {
            return $obtenida;
        }

        return $this->registrar($obtenida['id'], $item);
    } // Fin procesarElegida()

    // Cambia una película importada que estaba mal por la que indica el usuario (con su número de TMDB). Primero se añade la nueva y solo entonces se quita la anterior
    public function corregir($item, $idApi, $idPeliculaMal)
    {
        $obtenida = $this->obtenerIdPelicula((int) $idApi);

        if (isset($obtenida['estado'])) {
            return $obtenida;
        }

        // Si es la misma película no hay nada que cambiar
        if ($obtenida['id'] == (int) $idPeliculaMal) {
            return ['estado' => 'existente'];
        }

        $anterior = new UsuarioxPelicula();
        $anterior->idUsuario = $this->idUsuario;
        $anterior->idPelicula = (int) $idPeliculaMal;

        $registroAnterior = $anterior->buscarRegistro();

        if (isset($registroAnterior['error'])) {
            return ['estado' => 'error', 'mensaje' => $registroAnterior['error']];
        }

        $resultado = $this->registrar($obtenida['id'], $item);

        if ($registroAnterior && in_array($resultado['estado'], ['importada', 'actualizada', 'existente'], true)) {
            $anterior->idUsuarioPelicula = $registroAnterior['idUsuarioPelicula'];
            $eliminado = $anterior->eliminar();

            if (isset($eliminado['error'])) {
                return ['estado' => 'error', 'mensaje' => 'Se añadió la película correcta, pero no se pudo quitar la anterior.'];
            }
        }

        return $resultado;
    } // Fin corregir()


    // Quita un registro del usuario. Se usa para eliminar una película que se importó mal en una importación anterior
    public function quitarRegistro($idUsuarioPelicula)
    {
        $registro = new UsuarioxPelicula();
        $registro->idUsuarioPelicula = (int) $idUsuarioPelicula;
        $registro->idUsuario = $this->idUsuario;

        return $registro->eliminar();
    } // Fin quitarRegistro()

} // Fin clase Importar