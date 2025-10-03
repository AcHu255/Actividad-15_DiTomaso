-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-06-2025 a las 02:05:49
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `flynet_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autos`
--

CREATE TABLE `autos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `categoria` varchar(50) NOT NULL,
  `precio_dia` decimal(10,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `caracteristicas` text DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `autos`
--

INSERT INTO `autos` (`id`, `nombre`, `categoria`, `precio_dia`, `descripcion`, `caracteristicas`, `activo`) VALUES
(1, 'Volkswagen Gol', 'Económico', '25.00', 'Ideal para viajes urbanos, económico y eficiente en combustible.', '4 pasajeros,Aire acondicionado,Radio CD,Dirección asistida', 1),
(2, 'Renault Kwid', 'Económico', '23.00', 'Compacto, ideal para ciudad y fácil de estacionar.', '4 pasajeros,Aire acondicionado,Bluetooth,Bajo consumo', 1),
(3, 'Fiat Mobi', 'Económico', '22.00', 'Eficiente y práctico para recorridos urbanos.', '4 pasajeros,Aire acondicionado,USB,Compacto', 1),
(4, 'Toyota Corolla', 'Sedán', '40.00', 'Sedán confiable y espacioso, perfecto para viajes familiares.', '5 pasajeros,Aire acondicionado,Bluetooth,Cámara de reversa', 1),
(5, 'Nissan Versa', 'Sedán', '42.00', 'Espacioso y cómodo, ideal para viajes largos.', '5 pasajeros,Aire acondicionado,Bluetooth,Gran baúl', 1),
(6, 'Hyundai Elantra', 'Sedán', '45.00', 'Elegante, seguro y con excelente rendimiento.', '5 pasajeros,Aire acondicionado,Cámara de reversa,Control crucero', 1),
(7, 'Honda CR-V', 'SUV', '60.00', 'SUV versátil con amplio espacio y excelente rendimiento.', '7 pasajeros,Aire acondicionado,GPS,Control de tracción', 1),
(8, 'Toyota RAV4', 'SUV', '65.00', 'SUV robusto, ideal para aventuras y viajes largos.', '5 pasajeros,Aire acondicionado,GPS,Tracción 4x4', 1),
(9, 'Jeep Compass', 'SUV', '68.00', 'Versátil, seguro y con gran espacio interior.', '5 pasajeros,Aire acondicionado,Bluetooth,Control de tracción', 1),
(10, 'Mercedes-Benz C-Class', 'Lujo', '100.00', 'Sedán de lujo con tecnología de punta y máximo confort.', '5 pasajeros,Aire acondicionado,Sistema de sonido premium,Asientos de cuero', 1),
(11, 'BMW Serie 5', 'Lujo', '120.00', 'Lujo, tecnología y confort en cada detalle.', '5 pasajeros,Aire acondicionado,Asientos de cuero,GPS', 1),
(12, 'Audi A6', 'Lujo', '130.00', 'Elegancia y potencia para una experiencia premium.', '5 pasajeros,Aire acondicionado,Sistema de sonido premium,Cámara 360°', 1),
(13, 'Porsche 911', 'Deportivo', '200.00', 'Deportivo de alto rendimiento para una experiencia de conducción única.', '2 pasajeros,Aire acondicionado,Sistema de sonido premium,Modo deportivo', 1),
(14, 'Ford Mustang', 'Deportivo', '180.00', 'Potencia y diseño icónico para los amantes de la velocidad.', '4 pasajeros,Aire acondicionado,Modo deportivo,Bluetooth', 1),
(15, 'Chevrolet Camaro', 'Deportivo', '175.00', 'Deportivo de alto rendimiento y gran presencia.', '4 pasajeros,Aire acondicionado,Sistema de sonido premium,Control de tracción', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) DEFAULT NULL,
  `paquete_id` int(11) NOT NULL,
  `cantidad` int(11) DEFAULT 1,
  `precio_unitario` decimal(10,2) NOT NULL,
  `fecha_agregado` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`id`, `usuario_id`, `paquete_id`, `cantidad`, `precio_unitario`, `fecha_agregado`) VALUES
(3, 2, 2, 1, '2199.99', '2025-06-13 04:16:28'),
(38, 3, 2, 1, '2199.99', '2025-06-14 00:05:30'),
(39, 3, -1001, 1, '25.00', '2025-06-14 00:05:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `hoteles`
--

CREATE TABLE `hoteles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pais` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estrellas` int(11) DEFAULT NULL CHECK (`estrellas` between 1 and 5),
  `precio_por_noche` decimal(10,2) NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `servicios` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagen_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `hoteles`
--

INSERT INTO `hoteles` (`id`, `nombre`, `ciudad`, `pais`, `direccion`, `estrellas`, `precio_por_noche`, `descripcion`, `servicios`, `imagen_url`, `activo`) VALUES
(1, 'Hotel Eiffel Luxe', 'París', 'Francia', '123 Rue de la Paix', 5, '299.99', 'Hotel de lujo con vista a la Torre Eiffel', 'WiFi, Spa, Restaurante, Gimnasio', 'https://via.placeholder.com/400x300/FF6B6B/FFFFFF?text=Hotel+París', 1),
(2, 'Tokyo Grand Palace', 'Tokio', 'Japón', '456 Shibuya District', 5, '399.99', 'Hotel moderno en el corazón de Tokio', 'WiFi, Onsen, Restaurante, Business Center', 'https://via.placeholder.com/400x300/4ECDC4/FFFFFF?text=Hotel+Tokio', 1),
(3, 'Manhattan Plaza Hotel', 'Nueva York', 'Estados Unidos', '789 Broadway Ave', 4, '199.99', 'Hotel céntrico cerca de Times Square', 'WiFi, Gimnasio, Restaurante, Concierge', 'https://via.placeholder.com/400x300/45B7D1/FFFFFF?text=Hotel+NY', 1),
(4, 'Bariloche Mountain Resort', 'Bariloche', 'Argentina', 'Av. Bustillo 123', 4, '149.99', 'Resort con vista al lago Nahuel Huapi', 'WiFi, Spa, Actividades, Restaurante', 'https://via.placeholder.com/400x300/96CEB4/FFFFFF?text=Hotel+Bariloche', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paquetes`
--

CREATE TABLE `paquetes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destino` enum('europa','asia','america','nacional') COLLATE utf8mb4_unicode_ci NOT NULL,
  `duracion_dias` int(11) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `incluye` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_incluye` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagen_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `destacado` tinyint(1) DEFAULT 0,
  `stock` int(11) DEFAULT 0,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `paquetes`
--

INSERT INTO `paquetes` (`id`, `nombre`, `descripcion`, `destino`, `duracion_dias`, `precio`, `incluye`, `no_incluye`, `imagen_url`, `destacado`, `stock`, `fecha_creacion`, `fecha_actualizacion`, `activo`) VALUES
(1, 'París Romántico', 'Descubre la ciudad del amor con este increíble paquete que incluye los principales atractivos de París.', 'europa', 7, '1299.99', 'Vuelo ida y vuelta, Hotel 4 estrellas, Desayuno incluido, Tour por la ciudad', 'Comidas principales, Entradas a museos', 'https://via.placeholder.com/400x300/FF6B6B/FFFFFF?text=París', 1, 10, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(2, 'Tokio Moderno', 'Sumérgete en la cultura japonesa con este paquete completo por Tokio y sus alrededores.', 'asia', 10, '2199.99', 'Vuelo ida y vuelta, Hotel 5 estrellas, Media pensión, Guía turístico', 'Visa, Seguro de viaje, Compras personales', 'https://via.placeholder.com/400x300/4ECDC4/FFFFFF?text=Tokio', 1, 8, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(3, 'Nueva York Clásico', 'Vive la experiencia de la Gran Manzana con este paquete imperdible.', 'america', 5, '899.99', 'Vuelo ida y vuelta, Hotel 3 estrellas, Tour en bus, Broadway show', 'Comidas, Propinas, Entradas adicionales', 'https://via.placeholder.com/400x300/45B7D1/FFFFFF?text=Nueva+York', 1, 15, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(4, 'Bariloche Aventura', 'Disfruta de la Patagonia argentina con deportes de aventura y paisajes únicos.', 'nacional', 6, '599.99', 'Transporte, Hotel, Actividades de aventura, Guía especializado', 'Comidas, Equipo personal, Seguro', 'https://via.placeholder.com/400x300/96CEB4/FFFFFF?text=Bariloche', 1, 12, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(5, 'Londres Histórico', 'Explora la rica historia de Londres con este completo tour cultural.', 'europa', 8, '1499.99', 'Vuelo, Hotel boutique, Entradas a museos, Walking tours', 'Comidas, Transporte local, Souvenirs', 'https://via.placeholder.com/400x300/FFEAA7/333333?text=Londres', 1, 6, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(6, 'Bangkok Exótico', 'Descubre los templos y la gastronomía de Tailandia en esta aventura asiática.', 'asia', 9, '1699.99', 'Vuelo, Hotel resort, Tours culturales, Masajes tradicionales', 'Visa, Vacunas, Excursiones opcionales', 'https://via.placeholder.com/400x300/FD79A8/FFFFFF?text=Bangkok', 1, 9, '2025-06-13 04:15:28', '2025-06-13 04:15:28', 1),
(7, 'Mendoza Vinos', 'Tour enológico por las mejores bodegas de Mendoza con catas incluidas.', 'nacional', 4, '449.99', 'Transporte, Hotel, Catas de vino, Almuerzo en bodega', 'Cenas, Compra de vinos, Propinas', 'https://via.placeholder.com/400x300/A29BFE/FFFFFF?text=Mendoza', 1, 20, '2025-06-13 04:15:28', '2025-06-13 04:20:35', 1),
(8, 'Roma Eterna', 'Sumérgete en la historia del Imperio Romano con este tour especializado.', 'europa', 6, '1199.99', 'Vuelo, Hotel histórico, Guía arqueólogo, Entrada Coliseo', 'Comidas, Transporte en Roma, Extras', 'https://via.placeholder.com/400x300/E17055/FFFFFF?text=Roma', 1, 8, '2025-06-13 04:15:28', '2025-06-13 04:20:35', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `estado` enum('pendiente','confirmado','pagado','cancelado') COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  `fecha_pedido` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos_pendientes`
--

CREATE TABLE `pedidos_pendientes` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `datos` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`datos`)),
  `estado` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `fecha_actualizacion` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedido_detalles`
--

CREATE TABLE `pedido_detalles` (
  `id` int(11) NOT NULL,
  `pedido_id` int(11) NOT NULL,
  `paquete_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `email`, `password`, `telefono`, `fecha_registro`, `activo`) VALUES
(1, 'Usuario Demo', 'demo@flynet.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+54911234567', '2025-06-13 04:15:28', 1),
(2, 'kaka', 'kaka@gmail.com', '$2y$10$Vu/DaN1xgi65DpQMm2BpguRc9QEwN.Cxr.RtzG8xPBB4D.A1yqQN6', '', '2025-06-13 04:16:14', 1),
(3, 'gabo', 'gabo@gmail.com', '$2y$10$lx2p.CrKnol5hGbR8td85up593Vg81iRW/Pgf77d1aU0gTYzuBWnC', '', '2025-06-13 22:25:50', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vuelos`
--

CREATE TABLE `vuelos` (
  `id` int(11) NOT NULL,
  `origen` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `destino` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_salida` datetime NOT NULL,
  `fecha_llegada` datetime NOT NULL,
  `aerolinea` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `asientos_disponibles` int(11) DEFAULT 0,
  `clase` enum('economica','ejecutiva','primera') COLLATE utf8mb4_unicode_ci DEFAULT 'economica',
  `activo` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vuelos`
--

INSERT INTO `vuelos` (`id`, `origen`, `destino`, `fecha_salida`, `fecha_llegada`, `aerolinea`, `precio`, `asientos_disponibles`, `clase`, `activo`) VALUES
(1, 'Buenos Aires', 'París', '2025-07-15 10:30:00', '2025-07-16 06:45:00', 'Air France', '899.99', 45, 'economica', 1),
(2, 'Buenos Aires', 'Tokio', '2025-08-20 22:15:00', '2025-08-22 18:30:00', 'Japan Airlines', '1299.99', 32, 'economica', 1),
(3, 'Buenos Aires', 'Nueva York', '2025-06-10 14:20:00', '2025-06-10 23:45:00', 'American Airlines', '699.99', 67, 'economica', 1),
(4, 'Buenos Aires', 'Bariloche', '2025-09-05 08:15:00', '2025-09-05 10:30:00', 'Aerolíneas Argentinas', '199.99', 89, 'economica', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `autos`
--
ALTER TABLE `autos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paquete_id` (`paquete_id`),
  ADD KEY `idx_carritos_usuario` (`usuario_id`);

--
-- Indices de la tabla `hoteles`
--
ALTER TABLE `hoteles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hoteles_ciudad` (`ciudad`);

--
-- Indices de la tabla `paquetes`
--
ALTER TABLE `paquetes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_paquetes_destino` (`destino`),
  ADD KEY `idx_paquetes_precio` (`precio`),
  ADD KEY `idx_paquetes_destacado` (`destacado`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pedidos_usuario` (`usuario_id`);

--
-- Indices de la tabla `pedidos_pendientes`
--
ALTER TABLE `pedidos_pendientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pedido_detalles`
--
ALTER TABLE `pedido_detalles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pedido_id` (`pedido_id`),
  ADD KEY `paquete_id` (`paquete_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_usuarios_email` (`email`);

--
-- Indices de la tabla `vuelos`
--
ALTER TABLE `vuelos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vuelos_origen_destino` (`origen`,`destino`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autos`
--
ALTER TABLE `autos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT de la tabla `hoteles`
--
ALTER TABLE `hoteles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `paquetes`
--
ALTER TABLE `paquetes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pedidos_pendientes`
--
ALTER TABLE `pedidos_pendientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pedido_detalles`
--
ALTER TABLE `pedido_detalles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `vuelos`
--
ALTER TABLE `vuelos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD CONSTRAINT `carritos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `pedido_detalles`
--
ALTER TABLE `pedido_detalles`
  ADD CONSTRAINT `pedido_detalles_ibfk_1` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pedido_detalles_ibfk_2` FOREIGN KEY (`paquete_id`) REFERENCES `paquetes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
