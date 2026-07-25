-- =========================================================
-- Base de datos: dogos_gym
-- Proyecto: Sistema de gestión Dogos Gym
-- Sprint 1: Inicio de Sesión (HU01 a HU05)
-- =========================================================

CREATE DATABASE IF NOT EXISTS dogos_gym
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

USE dogos_gym;

-- ---------------------------------------------------------
-- Tabla: usuarios
-- Usuarios que pueden ACCEDER al sistema (dueños/administradores).
-- No confundir con "socios" (que son los clientes del gimnasio,
-- esos NO inician sesión en esta primera versión).
-- ---------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario      INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    email           VARCHAR(150) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    rol             ENUM('admin','dueño') NOT NULL DEFAULT 'admin',
    fecha_registro  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado          ENUM('activo','inactivo') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: password_resets
-- Guarda los tokens temporales para HU05 (recuperar contraseña)
-- ---------------------------------------------------------
CREATE TABLE password_resets (
    id_reset        INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario      INT NOT NULL,
    token           VARCHAR(255) NOT NULL,
    fecha_creacion  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fecha_expira    DATETIME NOT NULL,
    usado           TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: socios (clientes del gimnasio)
-- Igual a la que ya habías armado en el mapeo original
-- ---------------------------------------------------------
CREATE TABLE socios (
    id_socio    INT AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    apellido    VARCHAR(100) NOT NULL,
    dni         VARCHAR(15) NOT NULL UNIQUE,
    telefono    VARCHAR(20),
    email       VARCHAR(150) UNIQUE,
    fecha_nac   DATE,
    fecha_alta  DATE NOT NULL DEFAULT (CURDATE()),
    estado      ENUM('activo','inactivo') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: entrenadores
-- ---------------------------------------------------------
CREATE TABLE entrenadores (
    id_entrenador   INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    apellido        VARCHAR(100) NOT NULL,
    especialidad    VARCHAR(100),
    telefono        VARCHAR(20),
    estado          ENUM('activo','inactivo') NOT NULL DEFAULT 'activo'
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: clases
-- ---------------------------------------------------------
CREATE TABLE clases (
    id_clase        INT AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100) NOT NULL,
    id_entrenador   INT,
    cupo_maximo     INT NOT NULL DEFAULT 20,
    dia_semana      VARCHAR(20),
    hora_inicio     TIME,
    hora_fin        TIME,
    FOREIGN KEY (id_entrenador) REFERENCES entrenadores(id_entrenador) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: reservas
-- ---------------------------------------------------------
CREATE TABLE reservas (
    id_reserva      INT AUTO_INCREMENT PRIMARY KEY,
    id_socio        INT NOT NULL,
    id_clase        INT NOT NULL,
    fecha_reserva   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    estado          ENUM('confirmada','cancelada') NOT NULL DEFAULT 'confirmada',
    FOREIGN KEY (id_socio) REFERENCES socios(id_socio) ON DELETE CASCADE,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Tabla: cuotas
-- ---------------------------------------------------------
CREATE TABLE cuotas (
    id_cuota        INT AUTO_INCREMENT PRIMARY KEY,
    id_socio        INT NOT NULL,
    monto           DECIMAL(10,2) NOT NULL,
    periodo         VARCHAR(20) NOT NULL, -- ej: '2025-07'
    fecha_pago      DATE,
    fecha_venc      DATE NOT NULL,
    estado          ENUM('pendiente','pagada','vencida') NOT NULL DEFAULT 'pendiente',
    FOREIGN KEY (id_socio) REFERENCES socios(id_socio) ON DELETE CASCADE
) ENGINE=InnoDB;
