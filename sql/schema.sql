-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 04:58 PM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mydiary`
--
CREATE DATABASE IF NOT EXISTS `mydiar` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_es_0900_ai_ci;
USE `mydiar`;

-- --------------------------------------------------------

--
-- Table structure for table `destacados`
--

CREATE TABLE `destacados` (
  `idDestacado` int NOT NULL,
  `idUsuario` int NOT NULL,
  `tipoDestacado` varchar(20) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `posicionDestacado` tinyint NOT NULL,
  `idRegistroDestacado` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `historial`
--

CREATE TABLE `historial` (
  `idHistorial` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idUsuarioPelicula` int DEFAULT NULL,
  `idUsuarioSerie` int DEFAULT NULL,
  `idUsuarioTemporada` int DEFAULT NULL,
  `idUsuarioEpisodio` int DEFAULT NULL,
  `idUsuarioJuego` int DEFAULT NULL,
  `idUsuarioLibro` int DEFAULT NULL,
  `nombreHistorial` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `accionHistorial` varchar(100) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `fechaHistorial` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `juegos`
--

CREATE TABLE `juegos` (
  `idJuego` int NOT NULL,
  `idApi` int NOT NULL,
  `nombreJuego` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `desarrolladorJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `editorJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `anoJuego` int DEFAULT NULL,
  `franquiciaJuego` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `generoJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `plataformasJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `dlcJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `expansionJuego` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracionJuego` varchar(10) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `ratingAvgJuego` decimal(2,1) DEFAULT NULL,
  `posterJuego` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisJuego` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `libros`
--

CREATE TABLE `libros` (
  `idLibro` int NOT NULL,
  `idApi` varchar(50) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `nombreLibro` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `autorLibro` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `anoLibro` int DEFAULT NULL,
  `generoLibro` text COLLATE utf8mb4_es_0900_ai_ci,
  `temaLibro` text COLLATE utf8mb4_es_0900_ai_ci,
  `paginasLibro` int DEFAULT NULL,
  `edicionesLibro` int DEFAULT NULL,
  `idiomaLibro` text COLLATE utf8mb4_es_0900_ai_ci,
  `ratingAvgLibro` decimal(2,1) DEFAULT NULL,
  `posterLibro` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisLibro` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `peliculas`
--

CREATE TABLE `peliculas` (
  `idPelicula` int NOT NULL,
  `idApi` int NOT NULL,
  `nombrePelicula` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `directorPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `actorPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `guionistaPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `generoPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `anoPelicula` int DEFAULT NULL,
  `companiaPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `duracionPelicula` varchar(10) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `ratingAvgPelicula` decimal(2,1) DEFAULT NULL,
  `paisPelicula` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `idiomaPelicula` text COLLATE utf8mb4_es_0900_ai_ci,
  `posterPelicula` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisPelicula` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `series`
--

CREATE TABLE `series` (
  `idSerie` int NOT NULL,
  `idApi` int NOT NULL,
  `nombreSerie` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `creadorSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `directorSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `actorSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `companiaSerie` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `guionistaSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `generoSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `anoSerie` int DEFAULT NULL,
  `temporadasSerie` int DEFAULT NULL,
  `episodiosSerie` int DEFAULT NULL,
  `ratingAvgSerie` decimal(2,1) DEFAULT NULL,
  `paisSerie` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `idiomaSerie` text COLLATE utf8mb4_es_0900_ai_ci,
  `posterSerie` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisSerie` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seriesepisodios`
--

CREATE TABLE `seriesepisodios` (
  `idEpisodio` int NOT NULL,
  `idApi` int NOT NULL,
  `idTemporada` int NOT NULL,
  `nombreEpisodio` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `numeroEpisodio` int DEFAULT NULL,
  `directorEpisodio` text COLLATE utf8mb4_es_0900_ai_ci,
  `actorEpisodio` text COLLATE utf8mb4_es_0900_ai_ci,
  `guionistaEpisodio` text COLLATE utf8mb4_es_0900_ai_ci,
  `anoEpisodio` int DEFAULT NULL,
  `duracionEpisodio` varchar(10) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `ratingAvgEpisodio` decimal(2,1) DEFAULT NULL,
  `posterEpisodio` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisEpisodio` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `seriestemporadas`
--

CREATE TABLE `seriestemporadas` (
  `idTemporada` int NOT NULL,
  `idApi` int NOT NULL,
  `idSerie` int NOT NULL,
  `nombreTemporada` varchar(1000) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `numeroTemporada` int DEFAULT NULL,
  `directorTemporada` text COLLATE utf8mb4_es_0900_ai_ci,
  `guionistaTemporada` text COLLATE utf8mb4_es_0900_ai_ci,
  `actorTemporada` text COLLATE utf8mb4_es_0900_ai_ci,
  `episodiosTemporada` int DEFAULT NULL,
  `anoTemporada` int DEFAULT NULL,
  `ratingAvgTemporada` decimal(2,1) DEFAULT NULL,
  `posterTemporada` varchar(500) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `sinopsisTemporada` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL,
  `username` varchar(30) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `nombreUsuario` varchar(50) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `email` varchar(100) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `contrasena` varchar(255) COLLATE utf8mb4_es_0900_ai_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `fechaRegistro` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxepisodios`
--

CREATE TABLE `usuariosxepisodios` (
  `idUsuarioEpisodio` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idEpisodio` int NOT NULL,
  `ratingEpisodio` decimal(2,1) DEFAULT NULL,
  `favEpisodio` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteEpisodio` tinyint(1) NOT NULL DEFAULT '0',
  `fechaEpisodio` date DEFAULT NULL,
  `notasEpisodio` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxjuegos`
--

CREATE TABLE `usuariosxjuegos` (
  `idUsuarioJuego` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idJuego` int NOT NULL,
  `ratingJuego` decimal(2,1) DEFAULT NULL,
  `favJuego` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteJuego` tinyint(1) NOT NULL DEFAULT '0',
  `fechaInicioJuego` date DEFAULT NULL,
  `fechaJuego` date DEFAULT NULL,
  `plataformaJuego` varchar(50) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `notasJuego` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxlibros`
--

CREATE TABLE `usuariosxlibros` (
  `idUsuarioLibro` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idLibro` int NOT NULL,
  `ratingLibro` decimal(2,1) DEFAULT NULL,
  `favLibro` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteLibro` tinyint(1) NOT NULL DEFAULT '0',
  `fechaInicioLibro` date DEFAULT NULL,
  `fechaLibro` date DEFAULT NULL,
  `notasLibro` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxpeliculas`
--

CREATE TABLE `usuariosxpeliculas` (
  `idUsuarioPelicula` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idPelicula` int NOT NULL,
  `ratingPelicula` decimal(2,1) DEFAULT NULL,
  `favPelicula` tinyint(1) NOT NULL DEFAULT '0',
  `pendientePelicula` tinyint(1) NOT NULL DEFAULT '0',
  `fechaPelicula` date DEFAULT NULL,
  `notasPelicula` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxseries`
--

CREATE TABLE `usuariosxseries` (
  `idUsuarioSerie` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idSerie` int NOT NULL,
  `ratingSerie` decimal(2,1) DEFAULT NULL,
  `favSerie` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteSerie` tinyint(1) NOT NULL DEFAULT '0',
  `fechaSerie` date DEFAULT NULL,
  `estadoSerie` varchar(20) COLLATE utf8mb4_es_0900_ai_ci DEFAULT NULL,
  `notasSerie` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `usuariosxtemporadas`
--

CREATE TABLE `usuariosxtemporadas` (
  `idUsuarioTemporada` int NOT NULL,
  `idUsuario` int NOT NULL,
  `idTemporada` int NOT NULL,
  `ratingTemporada` decimal(2,1) DEFAULT NULL,
  `favTemporada` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteTemporada` tinyint(1) NOT NULL DEFAULT '0',
  `fechaTemporada` date DEFAULT NULL,
  `notasTemporada` text COLLATE utf8mb4_es_0900_ai_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_es_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `destacados`
--
ALTER TABLE `destacados`
  ADD PRIMARY KEY (`idDestacado`),
  ADD UNIQUE KEY `uq_destacados_posicion` (`idUsuario`,`tipoDestacado`,`posicionDestacado`),
  ADD UNIQUE KEY `uq_destacados_registro` (`idUsuario`,`tipoDestacado`,`idRegistroDestacado`);

--
-- Indexes for table `historial`
--
ALTER TABLE `historial`
  ADD PRIMARY KEY (`idHistorial`),
  ADD KEY `idx_historial_usuario_fecha` (`idUsuario`,`fechaHistorial`);

--
-- Indexes for table `juegos`
--
ALTER TABLE `juegos`
  ADD PRIMARY KEY (`idJuego`),
  ADD UNIQUE KEY `idApiJuego` (`idApi`);

--
-- Indexes for table `libros`
--
ALTER TABLE `libros`
  ADD PRIMARY KEY (`idLibro`),
  ADD UNIQUE KEY `idApiLibro` (`idApi`);

--
-- Indexes for table `peliculas`
--
ALTER TABLE `peliculas`
  ADD PRIMARY KEY (`idPelicula`),
  ADD UNIQUE KEY `idApiPelicula` (`idApi`);

--
-- Indexes for table `series`
--
ALTER TABLE `series`
  ADD PRIMARY KEY (`idSerie`),
  ADD UNIQUE KEY `idApiSerie` (`idApi`);

--
-- Indexes for table `seriesepisodios`
--
ALTER TABLE `seriesepisodios`
  ADD PRIMARY KEY (`idEpisodio`),
  ADD UNIQUE KEY `idApiEpisodio` (`idApi`),
  ADD UNIQUE KEY `uq_episodio_numero` (`idTemporada`,`numeroEpisodio`);

--
-- Indexes for table `seriestemporadas`
--
ALTER TABLE `seriestemporadas`
  ADD PRIMARY KEY (`idTemporada`),
  ADD UNIQUE KEY `idApiTemporada` (`idApi`),
  ADD UNIQUE KEY `uq_temporada_numero` (`idSerie`,`numeroTemporada`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `usuariosxepisodios`
--
ALTER TABLE `usuariosxepisodios`
  ADD PRIMARY KEY (`idUsuarioEpisodio`),
  ADD UNIQUE KEY `uq_usuariosxepisodios` (`idUsuario`,`idEpisodio`),
  ADD KEY `idx_usuariosxepisodios_episodio` (`idEpisodio`);

--
-- Indexes for table `usuariosxjuegos`
--
ALTER TABLE `usuariosxjuegos`
  ADD PRIMARY KEY (`idUsuarioJuego`),
  ADD UNIQUE KEY `uq_usuariosxjuegos` (`idUsuario`,`idJuego`),
  ADD KEY `idx_usuariosxjuegos_juego` (`idJuego`);

--
-- Indexes for table `usuariosxlibros`
--
ALTER TABLE `usuariosxlibros`
  ADD PRIMARY KEY (`idUsuarioLibro`),
  ADD UNIQUE KEY `uq_usuariosxlibros` (`idUsuario`,`idLibro`),
  ADD KEY `idx_usuariosxlibros_libro` (`idLibro`);

--
-- Indexes for table `usuariosxpeliculas`
--
ALTER TABLE `usuariosxpeliculas`
  ADD PRIMARY KEY (`idUsuarioPelicula`),
  ADD UNIQUE KEY `uq_usuariosxpeliculas` (`idUsuario`,`idPelicula`),
  ADD KEY `idx_usuariosxpeliculas_pelicula` (`idPelicula`);

--
-- Indexes for table `usuariosxseries`
--
ALTER TABLE `usuariosxseries`
  ADD PRIMARY KEY (`idUsuarioSerie`),
  ADD UNIQUE KEY `uq_usuariosxseries` (`idUsuario`,`idSerie`),
  ADD KEY `idx_usuariosxseries_serie` (`idSerie`);

--
-- Indexes for table `usuariosxtemporadas`
--
ALTER TABLE `usuariosxtemporadas`
  ADD PRIMARY KEY (`idUsuarioTemporada`),
  ADD UNIQUE KEY `uq_usuariosxtemporadas` (`idUsuario`,`idTemporada`),
  ADD KEY `idx_usuariosxtemporadas_temporada` (`idTemporada`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `destacados`
--
ALTER TABLE `destacados`
  MODIFY `idDestacado` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `historial`
--
ALTER TABLE `historial`
  MODIFY `idHistorial` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `juegos`
--
ALTER TABLE `juegos`
  MODIFY `idJuego` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `libros`
--
ALTER TABLE `libros`
  MODIFY `idLibro` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `peliculas`
--
ALTER TABLE `peliculas`
  MODIFY `idPelicula` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `series`
--
ALTER TABLE `series`
  MODIFY `idSerie` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seriesepisodios`
--
ALTER TABLE `seriesepisodios`
  MODIFY `idEpisodio` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `seriestemporadas`
--
ALTER TABLE `seriestemporadas`
  MODIFY `idTemporada` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxepisodios`
--
ALTER TABLE `usuariosxepisodios`
  MODIFY `idUsuarioEpisodio` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxjuegos`
--
ALTER TABLE `usuariosxjuegos`
  MODIFY `idUsuarioJuego` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxlibros`
--
ALTER TABLE `usuariosxlibros`
  MODIFY `idUsuarioLibro` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxpeliculas`
--
ALTER TABLE `usuariosxpeliculas`
  MODIFY `idUsuarioPelicula` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxseries`
--
ALTER TABLE `usuariosxseries`
  MODIFY `idUsuarioSerie` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `usuariosxtemporadas`
--
ALTER TABLE `usuariosxtemporadas`
  MODIFY `idUsuarioTemporada` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `destacados`
--
ALTER TABLE `destacados`
  ADD CONSTRAINT `fk_destacados_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `historial`
--
ALTER TABLE `historial`
  ADD CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `seriesepisodios`
--
ALTER TABLE `seriesepisodios`
  ADD CONSTRAINT `fk_episodios_temporada` FOREIGN KEY (`idTemporada`) REFERENCES `seriestemporadas` (`idTemporada`) ON DELETE CASCADE;

--
-- Constraints for table `seriestemporadas`
--
ALTER TABLE `seriestemporadas`
  ADD CONSTRAINT `fk_temporadas_serie` FOREIGN KEY (`idSerie`) REFERENCES `series` (`idSerie`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxepisodios`
--
ALTER TABLE `usuariosxepisodios`
  ADD CONSTRAINT `fk_usuariosxepisodios_episodio` FOREIGN KEY (`idEpisodio`) REFERENCES `seriesepisodios` (`idEpisodio`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxepisodios_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxjuegos`
--
ALTER TABLE `usuariosxjuegos`
  ADD CONSTRAINT `fk_usuariosxjuegos_juego` FOREIGN KEY (`idJuego`) REFERENCES `juegos` (`idJuego`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxjuegos_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxlibros`
--
ALTER TABLE `usuariosxlibros`
  ADD CONSTRAINT `fk_usuariosxlibros_libro` FOREIGN KEY (`idLibro`) REFERENCES `libros` (`idLibro`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxlibros_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxpeliculas`
--
ALTER TABLE `usuariosxpeliculas`
  ADD CONSTRAINT `fk_usuariosxpeliculas_pelicula` FOREIGN KEY (`idPelicula`) REFERENCES `peliculas` (`idPelicula`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxpeliculas_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxseries`
--
ALTER TABLE `usuariosxseries`
  ADD CONSTRAINT `fk_usuariosxseries_serie` FOREIGN KEY (`idSerie`) REFERENCES `series` (`idSerie`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxseries_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;

--
-- Constraints for table `usuariosxtemporadas`
--
ALTER TABLE `usuariosxtemporadas`
  ADD CONSTRAINT `fk_usuariosxtemporadas_temporada` FOREIGN KEY (`idTemporada`) REFERENCES `seriestemporadas` (`idTemporada`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_usuariosxtemporadas_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
