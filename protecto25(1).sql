-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-11-2025 a las 01:14:24
-- Versión del servidor: 10.4.27-MariaDB
-- Versión de PHP: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `protecto25`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `miradores`
--

CREATE TABLE `miradores` (
  `id_m` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ubicacion` varchar(100) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `informacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `miradores`
--

INSERT INTO `miradores` (`id_m`, `nombre`, `ubicacion`, `imagen`, `informacion`) VALUES
(2, 'Puente Mirador', 'https://maps.app.goo.gl/5nZShh68s7ehA5LM6', 'mirador_690d378b26676.jpg', 'Descripción Breve: Una estructura reciente diseñada para ofrecer una vista única y privilegiada del corazón del centro histórico de La Paz, incluyendo el Casco Viejo y sus alrededores.\r\n ¿Cómo Llegar?\r\n  A pie: Generalmente, está ubicado en un punto estratégico de conexión o cerca de avenidas principales del centro. Pregunta por el \"Puente Mirador\" o la zona del centro que conecta con áreas elevadas.\r\n  Mi Teleférico: Dependiendo de su ubicación específica, las estaciones centrales de las líneas de teleférico (Roja, Naranja) te dejarán en la zona central, desde donde puedes caminar.'),
(3, 'Mirador Monticulo', 'https://maps.app.goo.gl/yYaqn6KugtdoYQz2A', 'mirador_6913f0a5e4404.jpg', 'Parque pequeño con sombra y vista a la ciudad y a las montañas con la fuente de Neptuno en su centro.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `plazas`
--

CREATE TABLE `plazas` (
  `id_p` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ubicacion` varchar(100) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `informacion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `plazas`
--

INSERT INTO `plazas` (`id_p`, `nombre`, `ubicacion`, `imagen`, `informacion`) VALUES
(4, 'Plaza Pedro Domingo Murillo', 'https://maps.app.goo.gl/gt2Uitc1Bz3iS9qT7', 'plaza_690d31df27657.jpg', 'Descripción: Es la plaza más importante de La Paz, amplia y rodeada por edificios históricos como la Catedral Metropolitana y el Palacio de Gobierno. Alberga monumentos, áreas verdes y espacios de circulación peatonal. Además, es un lugar donde se realizan eventos oficiales, manifestaciones, celebraciones cívicas y culturales, convirtiéndola en un centro de la vida social y política.\r\nCómo llegar: Frente a la Catedral Metropolitana, en el corazón del centro histórico. Es accesible a pie desde cualquier punto del centro, o en microbús que pase por la avenida Mariscal Santa Cruz. También se puede llegar en taxi o transporte privado sin complicaciones.\r\nHistoria: Nombrada en honor a Pedro Domingo Murillo, líder de la revolución paceña de 1809, que marcó el inicio de los movimientos de independencia en Bolivia. La plaza es un símbolo del patriotismo, la libertad y la memoria histórica. A lo largo de los años, ha sido escenario de protestas, celebraciones y eventos cívicos, consolidándose como un icono de la identidad paceña.'),
(5, 'Emilio Villanueva', 'https://maps.app.goo.gl/rXKb741SU2BCKBk36', 'plaza_690d325f2712c.jpg', 'Descripción: Esta plaza combina espacios verdes con senderos peatonales y está rodeada de edificaciones históricas. Su ambiente invita a la contemplación de la arquitectura paceña y a la relajación en medio del bullicio del centro. Es un lugar frecuentado por estudiantes, artistas y turistas interesados en la cultura y la historia de la ciudad.\r\nCómo llegar: Se encuentra cerca de la avenida Villanueva y del Teatro Municipal. Desde la Plaza Murillo, se puede llegar caminando en unos 15 minutos. También es accesible en microbús o taxi desde distintos puntos del centro de La Paz.\r\nHistoria: Nombrada en honor al arquitecto Emilio Villanueva, creador de varios edificios emblemáticos de La Paz como el Teatro Municipal y el Mercado Lanza. La plaza celebra el legado arquitectónico y cultural del país, mostrando cómo la planificación urbana y la creatividad pueden coexistir con la vida diaria de la ciudad. Se ha convertido en un espacio de encuentro cultural y artístico.'),
(6, 'Plaza San Pedro', 'https://maps.app.goo.gl/Deau7orPe6oMPhh18', 'plaza_6913eceb01f13.png', 'Plaza central con una estatua del estadista Antonio José de Sucre frente a una pequeña iglesia.');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id_rol`, `tipo`) VALUES
(1, 'lector'),
(3, 'administrador');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `ap_p` varchar(50) NOT NULL,
  `ap_m` varchar(50) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `id_r` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `ap_p`, `ap_m`, `usuario`, `contrasena`, `correo`, `id_r`) VALUES
(1, 'jheison', 'flores', 'cabrera', 'jhey', '$2y$10$r1uuznhTm9oh900WwMob7eF2CSGp/yEdWjxn9taSbvnUoZM/vXDwu', 'jheison@gmail.com', 1),
(3, 'Julian', 'Fernandez', 'Sierra', 'julian', '$2y$10$2uONlToFhq8FeWI11x6tLuEZTBLFfpzoaQMnluvqBLb8piGJfOJcu', 'juian@gmail.com', 1),
(4, 'zana', 'piña', 'piña', 'zana', '$2y$10$R0eYPVpZ2gZ5UFVVFwaaO.Z8hazG.B5e.84L/S9ixdF1fp/q5nLrC', 'tat@gmail.com', 1),
(5, 'masiel', 'mamani', 'quispe', 'admin', '$2y$10$ho0d8JQQklPeZrqdNiGu.uwh3E/iSl5m3aMJtkDLLpjJ7Ud05HQH2', 'agu@gmail.com', 3);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `miradores`
--
ALTER TABLE `miradores`
  ADD PRIMARY KEY (`id_m`);

--
-- Indices de la tabla `plazas`
--
ALTER TABLE `plazas`
  ADD PRIMARY KEY (`id_p`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `fk_usuario_rol` (`id_r`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `miradores`
--
ALTER TABLE `miradores`
  MODIFY `id_m` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `plazas`
--
ALTER TABLE `plazas`
  MODIFY `id_p` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_r`) REFERENCES `rol` (`id_rol`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
