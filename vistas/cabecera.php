<?php require_once __DIR__ . '/../includes/vistas.php'; ?>
<div id="cabecera">

    <!-- Header -->
    <header id="header">
        <h1 id="marcaCabecera" class="text-white"> <i class="bi bi-journal-medical"></i> <a href="index.php">MyDiary</a> </h1>
        <div id="tituloCabecera" aria-live="polite"><span id="tituloTabla"></span><span id="numRegistros"></span></div>
        <nav>
            <a id="botPerfil" class="text-white" href="#" role="button" aria-label="Perfil" data-bs-toggle="modal" data-bs-target="#modalPerfil"><span class="textoBoton">Perfil</span><img id="avatarCabecera" class="avatarCabecera" src="<?php echo avatarMostrar(); ?>" alt="" onerror="if(this.getAttribute('src')!=='images/noAvatar.jpg'){this.src='images/noAvatar.jpg'}"></a>
            <a id="botMenu" class="text-white" href="#" role="button" aria-label="Menú" data-bs-toggle="modal" data-bs-target="#modalMenu"><span class="textoBoton">Menú</span></a>
        </nav>
    </header>

</div>

<!-- Modal Menu -->
<div class="modal fade" id="modalMenu" tabindex="-1" aria-label="Menú de navegación" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modalContent modal-content">
            <button type="button" class="menuCerrar" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
            <div class="modal-body menuCuerpo">
                <h2 class="menuTitulo">Menú</h2>
                <nav class="menuEnlaces" aria-label="Secciones de MyDiary">
                    <a href="index.php"><i class="bi bi-journal-medical"></i> Inicio</a>
                    <a href="contenido.php?tipo=pelicula"><i class="bi bi-film"></i> Películas</a>
                    <a href="contenido.php?tipo=serie"><i class="bi bi-tv"></i> Series</a>
                    <a href="contenido.php?tipo=juego"><i class="bi bi-controller"></i> Videojuegos</a>
                    <a href="contenido.php?tipo=libro"><i class="bi bi-book"></i> Libros</a>
                    <a href="estadisticas.php"><i class="bi bi-bar-chart-fill"></i> Estadísticas</a>
                </nav>
            </div>
        </div>
    </div>
</div> <!-- Fin Modal Menu -->

<?php include __DIR__ . '/modalPerfil.php'; ?>