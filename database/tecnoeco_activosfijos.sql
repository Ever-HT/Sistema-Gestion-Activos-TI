-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-08-2026 a las 13:26:58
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
-- Base de datos: `tecnoeco_activosfijos`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `activo`
--

CREATE TABLE `activo` (
  `CodActivo` int(11) NOT NULL,
  `NombreActivo` varchar(100) DEFAULT NULL,
  `Serie` varchar(50) DEFAULT NULL,
  `Modelo` varchar(100) DEFAULT NULL,
  `Caracteristicas` varchar(200) DEFAULT NULL,
  `PrecioCompra` decimal(10,2) DEFAULT NULL,
  `FechaAdquisicion` date DEFAULT NULL,
  `EstadoActivo` varchar(50) DEFAULT NULL,
  `Estado` tinyint(1) DEFAULT NULL,
  `CodUsuario` int(11) DEFAULT NULL,
  `CodUbicacion` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `activo`
--

INSERT INTO `activo` (`CodActivo`, `NombreActivo`, `Serie`, `Modelo`, `Caracteristicas`, `PrecioCompra`, `FechaAdquisicion`, `EstadoActivo`, `Estado`, `CodUsuario`, `CodUbicacion`) VALUES
(1, 'CPU', 'TP2346E', 'ASUS', 'RAMM DDR5', 0.00, '2026-06-12', 'Regular', 0, 2, 3),
(2, 'Router', 'R-001', 'C-001', 'Router', 100.00, '2026-04-09', 'Baja', 1, 7, 2),
(3, 'Monitor', 'MON-001', 'Samsung', 'Monitor Samsung', 1000.00, '2026-04-10', 'Excelente', 1, 2, 1),
(5, 'PC', 'P-001', 'ASUS', '', 2000.00, '2026-04-16', 'Excelente', 1, 11, 2),
(6, 'CPU', 'TP231EC', 'ASUS', 'RAMM DDR4', 0.00, '2026-05-27', 'Excelente', 1, 15, 1),
(7, 'CPU', 'TP099EC', 'ASUS', 'RAM DDR5', 0.00, '2026-05-27', 'Excelente', 1, 10, 3),
(11, 'CPU', 'TP234EC', 'ASUS', 'RAMM DDR4', 0.00, '2026-06-12', 'Baja', 1, 1, 2),
(12, 'CPU', 'TP2346EC', 'ASUS', 'RAMM DDR4', 0.00, '2026-06-12', 'Bueno', 1, 1, 3),
(13, 'Impresora Epson', 'TP304EC', 'L210', '', 2000.00, '2026-06-12', 'Excelente', 1, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_area`
--

CREATE TABLE `tipo_area` (
  `CodArea` int(11) NOT NULL,
  `NombreArea` varchar(100) NOT NULL,
  `Estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_area`
--

INSERT INTO `tipo_area` (`CodArea`, `NombreArea`, `Estado`) VALUES
(1, 'Sistemas', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_mantenimiento`
--

CREATE TABLE `tipo_mantenimiento` (
  `CodTipoMantenimiento` int(11) NOT NULL,
  `TipoDeMantenimiento` enum('INTERNO','EXTERNO') NOT NULL,
  `DescripcionMantenimeinto` enum('PREVENTIVO','CORRECTIVO') NOT NULL,
  `Estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_mantenimiento`
--

INSERT INTO `tipo_mantenimiento` (`CodTipoMantenimiento`, `TipoDeMantenimiento`, `DescripcionMantenimeinto`, `Estado`) VALUES
(1, 'INTERNO', 'PREVENTIVO', 1),
(2, 'INTERNO', 'CORRECTIVO', 1),
(3, 'EXTERNO', 'PREVENTIVO', 1),
(4, 'EXTERNO', 'CORRECTIVO', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_rol`
--

CREATE TABLE `tipo_rol` (
  `CodRol` int(11) NOT NULL,
  `NombreRol` varchar(100) NOT NULL,
  `Estado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tipo_rol`
--

INSERT INTO `tipo_rol` (`CodRol`, `NombreRol`, `Estado`) VALUES
(1, 'Administrador', 1),
(2, 'Usuario', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_mantenimiento`
--

CREATE TABLE `t_mantenimiento` (
  `CodMantenimiento` int(11) NOT NULL,
  `CodTipoMantenimiento` int(11) NOT NULL,
  `CodActivo` int(11) NOT NULL,
  `CodUsuarioResponsable` int(11) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `FechaHoraMantenimiento` datetime NOT NULL,
  `FechaProximoMantenimiento` date DEFAULT NULL,
  `Estado` tinyint(1) DEFAULT 1,
  `Costo` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_mantenimiento`
--

INSERT INTO `t_mantenimiento` (`CodMantenimiento`, `CodTipoMantenimiento`, `CodActivo`, `CodUsuarioResponsable`, `Descripcion`, `FechaHoraMantenimiento`, `FechaProximoMantenimiento`, `Estado`, `Costo`) VALUES
(1, 1, 1, 1, 'Limpieza de hardware', '2026-04-30 14:00:00', '2026-07-30', 1, 0.00),
(5, 1, 1, 3, 'Limpieza', '2026-04-30 15:25:00', '2026-07-30', 1, 0.00),
(6, 1, 1, 17, 'Limpieza de la CPU', '2026-05-28 13:42:00', '2026-08-28', 1, 0.00),
(7, 1, 6, 17, 'Verificación de conexiones, Limpieza, Configuraciones, Instalaciones', '2026-06-01 13:08:00', '2026-09-01', 1, 0.00),
(10, 1, 3, 2, 'Limpieza, Aumento de Ram', '2026-06-08 14:01:00', '2026-09-08', 2, 0.01),
(11, 4, 5, 17, 'Cambio de Disco Duro', '2026-06-08 15:44:00', '2026-09-08', 1, 300.00),
(12, 1, 2, 17, 'Limpieza', '2026-06-08 15:46:00', '2026-09-08', 2, 0.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `t_traspaso`
--

CREATE TABLE `t_traspaso` (
  `CodTraspaso` int(11) NOT NULL,
  `CodActivo` int(11) NOT NULL,
  `CodUsuarioAnterior` int(11) NOT NULL,
  `CodUsuarioResponsable` int(11) NOT NULL,
  `CodUbicacionDestino` int(11) DEFAULT NULL,
  `Observaciones` text DEFAULT NULL,
  `FechaTraspaso` date DEFAULT NULL,
  `Estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `t_traspaso`
--

INSERT INTO `t_traspaso` (`CodTraspaso`, `CodActivo`, `CodUsuarioAnterior`, `CodUsuarioResponsable`, `CodUbicacionDestino`, `Observaciones`, `FechaTraspaso`, `Estado`) VALUES
(2, 1, 1, 2, NULL, 'Traspaso de laptop por cambio de área administrativa', '2026-04-08', 1),
(3, 2, 1, 1, NULL, 'Ninguno', '2026-04-09', 0),
(4, 2, 1, 3, NULL, 'ninguna', '2026-04-09', 1),
(5, 5, 1, 4, NULL, 'cambio de sucursal', '2026-05-06', 1),
(19, 3, 2, 10, NULL, '', '2026-05-07', 1),
(21, 5, 11, 7, NULL, '', '2026-05-07', 0),
(22, 1, 11, 12, NULL, 'ninguna', '2026-05-15', 0),
(23, 1, 12, 1, 2, '', '2026-05-21', 1),
(24, 1, 1, 2, 1, 'ninguno', '2026-05-25', 1),
(25, 3, 10, 15, 2, 'ninguna', '2026-05-25', 1),
(26, 3, 15, 3, 2, 'ninguna', '2026-05-25', 1),
(27, 5, 7, 1, 1, '', '2026-05-25', 0),
(28, 5, 1, 11, 1, '', '2026-05-26', 1),
(29, 3, 3, 2, 3, '', '2026-05-27', 1),
(30, 2, 11, 7, 3, '', '2026-05-27', 1),
(31, 6, 1, 10, 1, '', '2026-05-28', 1),
(32, 6, 10, 15, 2, '', '2026-05-28', 1),
(33, 7, 1, 10, 1, '', '2026-05-28', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ubicacion`
--

CREATE TABLE `ubicacion` (
  `CodUbicacion` int(11) NOT NULL,
  `NombreSucursal` varchar(100) DEFAULT NULL,
  `Descripcion` varchar(200) DEFAULT NULL,
  `Estado` tinyint(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ubicacion`
--

INSERT INTO `ubicacion` (`CodUbicacion`, `NombreSucursal`, `Descripcion`, `Estado`) VALUES
(1, 'Oficina Central - La Paz', 'Oficina principal de Tecnopreco, sección administración', 1),
(2, 'Sucursal Cota Cota', 'LA PAZ', 1),
(3, 'SUC. VILLA BOLIVAR', 'EL ALTO', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `CodUsuario` int(11) NOT NULL,
  `NombreUsuario` varchar(100) DEFAULT NULL,
  `CorreoElectronico` varchar(100) DEFAULT NULL,
  `Contrasenia` varchar(150) DEFAULT NULL,
  `TelefonoContacto` varchar(10) DEFAULT NULL,
  `Estado` tinyint(1) DEFAULT NULL,
  `CodRol` int(11) DEFAULT NULL,
  `CodArea` int(11) DEFAULT NULL,
  `CarnetDeIdentidad` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`CodUsuario`, `NombreUsuario`, `CorreoElectronico`, `Contrasenia`, `TelefonoContacto`, `Estado`, `CodRol`, `CodArea`, `CarnetDeIdentidad`) VALUES
(1, 'EverTech', 'ever@tecno.com', '$2y$10$Wt8uLUreRTSoN2dtUBNhzuC8qtXgCeEzBSOttz3bM6PGfttAiqXe6', '70000000', 1, 1, 1, '99999999'),
(2, 'Juan Perez Casa', 'jua@gmail.com', '$2y$10$wYfmacL1nNRK..f4Zhbucec2h2eo/VP5FTAWsAdj92E95He1ptpx2', '78900001', 1, 2, 1, '888888'),
(3, 'Ronal Patzi Mamani', 'ever@tecn.com', '$2a$12$KlLKnteXPskVI0fPcVuvierOrWoPSG7T5VJHsusWz4WiplK1UeoCC', '70000000', 1, 1, 1, '777777'),
(4, 'Beatriz Colque', 'usuario@teco.com', '$2a$12$xFKEpwr58yQmkoTOXUpYxOxF/YFwzjA6jzjLwPrKFP7JMAD5mz4p2', '60000000', 1, 2, 1, ''),
(6, 'Beatriz', 'bea@gmail.com', '$2y$10$AgzbiVBzaw51liLGCmeYqu1X23wJfQBAvhvonxk2imwVDFZ6GE1RO', '6000000', 0, 2, 1, ''),
(7, 'Vanesa', 'vane@gmail.com', '$2y$10$olMCMRruKTmKzlmV.DhHLOfAqpb14eXcB9VGB3zTcd76z0XzIjdMy', '77777777', 1, NULL, NULL, ''),
(8, 'Walter', 'wal@gmail.com', '$2y$10$QALsVkRwH1p5zhRU5IqY6uDZzWstGFUmOWqHEEPWdVFnD998rhAGa', '727272', 0, NULL, NULL, ''),
(10, 'walterM', 'walt@gmail.com', '$2y$10$J6H3ce0UFfDXSKKaFPyBhe8YnO51UjdyDIeKwv6ybpfzwCVJf174K', '77777777', 1, 1, 1, '8888888'),
(11, 'Paul', 'paul@gmail.com', '$2y$10$978EWYrfKg21o73FuAXEw.UgB2YlQoe2lF5JAHFLsjiBHx3ZYJ/ma', '66666666', 1, 1, 1, '91111111'),
(12, 'Sandra', 'sandy@gmail.com', '$2y$10$xv0Oz5CVH.p.4NYEquw.GOAWPJmdtSY6CPrxkyGJ749NNfC5XcQiS', '73636366', 1, 1, 1, '9999999 '),
(15, 'Vanesa', 'vane@gmail.com', '$2y$10$WWsIEx0iJ9nSYrLxAF.z6eGW7ubPr9KGp4YFNhL.3i09dhRppECRi', '77777777', 1, 1, 1, '666666'),
(16, 'Pedro Chura Loza', 'prdro431@gmail.com', '$2y$10$3nIYqfwH21IEqOs/riSSSOdxR2bP66aspbX76yAUR6/IhenX9uPjG', '67858588', 1, 1, 1, '99999999'),
(17, 'carlos', 'car123@gmail.com', '$2y$10$qHpnAJLW.43snk6RttE.LuOtF5zPeSbx.OD6Pxjta94FvG4JZ6EY.', '77777777', 1, 1, 1, '66666666'),
(19, 'Eliana Canaviri', 'eli@gmail.com', '$2y$10$WQmVPxvuUi12biSfhQ.ereTbDD.IjSlEt7piBhwRMl0Q3xiq0qE52', '76464646', 1, 1, 1, '88888888'),
(20, 'Sergio Hilari', 'ehuanca.tecno@gmail.com', '$2y$10$oLJ4C3Q5p0riX4Ek6fYNouDFqfrXq.gSswKBIREEI4gPL5LAESIoq', '69731384', 1, 1, 1, '9161088'),
(21, 'Bot Auditor Tecnopreco', 'bot_auditor@tecnopreco.com', '$2y$10$8jEL8XEgJToNR/RTkIRmdup6jvezEYrHIBQ0YvY1SAcMYeKR9o.aS', '77778888', 1, 2, 1, '12345678'),
(22, 'Perez Perez', 'bot_ba@tecnopreco.com', '$2y$10$SmhG.r8bQ2SFhtCvTZ/13.WBU9LQvvJHNdZpzWa6L65elErckBoTa', '77778888', 1, 2, 1, '12345678');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `activo`
--
ALTER TABLE `activo`
  ADD PRIMARY KEY (`CodActivo`),
  ADD UNIQUE KEY `Serie` (`Serie`),
  ADD KEY `CodUsuario` (`CodUsuario`),
  ADD KEY `CodUbicacion` (`CodUbicacion`);

--
-- Indices de la tabla `tipo_area`
--
ALTER TABLE `tipo_area`
  ADD PRIMARY KEY (`CodArea`);

--
-- Indices de la tabla `tipo_mantenimiento`
--
ALTER TABLE `tipo_mantenimiento`
  ADD PRIMARY KEY (`CodTipoMantenimiento`);

--
-- Indices de la tabla `tipo_rol`
--
ALTER TABLE `tipo_rol`
  ADD PRIMARY KEY (`CodRol`);

--
-- Indices de la tabla `t_mantenimiento`
--
ALTER TABLE `t_mantenimiento`
  ADD PRIMARY KEY (`CodMantenimiento`),
  ADD KEY `CodActivo` (`CodActivo`),
  ADD KEY `CodTipoMantenimiento` (`CodTipoMantenimiento`),
  ADD KEY `CodUsuarioResponsable` (`CodUsuarioResponsable`);

--
-- Indices de la tabla `t_traspaso`
--
ALTER TABLE `t_traspaso`
  ADD PRIMARY KEY (`CodTraspaso`),
  ADD KEY `CodActivo` (`CodActivo`),
  ADD KEY `CodUsuarioAnterior` (`CodUsuarioAnterior`),
  ADD KEY `fk_traspaso_ubicacion_destino` (`CodUbicacionDestino`);

--
-- Indices de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  ADD PRIMARY KEY (`CodUbicacion`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`CodUsuario`),
  ADD KEY `fk_usuario_rol` (`CodRol`),
  ADD KEY `CodArea` (`CodArea`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `activo`
--
ALTER TABLE `activo`
  MODIFY `CodActivo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tipo_area`
--
ALTER TABLE `tipo_area`
  MODIFY `CodArea` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_mantenimiento`
--
ALTER TABLE `tipo_mantenimiento`
  MODIFY `CodTipoMantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `tipo_rol`
--
ALTER TABLE `tipo_rol`
  MODIFY `CodRol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `t_mantenimiento`
--
ALTER TABLE `t_mantenimiento`
  MODIFY `CodMantenimiento` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `t_traspaso`
--
ALTER TABLE `t_traspaso`
  MODIFY `CodTraspaso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `ubicacion`
--
ALTER TABLE `ubicacion`
  MODIFY `CodUbicacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `CodUsuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `activo`
--
ALTER TABLE `activo`
  ADD CONSTRAINT `activo_ibfk_1` FOREIGN KEY (`CodUsuario`) REFERENCES `usuario` (`CodUsuario`),
  ADD CONSTRAINT `activo_ibfk_2` FOREIGN KEY (`CodUbicacion`) REFERENCES `ubicacion` (`CodUbicacion`);

--
-- Filtros para la tabla `t_mantenimiento`
--
ALTER TABLE `t_mantenimiento`
  ADD CONSTRAINT `t_mantenimiento_ibfk_1` FOREIGN KEY (`CodActivo`) REFERENCES `activo` (`CodActivo`),
  ADD CONSTRAINT `t_mantenimiento_ibfk_2` FOREIGN KEY (`CodTipoMantenimiento`) REFERENCES `tipo_mantenimiento` (`CodTipoMantenimiento`),
  ADD CONSTRAINT `t_mantenimiento_ibfk_3` FOREIGN KEY (`CodUsuarioResponsable`) REFERENCES `usuario` (`CodUsuario`);

--
-- Filtros para la tabla `t_traspaso`
--
ALTER TABLE `t_traspaso`
  ADD CONSTRAINT `fk_traspaso_ubicacion_destino` FOREIGN KEY (`CodUbicacionDestino`) REFERENCES `ubicacion` (`CodUbicacion`) ON UPDATE CASCADE,
  ADD CONSTRAINT `t_traspaso_ibfk_1` FOREIGN KEY (`CodActivo`) REFERENCES `activo` (`CodActivo`),
  ADD CONSTRAINT `t_traspaso_ibfk_2` FOREIGN KEY (`CodUsuarioAnterior`) REFERENCES `usuario` (`CodUsuario`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`CodRol`) REFERENCES `tipo_rol` (`CodRol`),
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`CodArea`) REFERENCES `tipo_area` (`CodArea`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
