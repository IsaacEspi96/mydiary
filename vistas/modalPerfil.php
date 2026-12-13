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

                        <button id="cerrarSesion" type="button" class="btn btn-danger">Cerrar Sesión</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>