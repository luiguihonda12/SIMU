CREATE DATABASE IF NOT EXISTS movilidad_mer;
USE movilidad_mer;

CREATE TABLE `buseta` (
  `id_buseta` int(11) NOT NULL,
  `placa` varchar(20) NOT NULL,
  `capacidad` int(11) DEFAULT 0,
  `estado` enum('activa','inactiva','mantenimiento') DEFAULT 'activa',
  `id_ruta` int(11) DEFAULT NULL,
  `id_empresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `buseta` (`id_buseta`, `placa`, `capacidad`, `estado`, `id_ruta`, `id_empresa`) VALUES
(1, 'ABC123', 20, 'activa', 1, 1),
(2, 'XYZ789', 18, 'activa', 2, 1);


CREATE TABLE `conductor` (
  `id_conductor` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `documento` varchar(30) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `licencia` varchar(50) NOT NULL,
  `tipo_licencia` varchar(30) DEFAULT NULL,
  `estado` varchar(20) DEFAULT 'Activo',
  `jornada` varchar(20) DEFAULT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_buseta` int(11) DEFAULT NULL,
  `id_empresa` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `conductor` (`id_conductor`, `nombre`, `documento`, `telefono`, `correo`, `licencia`, `tipo_licencia`, `estado`, `jornada`, `id_usuario`, `id_buseta`, `id_empresa`) VALUES
(1, 'Pedro Gomez', '1.000.000.001', '3111111111', 'pedro.gomez@simu.com', 'LIC12345', 'Servicio Público', 'Activo', 'Mañana', 2, 1, 1),
(2, 'Maria Lopez', '1.000.000.002', '3222222222', 'maria.lopez@simu.com', 'LIC67890', 'Servicio Público', 'Activo', 'Tarde', NULL, 2, 1);



CREATE TABLE `conductor_ruta` (
  `id_conductor` int(11) NOT NULL,
  `id_ruta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;



INSERT INTO `conductor_ruta` (`id_conductor`, `id_ruta`) VALUES
(1, 1),
(2, 2);


CREATE TABLE `empresa` (
  `id_empresa` int(11) NOT NULL,
  `nombre` varchar(120) NOT NULL,
  `nit` varchar(30) NOT NULL,
  `direccion` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `empresa` (`id_empresa`, `nombre`, `nit`, `direccion`, `telefono`, `correo`) VALUES
(1, 'TransMovil Chia', '900123456', 'Calle 10 # 5-20', '3100000000', 'contacto@transmovilchia.gov.co');



CREATE TABLE `empresa_ruta` (
  `id_empresa` int(11) NOT NULL,
  `id_ruta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `empresa_ruta` (`id_empresa`, `id_ruta`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18);


CREATE TABLE `pago` (
  `id_pago` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_ruta` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `pago` (`id_pago`, `fecha`, `monto`, `metodo_pago`, `id_usuario`, `id_ruta`) VALUES
(1, '2026-04-14', 3500.00, 'Nequi', 3, 1),
(2, '2026-04-14', 3500.00, 'Daviplata', 3, 2);

CREATE TABLE `paradero` (
  `id_paradero` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ubicacion` varchar(150) NOT NULL,
  `id_ruta` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `paradero` (`id_paradero`, `nombre`, `ubicacion`, `id_ruta`) VALUES
(1, 'Paradero Principal', 'Parque Central', 1),
(2, 'Paradero Norte', 'Av. Pradilla', 2);


CREATE TABLE `pqrs` (
  `id_pqrs` varchar(15) NOT NULL,
  `tipo_pqrs` varchar(50) NOT NULL,
  `categoria` varchar(80) NOT NULL DEFAULT 'General',
  `estado` varchar(30) NOT NULL DEFAULT 'En revisión',
  `prioridad` varchar(10) NOT NULL DEFAULT 'Media',
  `fecha` date NOT NULL,
  `hora` time DEFAULT NULL,
  `asunto` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `respuesta` text DEFAULT NULL,
  `funcionario` varchar(80) NOT NULL DEFAULT 'Sin asignar',
  `id_usuario` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `documento` varchar(30) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `pqrs` (`id_pqrs`, `tipo_pqrs`, `categoria`, `estado`, `prioridad`, `fecha`, `hora`, `asunto`, `descripcion`, `respuesta`, `funcionario`, `id_usuario`, `nombre`, `documento`, `correo`, `telefono`) VALUES
('PQRS-00001', 'Queja', 'General', 'En revisión', 'Media', '2026-04-14', '08:00:00', 'Retraso en la ruta centro', 'Retraso en la ruta centro', NULL, 'Sin asignar', 3, 'Ana Torres', '1.023.000.001', 'ana@email.com', NULL),
('PQRS-00002', 'Sugerencia', 'General', 'En revisión', 'Media', '2026-04-14', '09:00:00', 'Agregar más horarios en la mañana', 'Agregar más horarios en la mañana', NULL, 'Sin asignar', 3, 'Ana Torres', '1.023.000.001', 'ana@email.com', NULL),
('PQRS-00026', 'Petición', 'Servicio de transporte', 'En revisión', 'Media', '2026-08-10', '09:35:00', 'Retraso frecuente de la ruta 01', 'Quiero reportar que la ruta 01 presenta retrasos frecuentes durante las horas de la mañana. El día de hoy la buseta llegó aproximadamente 25 minutos después del horario establecido.', NULL, 'Sin asignar', NULL, 'María González', '1.023.456.789', 'maria.gonzalez@email.com', '3154567890'),
('PQRS-00025', 'Queja', 'Ruta y horarios', 'En proceso', 'Alta', '2026-08-09', '14:22:00', 'Demora excesiva en el paradero Norte', 'Reporto que en el paradero Norte las busetas pasan con más de 40 minutos de demora durante las horas de la tarde.', NULL, 'Gestor de Movilidad', NULL, 'Carlos Rodríguez', '79.852.741', 'carlos.rodriguez@email.com', '3102589631'),
('PQRS-00024', 'Solicitud', 'Paraderos', 'Resuelta', 'Baja', '2026-08-08', '08:05:00', 'Solicitud de nuevo paradero en la calle 12', 'Solicito la instalación de un paradero en la calle 12 con carrera 7, ya que no existe ninguna señalización en el sector.', 'Hemos registrado su solicitud y será evaluada por el área de infraestructura.', 'Administrador SIMU', NULL, 'Laura Martínez', '52.147.963', 'laura.martinez@email.com', '3007418529'),
('PQRS-00023', 'Reclamo', 'Servicio de transporte', 'En proceso', 'Media', '2026-08-07', '11:47:00', 'Estado de la buseta R-01 en malas condiciones', 'La buseta que cubre la ruta 01 presenta fallas mecánicas y varios asientos en mal estado.', NULL, 'Sin asignar', NULL, 'Andrés Pérez', '1.035.258.714', 'andres.perez@email.com', '3124569870'),
('PQRS-00022', 'Petición', 'Tarifas', 'Resuelta', 'Baja', '2026-08-06', '16:30:00', 'Solicitud de información sobre tarifas estudiantiles', 'Deseo conocer las tarifas con descuento para estudiantes y los requisitos para acceder al beneficio.', 'El descuento estudiantil aplica presentando el carné vigente en taquilla.', 'Administrador SIMU', NULL, 'Sofía Hernández', '1.025.963.741', 'sofia.hernandez@email.com', '3015874263'),
('PQRS-00021', 'Queja', 'Conductores', 'Rechazada', 'Media', '2026-08-05', '07:55:00', 'Conductor de la ruta 03 sin uniforme', 'El conductor de la ruta 03 no portaba el uniforme institucional durante el recorrido de la mañana.', 'La queja fue verificada y no se encontraron pruebas suficientes para emitir sanción.', 'Gestor de Movilidad', NULL, 'Juan Torres', '80.254.169', 'juan.torres@email.com', '3159876543');

CREATE TABLE `rol` (
  `id_rol` int(11) NOT NULL,
  `nombre_del_rol` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `rol` (`id_rol`, `nombre_del_rol`) VALUES
(1, 'Administrador'),
(2, 'Conductor'),
(3, 'Cliente');

CREATE TABLE `rol_empresa` (
  `id_rol` int(11) NOT NULL,
  `id_empresa` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `rol_empresa` (`id_rol`, `id_empresa`) VALUES
(1, 1);



CREATE TABLE `ruta` (
  `id_ruta` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `origen` varchar(100) NOT NULL,
  `destino` varchar(100) NOT NULL,
  `horario` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `ruta` (`id_ruta`, `nombre`, `origen`, `destino`, `horario`) VALUES
(1, 'Ruta 01: Terminal de Transporte Chía - Centro Chía', 'Terminal de Transporte Chía', 'Centro Chía', '05:30:00'),
(2, 'Ruta 02: Centro Chía - La Caro', 'Centro Chía', 'La Caro', '05:45:00'),
(3, 'Ruta 03: La Caro - Yerbabuena', 'La Caro', 'Yerbabuena', '06:00:00'),
(4, 'Ruta 04: Terminal de Transporte Chía - Av. Pradilla (Plaza Mayor / Dollar City)', 'Terminal de Transporte Chía', 'Av. Pradilla (Plaza Mayor / Dollar City)', '06:15:00'),
(5, 'Ruta 05: Av. Pradilla - Centro Chía', 'Av. Pradilla', 'Centro Chía', '06:30:00'),
(6, 'Ruta 06: Centro Chía - Samaria', 'Centro Chía', 'Samaria', '06:45:00'),
(7, 'Ruta 07: Terminal de Transporte Chía - Chilacos', 'Terminal de Transporte Chía', 'Chilacos', '07:00:00'),
(8, 'Ruta 08: Chilacos - Fagua', 'Chilacos', 'Fagua', '07:15:00'),
(9, 'Ruta 09: Fagua - Tiquiza', 'Fagua', 'Tiquiza', '07:30:00'),
(10, 'Ruta 10: Terminal de Transporte Chía - Bojacá', 'Terminal de Transporte Chía', 'Bojacá', '07:45:00'),
(11, 'Ruta 11: Terminal de Transporte Chía - Fonquetá', 'Terminal de Transporte Chía', 'Fonquetá', '08:00:00'),
(12, 'Ruta 12: Fonquetá - Cerca de Piedra / 20 de Julio', 'Fonquetá', 'Cerca de Piedra / 20 de Julio', '08:15:00'),
(13, 'Ruta 13: Terminal de Transporte Chía - La Balsa', 'Terminal de Transporte Chía', 'La Balsa', '08:30:00'),
(14, 'Ruta 14: La Balsa - Guaymaral', 'La Balsa', 'Guaymaral', '08:45:00'),
(15, 'Ruta 15: Centro Chía - Cajicá', 'Centro Chía', 'Cajicá', '09:00:00'),
(16, 'Ruta 16: La Caro - Portal 170 (Bogotá)', 'La Caro', 'Portal 170 (Bogotá)', '09:15:00'),
(17, 'Ruta 17: Variante Chía - Cota - Portal 80 (Bogotá)', 'Variante Chía - Cota', 'Portal 80 (Bogotá)', '09:30:00'),
(18, 'Ruta 18: Variante Chía - Cota - Cota', 'Variante Chía - Cota', 'Cota', '09:45:00');


CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL DEFAULT '',
  `correo` varchar(120) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `contrasena` varchar(255) NOT NULL,
  `codigo_verificacion` varchar(10) DEFAULT NULL,
  `token_recuperacion` varchar(64) DEFAULT NULL,
  `recuperacion_expira_en` datetime DEFAULT NULL,
  `recuperacion_intentos` int(11) NOT NULL DEFAULT 0,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `id_rol` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellidos`, `correo`, `telefono`, `contrasena`, `id_rol`) VALUES
(1, 'Luis', 'Mateus', 'luis@email.com', '3001234567', '123456', 1),
(2, 'Carlos', 'Ruiz', 'carlos@email.com', '3001234567', '123456', 2),
(3, 'Ana', 'Torres', 'ana@email.com', '3001234567', '123456', 3);


-- ============================================================
-- MODULO PERSONAL Y CARNES
-- Cargos, trabajadores, carnes, solicitudes de foto y asistencia
-- ============================================================

CREATE TABLE `cargo` (
  `id_cargo` int(11) NOT NULL,
  `nombre` varchar(80) NOT NULL,
  `requiere_sangre` tinyint(1) NOT NULL DEFAULT 0,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cargo` (`id_cargo`, `nombre`, `requiere_sangre`) VALUES
(1, 'Conductor', 1),
(2, 'Despachador', 0),
(3, 'Personal de mantenimiento', 1),
(4, 'Personal de oficina', 0),
(5, 'Supervisor', 0),
(6, 'Auxiliar administrativo', 0);

CREATE TABLE `trabajador` (
  `id_trabajador` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_empresa` int(11) NOT NULL,
  `id_cargo` int(11) NOT NULL,
  `nombre_completo` varchar(160) NOT NULL,
  `tipo_documento` varchar(20) NOT NULL DEFAULT 'CC',
  `documento` varchar(30) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `correo` varchar(120) DEFAULT NULL,
  `grupo_sanguineo` varchar(5) DEFAULT NULL,
  `factor_rh` varchar(5) DEFAULT NULL,
  `direccion` varchar(160) DEFAULT NULL,
  `estado` enum('activo','inactivo') NOT NULL DEFAULT 'activo',
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `trabajador`
(`id_trabajador`, `id_usuario`, `id_empresa`, `id_cargo`, `nombre_completo`, `tipo_documento`, `documento`, `telefono`, `correo`, `grupo_sanguineo`, `factor_rh`, `direccion`, `estado`) VALUES
(1, 2, 1, 1, 'Carlos Ruiz', 'CC', '1.000.000.001', '3001234567', 'carlos@email.com', 'O', '+', 'Calle 10 # 5-20', 'activo'),
(2, NULL, 1, 2, 'Laura Despacho', 'CC', '1.000.000.002', '3115550000', 'laura.despacho@simu.com', NULL, NULL, 'Carrera 7 # 12-30', 'activo');

CREATE TABLE `carnet` (
  `id_carnet` int(11) NOT NULL,
  `id_trabajador` int(11) NOT NULL,
  `numero_interno` varchar(40) NOT NULL,
  `codigo_barras` varchar(60) NOT NULL,
  `foto_oficial` varchar(255) DEFAULT NULL,
  `fecha_expedicion` date NOT NULL,
  `fecha_vigencia` date DEFAULT NULL,
  `estado` enum('activo','anulado') NOT NULL DEFAULT 'activo',
  `autoridad_nombre` varchar(120) DEFAULT NULL,
  `autoridad_documento` varchar(30) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `carnet`
(`id_carnet`, `id_trabajador`, `numero_interno`, `codigo_barras`, `foto_oficial`, `fecha_expedicion`, `fecha_vigencia`, `estado`, `autoridad_nombre`, `autoridad_documento`) VALUES
(1, 1, 'CAR-2026-0001', 'SIMU-CAR-0001', NULL, '2026-01-15', '2027-01-15', 'activo', 'Luis Mateus', '1.000.000.100'),
(2, 2, 'CAR-2026-0002', 'SIMU-CAR-0002', NULL, '2026-02-01', '2027-02-01', 'activo', 'Luis Mateus', '1.000.000.100');

CREATE TABLE `foto_solicitud` (
  `id_solicitud` int(11) NOT NULL,
  `id_trabajador` int(11) NOT NULL,
  `ruta_foto` varchar(255) NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `motivo_rechazo` varchar(255) DEFAULT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_revision` datetime DEFAULT NULL,
  `id_revisor` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `asistencia` (
  `id_asistencia` int(11) NOT NULL,
  `id_trabajador` int(11) NOT NULL,
  `id_carnet` int(11) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_registrador` int(11) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


ALTER TABLE `buseta`
  ADD PRIMARY KEY (`id_buseta`),
  ADD UNIQUE KEY `placa` (`placa`),
  ADD KEY `fk_buseta_ruta` (`id_ruta`),
  ADD KEY `fk_buseta_empresa` (`id_empresa`);

ALTER TABLE `cargo`
  ADD PRIMARY KEY (`id_cargo`),
  ADD UNIQUE KEY `uk_cargo_nombre` (`nombre`);

ALTER TABLE `trabajador`
  ADD PRIMARY KEY (`id_trabajador`),
  ADD UNIQUE KEY `uk_trabajador_documento` (`documento`),
  ADD UNIQUE KEY `uk_trabajador_usuario` (`id_usuario`),
  ADD KEY `fk_trabajador_empresa` (`id_empresa`),
  ADD KEY `fk_trabajador_cargo` (`id_cargo`);

ALTER TABLE `carnet`
  ADD PRIMARY KEY (`id_carnet`),
  ADD UNIQUE KEY `uk_carnet_numero` (`numero_interno`),
  ADD UNIQUE KEY `uk_carnet_codigo` (`codigo_barras`),
  ADD UNIQUE KEY `uk_carnet_trabajador` (`id_trabajador`);

ALTER TABLE `foto_solicitud`
  ADD PRIMARY KEY (`id_solicitud`),
  ADD KEY `fk_foto_trabajador` (`id_trabajador`);

ALTER TABLE `asistencia`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD KEY `fk_asistencia_trabajador` (`id_trabajador`),
  ADD KEY `fk_asistencia_carnet` (`id_carnet`);

ALTER TABLE `conductor`
  ADD PRIMARY KEY (`id_conductor`),
  ADD KEY `fk_conductor_buseta` (`id_buseta`),
  ADD KEY `fk_conductor_empresa` (`id_empresa`);


ALTER TABLE `conductor_ruta`
  ADD PRIMARY KEY (`id_conductor`,`id_ruta`),
  ADD KEY `fk_conductor_ruta_ruta` (`id_ruta`);


ALTER TABLE `empresa`
  ADD PRIMARY KEY (`id_empresa`),
  ADD UNIQUE KEY `nit` (`nit`);


ALTER TABLE `empresa_ruta`
  ADD PRIMARY KEY (`id_empresa`,`id_ruta`),
  ADD KEY `fk_empresa_ruta_ruta` (`id_ruta`);

--
-- Indices de la tabla `pago`
--
ALTER TABLE `pago`
  ADD PRIMARY KEY (`id_pago`),
  ADD KEY `fk_pago_usuario` (`id_usuario`),
  ADD KEY `fk_pago_ruta` (`id_ruta`);

--
-- Indices de la tabla `paradero`
--
ALTER TABLE `paradero`
  ADD PRIMARY KEY (`id_paradero`),
  ADD KEY `fk_paradero_ruta` (`id_ruta`);

--
-- Indices de la tabla `pqrs`
--
ALTER TABLE `pqrs`
  ADD PRIMARY KEY (`id_pqrs`),
  ADD KEY `fk_pqrs_usuario` (`id_usuario`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `rol_empresa`
--
ALTER TABLE `rol_empresa`
  ADD PRIMARY KEY (`id_rol`,`id_empresa`),
  ADD KEY `fk_rol_empresa_empresa` (`id_empresa`);

--
-- Indices de la tabla `ruta`
--
ALTER TABLE `ruta`
  ADD PRIMARY KEY (`id_ruta`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `fk_usuario_rol` (`id_rol`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `buseta`
--
ALTER TABLE `buseta`
  MODIFY `id_buseta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `cargo`
--
ALTER TABLE `cargo`
  MODIFY `id_cargo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `trabajador`
--
ALTER TABLE `trabajador`
  MODIFY `id_trabajador` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `carnet`
--
ALTER TABLE `carnet`
  MODIFY `id_carnet` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `foto_solicitud`
--
ALTER TABLE `foto_solicitud`
  MODIFY `id_solicitud` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT de la tabla `asistencia`
--
ALTER TABLE `asistencia`
  MODIFY `id_asistencia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT de la tabla `conductor`
--
ALTER TABLE `conductor`
  MODIFY `id_conductor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `empresa`
--
ALTER TABLE `empresa`
  MODIFY `id_empresa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `pago`
--
ALTER TABLE `pago`
  MODIFY `id_pago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `paradero`
--
ALTER TABLE `paradero`
  MODIFY `id_paradero` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ruta`
--
ALTER TABLE `ruta`
  MODIFY `id_ruta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `buseta`
--
ALTER TABLE `buseta`
  ADD CONSTRAINT `fk_buseta_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_buseta_ruta` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id_ruta`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `conductor`
--
ALTER TABLE `conductor`
  ADD CONSTRAINT `fk_conductor_buseta` FOREIGN KEY (`id_buseta`) REFERENCES `buseta` (`id_buseta`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conductor_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conductor_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `conductor_ruta`
  ADD CONSTRAINT `fk_conductor_ruta_conductor` FOREIGN KEY (`id_conductor`) REFERENCES `conductor` (`id_conductor`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_conductor_ruta_ruta` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id_ruta`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `empresa_ruta`
  ADD CONSTRAINT `fk_empresa_ruta_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_empresa_ruta_ruta` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id_ruta`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `pago`
  ADD CONSTRAINT `fk_pago_ruta` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id_ruta`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pago_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON UPDATE CASCADE;

ALTER TABLE `paradero`
  ADD CONSTRAINT `fk_paradero_ruta` FOREIGN KEY (`id_ruta`) REFERENCES `ruta` (`id_ruta`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `pqrs`
  ADD CONSTRAINT `fk_pqrs_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON UPDATE CASCADE;

ALTER TABLE `rol_empresa`
  ADD CONSTRAINT `fk_rol_empresa_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_rol_empresa_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON UPDATE CASCADE;

--
-- Restricciones del modulo Personal y carnes
--
ALTER TABLE `trabajador`
  ADD CONSTRAINT `fk_trabajador_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trabajador_cargo` FOREIGN KEY (`id_cargo`) REFERENCES `cargo` (`id_cargo`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_trabajador_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `carnet`
  ADD CONSTRAINT `fk_carnet_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `foto_solicitud`
  ADD CONSTRAINT `fk_foto_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `asistencia`
  ADD CONSTRAINT `fk_asistencia_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_asistencia_carnet` FOREIGN KEY (`id_carnet`) REFERENCES `carnet` (`id_carnet`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;