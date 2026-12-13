-- MyDiary: estructura de la Base de Datos
-- Requiere MySQL 8 o superior
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS `mydiary` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_es_0900_ai_ci;
USE `mydiary`;
-- USUARIOS
CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `nombreUsuario` varchar(50) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `fechaRegistro` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
-- HISTORIAL
-- Los idUsuarioX no tienen clave foránea a propósito: el historial se conserva aunque se elimine el contenido
CREATE TABLE `historial` (
  `idHistorial` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idUsuarioPelicula` int DEFAULT NULL,
  `idUsuarioSerie` int DEFAULT NULL,
  `idUsuarioTemporada` int DEFAULT NULL,
  `idUsuarioEpisodio` int DEFAULT NULL,
  `idUsuarioJuego` int DEFAULT NULL,
  `idUsuarioLibro` int DEFAULT NULL,
  `nombreHistorial` varchar(1000) DEFAULT NULL,
  `accionHistorial` varchar(100) NOT NULL,
  `fechaHistorial` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idHistorial`),
  KEY `idx_historial_usuario_fecha` (`idUsuario`, `fechaHistorial`),
  CONSTRAINT `fk_historial_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
-- PELÍCULAS
CREATE TABLE `peliculas` (
  `idPelicula` int NOT NULL AUTO_INCREMENT,
  `idApi` int NOT NULL,
  `nombrePelicula` varchar(1000) DEFAULT NULL,
  `directorPelicula` text,
  `actorPelicula` text,
  `guionistaPelicula` text,
  `generoPelicula` text,
  `anoPelicula` int DEFAULT NULL,
  `companiaPelicula` text,
  `duracionPelicula` varchar(10) DEFAULT NULL,
  `ratingAvgPelicula` decimal(2, 1) DEFAULT NULL,
  `paisPelicula` varchar(1000) DEFAULT NULL,
  `idiomaPelicula` text,
  `posterPelicula` varchar(500) DEFAULT NULL,
  `sinopsisPelicula` text,
  PRIMARY KEY (`idPelicula`),
  UNIQUE KEY `idApiPelicula` (`idApi`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxpeliculas` (
  `idUsuarioPelicula` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idPelicula` int NOT NULL,
  `ratingPelicula` decimal(2, 1) DEFAULT NULL,
  `favPelicula` tinyint(1) NOT NULL DEFAULT '0',
  `pendientePelicula` tinyint(1) NOT NULL DEFAULT '0',
  `fechaPelicula` date DEFAULT NULL,
  `notasPelicula` text,
  PRIMARY KEY (`idUsuarioPelicula`),
  UNIQUE KEY `uq_usuariosxpeliculas` (`idUsuario`, `idPelicula`),
  KEY `idx_usuariosxpeliculas_pelicula` (`idPelicula`),
  CONSTRAINT `fk_usuariosxpeliculas_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxpeliculas_pelicula` FOREIGN KEY (`idPelicula`) REFERENCES `peliculas` (`idPelicula`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxpeliculas_rating` CHECK (
    `ratingPelicula` IS NULL
    OR (
      `ratingPelicula` BETWEEN 0 AND 5
      AND MOD(`ratingPelicula` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxpeliculas_marcas` CHECK (
    `favPelicula` IN (0, 1)
    AND `pendientePelicula` IN (0, 1)
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
-- SERIES, TEMPORADAS Y EPISODIOS
CREATE TABLE `series` (
  `idSerie` int NOT NULL AUTO_INCREMENT,
  `idApi` int NOT NULL,
  `nombreSerie` varchar(1000) DEFAULT NULL,
  `creadorSerie` text,
  `directorSerie` text,
  `actorSerie` text,
  `companiaSerie` varchar(1000) DEFAULT NULL,
  `guionistaSerie` text,
  `generoSerie` text,
  `anoSerie` int DEFAULT NULL,
  `temporadasSerie` int DEFAULT NULL,
  `episodiosSerie` int DEFAULT NULL,
  `ratingAvgSerie` decimal(2, 1) DEFAULT NULL,
  `paisSerie` varchar(1000) DEFAULT NULL,
  `idiomaSerie` text,
  `posterSerie` varchar(500) DEFAULT NULL,
  `sinopsisSerie` text,
  PRIMARY KEY (`idSerie`),
  UNIQUE KEY `idApiSerie` (`idApi`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `seriestemporadas` (
  `idTemporada` int NOT NULL AUTO_INCREMENT,
  `idApi` int NOT NULL,
  `idSerie` int NOT NULL,
  `nombreTemporada` varchar(1000) DEFAULT NULL,
  `numeroTemporada` int DEFAULT NULL,
  `directorTemporada` text,
  `guionistaTemporada` text,
  `actorTemporada` text,
  `episodiosTemporada` int DEFAULT NULL,
  `anoTemporada` int DEFAULT NULL,
  `ratingAvgTemporada` decimal(2, 1) DEFAULT NULL,
  `posterTemporada` varchar(500) DEFAULT NULL,
  `sinopsisTemporada` text,
  PRIMARY KEY (`idTemporada`),
  UNIQUE KEY `idApiTemporada` (`idApi`),
  UNIQUE KEY `uq_temporada_numero` (`idSerie`, `numeroTemporada`),
  CONSTRAINT `fk_temporadas_serie` FOREIGN KEY (`idSerie`) REFERENCES `series` (`idSerie`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `seriesepisodios` (
  `idEpisodio` int NOT NULL AUTO_INCREMENT,
  `idApi` int NOT NULL,
  `idTemporada` int NOT NULL,
  `nombreEpisodio` varchar(1000) DEFAULT NULL,
  `numeroEpisodio` int DEFAULT NULL,
  `directorEpisodio` text,
  `actorEpisodio` text,
  `guionistaEpisodio` text,
  `anoEpisodio` int DEFAULT NULL,
  `duracionEpisodio` varchar(10) DEFAULT NULL,
  `ratingAvgEpisodio` decimal(2, 1) DEFAULT NULL,
  `posterEpisodio` varchar(500) DEFAULT NULL,
  `sinopsisEpisodio` text,
  PRIMARY KEY (`idEpisodio`),
  UNIQUE KEY `idApiEpisodio` (`idApi`),
  UNIQUE KEY `uq_episodio_numero` (`idTemporada`, `numeroEpisodio`),
  CONSTRAINT `fk_episodios_temporada` FOREIGN KEY (`idTemporada`) REFERENCES `seriestemporadas` (`idTemporada`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxseries` (
  `idUsuarioSerie` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idSerie` int NOT NULL,
  `ratingSerie` decimal(2, 1) DEFAULT NULL,
  `favSerie` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteSerie` tinyint(1) NOT NULL DEFAULT '0',
  `fechaSerie` date DEFAULT NULL,
  `estadoSerie` varchar(20) DEFAULT NULL,
  `notasSerie` text,
  PRIMARY KEY (`idUsuarioSerie`),
  UNIQUE KEY `uq_usuariosxseries` (`idUsuario`, `idSerie`),
  KEY `idx_usuariosxseries_serie` (`idSerie`),
  CONSTRAINT `fk_usuariosxseries_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxseries_serie` FOREIGN KEY (`idSerie`) REFERENCES `series` (`idSerie`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxseries_rating` CHECK (
    `ratingSerie` IS NULL
    OR (
      `ratingSerie` BETWEEN 0 AND 5
      AND MOD(`ratingSerie` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxseries_marcas` CHECK (
    `favSerie` IN (0, 1)
    AND `pendienteSerie` IN (0, 1)
  ),
  CONSTRAINT `chk_usuariosxseries_estado` CHECK (
    `estadoSerie` IS NULL
    OR `estadoSerie` IN ('Terminada', 'Viendo', 'Esperando', 'Abandonada')
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxtemporadas` (
  `idUsuarioTemporada` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idTemporada` int NOT NULL,
  `ratingTemporada` decimal(2, 1) DEFAULT NULL,
  `favTemporada` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteTemporada` tinyint(1) NOT NULL DEFAULT '0',
  `fechaTemporada` date DEFAULT NULL,
  `notasTemporada` text,
  PRIMARY KEY (`idUsuarioTemporada`),
  UNIQUE KEY `uq_usuariosxtemporadas` (`idUsuario`, `idTemporada`),
  KEY `idx_usuariosxtemporadas_temporada` (`idTemporada`),
  CONSTRAINT `fk_usuariosxtemporadas_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxtemporadas_temporada` FOREIGN KEY (`idTemporada`) REFERENCES `seriestemporadas` (`idTemporada`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxtemporadas_rating` CHECK (
    `ratingTemporada` IS NULL
    OR (
      `ratingTemporada` BETWEEN 0 AND 5
      AND MOD(`ratingTemporada` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxtemporadas_marcas` CHECK (
    `favTemporada` IN (0, 1)
    AND `pendienteTemporada` IN (0, 1)
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxepisodios` (
  `idUsuarioEpisodio` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idEpisodio` int NOT NULL,
  `ratingEpisodio` decimal(2, 1) DEFAULT NULL,
  `favEpisodio` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteEpisodio` tinyint(1) NOT NULL DEFAULT '0',
  `fechaEpisodio` date DEFAULT NULL,
  `notasEpisodio` text,
  PRIMARY KEY (`idUsuarioEpisodio`),
  UNIQUE KEY `uq_usuariosxepisodios` (`idUsuario`, `idEpisodio`),
  KEY `idx_usuariosxepisodios_episodio` (`idEpisodio`),
  CONSTRAINT `fk_usuariosxepisodios_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxepisodios_episodio` FOREIGN KEY (`idEpisodio`) REFERENCES `seriesepisodios` (`idEpisodio`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxepisodios_rating` CHECK (
    `ratingEpisodio` IS NULL
    OR (
      `ratingEpisodio` BETWEEN 0 AND 5
      AND MOD(`ratingEpisodio` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxepisodios_marcas` CHECK (
    `favEpisodio` IN (0, 1)
    AND `pendienteEpisodio` IN (0, 1)
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
-- VIDEOJUEGOS
CREATE TABLE `juegos` (
  `idJuego` int NOT NULL AUTO_INCREMENT,
  `idApi` int NOT NULL,
  `nombreJuego` varchar(1000) DEFAULT NULL,
  `desarrolladorJuego` text,
  `editorJuego` text,
  `anoJuego` int DEFAULT NULL,
  `franquiciaJuego` varchar(1000) DEFAULT NULL,
  `generoJuego` text,
  `plataformasJuego` text,
  `dlcJuego` text,
  `expansionJuego` text,
  `duracionJuego` varchar(10) DEFAULT NULL,
  `ratingAvgJuego` decimal(2, 1) DEFAULT NULL,
  `posterJuego` varchar(500) DEFAULT NULL,
  `sinopsisJuego` text,
  PRIMARY KEY (`idJuego`),
  UNIQUE KEY `idApiJuego` (`idApi`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxjuegos` (
  `idUsuarioJuego` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idJuego` int NOT NULL,
  `ratingJuego` decimal(2, 1) DEFAULT NULL,
  `favJuego` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteJuego` tinyint(1) NOT NULL DEFAULT '0',
  `fechaInicioJuego` date DEFAULT NULL,
  `fechaJuego` date DEFAULT NULL,
  `plataformaJuego` varchar(50) DEFAULT NULL,
  `notasJuego` text,
  PRIMARY KEY (`idUsuarioJuego`),
  UNIQUE KEY `uq_usuariosxjuegos` (`idUsuario`, `idJuego`),
  KEY `idx_usuariosxjuegos_juego` (`idJuego`),
  CONSTRAINT `fk_usuariosxjuegos_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxjuegos_juego` FOREIGN KEY (`idJuego`) REFERENCES `juegos` (`idJuego`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxjuegos_rating` CHECK (
    `ratingJuego` IS NULL
    OR (
      `ratingJuego` BETWEEN 0 AND 5
      AND MOD(`ratingJuego` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxjuegos_marcas` CHECK (
    `favJuego` IN (0, 1)
    AND `pendienteJuego` IN (0, 1)
  ),
  CONSTRAINT `chk_usuariosxjuegos_fechas` CHECK (
    `fechaInicioJuego` IS NULL
    OR `fechaJuego` IS NULL
    OR `fechaInicioJuego` <= `fechaJuego`
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
-- LIBROS
CREATE TABLE `libros` (
  `idLibro` int NOT NULL AUTO_INCREMENT,
  `idApi` varchar(50) NOT NULL,
  `nombreLibro` varchar(1000) DEFAULT NULL,
  `autorLibro` varchar(1000) DEFAULT NULL,
  `anoLibro` int DEFAULT NULL,
  `generoLibro` text,
  `temaLibro` text,
  `paginasLibro` int DEFAULT NULL,
  `edicionesLibro` int DEFAULT NULL,
  `idiomaLibro` text,
  `ratingAvgLibro` decimal(2, 1) DEFAULT NULL,
  `posterLibro` varchar(500) DEFAULT NULL,
  `sinopsisLibro` text,
  PRIMARY KEY (`idLibro`),
  UNIQUE KEY `idApiLibro` (`idApi`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;
CREATE TABLE `usuariosxlibros` (
  `idUsuarioLibro` int NOT NULL AUTO_INCREMENT,
  `idUsuario` int NOT NULL,
  `idLibro` int NOT NULL,
  `ratingLibro` decimal(2, 1) DEFAULT NULL,
  `favLibro` tinyint(1) NOT NULL DEFAULT '0',
  `pendienteLibro` tinyint(1) NOT NULL DEFAULT '0',
  `fechaInicioLibro` date DEFAULT NULL,
  `fechaLibro` date DEFAULT NULL,
  `notasLibro` text,
  PRIMARY KEY (`idUsuarioLibro`),
  UNIQUE KEY `uq_usuariosxlibros` (`idUsuario`, `idLibro`),
  KEY `idx_usuariosxlibros_libro` (`idLibro`),
  CONSTRAINT `fk_usuariosxlibros_usuario` FOREIGN KEY (`idUsuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE CASCADE,
  CONSTRAINT `fk_usuariosxlibros_libro` FOREIGN KEY (`idLibro`) REFERENCES `libros` (`idLibro`) ON DELETE CASCADE,
  CONSTRAINT `chk_usuariosxlibros_rating` CHECK (
    `ratingLibro` IS NULL
    OR (
      `ratingLibro` BETWEEN 0 AND 5
      AND MOD(`ratingLibro` * 2, 1) = 0
    )
  ),
  CONSTRAINT `chk_usuariosxlibros_marcas` CHECK (
    `favLibro` IN (0, 1)
    AND `pendienteLibro` IN (0, 1)
  ),
  CONSTRAINT `chk_usuariosxlibros_fechas` CHECK (
    `fechaInicioLibro` IS NULL
    OR `fechaLibro` IS NULL
    OR `fechaInicioLibro` <= `fechaLibro`
  )
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_es_0900_ai_ci;