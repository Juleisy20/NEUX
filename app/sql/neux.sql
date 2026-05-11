-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 07-05-2026 a las 16:13:31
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
-- Base de datos: `neux`
--
CREATE DATABASE IF NOT EXISTS `neux` DEFAULT CHARACTER SET utf32 COLLATE utf32_spanish_ci;
USE `neux`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `eventos`
--

CREATE TABLE `eventos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  `email` varchar(150) NOT NULL,
  `tipo_evento` varchar(100) NOT NULL,
  `exclusivo` enum('Sí','No') NOT NULL DEFAULT 'No',
  `fecha_evento` date NOT NULL,
  `lugar` varchar(100) NOT NULL,
  `hora_evento` varchar(100) NOT NULL,
  `personas` int(11) NOT NULL,
  `mensaje` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_spanish_ci;

--
-- Volcado de datos para la tabla `eventos`
--

INSERT INTO `eventos` (`id`, `nombre`, `apellidos`, `telefono`, `email`, `tipo_evento`, `exclusivo`, `fecha_evento`, `lugar`, `hora_evento`, `personas`, `mensaje`, `fecha_registro`) VALUES
(1, 'Juleisy Rossette', 'Ramirez Mateo', '655877512', 'juleisyramirez8@gmail.com', 'Baby shower', 'Sí', '0000-00-00', '', 'Tarde', 50, '', '2026-03-02 08:08:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `personas` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `zona` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_spanish_ci;

--
-- Volcado de datos para la tabla `reservas`
--

INSERT INTO `reservas` (`id`, `nombre`, `telefono`, `email`, `personas`, `fecha`, `hora`, `zona`, `created_at`) VALUES
(1, 'Juleisy Ramirez', '655877512', 'juleisyramirez8@gmail.com', 5, '2026-02-14', '17:00:00', 'El Origen - Salón de', '2026-02-11 10:59:16'),
(2, 'Rossy Natali Mateo Matos', '+34 657 779 745', 'juleisyramirez8@gmail.com', 2, '2026-03-01', '21:30:00', 'Horizonte NEUX - Ter', '2026-03-01 12:15:54'),
(8, 'Yssor Arali Ramirez Mateo', '655822751', 'yssorramirez425@gmail.com', 2, '2026-06-17', '21:00:00', 'Nébula - Intimate Ha', '2026-03-19 20:54:24'),
(9, 'Yssor Arali Ramirez Mateo', '655822751', 'yssorramirez425@gmail.com', 2, '2026-06-17', '21:00:00', 'Nébula - Intimate Ha', '2026-03-19 20:55:24'),
(10, 'Juleisy Rossette Ramirez Mateo', '+34 93 262 00 22', 'rjuleisyrossette@gmail.com', 3, '2026-03-19', '22:00:00', 'Nébula - Intimate Ha', '2026-03-19 20:56:51'),
(11, 'Yssor Arali Ramirez Mateo', '655', 'yssorramirez425@gmail.com', 2, '2026-03-19', '21:30:00', 'Nébula - Intimate Ha', '2026-03-19 21:00:44'),
(12, 'Yssor Arali Ramirez Mateo', '655', 'yssorramirez425@gmail.com', 2, '2026-03-19', '21:30:00', 'Nébula - Intimate Ha', '2026-03-19 21:00:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `trabaja_con_nosotros`
--

CREATE TABLE `trabaja_con_nosotros` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `mensaje` text DEFAULT NULL,
  `cv` varchar(255) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_spanish_ci;

--
-- Volcado de datos para la tabla `trabaja_con_nosotros`
--

INSERT INTO `trabaja_con_nosotros` (`id`, `nombre`, `email`, `telefono`, `mensaje`, `cv`, `fecha`) VALUES
(1, 'Juleisy Rossette', 'juleisyramirez8@gmail.com', '655877512', '', '1770752964_CURRICULUMS_ JULEISY RAMIREZ.pdf', '2026-02-10 19:49:24'),
(2, 'Rossy Natali Mateo Matos', 'yssorramirez@hotmail.com', '655877512', '', '1770753886_Etiquetas_DIEGO.pdf', '2026-02-10 20:04:46');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `eventos`
--
ALTER TABLE `eventos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `trabaja_con_nosotros`
--
ALTER TABLE `trabaja_con_nosotros`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `eventos`
--
ALTER TABLE `eventos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `trabaja_con_nosotros`
--
ALTER TABLE `trabaja_con_nosotros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
