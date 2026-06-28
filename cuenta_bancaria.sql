-- Volcado de datos para la base de datos de cuentas bancarias
-- Reconstrucción de estructura basada en archivos de sistema proporcionados

CREATE DATABASE IF NOT EXISTS `cuenta_bancaria`;
USE `cuenta_bancaria`;

-- Tabla: Usuarios
DROP TABLE IF EXISTS `Usuarios`;
CREATE TABLE `Usuarios` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `contrasenia` varchar(255) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `fecha_registro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB;

-- Tabla: Cuentas_Bancarias
DROP TABLE IF EXISTS `Cuentas_Bancarias`;
CREATE TABLE `Cuentas_Bancarias` (
  `id_cuenta` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `saldo` decimal(15,2) NOT NULL DEFAULT 0.00,
  `fecha_apertura` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_cuenta`),
  CONSTRAINT `fk_usuario_cuenta` FOREIGN KEY (`id_usuario`) REFERENCES `Usuarios` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Tabla: Movimientos
DROP TABLE IF EXISTS `Movimientos`;
CREATE TABLE `Movimientos` (
  `id_movimiento` int(11) NOT NULL AUTO_INCREMENT,
  `id_cuenta` int(11) NOT NULL,
  `tipo` enum('deposito', 'retiro', 'transferencia') NOT NULL,
  `monto` decimal(15,2) NOT NULL,
  `fecha` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_movimiento`),
  CONSTRAINT `fk_cuenta_movimiento` FOREIGN KEY (`id_cuenta`) REFERENCES `Cuentas_Bancarias` (`id_cuenta`) ON DELETE CASCADE
) ENGINE=InnoDB;
