const controladorEstadisticas = 'controladores/controladorEstadisticas.php';

// Categorías que se muestran, en el mismo orden que el menú
const categoriasStats = [
    {tipo: 'pelicula', nombre: 'Películas', singular: 'película', plural: 'películas', icono: 'bi-film'},
    {tipo: 'serie', nombre: 'Series', singular: 'serie', plural: 'series', icono: 'bi-tv'},
    {tipo: 'juego', nombre: 'Videojuegos', singular: 'videojuego', plural: 'videojuegos', icono: 'bi-controller'},
    {tipo: 'libro', nombre: 'Libros', singular: 'libro', plural: 'libros', icono: 'bi-book'}
];

// Número con el formato español: punto de miles y coma decimal
function formatoNumero(numero, minimo = 0, maximo = minimo){
    return Number(numero).toLocaleString('es-ES', {minimumFractionDigits: minimo, maximumFractionDigits: maximo});
} // Fin formatoNumero()

// Registros de una categoría: en series se cuentan también sus temporadas y episodios
function registrosCategoria(datos){
    return datos.total + (datos.temporadas || 0) + (datos.episodios || 0);
} // Fin registrosCategoria()

// Contador con su texto debajo, en singular o en plural según el número
function contadorStats(numero, singular, plural, clase){
    return '<div class="contadorStats"><div class="' + clase + '">' + formatoNumero(numero) + '</div><div class="subStats">' + (numero == 1 ? singular : plural) + '</div></div>';
} // Fin contadorStats()

// Una fila de la lista de números clave
function filaStats(texto, valor){
    return '<div><dt>' + texto + '</dt><dd>' + valor + '</dd></div>';
} // Fin filaStats()

// HTML de la tarjeta de una categoría
function tarjetaStats(categoria, datos){

    const ano = new Date().getFullYear();
    const temporadas = datos.temporadas || 0;
    const episodios = datos.episodios || 0;

    let html = '<article class="tarjetaStats" data-tipo="' + categoria.tipo + '">';
    html += '<i class="iconoStats bi ' + categoria.icono + '"></i>';
    html += '<h2>' + categoria.nombre + '</h2>';

    // Sin registros no mostramos ninguna estadística
    if(registrosCategoria(datos) == 0){
        html += '<p class="vacioStats">No hay registros</p>';

        if(datos.pendientes > 0){
            html += '<p class="subStats">' + formatoNumero(datos.pendientes) + (datos.pendientes == 1 ? ' pendiente' : ' pendientes') + '</p>';
        }

        return html + '</article>';
    }

    // Contadores principales: solo los que tienen datos
    html += '<div class="contadoresStats">';

    if(categoria.tipo == 'serie'){
        if(datos.total > 0){
            html += contadorStats(datos.total, 'serie', 'series', 'numeroStats');
        }
        if(temporadas > 0){
            html += contadorStats(temporadas, 'temporada', 'temporadas', 'numeroStats');
        }
        if(episodios > 0){
            html += contadorStats(episodios, 'episodio', 'episodios', 'numeroStats');
        }
    }else{
        html += contadorStats(datos.total, categoria.singular, categoria.plural, 'totalStats');
    }

    html += '</div>';

    // Números clave: solo se muestran los que tienen datos
    let numeros = '';

    if(datos.media !== null){
        numeros += filaStats('Valoración media', formatoNumero(datos.media, 1, 2) + ' / 5');
    }
    if(datos.favoritos > 0){
        numeros += filaStats('Favoritos', formatoNumero(datos.favoritos));
    }
    if(datos.pendientes > 0){
        numeros += filaStats('Pendientes', formatoNumero(datos.pendientes));
    }
    if(datos.esteAno > 0){
        numeros += filaStats('Este año (' + ano + ')', formatoNumero(datos.esteAno));
    }

    if(numeros != ''){
        html += '<dl class="numerosStats">' + numeros + '</dl>';
    }

    html += '<button type="button" class="botDetalleStats" data-tipo="' + categoria.tipo + '" data-bs-toggle="modal" data-bs-target="#modalEstadisticas">Ver estadísticas</button>';

    return html + '</article>';
} // Fin tarjetaStats()

$(document).ready(function(){

    // Cargamos los números clave de las cuatro categorías
    $.ajax({
        method: "POST",
        url: controladorEstadisticas,
        dataType: "json",
        data: {
            "orden": 'resumen'
        },
    }).done(function(respuesta){
        if(respuesta.error){
            $('#tarjetasStats').html('<div class="cargandoStats">No se pudieron cargar las estadísticas.</div>');
            console.log(respuesta.error);
        }else{
            let html = '';
            let totalDiario = 0;
            let hayRegistros = false;

            for(const categoria of categoriasStats){
                const datos = respuesta[categoria.tipo];

                html += tarjetaStats(categoria, datos);
                totalDiario += datos.total;

                if(registrosCategoria(datos) > 0){
                    hayRegistros = true;
                }
            }

            $('#tarjetasStats').html(html);

            if(!hayRegistros){
                $('#totalDiario').text('Todavía no tienes registros');
            }else if(totalDiario > 0){
                $('#totalDiario').text(formatoNumero(totalDiario) + (totalDiario == 1 ? ' registro' : ' registros') + ' en tu diario');
            }else{
                $('#totalDiario').text('');
            }
        } // Fin else
    }).fail(function(jqXHR, textStatus, errorThrown){
        $('#tarjetasStats').html('<div class="cargandoStats">No se pudieron cargar las estadísticas.</div>');
        console.log("Error AJAX:", textStatus);
        console.log("Error:", errorThrown);
        console.log("Respuesta del servidor:", jqXHR.responseText);
    }); // Fin ajax

    // Botón de ver estadísticas. De momento solo prepara la ventana con el nombre de la categoría
    $('#tarjetasStats').on('click', '.botDetalleStats', function(){

        const tipo = $(this).data('tipo');
        const categoria = categoriasStats.find(function(c){
            return c.tipo == tipo;
        });

        $('#estadisticasModalLabel').text('Estadísticas de ' + categoria.nombre);
        $('#contenidoEstadisticas').html('<p class="text-center py-4">Las estadísticas de ' + categoria.nombre.toLowerCase() + ' llegarán en el siguiente paso.</p>');
    });

}); // Fin document.ready