/* js/estadisticas.js */

// Todo el archivo va dentro de una función para que sus nombres no choquen con los de los demás scripts de contenido.php
(function () {
  const controladorEstadisticas = "controladores/controladorEstadisticas.php";

  // Categorías que se muestran, en el mismo orden que el menú
  // gen: terminación de "largo/larga" · fecha: cómo se llama la fecha que guarda cada categoría · salida: cuándo sale cada contenido
  // publico: de dónde viene la valoración del público · tiempoTitulo, notaTiempo y ritmo: textos de los bloques de tiempo
  const categoriasStats = [
    {
      tipo: "pelicula",
      nombre: "Películas",
      singular: "película",
      plural: "películas",
      icono: "bi-film",
      color: "#FFD700",
      gen: "a",
      fecha: "visionado",
      salida: "estreno",
      publico: "TMDB",
      tiempoTitulo: "Tiempo viendo películas",
      notaTiempo: "",
      ritmo: "",
    },
    {
      tipo: "serie",
      nombre: "Series",
      singular: "serie",
      plural: "series",
      icono: "bi-tv",
      color: "#FF8A3D",
      gen: "a",
      fecha: "visionado",
      salida: "estreno",
      publico: "TMDB",
      tiempoTitulo: "",
      notaTiempo: "",
      ritmo: "",
    },
    {
      tipo: "juego",
      nombre: "Videojuegos",
      singular: "videojuego",
      plural: "videojuegos",
      icono: "bi-controller",
      color: "#A3E635",
      gen: "o",
      fecha: "finalización",
      salida: "lanzamiento",
      publico: "IGDB",
      tiempoTitulo: "Tiempo de juego",
      notaTiempo:
        "Son las horas estimadas para terminar cada juego según IGDB, no las que has jugado de verdad.",
      ritmo: "Cuánto tardas en terminarlos",
    },
    {
      tipo: "libro",
      nombre: "Libros",
      singular: "libro",
      plural: "libros",
      icono: "bi-book",
      color: "#20B8D8",
      gen: "o",
      fecha: "lectura",
      salida: "publicación",
      publico: "Open Library",
      tiempoTitulo: "",
      notaTiempo: "",
      ritmo: "Cuánto tardas en leerlos",
    },
  ];

  // A qué categoría pertenece cada tipo (en series hay tres: series, temporadas y episodios)
  const tipoCategoria = {
    pelicula: "pelicula",
    serie: "serie",
    temporada: "serie",
    episodio: "serie",
    juego: "juego",
    libro: "libro",
  };

  // Pestañas de la ventana de series: lo que cambia respecto a la categoría general (nombre, textos y tipo de registro)
  const pestanasSerie = {
    general: {
      nombre: "General",
      tipo: "general",
      singular: "registro",
      plural: "registros",
      gen: "o",
      tiempoTitulo: "Tiempo viendo series",
    },
    serie: {
      nombre: "Series",
      tipo: "serie",
      singular: "serie",
      plural: "series",
      gen: "a",
    },
    temporada: {
      nombre: "Temporadas",
      tipo: "temporada",
      singular: "temporada",
      plural: "temporadas",
      gen: "a",
    },
    episodio: {
      nombre: "Episodios",
      tipo: "episodio",
      singular: "episodio",
      plural: "episodios",
      gen: "o",
      salida: "emisión",
      tiempoTitulo: "Tiempo viendo episodios",
    },
  };

  // Colores de los estados de una serie
  const coloresEstados = {
    Terminada: "#A3E635",
    Viendo: "#20B8D8",
    Esperando: "#FFD700",
    Abandonada: "#FF6B6B",
    "Sin estado": "rgba(255, 255, 255, 0.4)",
  };

  function buscarCategoria(tipo) {
    return categoriasStats.find(function (categoria) {
      return categoria.tipo == tipo;
    });
  } // Fin buscarCategoria()

  function categoriaDeTipo(tipo) {
    return buscarCategoria(tipoCategoria[tipo]);
  } // Fin categoriaDeTipo()

  /////////////////////////////////////     FORMATOS     /////////////////////////////////////

  // Número con el formato español: punto de miles y coma decimal
  function formatoNumero(numero, minimo = 0, maximo = minimo) {
    return Number(numero).toLocaleString("es-ES", {
      minimumFractionDigits: minimo,
      maximumFractionDigits: maximo,
    });
  } // Fin formatoNumero()

  // Fecha del tipo 2022-03-15 como "15 mar 2022"
  function formatoFecha(fecha) {
    const [ano, mes, dia] = fecha.split("-").map(Number);
    return new Date(ano, mes - 1, dia).toLocaleDateString("es-ES", {
      day: "numeric",
      month: "short",
      year: "numeric",
    });
  } // Fin formatoFecha()

  // Mes del tipo 2022-03 como "marzo de 2022"
  function formatoMesLargo(mes) {
    const [ano, numero] = mes.split("-").map(Number);
    return new Date(ano, numero - 1, 1).toLocaleDateString("es-ES", {
      month: "long",
      year: "numeric",
    });
  } // Fin formatoMesLargo()

  // Mes del tipo 2022-03 como "mar 22"
  function formatoMesCorto(mes) {
    const [ano, numero] = mes.split("-").map(Number);
    return new Date(ano, numero - 1, 1).toLocaleDateString("es-ES", {
      month: "short",
      year: "2-digit",
    });
  } // Fin formatoMesCorto()

  // Minutos como "2 h 5 min"
  function formatoDuracion(minutos) {
    const horas = Math.floor(minutos / 60);
    const resto = minutos % 60;

    if (horas == 0) {
      return resto + " min";
    }
    if (resto == 0) {
      return horas + " h";
    }
    return horas + " h " + resto + " min";
  } // Fin formatoDuracion()

  function formatoDias(dias) {
    return formatoNumero(dias) + (dias == 1 ? " día" : " días");
  } // Fin formatoDias()

  // Nombre de un país a partir de su código (US → Estados Unidos). Si no se reconoce, se deja el código
  function nombrePais(codigo) {
    try {
      return new Intl.DisplayNames(["es"], { type: "region" }).of(codigo);
    } catch (error) {
      return codigo;
    }
  } // Fin nombrePais()

  // Nombre de un idioma a partir de su código (eng → Inglés). Si no se reconoce, se deja el código
  function nombreIdioma(codigo) {
    try {
      const nombre = new Intl.DisplayNames(["es"], { type: "language" }).of(
        codigo,
      );
      return nombre.charAt(0).toUpperCase() + nombre.slice(1);
    } catch (error) {
      return codigo;
    }
  } // Fin nombreIdioma()

  // Pasa un texto a minúsculas y sin tildes, para buscar sin fijarse en ellas
  function normalizar(texto) {
    return String(texto)
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");
  } // Fin normalizar()

  // Versión pequeña de un póster, para los huecos del top. Si no hay póster se usa el de por defecto
  function posterPequeno(poster) {
    if (!poster || poster == "https://image.tmdb.org/t/p/w500") {
      return "images/noPoster.jpeg";
    }

    return poster
      .replace("/t/p/w500/", "/t/p/w185/")
      .replace("t_cover_big_2x", "t_cover_small");
  } // Fin posterPequeno()

  /////////////////////////////////////     GRÁFICOS     /////////////////////////////////////

  // Gráficos de las tarjetas (se quedan siempre) y de la ventana de detalle (se destruyen al cerrarla)
  let graficosTarjetas = [];
  let graficosStats = [];

  // Letra y colores de todos los gráficos
  Chart.defaults.color = "rgba(255, 255, 255, 0.8)";
  Chart.defaults.borderColor = "rgba(255, 255, 255, 0.12)";
  Chart.defaults.font.family = '"Source Sans Pro", sans-serif';
  Chart.defaults.font.size = 12;
  Chart.defaults.plugins.legend.display = false;

  // Escribe encima de cada barra su valor (si es 0 no escribe nada)
  const valoresEnBarras = {
    id: "valoresEnBarras",
    afterDatasetsDraw: function (grafico) {
      const contexto = grafico.ctx;

      contexto.save();
      contexto.fillStyle = "rgba(255, 255, 255, 0.9)";
      contexto.font = '600 11px "Source Sans Pro", sans-serif';
      contexto.textAlign = "center";
      contexto.textBaseline = "bottom";

      grafico.getDatasetMeta(0).data.forEach(function (barra, posicion) {
        const valor = grafico.data.datasets[0].data[posicion];

        if (valor > 0) {
          contexto.fillText(valor, barra.x, barra.y - 3);
        }
      });

      contexto.restore();
    },
  };

  // Etiquetas de las 10 barras de valoraciones: 0,5 · 1 · 1,5 ... 5
  function etiquetasValoraciones() {
    const etiquetas = [];

    for (let i = 1; i <= 10; i++) {
      etiquetas.push(formatoNumero(i / 2, 0, 1));
    }

    return etiquetas;
  } // Fin etiquetasValoraciones()

  // Gráfico de barras con el color de la categoría. Si es compacto (tarjetas) no lleva eje vertical ni números sobre las barras
  function crearGraficoBarras(
    idCanvas,
    categoria,
    etiquetas,
    valores,
    prefijoTitulo = "",
    compacto = false,
  ) {
    const grafico = new Chart(document.getElementById(idCanvas), {
      type: "bar",
      data: {
        labels: etiquetas,
        datasets: [
          {
            data: valores,
            backgroundColor: categoria.color + "CC",
            borderColor: categoria.color,
            borderWidth: 1,
            borderRadius: 3,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: { padding: { top: compacto ? 2 : 18 } },
        plugins: {
          tooltip: {
            callbacks: {
              title: function (elementos) {
                return prefijoTitulo + elementos[0].label;
              },
              label: function (elemento) {
                return (
                  elemento.parsed.y +
                  " " +
                  (elemento.parsed.y == 1
                    ? categoria.singular
                    : categoria.plural)
                );
              },
            },
          },
        },
        scales: {
          x: {
            grid: { display: false },
            ticks: { font: { size: compacto ? 9 : 12 } },
          },
          y: { display: !compacto, beginAtZero: true, ticks: { precision: 0 } },
        },
      },
      plugins: compacto ? [] : [valoresEnBarras],
    });

    if (compacto) {
      graficosTarjetas.push(grafico);
    } else {
      graficosStats.push(grafico);
    }
  } // Fin crearGraficoBarras()

  function destruirGraficos() {
    graficosStats.forEach(function (grafico) {
      grafico.destroy();
    });

    graficosStats = [];
  } // Fin destruirGraficos()

  /////////////////////////////////////     MI TOP 5     /////////////////////////////////////

  // Huecos del top de cada tipo, tal como están ahora: [null, {id, nombre, poster, rating}, ...]
  const topHuecos = {};

  // Lista de registros de cada tipo para elegir, que se pide al servidor solo la primera vez
  const registrosCache = {};

  // HTML de la fila con los 5 huecos
  function htmlHuecos(tipo, huecos) {
    let html = '<div class="filaTop">';

    for (let i = 0; i < 5; i++) {
      const hueco = huecos[i];

      if (hueco) {
        html +=
          '<div class="slotTop lleno" role="button" tabindex="0" data-tipo="' +
          tipo +
          '" data-posicion="' +
          (i + 1) +
          '" title="' +
          escaparHTML(hueco.nombre) +
          '" aria-label="Favorita ' +
          (i + 1) +
          ": " +
          escaparHTML(hueco.nombre) +
          '">';
        html +=
          '<img src="' +
          escaparHTML(posterPequeno(hueco.poster)) +
          '" alt="" loading="lazy" onerror="this.onerror=null;this.src=\'images/noPoster.jpeg\'">';
        html += '<span class="numSlot">' + (i + 1) + "</span></div>";
      } else {
        html +=
          '<div class="slotTop" role="button" tabindex="0" data-tipo="' +
          tipo +
          '" data-posicion="' +
          (i + 1) +
          '" title="Elegir favorita ' +
          (i + 1) +
          '" aria-label="Elegir favorita ' +
          (i + 1) +
          '"><i class="bi bi-plus-lg"></i></div>';
      }
    }

    return html + "</div>";
  } // Fin htmlHuecos()

  // Pinta los 5 huecos dentro de un contenedor (la ventana de detalle o la ventana del top)
  function pintarHuecosTop(contenedor, tipo) {
    contenedor.html(
      '<p class="notaStats text-center mt-0 mb-2">Pulsa un hueco para elegir o cambiar tu favorita.</p>' +
        htmlHuecos(tipo, topHuecos[tipo]),
    );
  } // Fin pintarHuecosTop()

  // Vuelve a pintar los huecos de la tarjeta, si el tipo es el principal de la categoría
  function refrescarTarjetaTop(tipo) {
    if (tipoCategoria[tipo] == tipo) {
      $('.tarjetaStats[data-tipo="' + tipo + '"] .topTarjeta').html(
        htmlHuecos(tipo, topHuecos[tipo]),
      );
    }
  } // Fin refrescarTarjetaTop()

  // Pide la lista de registros de un tipo (o la recupera si ya se pidió)
  function cargarRegistros(tipo) {
    if (registrosCache[tipo]) {
      return $.Deferred().resolve(registrosCache[tipo]).promise();
    }

    return $.ajax({
      method: "POST",
      url: controladorEstadisticas,
      dataType: "json",
      data: {
        orden: "registros",
        tipo: tipo,
      },
    }).then(function (respuesta) {
      if (respuesta.error) {
        return $.Deferred().reject(respuesta.error).promise();
      }

      registrosCache[tipo] = respuesta;
      return respuesta;
    });
  } // Fin cargarRegistros()

  // Pinta los registros que coinciden con lo escrito (como mucho 60, para no llenar la página)
  function pintarListaSelector(contenedor, tipo, lista, texto) {
    const filtro = normalizar(texto);

    const coincidencias = lista.filter(function (registro) {
      return filtro == "" || normalizar(registro.nombre).includes(filtro);
    });

    // En qué hueco está ya cada registro del top
    const huecosOcupados = {};

    topHuecos[tipo].forEach(function (hueco, indice) {
      if (hueco) {
        huecosOcupados[hueco.id] = indice + 1;
      }
    });

    let html = "";

    for (const registro of coincidencias.slice(0, 60)) {
      html +=
        '<li class="itemSelector" role="option" tabindex="0" data-id="' +
        registro.id +
        '"><span class="nombreLista">' +
        escaparHTML(registro.nombre) +
        (registro.ano
          ? ' <span class="anoLista">(' + registro.ano + ")</span>"
          : "") +
        '</span><span class="valorLista">';

      if (huecosOcupados[registro.id]) {
        html +=
          '<span class="enTop">en el ' +
          huecosOcupados[registro.id] +
          "</span> ";
      }
      if (registro.rating) {
        html +=
          '<i class="bi bi-star-fill"></i> ' +
          formatoNumero(registro.rating, 0, 1);
      }

      html += "</span></li>";
    }

    if (coincidencias.length == 0) {
      html = '<li class="vacioLista">No hay resultados</li>';
    } else if (coincidencias.length > 60) {
      html +=
        '<li class="vacioLista">Mostrando 60 de ' +
        formatoNumero(coincidencias.length) +
        ". Sigue escribiendo para afinar.</li>";
    }

    contenedor.find(".listaSelector").html(html);
  } // Fin pintarListaSelector()

  // Pinta el selector para elegir la favorita de un hueco
  function pintarSelectorTop(contenedor, tipo, posicion) {
    const actual = topHuecos[tipo][posicion - 1];

    contenedor.html(
      '<div class="selectorTop" data-posicion="' +
        posicion +
        '">' +
        '<div class="cabeceraSelector"><h4>Favorita ' +
        posicion +
        '</h4><button type="button" class="botPequeno volverTop">Volver</button></div>' +
        '<input type="text" class="buscadorTop" placeholder="Buscar por nombre..." aria-label="Buscar por nombre" autocomplete="off">' +
        '<p class="errorSelector d-none"></p>' +
        '<ul class="listaSelector" role="listbox"><li class="vacioLista">Cargando...</li></ul>' +
        (actual
          ? '<button type="button" class="botPequeno quitarTop">Quitar de mi top</button>'
          : "") +
        "</div>",
    );

    cargarRegistros(tipo)
      .done(function (lista) {
        pintarListaSelector(contenedor, tipo, lista, "");
      })
      .fail(function () {
        contenedor
          .find(".listaSelector")
          .html(
            '<li class="vacioLista">No se pudieron cargar tus registros.</li>',
          );
      });

    contenedor.find(".buscadorTop").trigger("focus");
  } // Fin pintarSelectorTop()

  // Las respuestas de guardar y quitar traen los huecos ya actualizados
  function aplicarCambioTop(contenedor, tipo, respuesta) {
    if (respuesta.error) {
      contenedor
        .find(".errorSelector")
        .text(respuesta.error)
        .removeClass("d-none");
      return;
    }

    topHuecos[tipo] = respuesta.huecos;
    pintarHuecosTop(contenedor, tipo);
    refrescarTarjetaTop(tipo);
  } // Fin aplicarCambioTop()

  // Abre la ventana del top para elegir directamente el hueco que se ha pulsado en una tarjeta
  function abrirVentanaTop(tipo, posicion) {
    const categoria = categoriaDeTipo(tipo);
    const contenedor = $("#contenidoTop");

    $("#topModalLabel").text("Mi top 5 de " + categoria.nombre);
    contenedor.attr("data-tipo", tipo);
    document
      .getElementById("contenidoTop")
      .style.setProperty("--colorTipo", categoria.color);
    document
      .getElementById("modalTop")
      .style.setProperty("--colorTipo", categoria.color);

    pintarSelectorTop(contenedor, tipo, posicion);

    bootstrap.Modal.getOrCreateInstance(
      document.getElementById("modalTop"),
    ).show();
  } // Fin abrirVentanaTop()

  /////////////////////////////////////     TARJETAS     /////////////////////////////////////

  // Registros de una categoría: en series se cuentan también sus temporadas y episodios
  function registrosCategoria(datos) {
    return datos.total + (datos.temporadas || 0) + (datos.episodios || 0);
  } // Fin registrosCategoria()

  // Contador con su texto debajo, en singular o en plural según el número
  function contadorStats(numero, singular, plural, clase) {
    return (
      '<div class="contadorStats"><div class="' +
      clase +
      '">' +
      formatoNumero(numero) +
      '</div><div class="subStats">' +
      (numero == 1 ? singular : plural) +
      "</div></div>"
    );
  } // Fin contadorStats()

  // HTML de la tarjeta de una categoría
  function tarjetaStats(categoria, datos) {
    const ano = new Date().getFullYear();
    const temporadas = datos.temporadas || 0;
    const episodios = datos.episodios || 0;

    let html =
      '<article class="tarjetaStats" data-tipo="' + categoria.tipo + '">';
    html +=
      '<header class="cabeceraTarjeta"><i class="iconoStats bi ' +
      categoria.icono +
      '"></i><h2><a href="contenido.php?tipo=' +
      categoria.tipo +
      '">' +
      categoria.nombre +
      "</a></h2></header>";

    // Sin registros no mostramos ninguna estadística
    if (registrosCategoria(datos) == 0) {
      return html + '<p class="vacioStats">No hay registros</p></article>';
    }

    // Mi top 5
    if (datos.total > 0) {
      html += '<div class="etiquetaStats">Mi top 5</div>';
      html +=
        '<div class="topTarjeta">' +
        htmlHuecos(categoria.tipo, datos.destacados) +
        "</div>";
    }

    // Contadores: en series van los tres en una fila (series, temporadas y episodios) y en el resto el total
    if (categoria.tipo == "serie") {
      html +=
        '<div class="contadoresStats tres">' +
        contadorStats(datos.total, "serie", "series", "numeroStats") +
        contadorStats(temporadas, "temporada", "temporadas", "numeroStats") +
        contadorStats(episodios, "episodio", "episodios", "numeroStats") +
        "</div>";
    } else if (datos.total > 0) {
      html +=
        '<div class="contadoresStats">' +
        contadorStats(
          datos.total,
          categoria.singular,
          categoria.plural,
          "totalStats",
        ) +
        "</div>";
    }

    // Registros de este año (si no hay ninguno, no se muestra)
    if (datos.esteAno > 0) {
      html +=
        '<div class="esteAnoStats"><strong>' +
        formatoNumero(datos.esteAno) +
        "</strong> " +
        (datos.esteAno == 1 ? "registro" : "registros") +
        " este año (" +
        ano +
        ")</div>";
    }

    // Gráfico de valoraciones (solo si hay alguna valorada)
    if (
      datos.valoraciones.some(function (n) {
        return n > 0;
      })
    ) {
      html += '<div class="etiquetaStats">Valoraciones</div>';
      html +=
        '<div class="graficoTarjeta"><canvas id="graficoTarjeta-' +
        categoria.tipo +
        '"></canvas></div>';
    }

    html +=
      '<button type="button" class="botDetalleStats" data-tipo="' +
      categoria.tipo +
      '" data-bs-toggle="modal" data-bs-target="#modalEstadisticas">Ver estadísticas</button>';

    return html + "</article>";
  } // Fin tarjetaStats()

  /////////////////////////////////////     LISTAS Y NÚMEROS DE LOS BLOQUES     /////////////////////////////////////

  // Número destacado con su texto debajo
  function tileStats(valor, texto, pequeno = false) {
    return (
      '<div class="tileStats"><div class="valorTile' +
      (pequeno ? " pequeno" : "") +
      '">' +
      valor +
      '</div><div class="textoTile">' +
      texto +
      "</div></div>"
    );
  } // Fin tileStats()

  // Lista de nombres con cuántas veces aparecen y, si la tienen, su valoración media
  function listaNombres(lista, singular, plural) {
    let html = '<ul class="listaStats">';

    for (const item of lista) {
      html +=
        '<li><span class="nombreLista">' +
        escaparHTML(item.nombre) +
        '</span><span class="valorLista">' +
        formatoNumero(item.n) +
        " " +
        (item.n == 1 ? singular : plural);

      if (item.media !== null && item.media !== undefined) {
        html +=
          ' · <i class="bi bi-star-fill"></i> ' +
          formatoNumero(item.media, 0, 2);
      }

      html += "</span></li>";
    }

    return html + "</ul>";
  } // Fin listaNombres()

  // Lista de contenidos con tu nota, la del público y la diferencia
  function listaComparada(lista) {
    let html = '<ul class="listaStats">';

    for (const item of lista) {
      html +=
        '<li><span class="nombreLista">' +
        escaparHTML(item.nombre) +
        (item.ano ? ' <span class="anoLista">(' + item.ano + ")</span>" : "") +
        '</span><span class="valorLista">' +
        formatoNumero(item.tuNota, 0, 1) +
        " vs " +
        formatoNumero(item.publico, 0, 1) +
        " (" +
        (item.diferencia > 0 ? "+" : "") +
        formatoNumero(item.diferencia, 1, 2) +
        ")</span></li>";
    }

    return html + "</ul>";
  } // Fin listaComparada()

  // Frase con un registro destacado (el más largo, el que más has tardado...)
  function notaRegistro(texto, registro, detalle) {
    return (
      '<p class="notaStats">' +
      texto +
      ": <strong>" +
      escaparHTML(registro.nombre) +
      "</strong>" +
      (registro.ano ? " (" + registro.ano + ")" : "") +
      " · " +
      detalle +
      "</p>"
    );
  } // Fin notaRegistro()

  // Bloque formado por varias listas de nombres, una por columna. secciones es una lista de [clave, título]
  function bloqueListas(titulo, secciones, nota) {
    return {
      titulo: titulo,
      ancho: true,
      html: function (d, categoria) {
        let html = '<div class="columnasStats">';

        for (const [clave, nombre] of secciones) {
          if (d[clave]) {
            html +=
              "<div><h4>" +
              nombre +
              "</h4>" +
              listaNombres(d[clave], categoria.singular, categoria.plural) +
              "</div>";
          }
        }

        return (
          html +
          "</div>" +
          (nota ? '<p class="notaStats">' + nota + "</p>" : "")
        );
      },
    };
  } // Fin bloqueListas()

  /////////////////////////////////////     BLOQUES DE LA VENTANA DE DETALLE     /////////////////////////////////////
  // Cada bloque tiene su título (texto o función), si ocupa todo el ancho, el HTML que pinta y, si lo necesita, una función que crea su gráfico (grafico)
  // o que prepara algo cuando el HTML ya está en la página (despues). Se muestran en este orden, y solo los que envía el servidor.
  // Para quitar uno basta con borrar su entrada de aquí y su línea en la clase de PHP

  const bloquesStats = {
    generalNumeros: {
      titulo: "En números",
      ancho: true,
      html: function (d) {
        let html = '<div class="tilesStats">';

        html += tileStats(
          formatoNumero(d.series),
          d.series == 1 ? "serie" : "series",
        );
        html += tileStats(
          formatoNumero(d.temporadas),
          d.temporadas == 1 ? "temporada" : "temporadas",
        );
        html += tileStats(
          formatoNumero(d.episodios),
          d.episodios == 1 ? "episodio" : "episodios",
        );

        if (d.media !== null) {
          html += tileStats(
            formatoNumero(d.media, 1, 2) + " / 5",
            "valoración media",
          );
        }
        if (d.favoritos > 0) {
          html += tileStats(
            formatoNumero(d.favoritos),
            d.favoritos == 1 ? "favorito" : "favoritos",
          );
        }

        const pendientes = [
          [d.pendientes.serie, "serie pendiente", "series pendientes"],
          [
            d.pendientes.temporada,
            "temporada pendiente",
            "temporadas pendientes",
          ],
          [d.pendientes.episodio, "episodio pendiente", "episodios pendientes"],
        ];

        for (const [numero, singular, plural] of pendientes) {
          if (numero > 0) {
            html += tileStats(
              formatoNumero(numero),
              numero == 1 ? singular : plural,
            );
          }
        }

        if (d.conNotas > 0) {
          html += tileStats(formatoNumero(d.conNotas), "con notas");
        }
        if (d.primerRegistro) {
          html += tileStats(
            formatoFecha(d.primerRegistro),
            "primer registro",
            true,
          );
        }
        if (d.ultimoRegistro) {
          html += tileStats(
            formatoFecha(d.ultimoRegistro),
            "último registro",
            true,
          );
        }

        return (
          html +
          '</div><p class="notaStats">Los favoritos, la valoración media y las fechas reúnen series, temporadas y episodios.</p>'
        );
      },
    },
    numeros: {
      titulo: "En números",
      ancho: true,
      html: function (d, categoria) {
        let html = '<div class="tilesStats">';

        html += tileStats(
          formatoNumero(d.registros),
          d.registros == 1 ? categoria.singular : categoria.plural,
        );

        if (d.media !== null) {
          html += tileStats(
            formatoNumero(d.media, 1, 2) + " / 5",
            "valoración media",
          );
        }
        if (d.favoritos > 0) {
          html += tileStats(
            formatoNumero(d.favoritos),
            "favoritos (" + formatoNumero(d.porcentajeFavoritos) + " %)",
          );
        }
        if (d.pendientes > 0) {
          html += tileStats(formatoNumero(d.pendientes), "pendientes");
        }
        if (d.sinValorar > 0) {
          html += tileStats(formatoNumero(d.sinValorar), "sin valorar");
        }
        if (d.conNotas > 0) {
          html += tileStats(formatoNumero(d.conNotas), "con notas");
        }
        if (d.primerRegistro) {
          html += tileStats(
            formatoFecha(d.primerRegistro),
            "primer registro",
            true,
          );
        }
        if (d.ultimoRegistro) {
          html += tileStats(
            formatoFecha(d.ultimoRegistro),
            "último registro",
            true,
          );
        }

        return html + "</div>";
      },
    },

    top: {
      titulo: "Mi top 5",
      ancho: true,
      html: function (d, categoria) {
        return (
          '<div class="contenedorTop" data-tipo="' + categoria.tipo + '"></div>'
        );
      },
      despues: function (d, categoria) {
        // Si ya los tenemos (de la página o de cambios hechos en esta ventana) no los sustituimos por la copia guardada de la primera carga
        if (!topHuecos[categoria.tipo]) {
          topHuecos[categoria.tipo] = d.huecos;
        }

        pintarHuecosTop(
          $(
            '#contenidoEstadisticas .contenedorTop[data-tipo="' +
              categoria.tipo +
              '"]',
          ),
          categoria.tipo,
        );
      },
    },

    estados: {
      titulo: "Series por estado",
      html: function (d) {
        let lista = '<ul class="listaStats">';

        for (const estado of Object.keys(d.estados)) {
          lista +=
            '<li><span class="nombreLista"><span class="puntoEstado" style="background-color: ' +
            coloresEstados[estado] +
            '"></span>' +
            estado +
            '</span><span class="valorLista">' +
            formatoNumero(d.estados[estado]) +
            "</span></li>";
        }

        if (d.sinEstado > 0) {
          lista +=
            '<li><span class="nombreLista"><span class="puntoEstado" style="background-color: ' +
            coloresEstados["Sin estado"] +
            '"></span>Sin estado</span><span class="valorLista">' +
            formatoNumero(d.sinEstado) +
            "</span></li>";
        }

        lista += "</ul>";

        return (
          '<div class="columnasStats"><div class="graficoStats"><canvas id="graficoEstados"></canvas></div><div>' +
          lista +
          "</div></div>"
        );
      },
      grafico: function (d) {
        const etiquetas = Object.keys(d.estados);
        const valores = etiquetas.map(function (estado) {
          return d.estados[estado];
        });

        if (d.sinEstado > 0) {
          etiquetas.push("Sin estado");
          valores.push(d.sinEstado);
        }

        graficosStats.push(
          new Chart(document.getElementById("graficoEstados"), {
            type: "doughnut",
            data: {
              labels: etiquetas,
              datasets: [
                {
                  data: valores,
                  backgroundColor: etiquetas.map(function (estado) {
                    return coloresEstados[estado];
                  }),
                  borderColor: "#1b1f22",
                  borderWidth: 2,
                },
              ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              cutout: "55%",
            },
          }),
        );
      },
    },

    valoraciones: {
      titulo: "Valoraciones",
      html: function () {
        return '<div class="graficoStats"><canvas id="graficoValoraciones"></canvas></div>';
      },
      grafico: function (d, categoria) {
        crearGraficoBarras(
          "graficoValoraciones",
          categoria,
          etiquetasValoraciones(),
          d.valores,
          "Valoración ",
        );
      },
    },

    meses: {
      titulo: "Últimos 12 meses",
      html: function (d) {
        let html = "";

        if (d.ultimos12) {
          html +=
            '<div class="graficoStats"><canvas id="graficoMeses"></canvas></div>';
        }
        if (d.mejorMes) {
          html +=
            '<p class="notaStats">Mes con más registros: <strong>' +
            formatoMesLargo(d.mejorMes.mes) +
            "</strong> (" +
            formatoNumero(d.mejorMes.n) +
            ")</p>";
        }

        return html;
      },
      grafico: function (d, categoria) {
        if (d.ultimos12) {
          crearGraficoBarras(
            "graficoMeses",
            categoria,
            d.ultimos12.etiquetas.map(formatoMesCorto),
            d.ultimos12.valores,
          );
        }
      },
    },

    anos: {
      titulo: function (categoria) {
        return "Registros por año de " + categoria.fecha;
      },
      html: function () {
        return '<div class="graficoStats"><canvas id="graficoAnos"></canvas></div>';
      },
      grafico: function (d, categoria) {
        crearGraficoBarras("graficoAnos", categoria, d.etiquetas, d.valores);
      },
    },

    anosSalida: {
      titulo: function (categoria, d) {
        return (
          (d.agrupado == "decadas" ? "Por década de " : "Por año de ") +
          categoria.salida
        );
      },
      html: function () {
        return '<div class="graficoStats"><canvas id="graficoAnosSalida"></canvas></div>';
      },
      grafico: function (d, categoria) {
        crearGraficoBarras(
          "graficoAnosSalida",
          categoria,
          d.etiquetas,
          d.valores,
        );
      },
    },

    publico: {
      titulo: function (categoria) {
        return "Tú y el público (" + categoria.publico + ")";
      },
      ancho: true,
      html: function (d) {
        const diferencia = d.tuMedia - d.publicoMedia;

        let html = '<div class="tilesStats">';
        html += tileStats(
          formatoNumero(d.tuMedia, 1, 2) + " / 5",
          "tu valoración media",
        );
        html += tileStats(
          formatoNumero(d.publicoMedia, 1, 2) + " / 5",
          "valoración media del público",
        );
        html += tileStats(
          (diferencia > 0 ? "+" : "") + formatoNumero(diferencia, 1, 2),
          diferencia > 0 ? "eres más generoso" : "eres más exigente",
        );
        html += "</div>";

        if (d.generosas.length > 0 || d.exigentes.length > 0) {
          html += '<div class="columnasStats mt-3">';

          if (d.generosas.length > 0) {
            html +=
              "<div><h4>Donde eres más generoso</h4>" +
              listaComparada(d.generosas) +
              "</div>";
          }
          if (d.exigentes.length > 0) {
            html +=
              "<div><h4>Donde eres más exigente</h4>" +
              listaComparada(d.exigentes) +
              "</div>";
          }

          html += "</div>";
        }

        return (
          html +
          '<p class="notaStats">Comparado en ' +
          formatoNumero(d.comparadas) +
          " registros que tienen tu valoración y la del público. Se muestra tu nota frente a la del público.</p>"
        );
      },
    },

    generos: {
      titulo: "Géneros",
      html: function (d, categoria) {
        let html = listaNombres(d.top, categoria.singular, categoria.plural);

        if (d.mejor) {
          html +=
            '<p class="notaStats">Género mejor valorado: <strong>' +
            escaparHTML(d.mejor.nombre) +
            "</strong> (" +
            formatoNumero(d.mejor.media, 1, 2) +
            " de media en " +
            formatoNumero(d.mejor.n) +
            " valoradas)</p>";
        }

        return html;
      },
    },

    longitud: {
      titulo: "Longitud de las series",
      html: function (d) {
        const detalle = function (serie) {
          return (
            formatoNumero(serie.temporadas) +
            (serie.temporadas == 1 ? " temporada" : " temporadas") +
            " · " +
            formatoNumero(serie.episodios) +
            (serie.episodios == 1 ? " episodio" : " episodios")
          );
        };

        let html = '<div class="tilesStats">';

        if (d.mediaTemporadas !== null) {
          html += tileStats(
            formatoNumero(d.mediaTemporadas, 0, 1),
            "temporadas por serie de media",
          );
        }

        html += tileStats(
          formatoNumero(d.mediaEpisodios),
          "episodios por serie de media",
        );
        html += "</div>";

        html += notaRegistro("La más larga", d.larga, detalle(d.larga));

        if (d.corta) {
          html += notaRegistro("La más corta", d.corta, detalle(d.corta));
        }

        return (
          html +
          '<p class="notaStats">Son las temporadas y episodios que tiene cada serie, no los que has registrado.</p>'
        );
      },
    },

    seriesTop: {
      titulo: function (categoria) {
        return categoria.tipo == "temporada"
          ? "Series con más temporadas registradas"
          : "Series con más episodios registrados";
      },
      html: function (d, categoria) {
        return (
          listaNombres(d.lista, categoria.singular, categoria.plural) +
          '<p class="notaStats">Solo aparecen las series con dos o más registros. La estrella es tu valoración media de esos registros.</p>'
        );
      },
    },

    tamano: {
      titulo: "Episodios por temporada",
      html: function (d) {
        let html =
          '<div class="tilesStats">' +
          tileStats(
            formatoNumero(d.media, 0, 1),
            "episodios por temporada de media",
          ) +
          "</div>";

        html += notaRegistro(
          "La que más episodios tiene",
          d.mayor,
          formatoNumero(d.mayor.episodios) + " episodios",
        );

        return (
          html +
          '<p class="notaStats">Son los episodios que tiene cada temporada, no los que has visto.</p>'
        );
      },
    },

    paginas: {
      titulo: "Páginas",
      html: function (d, categoria) {
        let html = '<div class="tilesStats">';
        html += tileStats(formatoNumero(d.total), "páginas en total");
        html += tileStats(formatoNumero(d.media), "páginas por libro");
        html += "</div>";

        html += notaRegistro(
          "Más largo",
          d.largo,
          formatoNumero(d.largo.paginas) + " páginas",
        );

        if (d.registros > 1) {
          html += notaRegistro(
            "Más corto",
            d.corto,
            formatoNumero(d.corto.paginas) + " páginas",
          );
        }

        return html;
      },
    },

    tiempo: {
      titulo: function (categoria) {
        return categoria.tiempoTitulo;
      },
      html: function (d, categoria) {
        let html = '<div class="tilesStats">';
        html += tileStats(
          formatoNumero(Math.floor(d.minutos / 60)) + " h",
          "en total (" + formatoNumero(d.minutos / 1440, 1) + " días)",
        );
        html += tileStats(formatoDuracion(d.media), "duración media");
        html += "</div>";

        html += notaRegistro(
          "Más larg" + categoria.gen,
          d.largo,
          formatoDuracion(d.largo.minutos),
        );

        if (d.registros > 1) {
          html += notaRegistro(
            "Más cort" + categoria.gen,
            d.corto,
            formatoDuracion(d.corto.minutos),
          );
        }

        if (categoria.notaTiempo) {
          html += '<p class="notaStats">' + categoria.notaTiempo + "</p>";
        }

        return html;
      },
    },

    ritmo: {
      titulo: function (categoria) {
        return categoria.ritmo;
      },
      html: function (d, categoria) {
        let html = '<div class="tilesStats">';
        html += tileStats(formatoNumero(d.media, 0, 1), "días de media");

        if (d.paginasPorDia !== null) {
          html += tileStats(
            formatoNumero(d.paginasPorDia, 0, 1),
            "páginas al día",
          );
        }

        html += "</div>";

        if (d.masLento) {
          html += notaRegistro(
            "Al que más tiempo has dedicado",
            d.masLento,
            formatoDias(d.masLento.dias),
          );
          html += notaRegistro(
            "El más rápido",
            d.masRapido,
            formatoDias(d.masRapido.dias),
          );
        }

        return (
          html +
          '<p class="notaStats">Se cuentan los días entre el comienzo y la finalización, ambos incluidos, en los ' +
          formatoNumero(d.registros) +
          " registros que tienen las dos fechas.</p>"
        );
      },
    },

    plataformas: {
      titulo: "Videojuegos por plataforma",
      html: function (d, categoria) {
        return (
          listaNombres(d.lista, categoria.singular, categoria.plural) +
          '<p class="notaStats">La plataforma es la que elegiste al registrar cada juego. La estrella es tu valoración media.</p>'
        );
      },
    },

    personas: bloqueListas(
      "Los que más se repiten",
      [
        ["creadores", "Creadores"],
        ["directores", "Directores"],
        ["actores", "Actores"],
        ["guionistas", "Guionistas"],
        ["productoras", "Productoras"],
      ],
      "Solo aparecen los que salen en dos o más registros. La estrella es tu valoración media de esos registros.",
    ),

    empresas: bloqueListas(
      "Estudios y franquicias",
      [
        ["desarrolladores", "Desarrolladores"],
        ["editores", "Editores"],
        ["franquicias", "Franquicias"],
      ],
      "Solo aparecen los que salen en dos o más registros. La estrella es tu valoración media de esos registros.",
    ),

    autores: bloqueListas(
      "Autores y temas",
      [
        ["autores", "Autores"],
        ["temas", "Temas"],
      ],
      "Solo aparecen los que salen en dos o más registros. La estrella es tu valoración media de esos registros.",
    ),

    paisesIdiomas: {
      titulo: "Países e idiomas",
      ancho: true,
      html: function (d, categoria) {
        let html = '<div class="columnasStats">';

        if (d.paises) {
          const paises = d.paises.map(function (pais) {
            return {
              nombre: nombrePais(pais.nombre),
              n: pais.n,
              media: pais.media,
            };
          });

          html +=
            "<div><h4>Países</h4>" +
            listaNombres(paises, categoria.singular, categoria.plural) +
            "</div>";
        }
        if (d.idiomas) {
          html +=
            "<div><h4>Idiomas</h4>" +
            listaNombres(d.idiomas, categoria.singular, categoria.plural) +
            "</div>";
        }

        return html + "</div>";
      },
    },

    idiomas: {
      titulo: "Idiomas",
      html: function (d, categoria) {
        const idiomas = d.idiomas.map(function (idioma) {
          return {
            nombre: nombreIdioma(idioma.nombre),
            n: idioma.n,
            media: idioma.media,
          };
        });

        return listaNombres(idiomas, categoria.singular, categoria.plural);
      },
    },
  }; // Fin bloquesStats

  // Pinta los bloques que ha enviado el servidor dentro de un contenedor
  function pintarBloques(contenedor, categoria, datos) {
    const claves = Object.keys(bloquesStats).filter(function (clave) {
      return datos.bloques[clave];
    });

    if (claves.length == 0) {
      contenedor.html(
        '<p class="text-center py-4">No hay ' +
          categoria.plural +
          " registrad" +
          categoria.gen +
          "s.</p>",
      );
      return;
    }

    let html =
      '<div class="gridStats" style="--colorTipo: ' + categoria.color + '">';

    for (const clave of claves) {
      const bloque = bloquesStats[clave];
      const d = datos.bloques[clave];
      const titulo =
        typeof bloque.titulo == "function"
          ? bloque.titulo(categoria, d)
          : bloque.titulo;

      html +=
        '<section class="bloqueStats' +
        (bloque.ancho ? " bloqueAncho" : "") +
        '"><h3>' +
        titulo +
        "</h3>" +
        bloque.html(d, categoria) +
        "</section>";
    }

    html += "</div>";

    contenedor.html(html);

    // Los gráficos y el resto de cosas que dependen del HTML se preparan cuando ya está en la página
    for (const clave of claves) {
      const bloque = bloquesStats[clave];

      if (bloque.grafico) {
        bloque.grafico(datos.bloques[clave], categoria);
      }
      if (bloque.despues) {
        bloque.despues(datos.bloques[clave], categoria);
      }
    }
  } // Fin pintarBloques()

  // Datos de la ventana de series, que tiene pestañas
  let datosPestanas = null;
  let categoriaPestanas = null;

  // Muestra una pestaña de la ventana de series (los gráficos de la anterior se destruyen)
  function pintarPestana(clave) {
    destruirGraficos();

    $("#contenidoEstadisticas .pestanaStats")
      .removeClass("active")
      .attr("aria-selected", "false");
    $('#contenidoEstadisticas .pestanaStats[data-pestana="' + clave + '"]')
      .addClass("active")
      .attr("aria-selected", "true");

    // Cada pestaña se trata como una categoría propia (con su nombre, sus textos y su tipo de registro)
    const categoria = Object.assign(
      {},
      categoriaPestanas,
      pestanasSerie[clave],
    );

    pintarBloques($("#panelPestana"), categoria, datosPestanas[clave]);
  } // Fin pintarPestana()

  // Pinta la ventana de detalle con lo que ha enviado el servidor
  function pintarDetalle(categoria, datos) {
    if (datos.error) {
      $("#contenidoEstadisticas").html(
        '<p class="text-center py-4">' + escaparHTML(datos.error) + "</p>",
      );
      return;
    }

    // La ventana de series tiene una pestaña general y una por cada parte
    if (datos.pestanas) {
      if (Object.keys(datos.pestanas).length == 0) {
        $("#contenidoEstadisticas").html(
          '<p class="text-center py-4">No hay registros</p>',
        );
        return;
      }

      datosPestanas = datos.pestanas;
      categoriaPestanas = categoria;

      let html =
        '<div class="pestanasStats" role="tablist" style="--colorTipo: ' +
        categoria.color +
        '">';

      for (const clave of Object.keys(pestanasSerie)) {
        html +=
          '<button type="button" class="pestanaStats" role="tab" aria-selected="false" data-pestana="' +
          clave +
          '">' +
          pestanasSerie[clave].nombre +
          "</button>";
      }

      $("#contenidoEstadisticas").html(
        html + '</div><div id="panelPestana"></div>',
      );

      pintarPestana("general");
      return;
    }

    pintarBloques($("#contenidoEstadisticas"), categoria, datos);
  } // Fin pintarDetalle()

  /////////////////////////////////////     PÁGINA     /////////////////////////////////////

  let tipoAbierto = null;
  const detalleCache = {};

  // Pide al servidor las estadísticas de una categoría (o las recupera si ya se pidieron) y las pinta
  function cargarDetalle(tipo) {
    const categoria = buscarCategoria(tipo);

    if (detalleCache[tipo]) {
      pintarDetalle(categoria, detalleCache[tipo]);
      return;
    }

    $.ajax({
      method: "POST",
      url: controladorEstadisticas,
      dataType: "json",
      data: {
        orden: "detalle",
        tipo: tipo,
      },
    })
      .done(function (respuesta) {
        // Si mientras llegaba la respuesta se cerró la ventana o se abrió otra categoría, no pintamos nada
        if (tipoAbierto != tipo || !$("#modalEstadisticas").hasClass("show")) {
          return;
        }

        if (!respuesta.error) {
          detalleCache[tipo] = respuesta;
        }

        pintarDetalle(categoria, respuesta);
      })
      .fail(function (jqXHR, textStatus, errorThrown) {
        $("#contenidoEstadisticas").html(
          '<p class="text-center py-4">No se pudieron cargar las estadísticas.</p>',
        );
        console.log("Error AJAX:", textStatus);
        console.log("Error:", errorThrown);
        console.log("Respuesta del servidor:", jqXHR.responseText);
      }); // Fin ajax
  } // Fin cargarDetalle()

  // Prepara la ventana de detalle de una categoría: el título y el aviso de carga. Los datos se piden cuando la ventana ya está abierta
  function prepararDetalle(tipo) {
    tipoAbierto = tipo;

    // El color de la categoría (para la X de cerrar)
    document
      .getElementById("modalEstadisticas")
      .style.setProperty("--colorTipo", buscarCategoria(tipo).color);

    $("#estadisticasModalLabel").text(
      "Estadísticas de " + buscarCategoria(tipo).nombre,
    );
    $("#contenidoEstadisticas").html(
      '<div class="cargandoStats py-5">Cargando...</div>',
    );
  } // Fin prepararDetalle()

  // Olvida lo guardado de una categoría (estadísticas, top 5 y lista de registros) para volver a pedirlo al servidor. En contenido.php los registros cambian mientras se está en la página
  function olvidarCategoria(tipo) {
    delete detalleCache[tipo];

    for (const clave of Object.keys(tipoCategoria)) {
      if (tipoCategoria[clave] == tipo) {
        delete topHuecos[clave];
        delete registrosCache[clave];
      }
    }
  } // Fin olvidarCategoria()

  // Abre la ventana de detalle de una categoría (desde las páginas de contenido)
  function abrirEstadisticas(tipo) {
    olvidarCategoria(tipo);
    prepararDetalle(tipo);

    bootstrap.Modal.getOrCreateInstance(
      document.getElementById("modalEstadisticas"),
    ).show();
  } // Fin abrirEstadisticas()

  // Carga los datos de las tarjetas de las cuatro categorías (solo en la página de estadísticas)
  function cargarTarjetas() {
    $.ajax({
      method: "POST",
      url: controladorEstadisticas,
      dataType: "json",
      data: {
        orden: "resumen",
      },
    })
      .done(function (respuesta) {
        if (respuesta.error) {
          $("#tarjetasStats").html(
            '<div class="cargandoStats">No se pudieron cargar las estadísticas.</div>',
          );
          console.log(respuesta.error);
        } else {
          let html = "";
          let totalDiario = 0;
          let hayRegistros = false;

          for (const categoria of categoriasStats) {
            const datos = respuesta[categoria.tipo];

            topHuecos[categoria.tipo] = datos.destacados;

            html += tarjetaStats(categoria, datos);
            totalDiario += datos.total;

            if (registrosCategoria(datos) > 0) {
              hayRegistros = true;
            }
          }

          $("#tarjetasStats").html(html);

          // Los gráficos de las tarjetas se crean cuando ya están en la página
          for (const categoria of categoriasStats) {
            const datos = respuesta[categoria.tipo];

            if (document.getElementById("graficoTarjeta-" + categoria.tipo)) {
              crearGraficoBarras(
                "graficoTarjeta-" + categoria.tipo,
                categoria,
                etiquetasValoraciones(),
                datos.valoraciones,
                "Valoración ",
                true,
              );
            }
          }

          if (!hayRegistros) {
            $("#totalDiario").text("Todavía no tienes registros");
          } else if (totalDiario > 0) {
            $("#totalDiario").text(
              formatoNumero(totalDiario) +
                (totalDiario == 1 ? " registro" : " registros") +
                " en tu diario",
            );
          } else {
            $("#totalDiario").text("");
          }
        } // Fin else
      })
      .fail(function (jqXHR, textStatus, errorThrown) {
        $("#tarjetasStats").html(
          '<div class="cargandoStats">No se pudieron cargar las estadísticas.</div>',
        );
        console.log("Error AJAX:", textStatus);
        console.log("Error:", errorThrown);
        console.log("Respuesta del servidor:", jqXHR.responseText);
      }); // Fin ajax
  } // Fin cargarTarjetas()

  $(document).ready(function () {
    // Las tarjetas solo existen en la página de estadísticas
    if ($("#tarjetasStats").length > 0) {
      cargarTarjetas();
    }

    // Botón de ver estadísticas de una tarjeta: prepara la ventana con el nombre de la categoría
    $("#tarjetasStats").on("click", ".botDetalleStats", function () {
      prepararDetalle($(this).data("tipo"));
    });

    // Botón de estadísticas de las páginas de contenido: abre la ventana de la categoría de esa página
    $(document).on("click", "#botEstadisticas", function () {
      abrirEstadisticas($(this).data("tipo"));
    });

    // Las estadísticas se cargan cuando la ventana ya está abierta, para que los gráficos midan bien
    $("#modalEstadisticas").on("shown.bs.modal", function () {
      cargarDetalle(tipoAbierto);
    });

    $("#modalEstadisticas").on("hidden.bs.modal", function () {
      tipoAbierto = null;
      datosPestanas = null;
      categoriaPestanas = null;
      destruirGraficos();
      $("#contenidoEstadisticas").empty();
    });

    // Cambio de pestaña en la ventana de series
    $("#contenidoEstadisticas").on("click", ".pestanaStats", function () {
      pintarPestana($(this).attr("data-pestana"));
    });

    // Un hueco del top: en la tarjeta abre la ventana del top y dentro de una ventana pasa al selector
    $(document).on("click", ".slotTop", function () {
      const tipo = $(this).attr("data-tipo");
      const posicion = Number($(this).attr("data-posicion"));
      const contenedor = $(this).closest(".contenedorTop");

      if (contenedor.length > 0) {
        pintarSelectorTop(contenedor, tipo, posicion);
      } else {
        abrirVentanaTop(tipo, posicion);
      }
    });

    // Al escribir en el buscador se filtra la lista
    $(document).on("input", ".buscadorTop", function () {
      const contenedor = $(this).closest(".contenedorTop");
      const tipo = contenedor.attr("data-tipo");

      if (registrosCache[tipo]) {
        pintarListaSelector(
          contenedor,
          tipo,
          registrosCache[tipo],
          $(this).val(),
        );
      }
    });

    // Elegir un registro para el hueco
    $(document).on("click", ".itemSelector", function () {
      const contenedor = $(this).closest(".contenedorTop");
      const tipo = contenedor.attr("data-tipo");
      const posicion = Number(
        contenedor.find(".selectorTop").attr("data-posicion"),
      );

      $.ajax({
        method: "POST",
        url: controladorEstadisticas,
        dataType: "json",
        data: {
          orden: "guardarDestacado",
          tipo: tipo,
          posicion: posicion,
          idRegistro: $(this).attr("data-id"),
        },
      })
        .done(function (respuesta) {
          aplicarCambioTop(contenedor, tipo, respuesta);
        })
        .fail(function () {
          contenedor
            .find(".errorSelector")
            .text("No se pudo guardar tu favorita. Inténtalo de nuevo.")
            .removeClass("d-none");
        }); // Fin ajax
    });

    // Quitar la favorita del hueco
    $(document).on("click", ".quitarTop", function () {
      const contenedor = $(this).closest(".contenedorTop");
      const tipo = contenedor.attr("data-tipo");
      const posicion = Number(
        contenedor.find(".selectorTop").attr("data-posicion"),
      );

      $.ajax({
        method: "POST",
        url: controladorEstadisticas,
        dataType: "json",
        data: {
          orden: "quitarDestacado",
          tipo: tipo,
          posicion: posicion,
        },
      })
        .done(function (respuesta) {
          aplicarCambioTop(contenedor, tipo, respuesta);
        })
        .fail(function () {
          contenedor
            .find(".errorSelector")
            .text("No se pudo quitar tu favorita. Inténtalo de nuevo.")
            .removeClass("d-none");
        }); // Fin ajax
    });

    // Volver de elegir a ver los cinco huecos
    $(document).on("click", ".volverTop", function () {
      const contenedor = $(this).closest(".contenedorTop");

      pintarHuecosTop(contenedor, contenedor.attr("data-tipo"));
    });

    // Los huecos y la lista de registros también se usan con el teclado
    $(document).on("keydown", ".slotTop, .itemSelector", function (event) {
      if (event.key == "Enter" || event.key == " ") {
        event.preventDefault();
        this.click();
      }
    });

    // Al cerrar la ventana del top se vacía
    $("#modalTop").on("hidden.bs.modal", function () {
      $("#contenidoTop").empty();
    });
  }); // Fin document.ready
})(); // Fin del archivo
