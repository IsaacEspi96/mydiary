// Enviamos el token CSRF en la cabecera de todas las peticiones ajax al servidor
const tokenCSRF = $('meta[name="csrf-token"]').attr("content");

$.ajaxPrefilter(function (opciones, opcionesOriginales, jqXHR) {
  if (!opciones.crossDomain) {
    jqXHR.setRequestHeader("X-CSRF-Token", tokenCSRF);
  }
});
