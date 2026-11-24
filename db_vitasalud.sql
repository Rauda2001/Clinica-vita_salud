-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Servidor: sql308.infinityfree.com
-- Tiempo de generación: 23-11-2026 a las 23:29:38
-- Versión del servidor: 11.4.14-MariaDB
-- Versión de PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `if0_43417111_vitasalud_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado` enum('Pendiente','En espera','En consulta','Atendida','Cancelada') DEFAULT 'Pendiente',
  `tipo_ingreso` enum('Orden de Llegada','Citado') DEFAULT 'Orden de Llegada',
  `motivo` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `paciente_id`, `medico_id`, `fecha`, `hora`, `estado`, `tipo_ingreso`, `motivo`, `created_at`) VALUES
(1, 1, 1, '2026-08-06', '11:41:11', 'Atendida', 'Orden de Llegada', NULL, '2026-08-06 17:41:11'),
(2, 1, 1, '2026-11-06', '10:48:42', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-06 16:48:42'),
(3, 12, 2, '2026-11-06', '10:48:57', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-06 16:48:57'),
(4, 1, 1, '2026-11-11', '13:00:00', 'Atendida', 'Citado', 'Cita de seguimiento', '2026-11-06 16:51:03'),
(5, 9, 1, '2026-11-06', '13:08:56', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-06 19:08:56'),
(6, 1, 1, '2026-11-07', '08:01:15', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-07 14:01:15'),
(7, 9, 2, '2026-11-07', '08:24:36', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-07 14:24:36'),
(8, 9, 1, '2026-11-10', '10:02:19', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-10 16:02:19'),
(9, 9, 1, '2026-11-13', '08:00:00', 'Cancelada', 'Citado', 'Cita de seguimiento', '2026-11-10 16:05:57'),
(10, 9, 1, '2026-11-10', '10:28:35', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-10 16:28:35'),
(11, 9, 1, '2026-11-12', '13:00:00', 'Cancelada', 'Citado', 'Cita de seguimiento', '2026-11-10 16:31:21'),
(12, 12, 1, '2026-11-11', '14:01:45', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-11 20:01:45'),
(13, 9, 1, '2026-11-11', '14:01:55', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-11 20:01:55'),
(14, 13, 1, '2026-11-11', '14:02:50', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-11 20:02:50'),
(15, 1, 1, '2026-11-11', '13:53:03', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-11 21:53:03'),
(16, 1, 1, '2026-11-11', '19:16:55', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 03:16:55'),
(17, 1, 1, '2026-11-12', '05:33:12', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 13:33:12'),
(18, 14, 1, '2026-11-12', '05:49:36', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 13:49:36'),
(19, 14, 2, '2026-11-12', '05:54:05', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 13:54:05'),
(20, 15, 2, '2026-11-12', '06:00:49', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 14:00:49'),
(21, 14, 1, '2026-11-12', '14:15:59', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-12 20:15:59'),
(22, 14, 1, '2026-11-12', '00:00:00', 'Atendida', 'Citado', 'Cita de seguimiento', '2026-11-12 20:17:18'),
(23, 14, 1, '2026-11-12', '21:25:50', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-13 03:25:50'),
(24, 14, 1, '2026-11-13', '00:00:00', 'Atendida', 'Citado', 'Cita de seguimiento', '2026-11-13 03:33:57'),
(25, 14, 1, '2026-11-12', '22:15:58', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-13 04:15:58'),
(26, 9, 1, '2026-11-12', '22:16:37', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-13 04:16:37'),
(27, 9, 1, '2026-11-12', '00:00:00', 'Atendida', 'Citado', 'Cita de seguimiento', '2026-11-13 04:16:59'),
(28, 12, 1, '2026-11-14', '09:49:44', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-14 15:49:44'),
(29, 12, 1, '2026-11-14', '15:41:02', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-14 21:41:02'),
(30, 1, 1, '2026-11-17', '16:19:36', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-17 22:19:36'),
(31, 17, 1, '2026-11-19', '16:35:55', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 22:35:55'),
(32, 14, 1, '2026-11-19', '16:37:26', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 22:37:26'),
(33, 1, 1, '2026-11-19', '16:37:49', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 22:37:49'),
(34, 16, 1, '2026-11-19', '16:38:07', 'Cancelada', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 22:38:07'),
(35, 9, 1, '2026-11-20', '00:00:00', 'Cancelada', 'Citado', 'Cita de seguimiento', '2026-11-19 22:49:17'),
(36, 16, 1, '2026-11-19', '17:05:49', 'En espera', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 23:05:49'),
(37, 15, 1, '2026-11-19', '17:06:09', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-19 23:06:09'),
(38, 15, 1, '2026-11-19', '00:00:00', 'Cancelada', 'Citado', 'Cita de seguimiento', '2026-11-19 23:09:32'),
(39, 14, 1, '2026-11-22', '00:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento', '2026-11-21 21:31:31'),
(40, 1, 1, '2026-11-22', '00:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento', '2026-11-21 21:31:47'),
(41, 1, 1, '2026-11-21', '15:32:31', 'En espera', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-21 21:32:31'),
(42, 12, 1, '2026-11-21', '15:32:42', 'En espera', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-21 21:32:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consultas`
--

CREATE TABLE `consultas` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `motivo_consulta` text NOT NULL,
  `diagnostico` text NOT NULL,
  `proxima_cita` date DEFAULT NULL,
  `estado` enum('en_proceso','finalizada') DEFAULT 'finalizada',
  `fecha_consulta` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_entradas_inventario`
--

CREATE TABLE `detalle_entradas_inventario` (
  `id` int(11) NOT NULL,
  `entrada_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `producto_nombre` varchar(150) NOT NULL,
  `unidad_medida` varchar(50) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_entradas_inventario`
--

INSERT INTO `detalle_entradas_inventario` (`id`, `entrada_id`, `inventario_id`, `producto_nombre`, `unidad_medida`, `cantidad`) VALUES
(1, 1, 2, 'Solución Hartmann 1000ml', 'bolsas', '1.00'),
(2, 2, 13, 'Hibuprofeno 500 mk', 'unidad', '10.00'),
(3, 2, 14, 'jeringa 3 ml', 'unidad', '10.00'),
(4, 2, 15, 'jeringa 5 ml', 'unidad', '10.00'),
(5, 3, 12, 'Descartable', 'unidad', '10.00'),
(6, 4, 13, 'Hibuprofeno 500 mk', 'unidad', '5.00'),
(7, 5, 16, 'Acetaminofen', 'unidad', '50.00'),
(8, 6, 1, 'Suero Fisiológico 0.9% 500ml', 'frascos', '5.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_salidas_inventario`
--

CREATE TABLE `detalle_salidas_inventario` (
  `id` int(11) NOT NULL,
  `salida_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `producto_nombre` varchar(150) NOT NULL,
  `unidad_medida` varchar(50) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `detalle_salidas_inventario`
--

INSERT INTO `detalle_salidas_inventario` (`id`, `salida_id`, `inventario_id`, `producto_nombre`, `unidad_medida`, `cantidad`) VALUES
(1, 1, 1, 'Suero Fisiológico 0.9% 500ml', 'frascos', '1.00'),
(2, 1, 10, 'Catéter IV N° 20 (Abocath)', 'unidades', '1.00'),
(3, 1, 12, 'Descartable', 'unidad', '1.00'),
(4, 2, 10, 'Catéter IV N° 20 (Abocath)', 'unidades', '1.00'),
(5, 3, 16, 'Acetaminofen', 'unidad', '50.00'),
(6, 4, 1, 'Suero Fisiológico 0.9% 500ml', 'frascos', '41.00'),
(7, 4, 10, 'Catéter IV N° 20 (Abocath)', 'unidades', '50.00'),
(8, 4, 12, 'Descartable', 'unidad', '10.00'),
(9, 5, 2, 'Solución Hartmann 1000ml', 'bolsas', '1.00'),
(10, 6, 1, 'Suero Fisiológico 0.9% 500ml', 'frascos', '1.00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entradas_inventario`
--

CREATE TABLE `entradas_inventario` (
  `id` int(11) NOT NULL,
  `numero_factura` varchar(100) NOT NULL,
  `proveedor` varchar(150) NOT NULL,
  `comentario` text DEFAULT NULL,
  `registrado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `entradas_inventario`
--

INSERT INTO `entradas_inventario` (`id`, `numero_factura`, `proveedor`, `comentario`, `registrado_por`, `created_at`) VALUES
(1, '0001', 'Farmacia San Nicolas', NULL, 1, '2026-11-11 17:08:51'),
(2, '0001', 'Farmacia San Nicolas', NULL, 1, '2026-11-11 17:17:58'),
(3, '0002', 'Farmacia San Nicolas', NULL, 1, '2026-11-11 17:27:46'),
(4, '0003', 'Farmacia San Nicolas', NULL, 1, '2026-11-11 17:29:29'),
(5, '0005', 'Farmacia san Nicolás', NULL, 1, '2026-11-14 21:49:51'),
(6, '001', 'Farmacia San Nicolas', NULL, 2, '2026-11-20 16:46:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id`, `nombre`) VALUES
(1, 'Medicina General'),
(2, 'Pediatría'),
(3, 'Ginecología'),
(4, 'Nutrición');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_clinico`
--

CREATE TABLE `historial_clinico` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `diagnostico` text NOT NULL,
  `tratamiento` text NOT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_consulta` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_edicion` datetime DEFAULT NULL,
  `cita_seguimiento_id` int(11) DEFAULT NULL,
  `historia_enfermedad` text DEFAULT NULL,
  `examen_fisico` text DEFAULT NULL,
  `ordenes_laboratorio` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_clinico`
--

INSERT INTO `historial_clinico` (`id`, `paciente_id`, `medico_id`, `cita_id`, `diagnostico`, `tratamiento`, `observaciones`, `fecha_consulta`, `fecha_edicion`, `cita_seguimiento_id`, `historia_enfermedad`, `examen_fisico`, `ordenes_laboratorio`) VALUES
(1, 1, 3, 1, 'Gripe H1N1', 'acetaminofen', 'Motivo de consulta: Gripe', '2026-11-06 16:51:03', NULL, NULL, NULL, NULL, NULL),
(2, 1, 3, 2, 'gripe fuerte', 'sueros', 'Motivo de consulta: la gripe empeoro', '2026-11-06 16:53:21', NULL, NULL, NULL, NULL, NULL),
(3, 12, 4, 3, 'amivas', 'medicamento contra los parasitos', 'Motivo de consulta: perdida de peso', '2026-11-06 16:55:00', NULL, NULL, NULL, NULL, NULL),
(4, 9, 3, 5, 'amivas', 'suero instravenoso para contrarestar la desidratacion', 'Motivo de consulta: Diarrea y desidratacion por 3 dias sin comer nada', '2026-11-06 19:13:37', NULL, NULL, NULL, NULL, NULL),
(5, 1, 3, 6, 'parasitos', 'suero instravenoso para contraserastar la desidratacion', 'Motivo de consulta: diarrea cronica', '2026-11-07 14:04:36', NULL, NULL, NULL, NULL, NULL),
(6, 9, 4, 7, 'wrw', 'medicamento', 'Motivo de consulta: rwr', '2026-11-07 14:25:36', NULL, NULL, NULL, NULL, NULL),
(7, 9, 3, 8, 'parasitos', 'suero intravenoso para la desidratacion', 'Motivo de consulta: vomitos y diarrea', '2026-11-10 16:05:57', NULL, NULL, NULL, NULL, NULL),
(8, 9, 3, 10, 'Parasitos', 'Suero intravenoso para contrarestar la desidratacion', 'Motivo de consulta: Diarrea cronica', '2026-11-10 16:31:21', NULL, NULL, NULL, NULL, NULL),
(9, 1, 3, 4, 'migraña', '', 'Motivo de consulta: Dolor de cabeza', '2026-11-11 20:11:42', NULL, NULL, NULL, NULL, NULL),
(10, 12, 3, 12, 'mal estomacal', '', 'Motivo de consulta: dolor es estomago', '2026-11-11 20:12:08', NULL, NULL, NULL, NULL, NULL),
(11, 9, 3, 13, 'erida', '', 'Motivo de consulta: erida', '2026-11-11 20:12:38', NULL, NULL, NULL, NULL, NULL),
(12, 13, 3, 14, 'fractura de mano', '', 'Motivo de consulta: fractura', '2026-11-11 20:12:52', NULL, NULL, NULL, NULL, NULL),
(13, 1, 3, 15, 'dolor', '', 'Motivo de consulta: dolor', '2026-11-12 01:04:31', NULL, NULL, NULL, NULL, NULL),
(14, 1, 3, 16, 'Parasitos', '', 'Motivo de consulta: Diarrea', '2026-11-12 03:17:16', NULL, NULL, NULL, NULL, NULL),
(15, 1, 3, 17, 'dolor', '', 'Motivo de consulta: dolor', '2026-11-12 13:33:52', NULL, NULL, NULL, NULL, NULL),
(16, 14, 3, 18, 'dolor', '', 'Motivo de consulta: dolor', '2026-11-12 13:50:23', NULL, NULL, NULL, NULL, NULL),
(17, 14, 4, 19, 'dollor', '', 'Motivo de consulta: dolor', '2026-11-12 13:54:40', NULL, NULL, NULL, NULL, NULL),
(18, 15, 4, 20, 'parasitos', '', 'Motivo de consulta: diarrea', '2026-11-12 14:01:53', NULL, NULL, NULL, NULL, NULL),
(19, 14, 3, 21, 'Dolor', '', 'Motivo de consulta: Dolor', '2026-11-12 20:17:18', NULL, NULL, NULL, NULL, NULL),
(20, 14, 3, 22, 'Dolor', '', 'Motivo de consulta: Dolor', '2026-11-12 20:18:08', NULL, NULL, NULL, NULL, NULL),
(21, 14, 3, 23, 'a', '', 'Motivo de consulta: a', '2026-11-13 03:33:57', NULL, NULL, NULL, NULL, NULL),
(22, 9, 3, 26, 'q', '', 'Motivo de consulta: q', '2026-11-13 04:16:59', NULL, NULL, NULL, NULL, NULL),
(23, 14, 3, 25, 'a', '', 'Motivo de consulta: a', '2026-11-13 04:20:07', NULL, NULL, NULL, NULL, NULL),
(24, 14, 3, 24, '.', '', 'Motivo de consulta: .', '2026-11-14 21:44:12', NULL, NULL, NULL, NULL, NULL),
(25, 12, 3, 28, ',', '', 'Motivo de consulta: ,', '2026-11-17 22:16:19', NULL, NULL, NULL, NULL, NULL),
(26, 1, 3, 30, '.', '', 'Motivo de consulta: .', '2026-11-17 22:20:03', NULL, NULL, NULL, NULL, NULL),
(27, 9, 3, 27, '2', '', 'Motivo de consulta: 2', '2026-11-19 22:49:17', NULL, NULL, NULL, NULL, NULL),
(28, 15, 3, 37, '1', '', 'Motivo de consulta: 11', '2026-11-19 23:09:32', NULL, NULL, NULL, NULL, NULL),
(29, 12, 3, 29, '0', '', 'Motivo de consulta: 1', '2026-11-20 16:49:00', '2026-11-20 15:48:36', NULL, NULL, NULL, NULL),
(30, 17, 3, 31, 'mal estomacal', '', 'Motivo de consulta: vomitos excesivos', '2026-11-20 21:55:17', '2026-11-20 15:55:49', NULL, NULL, NULL, NULL),
(31, 14, 3, 32, '11', '', 'Motivo de consulta: 11', '2026-11-21 21:31:31', NULL, 39, NULL, NULL, NULL),
(32, 1, 3, 33, '1', '', 'Motivo de consulta: 1', '2026-11-21 21:31:47', NULL, 40, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ingresos`
--

CREATE TABLE `ingresos` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` enum('Efectivo','Tarjeta','Transferencia') NOT NULL,
  `fecha_pago` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario`
--

CREATE TABLE `inventario` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `stock` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unidad_medida` varchar(50) DEFAULT 'unidades',
  `descripcion` text DEFAULT NULL,
  `categoria` varchar(80) NOT NULL DEFAULT 'Medicamento',
  `stock_minimo` decimal(10,2) NOT NULL DEFAULT 5.00,
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inventario`
--

INSERT INTO `inventario` (`id`, `nombre`, `stock`, `unidad_medida`, `descripcion`, `categoria`, `stock_minimo`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Suero Fisiológico 0.9% 500ml', '4.00', 'frascos', 'Solución salina normal para hidratación e infusión intravenosa', 'Solución', '10.00', 1, '2026-11-06 16:59:30', '2026-11-21 20:42:58'),
(2, 'Solución Hartmann 1000ml', '29.00', 'bolsas', 'Solución polielectrolítica para reposición de hidroelectrólitos', 'Solución', '5.00', 1, '2026-11-06 16:59:30', '2026-11-19 22:50:21'),
(3, 'Dextrosa 5% en Agua 500ml', '25.00', 'frascos', 'Solución glucosada para aporte calórico e hidratación', 'Solución', '5.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(4, 'Paracetamol 500mg', '100.00', 'tabletas', 'Analgésico y antipirético para administración oral', 'Medicamento', '20.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(5, 'Ibuprofeno 400mg', '75.00', 'tabletas', 'Antiinflamatorio no esteroideo (AINE)', 'Medicamento', '15.00', 1, '2026-11-06 16:59:30', '2026-11-07 14:28:02'),
(6, 'Diclofenaco 75mg/3ml', '39.00', 'ampollas', 'Solución inyectable para aplicación intramuscular/intravenosa', 'Medicamento', '10.00', 1, '2026-11-06 16:59:30', '2026-11-07 14:28:02'),
(7, 'Ceftriaxona 1g', '30.00', 'frascos', 'Antibiótico inyectable para aplicación endovenosa', 'Medicamento', '5.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(8, 'Metoclopramida 10mg/2ml', '35.00', 'ampollas', 'Antiemético inyectable para náuseas y vómitos', 'Medicamento', '8.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(9, 'Ranitidina 50mg/2ml', '40.00', 'ampollas', 'Protector gástrico inyectable', 'Medicamento', '10.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(10, 'Catéter IV N° 20 (Abocath)', '0.00', 'unidades', 'Insumo para canalización de vía venosa periférica', 'Insumo', '15.00', 1, '2026-11-06 16:59:30', '2026-11-17 22:43:13'),
(11, 'Equipo de Venoclisis con Normogotero', '50.00', 'unidades', 'Equipo de infusión para paso de sueros y soluciones', 'Insumo', '10.00', 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(12, 'Descartable', '0.00', 'unidad', 'Insumo la aplicacion de sueros intravenoso', 'Insumo', '5.00', 1, '2026-11-07 14:03:18', '2026-11-17 22:43:13'),
(13, 'Hibuprofeno 500 mk', '8.00', 'unidad', 'Medicamento para el dolor', 'Medicamento', '5.00', 1, '2026-11-11 17:09:49', '2026-11-12 13:55:02'),
(14, 'jeringa 3 ml', '9.00', 'unidad', 'Aplicacion de medicamentos', 'Insumo', '5.00', 1, '2026-11-11 17:10:19', '2026-11-12 14:02:34'),
(15, 'jeringa 5 ml', '10.00', 'unidad', 'para aplicar medicamentos', 'Insumo', '5.00', 1, '2026-11-11 17:13:07', '2026-11-11 17:17:58'),
(16, 'Acetaminofen', '0.00', 'unidad', 'Medicamento contra la fiebre', 'Medicamento', '5.00', 1, '2026-11-14 21:48:28', '2026-11-17 22:17:20'),
(17, 'Cateter # 22', '0.00', 'unidad', 'Para  aplicar sueros', 'Insumo', '50.00', 1, '2026-11-17 22:56:38', '2026-11-17 22:56:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `medicos`
--

CREATE TABLE `medicos` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `especialidad_id` int(11) NOT NULL,
  `jvpm` varchar(20) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `medicos`
--

INSERT INTO `medicos` (`id`, `usuario_id`, `especialidad_id`, `jvpm`, `telefono`) VALUES
(1, 3, 1, 'JVPM-12345', '7788-9900'),
(2, 4, 2, 'JVPM-98765', '7122-3344');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ordenes_aplicacion`
--

CREATE TABLE `ordenes_aplicacion` (
  `id` int(11) NOT NULL,
  `historial_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `indicaciones` varchar(500) DEFAULT NULL,
  `estado` enum('Pendiente','Aplicada','Despachado') NOT NULL DEFAULT 'Pendiente',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `despachado_por` int(11) DEFAULT NULL,
  `despachado_en` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ordenes_aplicacion`
--

INSERT INTO `ordenes_aplicacion` (`id`, `historial_id`, `inventario_id`, `cantidad`, `indicaciones`, `estado`, `creado_en`, `despachado_por`, `despachado_en`) VALUES
(1, 4, 10, '1.00', NULL, 'Despachado', '2026-11-06 19:13:37', 2, '2026-11-06 13:16:50'),
(2, 4, 1, '1.00', NULL, 'Despachado', '2026-11-06 19:13:37', 2, '2026-11-06 13:16:53'),
(3, 5, 10, '1.00', NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:19:39'),
(4, 5, 12, '1.00', NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:23:36'),
(5, 5, 1, '1.00', NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:23:36'),
(6, 6, 6, '1.00', 'aplicar por via oral', 'Despachado', '2026-11-07 14:25:36', 2, '2026-11-07 08:28:02'),
(7, 6, 5, '5.00', 'aplicar por via oral', 'Despachado', '2026-11-07 14:25:36', 2, '2026-11-07 08:28:02'),
(8, 7, 10, '2.00', 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(9, 7, 12, '1.00', 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(10, 7, 2, '1.00', 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(11, 8, 10, '1.00', 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45'),
(12, 8, 12, '1.00', 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45'),
(13, 8, 1, '2.00', 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45'),
(14, 9, 13, '1.00', 'via oral', 'Despachado', '2026-11-11 20:11:42', 2, '2026-11-11 14:16:57'),
(15, 13, 13, '1.00', NULL, 'Despachado', '2026-11-12 01:04:31', 2, '2026-11-11 19:00:15'),
(16, 13, 10, '1.00', NULL, 'Despachado', '2026-11-12 01:04:31', 2, '2026-11-11 19:00:15'),
(17, 15, 13, '1.00', NULL, 'Despachado', '2026-11-12 13:33:52', 2, '2026-11-12 05:34:38'),
(18, 16, 13, '1.00', NULL, 'Despachado', '2026-11-12 13:50:23', 2, '2026-11-12 05:52:44'),
(19, 17, 13, '3.00', NULL, 'Despachado', '2026-11-12 13:54:40', 2, '2026-11-12 05:55:02'),
(20, 18, 1, '1.00', NULL, 'Despachado', '2026-11-12 14:01:53', 2, '2026-11-12 06:02:34'),
(21, 18, 10, '1.00', NULL, 'Despachado', '2026-11-12 14:01:53', 2, '2026-11-12 06:02:34'),
(22, 18, 12, '1.00', NULL, 'Despachado', '2026-11-12 14:01:53', 2, '2026-11-12 06:02:34'),
(23, 18, 14, '1.00', NULL, 'Despachado', '2026-11-12 14:01:53', 2, '2026-11-12 06:02:34'),
(24, 21, 1, '1.00', 'Intravenoso', 'Despachado', '2026-11-13 03:33:57', 2, '2026-11-12 21:36:34'),
(25, 23, 1, '1.00', NULL, 'Despachado', '2026-11-13 04:20:07', 2, '2026-11-12 22:21:59'),
(26, 24, 1, '1.00', 'Intravenoso', 'Despachado', '2026-11-14 21:44:12', 2, '2026-11-14 15:46:01'),
(27, 24, 10, '1.00', 'Intravenoso', 'Despachado', '2026-11-14 21:44:12', 2, '2026-11-14 15:46:01'),
(28, 24, 12, '1.00', 'Intravenoso', 'Despachado', '2026-11-14 21:44:12', 2, '2026-11-14 15:46:01'),
(29, 25, 16, '50.00', NULL, 'Aplicada', '2026-11-17 22:16:19', 2, '2026-11-17 16:16:50'),
(30, 27, 2, '1.00', 'intravenoso', 'Aplicada', '2026-11-19 22:49:17', 2, '2026-11-19 16:51:02'),
(31, 30, 1, '1.00', 'Intravenoso', 'Aplicada', '2026-11-20 21:55:17', 2, '2026-11-20 15:56:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pacientes`
--

CREATE TABLE `pacientes` (
  `id` int(11) NOT NULL,
  `expediente` varchar(20) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('Masculino','Femenino','Otros') NOT NULL,
  `dui` varchar(10) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` varchar(20) NOT NULL,
  `contacto_emergencia_nombre` varchar(150) DEFAULT NULL,
  `contacto_emergencia_telefono` varchar(20) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `alergias_antecedentes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `expediente`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `dui`, `direccion`, `telefono`, `contacto_emergencia_nombre`, `contacto_emergencia_telefono`, `created_at`, `alergias_antecedentes`) VALUES
(1, 'VS-2026-0001', 'carlos Daniel', 'Rauda Gonzalez', '2001-04-15', 'Masculino', '06202372-1', 'Canton Metalio El Peñon', '72724182', 'Papa', '7766-9512', '2026-08-03 22:58:46', NULL),
(9, 'VS-2026-0002', 'sarai Elizabeth', 'Menjivar Juarez', '2001-04-15', 'Femenino', '062023722-', 'metalio', '72724182', 'Papa', '7766-9512', '2026-08-04 23:38:12', NULL),
(12, 'VS-2026-0003', 'Maria Mercedes', 'Estrada Garcia', '2001-04-15', 'Femenino', '06202372-5', 'metalio', '2453-9721', 'juan', '7766-9512', '2026-08-04 23:39:29', NULL),
(13, 'VS-2026-0004', 'Mario Josue', 'Ramirez', '2001-04-25', 'Masculino', NULL, NULL, '2453-9721', NULL, NULL, '2026-11-11 20:02:38', NULL),
(14, 'VS-2026-0005', 'Oscar Fernando', 'Jaco', '1980-11-01', 'Masculino', '07364002-7', 'Acajutla', '25361182', NULL, NULL, '2026-11-12 13:48:17', NULL),
(15, 'VS-2026-0006', 'José Darío', 'Alvarado Mate', '2001-11-15', 'Masculino', '0972640-0', 'Sonsonate', '', NULL, NULL, '2026-11-12 14:00:32', NULL),
(16, 'VS-2026-0007', 'Jose Mario', 'Aleman Arias', '1999-04-15', 'Masculino', '74956925-3', NULL, '', NULL, NULL, '2026-11-19 22:33:37', NULL),
(17, 'VS-2026-0008', 'maria Isabel', 'Garcia', '2015-02-01', 'Femenino', NULL, 'Sonsonate', '', NULL, NULL, '2026-11-19 22:34:12', NULL),
(18, 'VS-2026-0009', 'Carlos', 'Rodriguez', '2026-11-12', 'Masculino', 'Hola', 'Metalio', '78256428', 'Jose', '33333', '2026-11-21 22:53:14', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id` int(11) NOT NULL,
  `historial_id` int(11) NOT NULL,
  `medicamento` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id`, `historial_id`, `medicamento`) VALUES
(1, 1, 'tapzin gripe y tos'),
(2, 4, 'Catéter IV N° 20 (Abocath) — 1 unidad(es)'),
(3, 4, 'Suero Fisiológico 0.9% 500ml — 1 unidad(es)'),
(4, 5, 'medicamentos para los parasitos'),
(5, 5, 'Catéter IV N° 20 (Abocath) — 1 unidad(es)'),
(6, 5, 'Descartable — 1 unidad(es)'),
(7, 5, 'Suero Fisiológico 0.9% 500ml — 1 unidad(es)'),
(8, 6, 'pastillas'),
(9, 7, 'Medicamento para los parasitos'),
(10, 8, 'Medicamento para los parasitos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'Administrador'),
(2, 'Enfermera'),
(3, 'Medico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `salidas_inventario`
--

CREATE TABLE `salidas_inventario` (
  `id` int(11) NOT NULL,
  `motivo` text NOT NULL,
  `registrado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `salidas_inventario`
--

INSERT INTO `salidas_inventario` (`id`, `motivo`, `registrado_por`, `created_at`) VALUES
(1, 'aplicacion para el pasiente david', 2, '2026-11-16 00:18:44'),
(2, 'dañado', 2, '2026-11-16 00:19:09'),
(3, 'medicamento para alguien', 2, '2026-11-17 22:17:20'),
(4, 'dañado', 2, '2026-11-17 22:43:13'),
(5, 'para el pasiente sarai', 2, '2026-11-19 22:50:21'),
(6, 'Para josue', 2, '2026-11-21 20:42:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `signos_vitales`
--

CREATE TABLE `signos_vitales` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `peso_kg` decimal(5,2) DEFAULT NULL,
  `estatura_cm` int(11) DEFAULT NULL,
  `temperatura_c` decimal(4,1) DEFAULT NULL,
  `presion_arterial` varchar(15) DEFAULT NULL,
  `frecuencia_cardiaca` int(11) DEFAULT NULL,
  `frecuencia_respiratoria` int(11) DEFAULT NULL,
  `observaciones` text DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `signos_vitales`
--

INSERT INTO `signos_vitales` (`id`, `cita_id`, `peso_kg`, `estatura_cm`, `temperatura_c`, `presion_arterial`, `frecuencia_cardiaca`, `frecuencia_respiratoria`, `observaciones`, `fecha_registro`) VALUES
(1, 1, '55.00', 150, '35.0', '120/80', 80, 16, NULL, '2026-08-06 17:41:11'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:42'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:57'),
(4, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 19:08:56'),
(5, 6, NULL, 162, NULL, NULL, NULL, NULL, NULL, '2026-11-07 14:01:15'),
(6, 7, '55.00', 160, '35.0', '120/80', 80, 18, NULL, '2026-11-07 14:24:36'),
(7, 8, '70.00', 180, '35.0', '120/80', NULL, NULL, NULL, '2026-11-10 16:02:19'),
(8, 10, '70.00', 180, '35.0', '120/80', 80, 18, NULL, '2026-11-10 16:28:35'),
(1, 1, '55.00', 150, '35.0', '120/80', 80, 16, NULL, '2026-08-06 17:41:11'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:42'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:57'),
(4, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 19:08:56'),
(5, 6, NULL, 162, NULL, NULL, NULL, NULL, NULL, '2026-11-07 14:01:15'),
(6, 7, '55.00', 160, '35.0', '120/80', 80, 18, NULL, '2026-11-07 14:24:36'),
(7, 8, '70.00', 180, '35.0', '120/80', NULL, NULL, NULL, '2026-11-10 16:02:19'),
(8, 10, '70.00', 180, '35.0', '120/80', 80, 18, NULL, '2026-11-10 16:28:35'),
(9, 12, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-11 20:01:45'),
(10, 13, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-11 20:01:55'),
(11, 14, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-11 20:02:50'),
(12, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-11 20:02:53'),
(13, 15, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-11 21:53:03'),
(14, 16, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 03:16:55'),
(15, 17, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 13:33:12'),
(16, 18, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 13:49:36'),
(17, 19, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 13:54:05'),
(18, 20, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 14:00:49'),
(19, 21, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 20:15:59'),
(20, 22, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-12 20:17:57'),
(21, 23, '65.00', 180, '35.0', '120/80', 80, 18, NULL, '2026-11-13 03:25:50'),
(22, 25, '70.00', 180, '35.0', '120/80', 80, 18, NULL, '2026-11-13 04:15:58'),
(23, 26, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-13 04:16:37'),
(24, 27, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-13 04:17:37'),
(25, 28, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 15:49:44'),
(26, 29, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 21:41:02'),
(27, 24, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-14 21:41:25'),
(28, 30, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-17 22:19:36'),
(29, 31, NULL, 170, '35.0', '120/80', 80, 18, NULL, '2026-11-19 22:35:55'),
(30, 32, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 22:37:26'),
(31, 33, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 22:37:49'),
(32, 34, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 22:38:07'),
(33, 36, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 23:05:49'),
(34, 37, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-19 23:06:09'),
(35, 41, NULL, NULL, '35.0', '120/80', NULL, NULL, NULL, '2026-11-21 21:32:31'),
(36, 42, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-21 21:32:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `username`, `password`, `nombre`, `apellido`, `rol_id`, `activo`, `created_at`) VALUES
(1, 'admin', '$2y$10$8/g3Mw1mwPES45td8ISaV.SZvWceuQcnwB4soEVbbwzZwOecA7X7q', 'Administrador General', '', 1, 1, '2026-06-17 05:13:14'),
(2, 'enfermera', '$2y$10$Tl9y8Sx1o2z/AjfMc8WITeq.iV5kF9iSH/Qj5TXRfH4.RKzlamZu6', 'Soraya', 'Gómez', 2, 1, '2026-06-17 04:34:59'),
(3, 'medico1', '$2y$10$yWYjImr.oY/NDf7.JsYbGuthNDD997EnGr1iIzXkNnac43af7HimW', 'Juan', 'Flores', 3, 1, '2026-06-17 04:34:59'),
(4, 'medico2', '$2y$10$6wsE/YZcpxTg5OE1qDCiLu9y/geCNBPvR4PGkIDKhmllKw8aZAgBK', 'Rebeca', 'Peña', 3, 1, '2026-06-17 04:34:59');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`),
  ADD KEY `fecha` (`fecha`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_entradas_inventario`
--
ALTER TABLE `detalle_entradas_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detalle_entradas_entrada` (`entrada_id`),
  ADD KEY `idx_detalle_entradas_inventario` (`inventario_id`);

--
-- Indices de la tabla `detalle_salidas_inventario`
--
ALTER TABLE `detalle_salidas_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_detalle_salidas_salida` (`salida_id`),
  ADD KEY `idx_detalle_salidas_inventario` (`inventario_id`);

--
-- Indices de la tabla `entradas_inventario`
--
ALTER TABLE `entradas_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_entradas_inventario_fecha` (`created_at`),
  ADD KEY `idx_entradas_inventario_registrado_por` (`registrado_por`);

--
-- Indices de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `historial_clinico`
--
ALTER TABLE `historial_clinico`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cita_id` (`cita_id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`),
  ADD KEY `idx_historial_cita_seguimiento` (`cita_seguimiento_id`);

--
-- Indices de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cita_id` (`cita_id`),
  ADD KEY `fecha_pago` (`fecha_pago`),
  ADD KEY `metodo_pago` (`metodo_pago`);

--
-- Indices de la tabla `inventario`
--
ALTER TABLE `inventario`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario_id` (`usuario_id`),
  ADD UNIQUE KEY `jvpm` (`jvpm`),
  ADD KEY `especialidad_id` (`especialidad_id`);

--
-- Indices de la tabla `ordenes_aplicacion`
--
ALTER TABLE `ordenes_aplicacion`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ordenes_estado` (`estado`,`creado_en`),
  ADD KEY `idx_ordenes_historial` (`historial_id`),
  ADD KEY `idx_ordenes_inventario_estado` (`inventario_id`,`estado`),
  ADD KEY `fk_ordenes_despachado_por` (`despachado_por`);

--
-- Indices de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `expediente` (`expediente`),
  ADD UNIQUE KEY `dui` (`dui`),
  ADD KEY `dui_2` (`dui`),
  ADD KEY `expediente_2` (`expediente`);
ALTER TABLE `pacientes` ADD FULLTEXT KEY `buscar_paciente` (`nombres`,`apellidos`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `historial_id` (`historial_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `salidas_inventario`
--
ALTER TABLE `salidas_inventario`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_salidas_inventario_fecha` (`created_at`),
  ADD KEY `idx_salidas_inventario_registrado_por` (`registrado_por`);

--
-- Indices de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  ADD KEY `idx_signos_vitales_id` (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT de la tabla `detalle_entradas_inventario`
--
ALTER TABLE `detalle_entradas_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `detalle_salidas_inventario`
--
ALTER TABLE `detalle_salidas_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `entradas_inventario`
--
ALTER TABLE `entradas_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `historial_clinico`
--
ALTER TABLE `historial_clinico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `ordenes_aplicacion`
--
ALTER TABLE `ordenes_aplicacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `salidas_inventario`
--
ALTER TABLE `salidas_inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
