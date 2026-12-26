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

  // Funcionalidad de editar el nombre del perfil: al pulsarlo se convierte en un cuadro de texto
  $("#editarNombrePerfil").click(function () {
    const boton = $(this);
    const actual = boton.find(".nombreUsuarioActual").text();
    const mensaje = $("#mensajeNombre");
    let guardando = false;
    let terminado = false;

    mensaje.addClass("d-none").text("");

    const campo = $(
      '<input type="text" id="inputNombrePerfil" class="perfilNombreInput" maxlength="50" autocomplete="off" aria-label="Nombre de usuario">',
    ).val(actual);

    boton.addClass("d-none").after(campo);
    campo.trigger("focus").select();

    // Vuelve a mostrar el nombre como texto
    function cerrar(devolverFoco) {
      terminado = true;
      campo.remove();
      boton.removeClass("d-none");

      if (devolverFoco) {
        boton.trigger("focus");
      }
    } // Fin cerrar()

    // Guarda el nombre nuevo si es válido y distinto del actual
    function guardar(porTeclado) {
      if (terminado || guardando) {
        return;
      }

      const nombre = campo.val().trim();

      if (nombre === actual) {
        cerrar(porTeclado);
        return;
      }

      if (nombre === "") {
        if (porTeclado) {
          mensaje.text("El nombre no puede estar vacío.").removeClass("d-none");
        } else {
          cerrar(false);
        }
        return;
      }

      guardando = true;
      campo.prop("disabled", true);

      $.ajax({
        method: "POST",
        url: controladorUsuario,
        dataType: "json",
        data: {
          orden: "editarNombre",
          nombreUsuario: nombre,
        },
      })
        .done(function (respuesta) {
          if (respuesta.error) {
            guardando = false;
            campo.prop("disabled", false).trigger("focus");
            mensaje.text(respuesta.error).removeClass("d-none");
          } else {
            // El servidor devuelve el nombre ya limpio, tal como se ha guardado
            const nuevo = respuesta.exito_tecnico || nombre;

            $(".nombreUsuarioActual").text(nuevo);
            boton.attr("aria-label", "Editar nombre: " + nuevo);
            cerrar(porTeclado);
          }
        })
        .fail(function () {
          guardando = false;
          campo.prop("disabled", false).trigger("focus");
          mensaje
            .text("No se pudo guardar el nombre. Inténtalo de nuevo.")
            .removeClass("d-none");
        }); // Fin ajax
    } // Fin guardar()

    campo.on("keydown", function (event) {
      if (event.key === "Enter") {
        event.preventDefault();
        guardar(true);
      } else if (event.key === "Escape") {
        // Escape cancela la edición, pero sin cerrar también el perfil
        event.preventDefault();
        event.stopPropagation();

        if (!guardando) {
          cerrar(true);
        }
      }
    });

    campo.on("blur", function () {
      guardar(false);
    });
  });

  // Al cerrar el perfil se cancela la edición del nombre que hubiera empezada
  $("#modalPerfil").on("hidden.bs.modal", function () {
    $("#inputNombrePerfil").remove();
    $("#editarNombrePerfil").removeClass("d-none");
    $("#mensajeNombre").addClass("d-none").text("");
  });

  // Descargar los datos de una categoría en un archivo CSV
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
