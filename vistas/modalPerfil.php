<?php require_once __DIR__ . '/../includes/vistas.php'; ?>

<div class="modal fade" id="modalPerfil" tabindex="-1" aria-label="Perfil de usuario" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modalContent modal-content">
            <button type="button" class="perfilCerrar" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            <div class="modal-body perfilCuerpo">

                <div class="perfilAvatar">
                    <img id="avatarPerfil" src="<?php echo avatarMostrar(); ?>" alt="Avatar de usuario" onerror="if(this.getAttribute('src')!=='images/noAvatar.jpg'){this.src='images/noAvatar.jpg'}" />

                    <button type="button" id="editarAvatar" class="perfilEditar" title="Editar avatar" aria-label="Editar avatar"><i class="bi bi-pencil-fill"></i></button>

                    <input type="file" id="inputAvatar" accept="image/jpeg,image/png,image/webp" class="d-none">
                </div>
                <p id="mensajeAvatar" class="perfilError d-none" role="alert"></p>

                <h2 class="perfilNombre">
                    <button type="button" id="editarNombrePerfil" class="perfilNombreBoton" title="Editar nombre" aria-label="Editar nombre: <?php echo nombreMostrar(); ?>"><span class="nombreUsuarioActual"><?php echo nombreMostrar(); ?></span></button>
                </h2>
                <p id="mensajeNombre" class="perfilError d-none" role="alert"></p>

                <div class="perfilCuenta">
                    <span title="Nombre de usuario"><i class="bi bi-person" aria-hidden="true"></i><span class="visually-hidden">Usuario: </span><?php echo usernameMostrar(); ?></span>
                    <?php $emailCuenta = emailMostrar(); ?>
                    <?php if ($emailCuenta !== ''): ?>
                        <span title="Correo electrónico"><i class="bi bi-envelope" aria-hidden="true"></i><span class="visually-hidden">Correo: </span><?php echo $emailCuenta; ?></span>
                    <?php endif; ?>
                </div>

                <a href="estadisticas.php" class="perfilBoton"><i class="bi bi-bar-chart-line"></i> Estadísticas</a>

                <section class="perfilSeccion">
                    <h3 class="perfilTitulo"><i class="bi bi-download"></i>Descargar mis datos (CSV)</h3>
                    <div class="perfilEnlaces">
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="pelicula">Películas</a>
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="serie">Series</a>
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="temporada">Temporadas</a>
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="episodio">Episodios</a>
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="juego">Videojuegos</a>
                        <a href="#" class="perfilEnlace descargarCSV" data-tipo="libro">Libros</a>
                    </div>
                    <p id="mensajeExportar" class="perfilError d-none"></p>
                </section>

                <section class="perfilSeccion">
                    <h3 class="perfilTitulo"><i class="bi bi-upload"></i>Importar películas</h3>
                    <div class="perfilEnlaces">
                        <a href="#" class="perfilEnlace" id="abrirImportar">Desde Letterboxd (.zip)</a>
                    </div>
                </section>

                <button id="cerrarSesion" type="button" class="perfilSalir">Cerrar sesión</button>

            </div>
        </div>
    </div>
</div>


<?php include __DIR__ . '/modalImportar.php'; ?>