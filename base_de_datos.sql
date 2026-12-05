-- Práctica A - TechNova
-- Ejecutar en phpMyAdmin (pestaña SQL) o importar este archivo.

CREATE DATABASE IF NOT EXISTS technova
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE technova;

CREATE TABLE IF NOT EXISTS cotizaciones (
  id             INT          NOT NULL AUTO_INCREMENT,
  nombre         VARCHAR(100) NOT NULL,
  correo         VARCHAR(150) NOT NULL,
  servicio       VARCHAR(80)  NOT NULL,
  descripcion    TEXT         NOT NULL,
  fecha_registro DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
