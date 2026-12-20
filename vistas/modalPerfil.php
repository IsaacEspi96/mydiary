<?php require_once __DIR__ . '/../includes/vistas.php'; ?>

<div class="modal fade" id="modalPerfil" tabindex="-1" aria-label="Perfil de usuario" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered text-center d-flex justify-content-center">
        <div class="modalContent modal-content w-75">
            <div class="modal-body p-4">

                <div class="position-relative d-inline-block mb-3">
                    <img id="avatarPerfil" src="<?php echo avatarMostrar(); ?>" style="width: 180px; height: 180px;" alt="Avatar de usuario" class="rounded-circle object-fit-cover" />

                    <button type="button" id="editarAvatar" class="btn btn-dark rounded-circle position-absolute bottom-0 end-0 me-1 mb-1" title="Editar Avatar" aria-label="Editar avatar"> <i class="bi bi-pencil-fill"></i> </button>

                    <input type="file" id="inputAvatar" accept="image/jpeg,image/png,image/webp" class="d-none">
                </div>

                <form>
                    <div>
                        <h2 class="text-warning"><?php echo nombreMostrar(); ?></h2>
                        <div class="row border border-3 border-warning my-3">
                            <div class="col-6">
                                <ul class="list-unstyled mb-0 text-start">
                                    <li class="m-2">Películas</li>
                                    <li class="m-2">Series</li>
                                    <li class="m-2">Videojuegos</li>
                                    <li class="m-2">Libros</li>
                                </ul>
                            </div>
                            <div class="col-6 text-end">
                                <ul class="list-unstyled mb-0">
                                    <li id="totalPeliculas" class="m-2">0</li>
                                    <li id="totalSeries" class="m-2">0</li>
                                    <li id="totalJuegos" class="m-2">0</li>
                                    <li id="totalLibros" class="m-2">0</li>
                                </ul>
                            </div>
                        </div>

                        <p class="small text-uppercase opacity-75 mb-1"><i class="bi bi-download"></i> Descargar mis datos (CSV)</p>
                        <div class="d-flex flex-wrap justify-content-center column-gap-3 row-gap-1 small mb-3">
                            <a href="#" class="descargarCSV" data-tipo="pelicula">Películas</a>
                            <a href="#" class="descargarCSV" data-tipo="serie">Series</a>
                            <a href="#" class="descargarCSV" data-tipo="temporada">Temporadas</a>
                            <a href="#" class="descargarCSV" data-tipo="episodio">Episodios</a>
                            <a href="#" class="descargarCSV" data-tipo="juego">Videojuegos</a>
                            <a href="#" class="descargarCSV" data-tipo="libro">Libros</a>
                        </div>
                        <p id="mensajeExportar" class="small text-danger mb-3 d-none"></p>

                        <p class="small text-uppercase opacity-75 mb-1"><i class="bi bi-upload"></i> Importar películas</p>
                        <p class="small mb-3"><a href="#" id="abrirImportar">Desde Letterboxd (.zip)</a></p>

                        <button id="cerrarSesion" type="button" class="btn btn-danger">Cerrar Sesión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<?php include __DIR__ . '/modalImportar.php'; ?>