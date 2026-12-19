const tokenCSRF = $('meta[name="csrf-token"]').attr("content");

$.ajaxPrefilter(function (opciones, opcionesOriginales, jqXHR) {
  if (!opciones.crossDomain) {
    jqXHR.setRequestHeader("X-CSRF-Token", tokenCSRF);
  }
});

function escaparHTML(texto) {
  if (texto === null || texto === undefined) {
    return "";
  }

  return String(texto)
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#039;");
} // Fin escaparHTML()

function descargarArchivo(nombre, contenido) {
  const archivo = new Blob(["\ufeff" + contenido], {
    type: "text/csv;charset=utf-8;",
  });
  const enlace = document.createElement("a");

  enlace.href = URL.createObjectURL(archivo);
  enlace.download = nombre;
  document.body.appendChild(enlace);
  enlace.click();
  enlace.remove();

  setTimeout(function () {
    URL.revokeObjectURL(enlace.href);
  }, 1000);
} // Fin descargarArchivo()

$(window).on("load", function () {
  setTimeout(function () {
    $("body").removeClass("is-preload");
  }, 100);
});

const controladorUsuario = "controladores/controladorUsuario.php";

$(document).ready(function () {
  // Funcionalidad de cerrar sesion
  $("#cerrarSesion").click(function (event) {
    event.preventDefault();

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      dataType: "json",
      data: {
        orden: "cerrarSesion",
      },
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
      } else {
        window.location.href = "index.php";
      } // Fin else
    }); // Fin ajax
  });

  // Funcionalidad de editar avatar
  $("#editarAvatar").click(function (event) {
    event.preventDefault();

    $("#inputAvatar").click();
  });

  // Funcionalidad de confirmar en editar avatar
  $("#inputAvatar").change(function () {
    const archivo = this.files[0];

    if (!archivo) {
      return;
    }
    const avatarAnterior = $("#avatarPerfil").attr("src");
    const imagen = URL.createObjectURL(archivo);
    $("#avatarPerfil").attr("src", imagen);
    const datos = new FormData();
    datos.append("orden", "editarAvatar");
    datos.append("avatar", archivo);

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      data: datos,
      dataType: "json",
      processData: false,
      contentType: false,
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
        $("#avatarPerfil").attr("src", avatarAnterior);
      } else {
        $("#avatarPerfil").attr("src", respuesta.avatar + "?v=" + Date.now());
      } // Fin else
      URL.revokeObjectURL(imagen);
    }); //Fin ajax
  });

  // Números totales en el perfil
  $("#modalPerfil").on("shown.bs.modal", function () {
    $.ajax({
      method: "POST",
      url: controladorUsuario,
      dataType: "json",
      data: {
        orden: "numeroTotal",
      },
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
      } else {
        $("#totalPeliculas").text(respuesta.peliculas.length);
        $("#totalJuegos").text(respuesta.juegos.length);
        $("#totalLibros").text(respuesta.libros.length);
        $("#totalSeries").text(respuesta.series.length);
      } // Fin else
    }); // Fin ajax
  }); // Fin de números totales en el perfil

  // Descargar los datos de una categoría en un archivo CSV (desde el perfil)
  $("#modalPerfil").on("click", ".descargarCSV", function (event) {
    event.preventDefault();

    const enlace = $(this);
    const textoOriginal = enlace.text();
    const mensaje = $("#mensajeExportar");

    mensaje.addClass("d-none").text("");
    enlace.text("Descargando...").css("pointer-events", "none");

    $.ajax({
      method: "POST",
      url: "controladores/controladorExportar.php",
      dataType: "json",
      data: {
        orden: "exportar",
        tipo: enlace.data("tipo"),
      },
    })
      .done(function (respuesta) {
        if (respuesta.error) {
          mensaje.text(respuesta.error).removeClass("d-none");
        } else {
          descargarArchivo(respuesta.archivo, respuesta.csv);
        }
      })
      .fail(function () {
        mensaje
          .text("No se pudo descargar el archivo. Inténtalo de nuevo.")
          .removeClass("d-none");
      })
      .always(function () {
        enlace.text(textoOriginal).css("pointer-events", "");
      }); // Fin ajax
  });

  // Funcionalidades del menú
  const $menu = $("#menu");
  if ($menu.length > 0) {
    let menuBloqueado = false;

    // Evita abrir y cerrar el menú varias veces seguidas mientras dura la animación
    function menuLibre() {
      if (menuBloqueado) {
        return false;
      }
      menuBloqueado = true;
      setTimeout(function () {
        menuBloqueado = false;
      }, 350);
      return true;
    } // Fin menuLibre()

    function ocultarMenu() {
      if (menuLibre()) {
        $("body").removeClass("is-menu-visible");
      }
    } // Fin ocultarMenu()

    function alternarMenu() {
      if (menuLibre()) {
        $("body").toggleClass("is-menu-visible");
      }
    } // Fin alternarMenu()

    // Movemos el menú al body para que quede por encima de todo
    $menu.appendTo("body");

    // Clic fuera del recuadro del menú: cerrar
    $menu.on("click", function (event) {
      event.stopPropagation();
      ocultarMenu();
    });

    $menu
      .find(".inner")
      .on("click", function (event) {
        event.stopPropagation();
      })
      .on("click", ".close", function (event) {
        event.preventDefault();
        ocultarMenu();
      })
      .on("click", "a:not(.close)", function (event) {
        const destino = $(this).attr("href");

        event.preventDefault();
        ocultarMenu();

        // Esperamos a que termine la animación antes de cambiar de página
        setTimeout(function () {
          window.location.href = destino;
        }, 350);
      });

    $("body")
      .on("click", 'a[href="#menu"]', function (event) {
        event.stopPropagation();
        event.preventDefault();
        alternarMenu();
      })
      .on("keydown", function (event) {
        // Con Escape se cierra el menú
        if (event.key == "Escape") {
          ocultarMenu();
        }
      });
  } // Fin menú
}); // Fin document.ready
