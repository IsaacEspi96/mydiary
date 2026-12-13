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
}); // Fin document.ready
