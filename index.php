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
	<link rel="stylesheet" href="assetsIndex/css/main.css" />
	<noscript>
		<link rel="stylesheet" href="assetsIndex/css/noscript.css" />
	</noscript>
	<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
</head>

<body class="is-preload">

	<!-- Contenido -->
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
									<a data-bs-toggle="modal" data-bs-target="#modalSesion">Iniciar Sesión</a>
								</li>
								<li>
									<a data-bs-toggle="modal" data-bs-target="#modalRegistro">Registrarse</a>
								</li>
							</ul>
						</nav>
					<?php else:
						echo '<p>Bienvenido, ' . nombreMostrar() . '</p>'; ?>
						<nav id="navStats">
							<ul>
								<li>
									<a data-bs-toggle="modal" data-bs-target="#modalPerfil"><i class="bi bi-person-fill"></i> Perfil</a>
								</li>
								<li>
									<a href="stats.php">Estadísticas <i class="bi bi-bar-chart-fill"></i></a>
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
						<li><a href="contenido.php?tipo=extra"><i class="bi bi-plus-lg"></i> Añadir</a></li>
					</ul>
				</nav>
			<?php endif; ?>
		</header>

		<footer id="footer">
			<p class="copyright">&copy; MyDiary. Diseño: Isaac EA</a>.</p>
		</footer>

	</div> <!-- Fin Contenido -->

	<!-- Modal Iniciar Sesion -->
	<div class="modal fade" id="modalSesion" tabindex="-1" aria-labelledby="sesionModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modalContent modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="sesionModalLabel">Introduzca sus credenciales</h1>
					<button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
				</div>
				<div class="modal-body">
					<form id="sesionForm">
						<div class=" my-3">
							<label for="usernameFormSesion">Nombre de usuario o correo electrónico:</label>
							<input class="form-control" id="usernameFormSesion" name="usernameFormSesion" type="text" required />
							<div id="invalidUsernameSesion" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre de usuario válido o correo electrónico asociado por favor.</div>
						</div>
						<div class=" my-3">
							<label for="contraFormSesion">Contraseña:</label>
							<input class="form-control" id="contraFormSesion" name="contraFormSesion" type="password" required />
							<div id="invalidContraSesion" class="invalid-feedback" data-sb-feedback="name:required">Introduzca una contraseña válida por favor.</div>
						</div>
					</form>
				</div>
				<div class="modal-footer mt-0 pt-0">
					<button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormSesionCerrar">Cerrar</button>
					<button type="button" class="mt-4 btn" id="botFormSesionConfirmar">Confirmar</button>
				</div>
			</div>
		</div>
	</div> <!-- Fin Modal Iniciar Sesion -->

	<!-- Modal Registro -->
	<div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modalContent modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="registroModalLabel">Introduzca sus datos</h1>
					<button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
				</div>
				<div class="modal-body">
					<form id="registroForm">
						<div class=" my-3">
							<label for="usernameFormRegistro">Nombre de usuario:</label>
							<input class="form-control" id="usernameFormRegistro" name="usernameFormRegistro" type="text" required />
							<div id="invalidUsernameRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre de usuario válido por favor.</div>
						</div>
						<div class=" my-3">
							<label for="emailFormRegistro">Correo Electrónico:</label>
							<input class="form-control" id="emailFormRegistro" name="emailFormRegistro" type="text" required />
							<div id="invalidEmailRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un correo electrónico válido por favor.</div>
						</div>
						<div class=" my-3">
							<label for="contraFormRegistro">Contraseña:</label>
							<input class="form-control" id="contraFormRegistro" name="contraFormRegistro" type="password" required />
							<div id="invalidContraRegistro" class="invalid-feedback" data-sb-feedback="name:required">Introduzca una contraseña válida por favor.</div>
							<div id="invalidContra2Registro" class="invalid-feedback" data-sb-feedback="name:required">La contraseña no coincide.</div>
						</div>
						<div class=" my-3">
							<label for="confirmarContraFormRegistro">Confirmar Contraseña:</label>
							<input class="form-control" id="confirmarContraFormRegistro" name="confirmarContraFormRegistro" type="password" required />
							<div class="invalid-feedback" data-sb-feedback="name:required">La contraseña no coincide.</div>
						</div>
					</form>
				</div>
				<div class="modal-footer mt-0 pt-0">
					<button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormRegistroCerrar">Cerrar</button>
					<button type="button" class="mt-4 btn" id="botFormRegistroConfirmar">Confirmar</button>
				</div>
			</div>
		</div>
	</div> <!-- Fin Modal Registro -->

	<!-- Modal Nombre Usuario -->
	<div class="modal fade" id="modalNombre" tabindex="-1" aria-labelledby="nombreModalLabel" aria-hidden="true">
		<div class="modal-dialog">
			<div class="modalContent modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="nombreModalLabel">Introduzca su nombre de pila</h1>
					<button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Close"><i class="bi bi-x-lg"></i></button>
				</div>
				<div class="modal-body">
					<form id="nombreForm">
						<div class=" my-3">
							<label for="FormNombre">Nombre de pila:</label>
							<input class="form-control" id="FormNombre" name="FormNombre" type="text" required />
							<div id="invalidNombre" class="invalid-feedback" data-sb-feedback="name:required">Introduzca un nombre válido por favor.</div>
						</div>
					</form>
				</div>
				<div class="modal-footer mt-0 pt-0">
					<button type="button" class="mt-4 btn btn-secondary" data-bs-dismiss="modal" id="botFormNombreCerrar">Omitir</button>
					<button type="button" class="mt-4 btn" id="botFormNombreConfirmar">Confirmar</button>
				</div>
			</div>
		</div>
	</div> <!-- Fin Modal Nombre Usuario -->

	<?php if (isset($_SESSION['idUsuario'])) {
		include __DIR__ . '/vistas/modalPerfil.php';
	} ?>

	<!-- Scripts -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
	<script src="assetsIndex/js/jquery.min.js"></script>
	<script src="js/csrf.js"></script>
	<script src="assetsIndex/js/browser.min.js"></script>
	<script src="assetsIndex/js/breakpoints.min.js"></script>
	<script src="assetsIndex/js/util.js"></script>
	<script src="assetsIndex/js/main.js"></script>
	<script src="js/perfil.js"></script>
	<script src="js/index.js"></script>

</body>

</html>