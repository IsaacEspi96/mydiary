const controladorImportar = "controladores/controladorImportar.php";

// Cuántas películas se mandan en cada petición y cuántas peticiones se hacen a la vez
const peliculasPorTanda = 6;
const tandasEnParalelo = 3;

let peliculasZip = [];
let resumenZip = null;
let resultadoImport = null;
let importando = false;
let cancelarImport = false;

// Número con el formato español
function numeroImport(numero) {
  return Number(numero).toLocaleString("es-ES");
} // Fin numeroImport()

function mostrarPaso(html) {
  $("#contenidoImportar").html(html);
} // Fin mostrarPaso()

function htmlCargando(texto) {
  return (
    '<div class="text-center py-5"><div class="spinner-border" role="status"></div><div class="mt-3">' +
    escaparHTML(texto) +
    "</div></div>"
  );
} // Fin htmlCargando()

/////////////////////////////////////     PASOS DE LA VENTANA     /////////////////////////////////////

// Paso 1: elegir el archivo
function pasoSubir(mensajeError = "") {
  importando = false;
  cancelarImport = false;

  mostrarPaso(
    "<p>Sube el archivo <strong>.zip</strong> que te da Letterboxd al exportar tus datos (en Letterboxd: Settings → Data → Export your data).</p>" +
      '<p class="small opacity-75">Se importan tus películas vistas (con su fecha, valoración, favoritas y reseñas, que pasan a notas) y tu lista de pendientes. Lo que ya tengas registrado no se repite.</p>' +
      '<input type="file" id="archivoZip" accept=".zip,application/zip,application/x-zip-compressed" class="form-control mb-3" aria-label="Archivo zip de Letterboxd">' +
      '<p id="errorImportar" class="text-danger' +
      (mensajeError ? "" : " d-none") +
      '">' +
      escaparHTML(mensajeError) +
      "</p>" +
      '<button type="button" id="analizarZip" class="btn btn-warning">Analizar</button>',
  );
} // Fin pasoSubir()

// Sube el zip y pide al servidor que lo lea
function analizarArchivo() {
  const archivo = document.getElementById("archivoZip").files[0];

  if (!archivo) {
    $("#errorImportar")
      .text("Elige primero el archivo .zip.")
      .removeClass("d-none");
    return;
  }

  const datos = new FormData();
  datos.append("orden", "analizar");
  datos.append("zip", archivo);

  mostrarPaso(htmlCargando("Leyendo el archivo..."));

  $.ajax({
    method: "POST",
    url: controladorImportar,
    data: datos,
    dataType: "json",
    processData: false,
    contentType: false,
  })
    .done(function (respuesta) {
      if (respuesta.error) {
        pasoSubir(respuesta.error);
      } else {
        peliculasZip = respuesta.peliculas;
        resumenZip = respuesta.resumen;
        pasoResumen();
      }
    })
    .fail(function () {
      pasoSubir(
        "No se pudo enviar el archivo. Comprueba su tamaño e inténtalo de nuevo.",
      );
    }); // Fin ajax
} // Fin analizarArchivo()

// Paso 2: lo que contiene el zip
function pasoResumen() {
  const r = resumenZip;

  if (peliculasZip.length == 0) {
    pasoSubir(
      "No se ha encontrado ninguna película para importar en ese archivo.",
    );
    return;
  }

  let html =
    '<p>Esto es lo que contiene tu archivo:</p><ul class="list-unstyled">';

  if (r.vistas > 0) {
    const partes = [];

    if (r.conFecha > 0) {
      partes.push(numeroImport(r.conFecha) + " con fecha de visionado");
    }
    if (r.conValoracion > 0) {
      partes.push(numeroImport(r.conValoracion) + " con valoración");
    }
    if (r.favoritas > 0) {
      partes.push(numeroImport(r.favoritas) + " favoritas");
    }
    if (r.conNotas > 0) {
      partes.push(numeroImport(r.conNotas) + " con reseña (irá a notas)");
    }

    html +=
      '<li class="mb-2"><strong>' +
      numeroImport(r.vistas) +
      "</strong> películas vistas" +
      (partes.length > 0
        ? '<br><span class="small opacity-75">' + partes.join(" · ") + "</span>"
        : "") +
      "</li>";
  }

  if (r.pendientes > 0) {
    html +=
      '<li class="mb-2"><strong>' +
      numeroImport(r.pendientes) +
      "</strong> películas pendientes</li>";
  }

  html += "</ul>";

  const notas = [];

  if (r.rewatchs > 0) {
    notas.push(
      numeroImport(r.rewatchs) +
        " visionados repetidos del diario (se queda el primero)",
    );
  }
  if (r.likesSinVer > 0) {
    notas.push(
      numeroImport(r.likesSinVer) +
        " películas con like que no están vistas ni pendientes (no se importan)",
    );
  }

  if (notas.length > 0) {
    html +=
      '<p class="small opacity-75">Se descartan: ' + notas.join(", ") + ".</p>";
  }

  html +=
    '<p class="small opacity-75">Las películas que se encuentren sin problema se añaden solas. Si alguna no se encuentra o hay dudas, te lo diré al final.</p>';

  html +=
    '<div class="form-check mb-3"><input class="form-check-input" type="checkbox" id="soloPrueba"><label class="form-check-label" for="soloPrueba" style="display:inline;text-transform:none;letter-spacing:normal;font-size:0.9rem;">Importar solo las 25 primeras, para probar</label></div>';

  html +=
    '<button type="button" id="empezarImport" class="btn btn-warning me-2">Importar</button><button type="button" id="otroArchivo" class="btn btn-secondary">Elegir otro archivo</button>';

  mostrarPaso(html);
} // Fin pasoResumen()

// Paso 3: la importación en marcha
function pasoProgreso() {
  mostrarPaso(
    "<p>Importando tus películas. Puedes seguir viendo el progreso aquí; no cierres la página.</p>" +
      '<div class="progress mb-3" role="progressbar" aria-label="Progreso de la importación"><div class="progress-bar progress-bar-striped progress-bar-animated bg-warning" id="barraImport" style="width: 0%">0 %</div></div>' +
      '<p id="textoProgreso" class="small mb-3"></p>' +
      '<button type="button" id="cancelarImportacion" class="btn btn-secondary">Cancelar</button>',
  );

  actualizarProgreso();
} // Fin pasoProgreso()

function actualizarProgreso() {
  const r = resultadoImport;
  const porcentaje =
    r.total > 0 ? Math.round((r.procesadas * 100) / r.total) : 0;

  $("#barraImport")
    .css("width", porcentaje + "%")
    .text(porcentaje + " %");
  $("#textoProgreso").text(
    "Procesadas " +
      numeroImport(r.procesadas) +
      " de " +
      numeroImport(r.total) +
      " · importadas " +
      numeroImport(r.importadas + r.actualizadas) +
      " · ya registradas " +
      numeroImport(r.existentes) +
      " · a revisar " +
      numeroImport(r.problemas.length),
  );
} // Fin actualizarProgreso()

// Apunta el resultado de una película en los contadores
function registrarResultado(item, resultado) {
  const r = resultadoImport;

  r.procesadas++;

  switch (resultado.estado) {
    case "importada":
      r.importadas++;

      if (resultado.revisar) {
        r.revisar.push({
          item: item,
          motivo: resultado.revisar.motivo,
          tmdb: resultado.revisar.tmdb,
          idPelicula: resultado.revisar.idPelicula,
          corregida: false,
        });
      }

      anotarHomonimas(item, resultado);
      break;

    case "actualizada":
      r.actualizadas++;
      break;

    case "existente":
      r.existentes++;
      break;

    case "elegir":
      r.problemas.push({
        item: item,
        motivo: resultado.motivo,
        candidatas: resultado.candidatas,
        resuelto: false,
        mensaje: "",
      });
      break;

    case "noEncontrada":
      r.problemas.push({
        item: item,
        motivo: "No se ha encontrado en TMDB.",
        candidatas: [],
        resuelto: false,
        mensaje: "",
      });
      break;

    default:
      r.errores.push({
        item: item,
        mensaje: resultado.mensaje || "No se pudo importar.",
      });
  }

  actualizarProgreso();
} // Fin registrarResultado()

// Manda los elementos al servidor en tandas pequeñas, varias a la vez, y avisa con alTerminar de cada resultado
function procesarEnTandas(elementos, orden, alTerminar) {
  return new Promise(function (resolver) {
    const pendientes = elementos.slice();
    let activos = 0;

    function siguiente() {
      if (cancelarImport || pendientes.length == 0) {
        if (activos == 0) {
          resolver();
        }
        return;
      }

      const tanda = pendientes.splice(0, peliculasPorTanda);
      activos++;

      $.ajax({
        method: "POST",
        url: controladorImportar,
        dataType: "json",
        timeout: 180000,
        data: {
          orden: orden,
          items: JSON.stringify(
            tanda.map(function (elemento) {
              return elemento.datos;
            }),
          ),
        },
      })
        .done(function (respuesta) {
          tanda.forEach(function (elemento, posicion) {
            const resultado =
              respuesta.resultados && respuesta.resultados[posicion]
                ? respuesta.resultados[posicion]
                : {
                    estado: "reintentar",
                    mensaje:
                      respuesta.error || "El servidor no devolvió respuesta.",
                  };

            alTerminar(elemento, resultado);
          });
        })
        .fail(function () {
          tanda.forEach(function (elemento) {
            alTerminar(elemento, {
              estado: "reintentar",
              mensaje: "No se pudo conectar con el servidor.",
            });
          });
        })
        .always(function () {
          activos--;
          siguiente();
        }); // Fin ajax
    }

    for (let i = 0; i < tandasEnParalelo; i++) {
      siguiente();
    }
  });
} // Fin procesarEnTandas()

// Empieza la importación
async function empezarImportacion() {
  let lista = peliculasZip;

  if ($("#soloPrueba").is(":checked")) {
    lista = lista.slice(0, 25);
  }

  resultadoImport = {
    total: lista.length,
    procesadas: 0,
    importadas: 0,
    actualizadas: 0,
    existentes: 0,
    problemas: [],
    revisar: [],
    errores: [],
    homonimas: [],
  };
  importando = true;
  cancelarImport = false;

  pasoProgreso();

  const elementos = lista.map(function (item, indice) {
    return { indice: indice, datos: item };
  });

  // Las que fallan por un problema temporal (límite de TMDB, conexión...) se guardan para intentarlo otra vez
  const reintentos = [];

  await procesarEnTandas(elementos, "procesar", function (elemento, resultado) {
    if (resultado.estado == "reintentar") {
      reintentos.push(elemento);
    } else {
      registrarResultado(elemento.datos, resultado);
    }
  });

  if (reintentos.length > 0 && !cancelarImport) {
    await new Promise(function (resolver) {
      setTimeout(resolver, 3000);
    });

    await procesarEnTandas(
      reintentos,
      "procesar",
      function (elemento, resultado) {
        if (resultado.estado == "reintentar") {
          resultado = { estado: "error", mensaje: resultado.mensaje };
        }

        registrarResultado(elemento.datos, resultado);
      },
    );
  }

  pasoFinal();
} // Fin empezarImportacion()

// Número de TMDB a partir de lo que pega el usuario (el número o el enlace de la película)
function idTmdbDe(texto) {
  texto = texto.trim();

  if (/^\d+$/.test(texto)) {
    return texto;
  }

  const coincidencia = texto.match(/themoviedb\.org\/movie\/(\d+)/i);

  return coincidencia ? coincidencia[1] : null;
} // Fin idTmdbDe()

// HTML de una película que necesita que el usuario decida
function htmlProblema(problema, indice) {
  const item = problema.item;

  let html =
    '<div class="problemaImport border-top border-secondary py-3" data-p="' +
    indice +
    '">';
  html +=
    '<div class="fw-bold">' +
    escaparHTML(item.nombre) +
    (item.ano ? " (" + item.ano + ")" : "") +
    "</div>";
  html +=
    '<div class="small opacity-75 mb-2">' +
    escaparHTML(problema.motivo) +
    "</div>";

  for (const candidata of problema.candidatas) {
    const poster = candidata.poster
      ? escaparHTML(candidata.poster)
      : "images/noPoster.jpeg";
    const identificador = "problema-" + indice + "-" + candidata.id;

    html += '<div class="d-flex gap-2 mb-2 align-items-start">';
    html +=
      '<input class="form-check-input flex-shrink-0 mt-3" type="radio" name="problema-' +
      indice +
      '" id="' +
      identificador +
      '" value="' +
      candidata.id +
      '">';
    html +=
      '<label class="d-flex gap-2" for="' +
      identificador +
      '" style="margin:0;text-transform:none;letter-spacing:normal;font-size:0.85rem;">';
    html +=
      '<img src="' +
      poster +
      '" alt="" width="46" class="rounded flex-shrink-0" loading="lazy">';
    html +=
      "<span><strong>" +
      escaparHTML(candidata.titulo) +
      "</strong>" +
      (candidata.ano ? " (" + candidata.ano + ")" : "");
    html += candidata.original
      ? '<br><span class="opacity-75">Título original: ' +
        escaparHTML(candidata.original) +
        "</span>"
      : "";
    html += candidata.sinopsis
      ? '<br><span class="opacity-75">' +
        escaparHTML(candidata.sinopsis) +
        "</span>"
      : "";
    html += "</span></label></div>";
  }

  html +=
    '<input type="text" class="form-control form-control-sm manualImport mt-1" placeholder="O pega aquí el enlace o el número de TMDB (themoviedb.org/movie/...)" aria-label="Enlace o número de TMDB">';

  if (problema.mensaje) {
    html +=
      '<div class="small text-danger mt-1">' +
      escaparHTML(problema.mensaje) +
      "</div>";
  }

  return html + "</div>";
} // Fin htmlProblema()

// HTML de una película que se importó con alguna duda
function htmlRevisar(dato, indice) {
  const item = dato.item;
  const tmdb = dato.tmdb;

  let html =
    '<div class="revisarImport border-top border-secondary py-2 small" data-r="' +
    indice +
    '">';
  html +=
    "<div><strong>" +
    escaparHTML(item.nombre) +
    "</strong>" +
    (item.ano ? " (" + item.ano + ")" : "");

  if (tmdb) {
    html +=
      ' → <a href="https://www.themoviedb.org/movie/' +
      tmdb.id +
      '" target="_blank" rel="noopener noreferrer">' +
      escaparHTML(tmdb.titulo) +
      (tmdb.ano ? " (" + tmdb.ano + ")" : "") +
      ' <i class="bi bi-box-arrow-up-right"></i></a>';
  }

  html +=
    '</div><div class="opacity-75">' + escaparHTML(dato.motivo) + "</div>";
  html +=
    '<button type="button" class="btn btn-secondary btn-sm cambiarRevisar mt-1">Cambiar</button>';
  html += '<div class="zonaCambiar d-none mt-2">';
  html +=
    '<input type="text" class="form-control form-control-sm manualImport mb-1" placeholder="Pega el enlace o el número de TMDB de la película correcta" aria-label="Enlace o número de TMDB">';
  html +=
    '<a href="https://www.themoviedb.org/search/movie?query=' +
    encodeURIComponent(item.nombre) +
    '" target="_blank" rel="noopener noreferrer" class="me-2">Buscarla en TMDB <i class="bi bi-box-arrow-up-right"></i></a>';
  html +=
    '<button type="button" class="btn btn-warning btn-sm aplicarCambio">Aplicar</button>';
  html += '<div class="mensajeRevisar text-danger mt-1"></div></div></div>';

  return html;
} // Fin htmlRevisar()

// Cambia una película importada con duda por la que ha indicado el usuario
function corregirRevisada(fila) {
  const dato = resultadoImport.revisar[Number(fila.attr("data-r"))];
  const mensaje = fila.find(".mensajeRevisar");
  const idApi = idTmdbDe(fila.find(".manualImport").val());

  mensaje.text("");

  if (idApi === null) {
    mensaje.text("No he reconocido ese enlace o número de TMDB.");
    return;
  }

  fila.find(".aplicarCambio").prop("disabled", true).text("Aplicando...");

  $.ajax({
    method: "POST",
    url: controladorImportar,
    dataType: "json",
    timeout: 120000,
    data: {
      orden: "corregir",
      items: JSON.stringify([
        Object.assign({}, dato.item, {
          idApi: idApi,
          idPeliculaMal: dato.idPelicula,
        }),
      ]),
    },
  })
    .done(function (respuesta) {
      const resultado = respuesta.resultados
        ? respuesta.resultados[0]
        : { estado: "error", mensaje: respuesta.error };

      if (
        ["importada", "actualizada", "existente"].includes(resultado.estado)
      ) {
        dato.corregida = true;
        fila.html(
          '<div class="text-success py-1">✓ ' +
            escaparHTML(dato.item.nombre) +
            ": corregida.</div>",
        );
      } else {
        mensaje.text(resultado.mensaje || "No se pudo corregir.");
        fila.find(".aplicarCambio").prop("disabled", false).text("Aplicar");
      }
    })
    .fail(function () {
      mensaje.text("No se pudo conectar con el servidor.");
      fila.find(".aplicarCambio").prop("disabled", false).text("Aplicar");
    }); // Fin ajax
} // Fin corregirRevisada()

// Si al importar una película el usuario ya tenía otra distinta con el mismo título, lo apuntamos para avisarle
function anotarHomonimas(item, resultado) {
  if (resultado.homonimas && resultado.homonimas.length > 0) {
    resultadoImport.homonimas.push({
      item: item,
      nueva: resultado.nueva,
      homonimas: resultado.homonimas,
      resuelta: false,
    });
  }
} // Fin anotarHomonimas()

// HTML de un aviso de película con el mismo título que otra que el usuario ya tenía
function htmlHomonima(dato, indice) {
  const item = dato.item;
  const nueva = dato.nueva;

  let html =
    '<div class="homonimaImport border-top border-secondary py-2 small" data-h="' +
    indice +
    '">';
  html +=
    "<div>Se ha importado <strong>" +
    escaparHTML(item.nombre) +
    "</strong>" +
    (item.ano ? " (" + item.ano + ")" : "");

  if (nueva) {
    html +=
      ' como <a href="https://www.themoviedb.org/movie/' +
      nueva.idApi +
      '" target="_blank" rel="noopener noreferrer">' +
      escaparHTML(nueva.nombre) +
      (nueva.ano ? " (" + nueva.ano + ")" : "") +
      ' <i class="bi bi-box-arrow-up-right"></i></a>';
  }

  html += ". Pero ya tenías registrada otra con el mismo título:</div>";

  for (const homonima of dato.homonimas) {
    html +=
      '<div class="filaHomonima d-flex flex-wrap align-items-center gap-2 my-1">';
    html +=
      '<a href="https://www.themoviedb.org/movie/' +
      homonima.idApi +
      '" target="_blank" rel="noopener noreferrer">' +
      escaparHTML(homonima.nombre) +
      (homonima.ano ? " (" + homonima.ano + ")" : "") +
      ' <i class="bi bi-box-arrow-up-right"></i></a>';
    html +=
      '<button type="button" class="btn btn-danger btn-sm quitarHomonima" data-registro="' +
      homonima.idUsuarioPelicula +
      '">Quitar la que ya tenía</button></div>';
  }

  html +=
    '<button type="button" class="btn btn-secondary btn-sm dejarHomonimas mt-1">Dejar las dos</button><div class="mensajeHomonima text-danger mt-1"></div></div>';

  return html;
} // Fin htmlHomonima()

// Paso 4: el informe final
function pasoFinal() {
  importando = false;

  const r = resultadoImport;
  const porElegir = r.problemas.filter(function (problema) {
    return !problema.resuelto;
  });

  let html = '<div class="alert alert-success"><ul class="list-unstyled mb-0">';
  html +=
    "<li><strong>" +
    numeroImport(r.importadas) +
    "</strong> películas importadas</li>";

  if (r.actualizadas > 0) {
    html +=
      "<li><strong>" +
      numeroImport(r.actualizadas) +
      "</strong> pendientes que ya tenías y ahora figuran como vistas</li>";
  }

  html +=
    "<li><strong>" +
    numeroImport(r.existentes) +
    "</strong> ya las tenías registradas (no se han tocado)</li></ul></div>";

  if (r.procesadas < r.total) {
    html +=
      '<p class="text-warning">La importación se canceló: se procesaron ' +
      numeroImport(r.procesadas) +
      " de " +
      numeroImport(r.total) +
      ". Si la repites, lo ya importado no se duplica.</p>";
  }

  const homonimasPendientes = r.homonimas.filter(function (dato) {
    return !dato.resuelta;
  });

  if (homonimasPendientes.length > 0) {
    html +=
      '<div class="border border-warning rounded p-3 mb-3"><div class="fw-bold mb-1">Posibles errores anteriores (' +
      numeroImport(homonimasPendientes.length) +
      ")</div>";
    html +=
      '<p class="small opacity-75 mb-2">Al importar estas películas ya tenías registrada otra distinta con el mismo título y el mismo año (o uno de diferencia). Puede ser un error de una importación anterior. Si la que ya tenías no es la tuya, quítala.</p><div id="listaHomonimas">';

    r.homonimas.forEach(function (dato, indice) {
      if (!dato.resuelta) {
        html += htmlHomonima(dato, indice);
      }
    });

    html += "</div></div>";
  }

  if (
    r.revisar.some(function (dato) {
      return !dato.corregida;
    })
  ) {
    const sinCorregir = r.revisar.filter(function (dato) {
      return !dato.corregida;
    }).length;

    html +=
      '<details class="mb-3"><summary>Importadas con alguna duda (' +
      numeroImport(sinCorregir) +
      ")</summary>";
    html +=
      '<p class="small opacity-75 mt-2">Se aceptaron solas, pero con poca certeza: había varias con el mismo título, el año no coincide o tienen muy pocas valoraciones en TMDB. Si alguna no es la tuya, pulsa Cambiar y pega el enlace de la correcta.</p><div id="listaRevisar">';

    r.revisar.forEach(function (dato, indice) {
      if (!dato.corregida) {
        html += htmlRevisar(dato, indice);
      }
    });

    html += "</div></details>";
  }

  if (r.errores.length > 0) {
    html +=
      '<div class="mb-3"><div class="fw-bold text-danger">No se pudieron importar (' +
      numeroImport(r.errores.length) +
      ')</div><ul class="small mt-2">';

    for (const error of r.errores) {
      html +=
        "<li>" +
        escaparHTML(error.item.nombre) +
        (error.item.ano ? " (" + error.item.ano + ")" : "") +
        ": " +
        escaparHTML(error.mensaje) +
        "</li>";
    }

    html +=
      '</ul><p class="small opacity-75">Si repites la importación se intentarán de nuevo, y lo que ya está no se duplica.</p></div>';
  }

  if (porElegir.length > 0) {
    html +=
      '<div class="fw-bold mb-1">Necesitan que decidas (' +
      numeroImport(porElegir.length) +
      ")</div>";
    html +=
      '<p class="small opacity-75">Marca la película correcta, pega su enlace o número de TMDB, o déjala sin marcar para no importarla.</p>';
    html += '<div id="listaProblemas">';

    r.problemas.forEach(function (problema, indice) {
      if (!problema.resuelto) {
        html += htmlProblema(problema, indice);
      }
    });

    html += "</div>";
    html +=
      '<button type="button" id="importarElegidas" class="btn btn-warning me-2 mt-2">Importar las elegidas</button>';
  }

  html +=
    '<button type="button" id="terminarImport" class="btn btn-secondary mt-2">Terminar</button>';

  mostrarPaso(html);
} // Fin pasoFinal()

// Importa las películas que el usuario ha elegido entre los problemas
async function importarElegidas() {
  const elementos = [];

  $("#listaProblemas .problemaImport").each(function () {
    const indice = Number($(this).attr("data-p"));
    const problema = resultadoImport.problemas[indice];
    const manual = $(this).find(".manualImport").val().trim();
    let idApi = null;

    problema.mensaje = "";

    if (manual != "") {
      idApi = idTmdbDe(manual);

      if (idApi === null) {
        problema.mensaje = "No he reconocido ese enlace o número de TMDB.";
      }
    } else {
      const elegido = $(this).find('input[type="radio"]:checked').val();

      if (elegido) {
        idApi = elegido;
      }
    }

    if (idApi !== null) {
      elementos.push({
        indice: indice,
        datos: Object.assign({}, problema.item, { idApi: idApi }),
      });
    }
  });

  if (elementos.length == 0) {
    pasoFinal();
    return;
  }

  importando = true;
  mostrarPaso(htmlCargando("Importando las que has elegido..."));

  await procesarEnTandas(elementos, "elegir", function (elemento, resultado) {
    const problema = resultadoImport.problemas[elemento.indice];

    if (resultado.estado == "importada") {
      resultadoImport.importadas++;
      problema.resuelto = true;
      anotarHomonimas(problema.item, resultado);
    } else if (resultado.estado == "actualizada") {
      resultadoImport.actualizadas++;
      problema.resuelto = true;
    } else if (resultado.estado == "existente") {
      resultadoImport.existentes++;
      problema.resuelto = true;
    } else {
      problema.mensaje = resultado.mensaje || "No se pudo importar.";
    }
  });

  pasoFinal();
} // Fin importarElegidas()

// Cierra la ventana y, si se ha importado algo, recarga la página para que se vea
function cerrarImportar() {
  const hayCambios =
    resultadoImport &&
    resultadoImport.importadas + resultadoImport.actualizadas > 0;

  $("#modalImportar").one("hidden.bs.modal", function () {
    if (hayCambios) {
      location.reload();
    }
  });

  bootstrap.Modal.getInstance(document.getElementById("modalImportar")).hide();
} // Fin cerrarImportar()

$(document).ready(function () {
  // Enlace del perfil: cierra el perfil y abre la ventana de importar
  $(document).on("click", "#abrirImportar", function (event) {
    event.preventDefault();

    $("#modalPerfil").one("hidden.bs.modal", function () {
      resultadoImport = null;
      pasoSubir();
      bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalImportar"),
      ).show();
    });

    bootstrap.Modal.getInstance(document.getElementById("modalPerfil")).hide();
  });

  $("#contenidoImportar").on("click", "#analizarZip", analizarArchivo);

  $("#contenidoImportar").on("click", "#otroArchivo", function () {
    pasoSubir();
  });

  $("#contenidoImportar").on("click", "#empezarImport", empezarImportacion);

  $("#contenidoImportar").on("click", "#cancelarImportacion", function () {
    cancelarImport = true;
    $(this).prop("disabled", true).text("Cancelando...");
  });

  $("#contenidoImportar").on("click", "#importarElegidas", importarElegidas);

  $("#contenidoImportar").on("click", ".cambiarRevisar", function () {
    $(this)
      .closest(".revisarImport")
      .find(".zonaCambiar")
      .toggleClass("d-none");
  });

  $("#contenidoImportar").on("click", ".aplicarCambio", function () {
    corregirRevisada($(this).closest(".revisarImport"));
  });

  // Quitar la película que ya tenía el usuario (posible error de una importación anterior)
  $("#contenidoImportar").on("click", ".quitarHomonima", function () {
    const boton = $(this);
    const bloque = boton.closest(".homonimaImport");
    const dato = resultadoImport.homonimas[Number(bloque.attr("data-h"))];
    const idRegistro = boton.attr("data-registro");

    boton.prop("disabled", true).text("Quitando...");

    $.ajax({
      method: "POST",
      url: controladorImportar,
      dataType: "json",
      data: {
        orden: "quitar",
        idUsuarioPelicula: idRegistro,
      },
    })
      .done(function (respuesta) {
        if (respuesta.error) {
          bloque.find(".mensajeHomonima").text(respuesta.error);
          boton.prop("disabled", false).text("Quitar la que ya tenía");
        } else {
          // Quitamos esa película de la lista y, si no queda ninguna más, damos el aviso por resuelto
          dato.homonimas = dato.homonimas.filter(function (homonima) {
            return homonima.idUsuarioPelicula != idRegistro;
          });

          boton.closest(".filaHomonima").remove();

          if (dato.homonimas.length == 0) {
            dato.resuelta = true;
            bloque.html(
              '<div class="text-success">✓ ' +
                escaparHTML(dato.item.nombre) +
                ": se quitó la anterior.</div>",
            );
          }
        }
      })
      .fail(function () {
        bloque
          .find(".mensajeHomonima")
          .text("No se pudo conectar con el servidor.");
        boton.prop("disabled", false).text("Quitar la que ya tenía");
      }); // Fin ajax
  });

  // Dejar las dos películas
  $("#contenidoImportar").on("click", ".dejarHomonimas", function () {
    const bloque = $(this).closest(".homonimaImport");
    const dato = resultadoImport.homonimas[Number(bloque.attr("data-h"))];

    dato.resuelta = true;
    bloque.html(
      '<div class="opacity-75">' +
        escaparHTML(dato.item.nombre) +
        ": se han dejado las dos.</div>",
    );
  });

  $("#contenidoImportar").on("click", "#terminarImport", cerrarImportar);

  $("#cerrarImportar").on("click", function () {
    if (
      importando &&
      !confirm(
        "La importación sigue en marcha. ¿Quieres cancelarla y cerrar esta ventana? Lo que ya se haya importado se queda.",
      )
    ) {
      return;
    }

    cancelarImport = true;
    cerrarImportar();
  });
}); // Fin document.ready
