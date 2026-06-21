-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-06-2026 a las 23:29:14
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
-- Base de datos: `departamento_orientacion`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre_completo` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `rol` enum('orientador','especialista','coordinador') NOT NULL,
  `edad` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `token_recuperacion` varchar(100) DEFAULT NULL,
  `expiracion_token` datetime DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `clave`, `nombre_completo`, `correo`, `rol`, `edad`, `fecha_registro`, `token_recuperacion`, `expiracion_token`, `activo`) VALUES
(1, 'admin', '$2y$10$E.hmzQ3YqE.rVZKIXAKlv.LskJ9UJFvzYVV3f5/sv/700InZJ2j1i', 'Johanse Diaz', 'johanse4001@gmail.com', 'especialista', 25, '2026-06-21 06:11:15', '6118ca54c6d1b4d798e40803d054b830a94c901d771c3cf4543718d6db99c091', '2026-06-22 00:15:52', 1),
(2, 'admin2', '$2y$10$tEUXB7yF33s2FlSK344/heMY0svdwX7envDNxkCQpjrjycRJUb5J6', 'Abelardo Soso', 'abelardo@gmail.com', 'coordinador', 20, '2026-06-21 21:01:03', NULL, NULL, 1),
(3, 'admin3', '$2y$10$b3IKDZYOlTPXDXSZ7B2gOuTIkG8Sl9z9cyPcEhGM0Udq0IORLLBHi', 'Victor Villarroel', 'Victor@gmail.com', 'orientador', 20, '2026-06-21 21:02:05', NULL, NULL, 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD UNIQUE KEY `correo` (`correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
