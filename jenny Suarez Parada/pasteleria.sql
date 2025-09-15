-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 12-07-2025 a las 02:37:08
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
-- Base de datos: `pasteleria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id_cliente` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clientes`
--

INSERT INTO `clientes` (`id_cliente`, `nombre`, `email`, `telefono`, `direccion`, `fecha_registro`) VALUES
(16, 'mario', '', '', '13 de abril', '2025-07-10 12:22:12'),
(17, 'jheni', 'mario33@gmail.com', '7874644', '13 de abril', '2025-07-11 21:17:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id_detalle` int(11) NOT NULL,
  `id_pedido` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id_detalle`, `id_pedido`, `id_producto`, `cantidad`, `precio_unitario`) VALUES
(20, 13, 17, 1, 140.00),
(21, 13, 19, 1, 150.00),
(22, 13, 20, 1, 160.00),
(23, 14, 19, 1, 150.00),
(24, 14, 20, 1, 160.00),
(25, 15, 17, 1, 140.00),
(26, 15, 19, 1, 150.00),
(27, 15, 20, 1, 160.00),
(28, 16, 17, 1, 140.00),
(29, 16, 19, 1, 150.00),
(30, 16, 20, 1, 160.00),
(31, 17, 17, 1, 140.00),
(32, 17, 19, 1, 150.00),
(33, 18, 17, 1, 140.00),
(34, 18, 19, 1, 150.00),
(35, 18, 20, 1, 160.00),
(36, 19, 17, 2, 140.00),
(37, 19, 19, 1, 150.00),
(38, 19, 20, 1, 160.00),
(39, 20, 17, 1, 140.00),
(40, 20, 19, 1, 150.00),
(41, 20, 20, 1, 160.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes_contacto`
--

CREATE TABLE `mensajes_contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mensajes_contacto`
--

INSERT INTO `mensajes_contacto` (`id`, `nombre`, `email`, `telefono`, `mensaje`, `fecha`) VALUES
(1, 'mario', 'mario22@gmail.com', '76784345', 'hwbvurbfuheb', '2025-07-09 17:47:33'),
(2, 'lidia', 'lidia@gmail.com', '72832145', 'compra de pastel', '2025-07-11 20:58:57'),
(3, 'lidia', 'lidia@gmail.com', '72832145', 'compra de pastel', '2025-07-11 21:02:26'),
(4, 'caleb', 'cale@gmail.com', '78746446', 'torta', '2025-07-11 22:17:42'),
(5, 'jeni', 'jeny@gmail.com', '72832145', 'relleno', '2025-07-11 23:11:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `metodos_pago`
--

CREATE TABLE `metodos_pago` (
  `id_metodo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id_pedido` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` enum('pendiente','procesando','completado','cancelado') DEFAULT 'pendiente',
  `total` decimal(10,2) NOT NULL,
  `direccion_envio` text DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id_pedido`, `id_cliente`, `fecha_pedido`, `estado`, `total`, `direccion_envio`, `metodo_pago`) VALUES
(13, 17, '2025-07-11 22:26:59', 'pendiente', 450.00, 'niña autonoma', 'efectivo'),
(14, 16, '2025-07-11 22:46:05', 'pendiente', 310.00, '23 abril', 'efectivo'),
(15, 17, '2025-07-11 23:07:02', 'pendiente', 450.00, 'niña autnoma', 'efectivo'),
(16, 17, '2025-07-11 23:09:23', 'pendiente', 450.00, 'niña autonoma', 'efectivo'),
(17, 17, '2025-07-11 23:10:50', 'pendiente', 290.00, 'meraliza', 'efectivo'),
(18, 17, '2025-07-11 23:13:22', 'pendiente', 450.00, 'meraliza', 'efectivo'),
(19, 17, '2025-07-11 23:18:38', 'pendiente', 590.00, 'meraliza', 'efectivo'),
(20, 17, '2025-07-12 00:17:41', 'pendiente', 450.00, 'meraliza', 'efectivo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `id_categoria` int(11) DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `tipo` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre`, `descripcion`, `precio`, `stock`, `id_categoria`, `imagen`, `fecha_creacion`, `tipo`) VALUES
(17, 'pastel1', '2358', 140.00, 1, NULL, 'uploads/2.avif', '2025-07-02 16:05:31', 'torta'),
(19, 'pastel de zanahoria', 'con relleno de melmelada de frutillas y chocolate', 150.00, 1, NULL, 'uploads/pastelzanahoria.jpeg', '2025-07-08 23:21:39', 'torta'),
(20, 'pastel de cumpleaños', 'relleno de  crema', 160.00, 1, NULL, 'uploads/pasteldecumpleaño.jpeg', '2025-07-08 23:23:57', 'torta'),
(21, 'pastel de vainilla', 'relleno de crema', 150.00, 1, NULL, 'uploads/vainilla.png', '2025-07-08 23:25:10', 'torta'),
(22, 'pastel de boda', 'crema , leche', 200.00, 1, NULL, 'uploads/pasteldeboda.png', '2025-07-08 23:26:38', 'torta'),
(23, 'galleta', 'relleno de chocale ', 50.00, 1, NULL, 'uploads/galleta1.png', '2025-07-08 23:28:17', 'galleta'),
(24, 'pastelito', 'relleno crema', 10.00, 1, NULL, 'uploads/frutillas.jpg', '2025-07-08 23:43:42', 'pastelito'),
(25, 'chocolate', 'chocolate', 10.00, 1, NULL, 'uploads/choco.jpg', '2025-07-08 23:45:17', 'pastelito'),
(26, 'galleta', 'de diferente colores', 20.00, 1, NULL, 'uploads/galletacolor.jpg', '2025-07-08 23:48:17', 'galleta'),
(27, 'galletamantequilla', 'crema', 30.00, 1, NULL, 'uploads/galletamantequilla.jpg', '2025-07-08 23:52:32', 'galleta'),
(28, 'galletaavena', 'crema', 10.00, 1, NULL, 'uploads/galletadeavena.jpg', '2025-07-08 23:54:53', 'galleta'),
(29, 'galletachoco', 'relleno coco', 10.00, 1, NULL, 'uploads/galletaaa.jpg', '2025-07-08 23:57:36', 'galleta'),
(30, 'pan', 'con semilla', 5.00, 1, NULL, 'uploads/pan.jpg', '2025-07-08 23:59:52', 'pan'),
(31, 'pan integral', 'con semilla', 10.00, 1, NULL, 'uploads/integrales.jpg', '2025-07-09 00:00:52', 'pan');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('user','admin') DEFAULT 'user',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `rol`, `fecha_registro`) VALUES
(5, 'Admin', 'admin@example.com', '$2y$10$vQhVkQ8mi2oL5b.xb/c80uzppvrEVCoWF3vdR/GYaUnwQLkAgdlVi', 'admin', '2025-07-02 04:23:13'),
(11, 'carlos', 'carlos@example.com', '$2y$10$tgPuWrCGLUaRPxrXaRPs4OR7szG17tefThzwDS373QFRUcaDRmruy', 'user', '2025-07-02 19:48:52'),
(12, 'mario', 'mario22@gmail.com', '$2y$10$AQ/S4A/bvp.pJGR5MqVVbeAzA/fEQfHs/TSErVpFOlONOyE9qHfU.', 'user', '2025-07-02 22:55:15'),
(13, 'pedro', 'pedro22@gmail.com', '$2y$10$7ERC7xyHLXISUGl1PjdOju4UjgmklYWkkMdj.mLqZ.AskwfZZ3t56', 'user', '2025-07-08 02:02:49'),
(14, 'yenni', 'yeni@gmail.com', '$2y$10$5oMlW6A3iTz05dK2Rw./2O4BA0fzp2OliWGa0EoKIxlndwMr7bj7C', 'user', '2025-07-09 00:08:40'),
(16, 'jose', 'jose12@gmail.com', '$2y$10$Iht0LDHq9D.e5ppOPVSABum8o1gbIDhNEZ7zP0V5Qrm/VrDAsQfXy', 'user', '2025-07-09 23:26:05'),
(17, 'jeni', 'jenicita@gmail.com', '$2y$10$kdjrFutf3OXtFtUWfDtQz.JCW5oH12iukGv/4tdCuhxS6.3NKfg7S', 'user', '2025-07-11 19:57:04');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id_cliente`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  ADD PRIMARY KEY (`id_metodo`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id_pedido`),
  ADD KEY `fk_pedidos_clientes` (`id_cliente`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT de la tabla `mensajes_contacto`
--
ALTER TABLE `mensajes_contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `metodos_pago`
--
ALTER TABLE `metodos_pago`
  MODIFY `id_metodo` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id_pedido` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id_pedido`) ON DELETE CASCADE,
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `fk_pedidos_clientes` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id_cliente`),
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
