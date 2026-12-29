$(document).ready(function () {
  // Funcionalidad de confirmar en sesion
  $("#botFormSesionConfirmar").click(function (event) {
    event.preventDefault();

    $(".form-control").removeClass("is-invalid");

    let identificador = $("#usernameFormSesion").val();
    let pass = $("#contraFormSesion").val();

    let valido = true;
    if (identificador.trim() === "") {
      $("#usernameFormSesion").addClass("is-invalid");
      valido = false;
    }
    if (pass.trim() === "") {
      $("#contraFormSesion").addClass("is-invalid");
      valido = false;
    }
    if (!valido) {
      return;
    }

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      dataType: "json",
      data: {
        identificador: identificador,
        contrasena: pass,
        orden: "validar",
      },
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
        $("#usernameFormSesion").addClass("is-invalid");
        $("#contraFormSesion").addClass("is-invalid");
        $("#invalidUsernameSesion").text(respuesta.error);
        $("#invalidContraSesion").text(respuesta.error);
      } else {
        location.reload();
      } // Fin else
    }); // Fin ajax
  });

  // Funcionalidad de confirmar en registro
  $("#botFormRegistroConfirmar").click(function (event) {
    event.preventDefault();

    $(".form-control").removeClass("is-invalid");

    let username = $("#usernameFormRegistro").val();
    let email = $("#emailFormRegistro").val();
    let pass = $("#contraFormRegistro").val();
    let pass2 = $("#confirmarContraFormRegistro").val();

    let valido = true;
    if (username.trim() === "") {
      $("#usernameFormRegistro").addClass("is-invalid");
      valido = false;
    }
    if (email.trim() === "") {
      $("#emailFormRegistro").addClass("is-invalid");
      valido = false;
    }
    if (pass.trim() === "") {
      $("#contraFormRegistro").addClass("is-invalid");
      valido = false;
    }
    if (pass !== pass2) {
      $("#confirmarContraFormRegistro").addClass("is-invalid");
      valido = false;
    }
    if (!valido) {
      return;
    }

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      dataType: "json",
      data: {
        username: username,
        contrasena: pass,
        email: email,
        contrasena2: pass2,
        orden: "insertar",
      },
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
        if (respuesta.caso == "username") {
          $("#usernameFormRegistro").addClass("is-invalid");
          $("#invalidUsernameRegistro").text(respuesta.error);
        }
        if (respuesta.caso == "email") {
          $("#emailFormRegistro").addClass("is-invalid");
          $("#invalidEmailRegistro").text(respuesta.error);
        }
        if (respuesta.caso == "contrasena") {
          $("#contraFormRegistro").addClass("is-invalid");
          $("#invalidContraRegistro").text(respuesta.error);
        }
        if (respuesta.caso == "contrasena2") {
          $("#confirmarContraFormRegistro").addClass("is-invalid");
          $("#invalidContra2Registro").text(respuesta.error);
        }
      } else {
        let modalRegistro = bootstrap.Modal.getInstance(
          document.getElementById("modalRegistro"),
        );
        modalRegistro.hide();

        let modalNombre = new bootstrap.Modal(
          document.getElementById("modalNombre"),
        );
        modalNombre.show();
      } // Fin else
    }); // Fin done
  });

  // Funcionalidad de confirmar en nombre
  $("#botFormNombreConfirmar").click(function (event) {
    event.preventDefault();

    $(".form-control").removeClass("is-invalid");

    let nombre = $("#FormNombre").val();

    let valido = true;
    if (nombre.trim() === "") {
      $("#FormNombre").addClass("is-invalid");
      valido = false;
    }
    if (!valido) {
      return;
    }

    $.ajax({
      method: "POST",
      url: controladorUsuario,
      dataType: "json",
      data: {
        nombreUsuario: nombre,
        orden: "editarNombre",
      },
    }).done(function (respuesta) {
      if (respuesta.error) {
        console.log(respuesta.error);
        $("#FormNombre").addClass("is-invalid");
        $("#invalidNombre").text(respuesta.error);
      } else {
        location.reload();
      } // Fin else
    }); // Fin ajax
  });

  // Funcionalidad de omitir nombre
  $("#botFormNombreCerrar").click(function (event) {
    event.preventDefault();
    location.reload();
  });

  // Funcionalidad de Enter en formularios
  const botonesEnter = {
    sesionForm: "#botFormSesionConfirmar",
    registroForm: "#botFormRegistroConfirmar",
    nombreForm: "#botFormNombreConfirmar",
  };
  $.each(botonesEnter, function (formulario, boton) {
    $("#" + formulario).on("keydown", "input", function (event) {
      if (event.key == "Enter") {
        event.preventDefault();
        $(boton).click();
      }
    });
  });

  // Cerrar modales
  $(".modal").on("hide.bs.modal", function () {
    document.activeElement.blur();
  });
}); // Fin document.ready
