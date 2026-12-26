<?php
require_once __DIR__ . '/includes/arranque.php';
require_once __DIR__ . '/includes/comprobarSesion.php';
require_once __DIR__ . '/includes/vistas.php';
$tokenCSRF = generarTokenCSRF();
?>

<!DOCTYPE HTML>
<html lang="es">

<head>
	<title>MyDiary</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="description" content="MyDiary es un diario personal para registrar y valorar las películas, series, videojuegos y libros que consumes.">
	<meta name="csrf-token" content="<?php echo $tokenCSRF; ?>">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<link rel="stylesheet" href="css/index.css" />
	<link rel="stylesheet" href="css/perfil.css" />
	<noscript>
		<style>
			body.is-preload #header {
				filter: none;
			}

			body.is-preload #header>* {
				opacity: 1;
			}

			body.is-preload #header .content .inner {
				max-height: none;
				padding: 3rem 2rem;
				opacity: 1;
			}

			body.is-preload #footer {
				opacity: 1;
			}
		</style>
	</noscript>
	<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
</head>

<body class="is-preload">

	<div id="wrapper">
		<header id="header">
			<div class="logo">
				<i class="icon bi bi-journal-medical"></i>
			</div>
			<div class="content">
				<div class="inner">
					<h1 id="marca">MyDiary</h1>

					<?php if (!isset($_SESSION['idUsuario'])): ?>
						<p>Diario personal para mantener un registro de todo lo que consumes</p>
						<nav id="navSesion">
							<ul>
								<li>
									<a href="#" role="button" data-bs-toggle="modal" data-bs-target="#modalSesion">Iniciar Sesión</a>
								</li>
								<li>
									<a href="#" role="button" data-bs-toggle="modal" data-bs-target="#modalRegistro">Registrarse</a>
								</li>
							</ul>
						</nav>
					<?php else:
						echo '<p>Bienvenido, <span class="nombreUsuarioActual">' . nombreMostrar() . '</span></p>'; ?>
						<nav id="navStats">
							<ul>
								<li>
									<a href="#" role="button" data-bs-toggle="modal" data-bs-target="#modalPerfil"><i class="bi bi-person-fill"></i> Perfil</a>
								</li>
								<li>
									<a href="estadisticas.php"><i class="bi bi-bar-chart-fill"></i> Estadísticas</a>
								</li>
							</ul>

						</nav>
					<?php endif; ?>
				</div>
			</div>

			<?php if (isset($_SESSION['idUsuario'])): ?>
				<nav>
					<ul>
						<li><a href="contenido.php?tipo=pelicula"><i class="bi bi-film"></i> Películas</a></li>
						<li><a href="contenido.php?tipo=serie"><i class="bi bi-tv"></i> Series</a></li>
						<li><a href="contenido.php?tipo=juego"><i class="bi bi-controller"></i> Juegos</a></li>
						<li><a href="contenido.php?tipo=libro"><i class="bi bi-book"></i> Libros</a></li>
					</ul>
				</nav>
			<?php endif; ?>
		</header>

		<footer id="footer">
			<p class="copyright">&copy; MyDiary. Diseño: Isaac EA</a>.</p>
		</footer>

	</div>

	<?php if (!isset($_SESSION['idUsuario'])) {
		include __DIR__ . '/vistas/modalesSesion.php';
	} else {
		include __DIR__ . '/vistas/modalPerfil.php';
	} ?>

	<!-- Scripts -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery-4.0.0.min.js"></script>
	<script src="js/comun.js"></script>
	<script src="js/importar.js"></script>
	<script src="js/index.js"></script>

</body>

</html>