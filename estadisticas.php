<?php
require_once __DIR__ . '/includes/arranque.php';
require_once __DIR__ . '/includes/comprobarSesion.php';

// Las estadísticas son personales: sin sesión volvemos al inicio
if (!isset($_SESSION['idUsuario'])) {
	header("Location: index.php");
	exit;
}

$tokenCSRF = generarTokenCSRF();
?>

<!DOCTYPE HTML>
<html lang="es">

<head>
	<title>Estadísticas | MyDiary</title>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<meta name="description" content="Estadísticas de tu diario multimedia: películas, series, videojuegos y libros.">
	<meta name="csrf-token" content="<?php echo $tokenCSRF; ?>">
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	<link rel="stylesheet" href="css/index.css" />
	<link rel="stylesheet" href="css/estadisticas.css" />
	<link rel="icon" href="images/favicon.svg" type="image/svg+xml">
</head>

<body class="paginaStats">

	<a href="index.php" class="enlaceInicio"><i class="bi bi-arrow-left"></i> Inicio</a>

	<!-- Contenido -->
	<div id="wrapper">
		<header id="cabeceraStats">
			<div class="logo">
				<i class="icon bi bi-bar-chart-fill"></i>
			</div>
			<h1 id="marca">Estadísticas</h1>
			<p id="totalDiario">&nbsp;</p>
		</header>

		<main id="tarjetasStats" aria-live="polite">
			<div class="cargandoStats">Cargando estadísticas...</div>
		</main>

		<footer id="footer">
			<p class="copyright">&copy; MyDiary. Diseño: Isaac EA</p>
		</footer>
	</div> <!-- Fin Contenido -->

	<!-- Modal Estadísticas -->
	<div class="modal fade" id="modalEstadisticas" tabindex="-1" aria-labelledby="estadisticasModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
			<div class="modalContent modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="estadisticasModalLabel"></h1>
					<button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
				</div>
				<div class="modal-body" id="contenidoEstadisticas">
				</div>
			</div>
		</div>
	</div> <!-- Fin Modal Estadísticas -->


	<!-- Modal Mi top 5 -->
	<div class="modal fade" id="modalTop" tabindex="-1" aria-labelledby="topModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modalContent modal-content">
				<div class="modal-header">
					<h1 class="modal-title fs-5" id="topModalLabel"></h1>
					<button type="button" class="btn shadow-none ms-auto text-warning" data-bs-dismiss="modal" aria-label="Cerrar"><i class="bi bi-x-lg"></i></button>
				</div>
				<div class="modal-body">
					<div class="contenedorTop" id="contenidoTop"></div>
				</div>
			</div>
		</div>
	</div> <!-- Fin Modal Mi top 5 -->

	<!-- Scripts -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
	<script src="js/jquery-4.0.0.min.js"></script>
	<script src="js/comun.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.js"></script>
	<script src="js/estadisticas.js"></script>

</body>

</html>