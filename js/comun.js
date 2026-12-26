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
    const mensaje = $("#mensajeAvatar");

    if (!archivo) {
      return;
    }

    mensaje.addClass("d-none").text("");

    // Comprobamos el archivo antes de enviarlo (el servidor lo vuelve a comprobar)
    if (!["image/jpeg", "image/png", "image/webp"].includes(archivo.type)) {
      mensaje
        .text("El archivo debe ser una imagen JPG, PNG o WEBP.")
        .removeClass("d-none");
      $("#inputAvatar").val("");
      return;
    }

    if (archivo.size > 5 * 1024 * 1024) {
      mensaje
        .text("El avatar no puede superar los 5 MB.")
        .removeClass("d-none");
      $("#inputAvatar").val("");
      return;
    }

    const avatarAnterior = $("#avatarPerfil").attr("src");
    const imagen = URL.createObjectURL(archivo);
    $("#avatarPerfil, #avatarCabecera").attr("src", imagen);
    const datos = new FormData();
    datos.append("orden", "editarAvatar");
    datos.append("avatar", archivo);

    // Si algo falla volvemos al avatar anterior y se lo decimos al usuario
    const fallo = function (texto) {
      $("#avatarPerfil, #avatarCabecera").attr("src", avatarAnterior);
      mensaje.text(texto).removeClass("d-none");
    };

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      data: datos,
      dataType: "json",
      processData: false,
      contentType: false,
    })
      .done(function (respuesta) {
        if (respuesta.error) {
          console.log(respuesta.error);
          fallo(respuesta.error);
        } else {
          $("#avatarPerfil, #avatarCabecera").attr(
            "src",
            respuesta.avatar + "?v=" + Date.now(),
          );
        } // Fin else
      })
      .fail(function (jqXHR, textStatus, errorThrown) {
        console.log("Error AJAX:", textStatus);
        console.log("Error:", errorThrown);
        console.log("Respuesta del servidor:", jqXHR.responseText);
        fallo(
          "No se pudo guardar el avatar. Es posible que la imagen sea demasiado grande para el servidor.",
        );
      })
      .always(function () {
        URL.revokeObjectURL(imagen);
        // Se vacía para poder elegir otra vez el mismo archivo
        $("#inputAvatar").val("");
      }); // Fin ajax
  });

  // Funcionalidad de editar el nombre del perfil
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
    $("#mensajeAvatar").addClass("d-none").text("");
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
}); // Fin document.ready
