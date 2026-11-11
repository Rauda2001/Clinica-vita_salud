-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 10-11-2026 a las 18:53:46
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `vitasalud_db`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `black_especialidades`
--

CREATE TABLE `black_especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `black_especialidades`
--

INSERT INTO `black_especialidades` (`id`, `nombre`, `descripcion`) VALUES
(1, 'Medicina General', 'Atención primaria adultos'),
(2, 'Nutrición', 'Control metabólico y dietas');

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
(4, 1, 1, '2026-11-15', '11:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento', '2026-11-06 16:51:03'),
(5, 9, 1, '2026-11-06', '13:08:56', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-06 19:08:56'),
(6, 1, 1, '2026-11-07', '08:01:15', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-07 14:01:15'),
(7, 9, 2, '2026-11-07', '08:24:36', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-07 14:24:36'),
(8, 9, 1, '2026-11-10', '10:02:19', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-10 16:02:19'),
(9, 9, 1, '2026-11-13', '08:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento', '2026-11-10 16:05:57'),
(10, 9, 1, '2026-11-10', '10:28:35', 'Atendida', 'Orden de Llegada', 'Ingreso desde triaje', '2026-11-10 16:28:35'),
(11, 9, 1, '2026-11-12', '08:00:00', 'Pendiente', 'Citado', 'Cita de seguimiento', '2026-11-10 16:31:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `configuracion_sistema`
--

CREATE TABLE `configuracion_sistema` (
  `clave` varchar(80) NOT NULL,
  `valor` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `configuracion_sistema`
--

INSERT INTO `configuracion_sistema` (`clave`, `valor`) VALUES
('administrador_inicial_creado', '0');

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
-- Estructura de tabla para la tabla `especialidades`
--

CREATE TABLE `especialidades` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `especialidades`
--

INSERT INTO `especialidades` (`id`, `nombre`) VALUES
(1, 'Medicina General'),
(2, 'Pediatría'),
(3, 'Ginecología');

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
  `fecha_consulta` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `historial_clinico`
--

INSERT INTO `historial_clinico` (`id`, `paciente_id`, `medico_id`, `cita_id`, `diagnostico`, `tratamiento`, `observaciones`, `fecha_consulta`) VALUES
(1, 1, 3, 1, 'Gripe H1N1', 'acetaminofen', 'Motivo de consulta: Gripe', '2026-11-06 16:51:03'),
(2, 1, 3, 2, 'gripe fuerte', 'sueros', 'Motivo de consulta: la gripe empeoro', '2026-11-06 16:53:21'),
(3, 12, 4, 3, 'amivas', 'medicamento contra los parasitos', 'Motivo de consulta: perdida de peso', '2026-11-06 16:55:00'),
(4, 9, 3, 5, 'amivas', 'suero instravenoso para contrarestar la desidratacion', 'Motivo de consulta: Diarrea y desidratacion por 3 dias sin comer nada', '2026-11-06 19:13:37'),
(5, 1, 3, 6, 'parasitos', 'suero instravenoso para contraserastar la desidratacion', 'Motivo de consulta: diarrea cronica', '2026-11-07 14:04:36'),
(6, 9, 4, 7, 'wrw', 'medicamento', 'Motivo de consulta: rwr', '2026-11-07 14:25:36'),
(7, 9, 3, 8, 'parasitos', 'suero intravenoso para la desidratacion', 'Motivo de consulta: vomitos y diarrea', '2026-11-10 16:05:57'),
(8, 9, 3, 10, 'Parasitos', 'Suero intravenoso para contrarestar la desidratacion', 'Motivo de consulta: Diarrea cronica', '2026-11-10 16:31:21');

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
  `stock` int(11) NOT NULL DEFAULT 0,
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
(1, 'Suero Fisiológico 0.9% 500ml', 46, 'frascos', 'Solución salina normal para hidratación e infusión intravenosa', 'Solución', 10.00, 1, '2026-11-06 16:59:30', '2026-11-10 16:32:45'),
(2, 'Solución Hartmann 1000ml', 29, 'bolsas', 'Solución polielectrolítica para reposición de hidroelectrólitos', 'Solución', 5.00, 1, '2026-11-06 16:59:30', '2026-11-10 16:08:18'),
(3, 'Dextrosa 5% en Agua 500ml', 25, 'frascos', 'Solución glucosada para aporte calórico e hidratación', 'Solución', 5.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(4, 'Paracetamol 500mg', 100, 'tabletas', 'Analgésico y antipirético para administración oral', 'Medicamento', 20.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(5, 'Ibuprofeno 400mg', 75, 'tabletas', 'Antiinflamatorio no esteroideo (AINE)', 'Medicamento', 15.00, 1, '2026-11-06 16:59:30', '2026-11-07 14:28:02'),
(6, 'Diclofenaco 75mg/3ml', 39, 'ampollas', 'Solución inyectable para aplicación intramuscular/intravenosa', 'Medicamento', 10.00, 1, '2026-11-06 16:59:30', '2026-11-07 14:28:02'),
(7, 'Ceftriaxona 1g', 30, 'frascos', 'Antibiótico inyectable para aplicación endovenosa', 'Medicamento', 5.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(8, 'Metoclopramida 10mg/2ml', 35, 'ampollas', 'Antiemético inyectable para náuseas y vómitos', 'Medicamento', 8.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(9, 'Ranitidina 50mg/2ml', 40, 'ampollas', 'Protector gástrico inyectable', 'Medicamento', 10.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(10, 'Catéter IV N° 20 (Abocath)', 55, 'unidades', 'Insumo para canalización de vía venosa periférica', 'Insumo', 15.00, 1, '2026-11-06 16:59:30', '2026-11-10 16:32:45'),
(11, 'Equipo de Venoclisis con Normogotero', 50, 'unidades', 'Equipo de infusión para paso de sueros y soluciones', 'Insumo', 10.00, 1, '2026-11-06 16:59:30', '2026-11-06 16:59:30'),
(12, 'Descartable', 3, 'unidad', 'Insumo la aplicacion de sueros intravenoso', 'Insumo', 5.00, 1, '2026-11-07 14:03:18', '2026-11-10 16:32:45');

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
  `estado` enum('Pendiente','Despachado') NOT NULL DEFAULT 'Pendiente',
  `creado_en` timestamp NOT NULL DEFAULT current_timestamp(),
  `despachado_por` int(11) DEFAULT NULL,
  `despachado_en` datetime DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `ordenes_aplicacion`
--

INSERT INTO `ordenes_aplicacion` (`id`, `historial_id`, `inventario_id`, `cantidad`, `indicaciones`, `estado`, `creado_en`, `despachado_por`, `despachado_en`) VALUES
(1, 4, 10, 1.00, NULL, 'Despachado', '2026-11-06 19:13:37', 2, '2026-11-06 13:16:50'),
(2, 4, 1, 1.00, NULL, 'Despachado', '2026-11-06 19:13:37', 2, '2026-11-06 13:16:53'),
(3, 5, 10, 1.00, NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:19:39'),
(4, 5, 12, 1.00, NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:23:36'),
(5, 5, 1, 1.00, NULL, 'Despachado', '2026-11-07 14:04:36', 2, '2026-11-07 08:23:36'),
(6, 6, 6, 1.00, 'aplicar por via oral', 'Despachado', '2026-11-07 14:25:36', 2, '2026-11-07 08:28:02'),
(7, 6, 5, 5.00, 'aplicar por via oral', 'Despachado', '2026-11-07 14:25:36', 2, '2026-11-07 08:28:02'),
(8, 7, 10, 2.00, 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(9, 7, 12, 1.00, 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(10, 7, 2, 1.00, 'Intravenoso', 'Despachado', '2026-11-10 16:05:57', 2, '2026-11-10 10:08:18'),
(11, 8, 10, 1.00, 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45'),
(12, 8, 12, 1.00, 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45'),
(13, 8, 1, 2.00, 'Intravenoso', 'Despachado', '2026-11-10 16:31:21', 2, '2026-11-10 10:32:45');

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `pacientes`
--

INSERT INTO `pacientes` (`id`, `expediente`, `nombres`, `apellidos`, `fecha_nacimiento`, `sexo`, `dui`, `direccion`, `telefono`, `contacto_emergencia_nombre`, `contacto_emergencia_telefono`, `created_at`) VALUES
(1, 'VS-2026-0001', 'carlos Daniel', 'Rauda Gonzalez', '2001-04-15', 'Masculino', '06202372-1', 'Canton Metalio El Peñon', '72724182', 'Papa', '7766-9512', '2026-08-03 22:58:46'),
(9, 'VS-2026-0002', 'sarai Elizabeth', 'Menjivar Juarez', '2001-04-15', 'Femenino', '062023722-', 'metalio', '72724182', 'Papa', '7766-9512', '2026-08-04 23:38:12'),
(12, 'VS-2026-0003', 'Maria Mercedes', 'Estrada Garcia', '2001-04-15', 'Femenino', '06202372-5', 'metalio', '2453-9721', 'juan', '7766-9512', '2026-08-04 23:39:29');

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
-- Estructura de tabla para la tabla `receta_indicaciones`
--

CREATE TABLE `receta_indicaciones` (
  `id` int(11) NOT NULL,
  `consulta_id` int(11) NOT NULL,
  `producto_id` int(11) DEFAULT NULL,
  `indicacion` text NOT NULL,
  `estado` enum('pendiente','entregado','no_disponible') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(1, 1, 55.00, 150, 35.0, '120/80', 80, 16, NULL, '2026-08-06 17:41:11'),
(2, 2, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:42'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 16:48:57'),
(4, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-06 19:08:56'),
(5, 6, NULL, 162, NULL, NULL, NULL, NULL, NULL, '2026-11-07 14:01:15'),
(6, 7, 55.00, 160, 35.0, '120/80', 80, 18, NULL, '2026-11-07 14:24:36'),
(7, 8, 70.00, 180, 35.0, '120/80', NULL, NULL, NULL, '2026-11-10 16:02:19'),
(8, 10, 70.00, 180, 35.0, '120/80', 80, 18, NULL, '2026-11-10 16:28:35');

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
-- Indices de la tabla `black_especialidades`
--
ALTER TABLE `black_especialidades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paciente_id` (`paciente_id`),
  ADD KEY `medico_id` (`medico_id`),
  ADD KEY `fecha` (`fecha`);

--
-- Indices de la tabla `configuracion_sistema`
--
ALTER TABLE `configuracion_sistema`
  ADD PRIMARY KEY (`clave`);

--
-- Indices de la tabla `consultas`
--
ALTER TABLE `consultas`
  ADD PRIMARY KEY (`id`);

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
  ADD KEY `medico_id` (`medico_id`);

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
-- Indices de la tabla `receta_indicaciones`
--
ALTER TABLE `receta_indicaciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- Indices de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cita_id` (`cita_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `black_especialidades`
--
ALTER TABLE `black_especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `consultas`
--
ALTER TABLE `consultas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidades`
--
ALTER TABLE `especialidades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `historial_clinico`
--
ALTER TABLE `historial_clinico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `ingresos`
--
ALTER TABLE `ingresos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inventario`
--
ALTER TABLE `inventario`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `medicos`
--
ALTER TABLE `medicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `ordenes_aplicacion`
--
ALTER TABLE `ordenes_aplicacion`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pacientes`
--
ALTER TABLE `pacientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `receta_indicaciones`
--
ALTER TABLE `receta_indicaciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`medico_id`) REFERENCES `medicos` (`id`);

--
-- Filtros para la tabla `historial_clinico`
--
ALTER TABLE `historial_clinico`
  ADD CONSTRAINT `historial_clinico_ibfk_1` FOREIGN KEY (`paciente_id`) REFERENCES `pacientes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `historial_clinico_ibfk_2` FOREIGN KEY (`medico_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `historial_clinico_ibfk_3` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `ingresos`
--
ALTER TABLE `ingresos`
  ADD CONSTRAINT `ingresos_ibfk_1` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`);

--
-- Filtros para la tabla `medicos`
--
ALTER TABLE `medicos`
  ADD CONSTRAINT `medicos_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicos_ibfk_2` FOREIGN KEY (`especialidad_id`) REFERENCES `black_especialidades` (`id`);

--
-- Filtros para la tabla `ordenes_aplicacion`
--
ALTER TABLE `ordenes_aplicacion`
  ADD CONSTRAINT `fk_ordenes_despachado_por` FOREIGN KEY (`despachado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_ordenes_historial` FOREIGN KEY (`historial_id`) REFERENCES `historial_clinico` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_ordenes_inventario` FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`);

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_ibfk_1` FOREIGN KEY (`historial_id`) REFERENCES `historial_clinico` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `signos_vitales`
--
ALTER TABLE `signos_vitales`
  ADD CONSTRAINT `signos_vitales_ibfk_1` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

-- Estructura para registrar compras y entradas de suministros a farmacia.
-- En bases ya instaladas, ejecute únicamente este bloque desde phpMyAdmin;
-- no reimporte todo el volcado sobre datos existentes.
ALTER TABLE `inventario`
  MODIFY `stock` decimal(10,2) NOT NULL DEFAULT 0.00;

CREATE TABLE IF NOT EXISTS `entradas_inventario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_factura` varchar(100) NOT NULL,
  `proveedor` varchar(150) NOT NULL,
  `comentario` text DEFAULT NULL,
  `registrado_por` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_entradas_inventario_fecha` (`created_at`),
  KEY `idx_entradas_inventario_registrado_por` (`registrado_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `detalle_entradas_inventario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `entrada_id` int(11) NOT NULL,
  `inventario_id` int(11) NOT NULL,
  `producto_nombre` varchar(150) NOT NULL,
  `unidad_medida` varchar(50) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_detalle_entradas_entrada` (`entrada_id`),
  KEY `idx_detalle_entradas_inventario` (`inventario_id`),
  CONSTRAINT `fk_detalle_entradas_cabecera`
    FOREIGN KEY (`entrada_id`) REFERENCES `entradas_inventario` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_detalle_entradas_producto`
    FOREIGN KEY (`inventario_id`) REFERENCES `inventario` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Actualización opcional para bases ya instaladas que todavía tienen correo en usuarios.
-- Ejecutar únicamente esta instrucción desde phpMyAdmin; no reimportar todo este volcado
-- sobre una base existente.
-- ALTER TABLE `usuarios` DROP INDEX `correo`, DROP COLUMN `correo`;

-- Las contraseñas se almacenan como hashes; la longitud mínima de 8 caracteres
-- se valida en la aplicación antes de guardar cada contraseña nueva.
