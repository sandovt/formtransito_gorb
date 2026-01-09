-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2025 a las 14:16:46
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `munigorbea_tto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `correo` varchar(255) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`id`, `usuario`, `correo`, `contrasena`, `rol`) VALUES
(1, 'admin', 'admintramites@municipalidadgorbea.com', '$2y$10$3dNWuH.mD82Yu8DFPNv/3OdudZwxRLo1CbZK26CVEiX5Y3XWsnAR6', 'superadmin');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `habitos`
--

CREATE TABLE `habitos` (
  `id_habito` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `conduce` varchar(50) NOT NULL,
  `utiliza_trabajo` varchar(5) DEFAULT NULL,
  `evaluacion_medica` varchar(5) DEFAULT NULL,
  `conduce_lugar` varchar(100) DEFAULT NULL,
  `accidente` varchar(5) NOT NULL,
  `tenido_accidente` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `laboral`
--

CREATE TABLE `laboral` (
  `id_laboral` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `estudios` varchar(100) DEFAULT NULL,
  `situacion` varchar(100) DEFAULT NULL,
  `oficio` varchar(100) DEFAULT NULL,
  `jornada` varchar(50) DEFAULT NULL,
  `horario` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `licencia`
--

CREATE TABLE `licencia` (
  `id_licencia` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `posee_licencia` varchar(5) NOT NULL,
  `profesional` varchar(50) DEFAULT NULL,
  `no_profesional` varchar(50) DEFAULT NULL,
  `especiales` varchar(50) DEFAULT NULL,
  `antes_fecha` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salud`
--

CREATE TABLE `salud` (
  `id_salud` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `valvula_cardiaca` varchar(5) DEFAULT 'No',
  `bypass_coronario` varchar(5) DEFAULT 'No',
  `implante_marcapasos` varchar(5) DEFAULT 'No',
  `cataratas` varchar(50) DEFAULT 'No',
  `glaucoma` varchar(50) DEFAULT 'No',
  `enfermedad_retina` varchar(50) DEFAULT 'No',
  `operacion_ojos` varchar(5) DEFAULT 'No',
  `usa_lentes_cerca` varchar(5) DEFAULT 'No',
  `usa_lentes_lejos` varchar(5) DEFAULT 'No',
  `enfermedad_oidos` varchar(5) DEFAULT 'No',
  `mareos_vertigo` varchar(5) DEFAULT 'No',
  `usa_audifonos` varchar(5) DEFAULT 'No',
  `desmayo_conciencia` varchar(5) DEFAULT 'No',
  `epilepsia_convulsiones` varchar(5) DEFAULT 'No',
  `perdida_fuerza` varchar(5) DEFAULT 'No',
  `esclerosis_multiple` varchar(5) DEFAULT 'No',
  `parkinson` varchar(5) DEFAULT 'No',
  `tec` varchar(5) DEFAULT 'No',
  `perdida_extremidad` varchar(5) DEFAULT 'No',
  `dificultad_hablar_escribir` varchar(5) DEFAULT 'No',
  `hipertension` varchar(5) DEFAULT 'No',
  `diabetes` varchar(5) DEFAULT 'No',
  `cansancio_diurno` varchar(5) DEFAULT 'No',
  `dificultad_respirar` varchar(5) DEFAULT 'No',
  `palpitaciones` varchar(5) DEFAULT 'No',
  `dolor_pecho_esfuerzo` varchar(5) DEFAULT 'No',
  `enfermedad_renal` varchar(5) DEFAULT 'No',
  `olvidos_frecuentes` varchar(5) DEFAULT 'No',
  `problemas_psicologicos` varchar(5) DEFAULT 'No',
  `trastornos_psiquiatricos` varchar(5) DEFAULT 'No',
  `cancer` varchar(50) DEFAULT 'No',
  `enfermedad_higado` varchar(5) DEFAULT 'No',
  `acv` varchar(5) DEFAULT 'No',
  `problemas_dormir` varchar(5) DEFAULT 'No',
  `ronquidos` varchar(5) DEFAULT 'No',
  `apneas_sueno` varchar(5) DEFAULT 'No',
  `enfermedades_corazon` varchar(100) DEFAULT 'No',
  `operado` varchar(100) DEFAULT 'No',
  `otra_enfermedad` text DEFAULT NULL,
  `licencia_mas` varchar(100) DEFAULT 'No',
  `uso_medicamento` varchar(5) DEFAULT 'No',
  `medicamento` text DEFAULT NULL,
  `cantidad` int(100) DEFAULT NULL,
  `motivo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `run` varchar(20) NOT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `celular` varchar(15) NOT NULL,
  `edad` int(11) DEFAULT NULL,
  `peso` decimal(4,1) DEFAULT NULL,
  `sexo` varchar(50) DEFAULT NULL,
  `estatura` decimal(5,2) DEFAULT NULL,
  `fecha_registro` date NOT NULL,
  `acuerdo` text DEFAULT NULL,
  `firma` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_carnet`
--

CREATE TABLE `usuario_carnet` (
  `id_usuario_carnet` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `carnet_frontal` longblob NOT NULL,
  `carnet_reverso` longblob NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_cedula`
--

CREATE TABLE `usuario_cedula` (
  `id_cedula` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `imagen_frontal` longblob NOT NULL,
  `imagen_reverso` longblob NOT NULL,
  `fecha_subida` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_drogas`
--

CREATE TABLE `usuario_drogas` (
  `id_usuario_drogas` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(255) DEFAULT NULL,
  `rut` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `fecha_registro` datetime NOT NULL,
  `acuerdo` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- Indices de la tabla `habitos`
--
ALTER TABLE `habitos`
  ADD PRIMARY KEY (`id_habito`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `laboral`
--
ALTER TABLE `laboral`
  ADD PRIMARY KEY (`id_laboral`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `licencia`
--
ALTER TABLE `licencia`
  ADD PRIMARY KEY (`id_licencia`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `salud`
--
ALTER TABLE `salud`
  ADD PRIMARY KEY (`id_salud`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `run` (`run`);

--
-- Indices de la tabla `usuario_carnet`
--
ALTER TABLE `usuario_carnet`
  ADD PRIMARY KEY (`id_usuario_carnet`),
  ADD UNIQUE KEY `uk_id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuario_cedula`
--
ALTER TABLE `usuario_cedula`
  ADD PRIMARY KEY (`id_cedula`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `usuario_drogas`
--
ALTER TABLE `usuario_drogas`
  ADD PRIMARY KEY (`id_usuario_drogas`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `habitos`
--
ALTER TABLE `habitos`
  MODIFY `id_habito` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `laboral`
--
ALTER TABLE `laboral`
  MODIFY `id_laboral` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `licencia`
--
ALTER TABLE `licencia`
  MODIFY `id_licencia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `salud`
--
ALTER TABLE `salud`
  MODIFY `id_salud` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario_carnet`
--
ALTER TABLE `usuario_carnet`
  MODIFY `id_usuario_carnet` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario_cedula`
--
ALTER TABLE `usuario_cedula`
  MODIFY `id_cedula` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuario_drogas`
--
ALTER TABLE `usuario_drogas`
  MODIFY `id_usuario_drogas` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `habitos`
--
ALTER TABLE `habitos`
  ADD CONSTRAINT `habitos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `laboral`
--
ALTER TABLE `laboral`
  ADD CONSTRAINT `laboral_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `licencia`
--
ALTER TABLE `licencia`
  ADD CONSTRAINT `licencia_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `salud`
--
ALTER TABLE `salud`
  ADD CONSTRAINT `salud_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_carnet`
--
ALTER TABLE `usuario_carnet`
  ADD CONSTRAINT `usuario_carnet_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `usuario_cedula`
--
ALTER TABLE `usuario_cedula`
  ADD CONSTRAINT `usuario_cedula_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuario_drogas`
--
ALTER TABLE `usuario_drogas`
  ADD CONSTRAINT `usuario_drogas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
