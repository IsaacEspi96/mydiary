<div id="cabecera">

    <!-- Header -->
    <header id="header">
        <h1 id="marcaCabecera" class="text-white"> <i class="bi bi-journal-medical"></i> <a href="index.php">MyDiary</a> </h1>
        <div id="tituloCabecera" aria-live="polite"><span id="tituloTabla"></span><span id="numRegistros"></span></div>
        <nav>
            <a id="botPerfil" class="text-white" href="#" role="button" data-bs-toggle="modal" data-bs-target="#modalPerfil">Perfil <i class="bi bi-person-fill"></i></a>
            <a href="#menu">Menu</a>
        </nav>
    </header>

    <!-- Menu -->
    <nav id="menu" class="my-2">
        <div class="inner">
            <h2 class="text-white">Menu</h2>
            <ul class="links text-white">
                <li> <a href="index.php"> <i class="bi bi-journal-medical"></i> Inicio</a></li>
                <li> <a href="contenido.php?tipo=pelicula"> <i class="bi bi-film"></i> Peliculas</a></li>
                <li> <a href="contenido.php?tipo=serie"> <i class="bi bi-tv"></i> Series</a></li>
                <li> <a href="contenido.php?tipo=juego"> <i class="bi bi-controller"></i> Videojuegos</a></li>
                <li> <a href="contenido.php?tipo=libro"> <i class="bi bi-book"></i> Libros</a></li>
                <li> <a href="estadisticas.php"> <i class="bi bi-bar-chart-fill"></i> Estadísticas</a></li>
            </ul>
            <a href="#" class="close">Cerrar</a>
        </div>
    </nav>
</div>

<?php include __DIR__ . '/modalPerfil.php'; ?>