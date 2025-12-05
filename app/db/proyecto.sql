-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-05-2025 a las 15:08:30
-- Versión del servidor: 10.4.32-MariaDB-log
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `proyecto`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_nopaltamex`
--
CREATE TABLE proyecto;

USE proyecto;

CREATE TABLE `t_nopaltamex` (
  `id_nopaltamex` int(11) NOT NULL,
  `Tamaño` varchar(11) NOT NULL,
  `Precio` double NOT NULL,
  `Cajas` int(11) NOT NULL,
  `UnidadesxCaja` int(11) NOT NULL,
  `UnidadesTotales` int(11) NOT NULL,
  `PrecioTotal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_nopaltamex`
--

INSERT INTO `t_nopaltamex` (`id_nopaltamex`, `Tamaño`, `Precio`, `Cajas`, `UnidadesxCaja`, `UnidadesTotales`, `PrecioTotal`) VALUES
(1, 'De 300', 400, 20, 300, 6000, 8000),
(2, 'Mediano', 300, 10, 200, 2000, 3000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_usuarios`
--

CREATE TABLE `t_usuarios` (
  `id_usuario` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Apellido` varchar(50) NOT NULL,
  `Usuario` varchar(50) NOT NULL,
  `Correo` varchar(50) NOT NULL,
  `Password` text NOT NULL,
  `rol` varchar(20) NOT NULL DEFAULT 'cliente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_usuarios`
--

INSERT INTO `t_usuarios` (`id_usuario`, `Nombre`, `Apellido`, `Usuario`, `Correo`, `Password`, `rol`) VALUES
(2, 'Miguel', 'Godoy', 'mike', 'mike@email.com', '$2y$10$E9WxIX.gvNVI1KBRdOhfReQTupV7O.FdJDbfDqJf2QmGhukZqPm.q', 'encargado'),
(3, 'Lorena', 'Cruz', 'lore', 'lorena@gmail.com', '$2y$10$E9WxIX.gvNVI1KBRdOhfReQTupV7O.FdJDbfDqJf2QmGhukZqPm.q', 'provedor'),
(5, 'test', 'test', 'test', 'tes@mail.com', '$2y$10$E9WxIX.gvNVI1KBRdOhfReQTupV7O.FdJDbfDqJf2QmGhukZqPm.q', 'cliente');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `t_nopaltamex`
--
ALTER TABLE `t_nopaltamex`
  ADD PRIMARY KEY (`id_nopaltamex`);

--
-- Indices de la tabla `t_usuarios`
--
ALTER TABLE `t_usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `t_nopaltamex`
--
ALTER TABLE `t_nopaltamex`
  MODIFY `id_nopaltamex` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `t_usuarios`
--
ALTER TABLE `t_usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
