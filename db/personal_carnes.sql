-- ============================================================
-- SIMU - Modulo Personal y carnes
-- Tablas para trabajadores, cargos, carnes, solicitudes de foto
-- y registro de asistencia mediante escaneo de codigo de barras.
-- ============================================================

USE movilidad_mer;

-- Correo institucional de la empresa para el reverso del carné.
SET @col_correo := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'empresa' AND COLUMN_NAME = 'correo'
);

SET @sql_correo := IF(
  @col_correo = 0,
  'ALTER TABLE empresa ADD COLUMN correo VARCHAR(120) NULL AFTER telefono',
  'SELECT 1'
);

PREPARE stmt_correo FROM @sql_correo;
EXECUTE stmt_correo;
DEALLOCATE PREPARE stmt_correo;

UPDATE empresa SET correo = 'contacto@transmovilchia.gov.co' WHERE correo IS NULL;

CREATE TABLE IF NOT EXISTS `cargo` (
  `id_cargo` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) NOT NULL,
  `requiere_sangre` tinyint(1) NOT NULL DEFAULT 0,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_cargo`),
  UNIQUE KEY `uk_cargo_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `cargo` (`id_cargo`, `nombre`, `requiere_sangre`) VALUES
(1, 'Conductor', 1),
(2, 'Despachador', 0),
(3, 'Personal de mantenimiento', 1),
(4, 'Personal de oficina', 0),
(5, 'Supervisor', 0),
(6, 'Auxiliar administrativo', 0);

CREATE TABLE IF NOT EXISTS `trabajador` (
  `id_trabajador` int(11) NOT NULL AUTO_INCREMENT,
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
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_trabajador`),
  UNIQUE KEY `uk_trabajador_documento` (`documento`),
  UNIQUE KEY `uk_trabajador_usuario` (`id_usuario`),
  KEY `fk_trabajador_empresa` (`id_empresa`),
  KEY `fk_trabajador_cargo` (`id_cargo`),
  CONSTRAINT `fk_trabajador_empresa` FOREIGN KEY (`id_empresa`) REFERENCES `empresa` (`id_empresa`) ON UPDATE CASCADE,
  CONSTRAINT `fk_trabajador_cargo` FOREIGN KEY (`id_cargo`) REFERENCES `cargo` (`id_cargo`) ON UPDATE CASCADE,
  CONSTRAINT `fk_trabajador_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `carnet` (
  `id_carnet` int(11) NOT NULL AUTO_INCREMENT,
  `id_trabajador` int(11) NOT NULL,
  `numero_interno` varchar(40) NOT NULL,
  `codigo_barras` varchar(60) NOT NULL,
  `foto_oficial` varchar(255) DEFAULT NULL,
  `fecha_expedicion` date NOT NULL,
  `fecha_vigencia` date DEFAULT NULL,
  `estado` enum('activo','anulado') NOT NULL DEFAULT 'activo',
  `autoridad_nombre` varchar(120) DEFAULT NULL,
  `autoridad_documento` varchar(30) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_carnet`),
  UNIQUE KEY `uk_carnet_numero` (`numero_interno`),
  UNIQUE KEY `uk_carnet_codigo` (`codigo_barras`),
  UNIQUE KEY `uk_carnet_trabajador` (`id_trabajador`),
  KEY `fk_carnet_trabajador` (`id_trabajador`),
  CONSTRAINT `fk_carnet_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `foto_solicitud` (
  `id_solicitud` int(11) NOT NULL AUTO_INCREMENT,
  `id_trabajador` int(11) NOT NULL,
  `ruta_foto` varchar(255) NOT NULL,
  `estado` enum('pendiente','aprobada','rechazada') NOT NULL DEFAULT 'pendiente',
  `motivo_rechazo` varchar(255) DEFAULT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_revision` datetime DEFAULT NULL,
  `id_revisor` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_solicitud`),
  KEY `fk_foto_trabajador` (`id_trabajador`),
  CONSTRAINT `fk_foto_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `asistencia` (
  `id_asistencia` int(11) NOT NULL AUTO_INCREMENT,
  `id_trabajador` int(11) NOT NULL,
  `id_carnet` int(11) NOT NULL,
  `tipo` enum('entrada','salida') NOT NULL,
  `fecha_hora` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_registrador` int(11) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_asistencia`),
  KEY `fk_asistencia_trabajador` (`id_trabajador`),
  KEY `fk_asistencia_carnet` (`id_carnet`),
  CONSTRAINT `fk_asistencia_trabajador` FOREIGN KEY (`id_trabajador`) REFERENCES `trabajador` (`id_trabajador`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_asistencia_carnet` FOREIGN KEY (`id_carnet`) REFERENCES `carnet` (`id_carnet`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos de ejemplo para probar el escaneo y el carne.
INSERT IGNORE INTO `trabajador`
(`id_trabajador`, `id_usuario`, `id_empresa`, `id_cargo`, `nombre_completo`, `tipo_documento`, `documento`, `telefono`, `correo`, `grupo_sanguineo`, `factor_rh`, `direccion`, `estado`) VALUES
(1, 2, 1, 1, 'Carlos Ruiz', 'CC', '1.000.000.001', '3001234567', 'carlos@email.com', 'O', '+', 'Calle 10 # 5-20', 'activo'),
(2, NULL, 1, 2, 'Laura Despacho', 'CC', '1.000.000.002', '3115550000', 'laura.despacho@simu.com', NULL, NULL, 'Carrera 7 # 12-30', 'activo');

INSERT IGNORE INTO `carnet`
(`id_carnet`, `id_trabajador`, `numero_interno`, `codigo_barras`, `foto_oficial`, `fecha_expedicion`, `fecha_vigencia`, `estado`, `autoridad_nombre`, `autoridad_documento`) VALUES
(1, 1, 'CAR-2026-0001', 'SIMU-CAR-0001', NULL, '2026-01-15', '2027-01-15', 'activo', 'Luis Mateus', '1.000.000.100'),
(2, 2, 'CAR-2026-0002', 'SIMU-CAR-0002', NULL, '2026-02-01', '2027-02-01', 'activo', 'Luis Mateus', '1.000.000.100');
