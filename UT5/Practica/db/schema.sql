-- ============================================================
-- Práctica UT5 · Inventario CIFP — esquema de base de datos
-- MySQL 8 / MariaDB 10.4+ (InnoDB, utf8mb4)
--
-- ATENCIÓN: borra y vuelve a crear la base de datos practica_inventario.
-- ============================================================

DROP DATABASE IF EXISTS practica_inventario;
CREATE DATABASE practica_inventario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE practica_inventario;

-- ------------------------------------------------------------
-- Usuarios del sistema (acceso por correo y contraseña)
-- ------------------------------------------------------------
CREATE TABLE usuarios (
    id_usuario     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL UNIQUE,
    -- TEXTO PLANO: solo de forma temporal. Después se guardará el resultado de password_hash()
    -- en esta misma columna y se comprobará con password_verify().
    password       VARCHAR(255) NOT NULL,
    rol            ENUM('administracion','edicion','consulta') NOT NULL DEFAULT 'consulta',
    activo         TINYINT(1) NOT NULL DEFAULT 1,
    creado_en_usuario TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Ubicaciones
-- ------------------------------------------------------------
CREATE TABLE ubicaciones (
    id_ubicacion           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    descripcion_ubicacion  VARCHAR(150) NOT NULL UNIQUE          -- p. ej. "Fuensanta · Aula 1"
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Categorías
-- ------------------------------------------------------------
CREATE TABLE categorias (
    id_categoria      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria  VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Elementos inventariados (una fila = una unidad física)
-- ------------------------------------------------------------
CREATE TABLE elementos (
    id_elemento           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_categoria          INT UNSIGNED NOT NULL,
    id_ubicacion          INT UNSIGNED NOT NULL,           -- ubicación actual
    descripcion_elemento  VARCHAR(255) NOT NULL,
    marca              VARCHAR(100) NULL,
    modelo             VARCHAR(100) NULL,
    numero_serie       VARCHAR(100) NULL,
    caracteristicas    TEXT NULL,
    notas_acceso       TEXT NULL,                       -- dato SENSIBLE (ver RNF-03)
    estado             ENUM('alta','baja','pendiente_retirada','obsoleto','deslocalizado')
                       NOT NULL DEFAULT 'alta',
    fecha_alta         DATE NOT NULL DEFAULT (CURRENT_DATE),   -- editable, nunca futura
    creado_en_elemento TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria),
    FOREIGN KEY (id_ubicacion) REFERENCES ubicaciones(id_ubicacion),
    INDEX idx_estado (estado),
    INDEX idx_numero_serie (numero_serie)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Histórico de cambios de ubicación
-- La ubicación actual vive en elementos; el modelo debe actualizar
-- ambas tablas dentro de una transacción.
-- ------------------------------------------------------------
CREATE TABLE historial_ubicaciones (
    id_historial_ubicacion   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_elemento              INT UNSIGNED NOT NULL,
    id_ubicacion_origen      INT UNSIGNED NULL,             -- NULL en el alta inicial
    id_ubicacion_destino     INT UNSIGNED NOT NULL,
    fecha_cambio_ubicacion   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_usuario               INT UNSIGNED NOT NULL,
    motivo_cambio_ubicacion  VARCHAR(255) NULL,
    FOREIGN KEY (id_elemento)          REFERENCES elementos(id_elemento),
    FOREIGN KEY (id_ubicacion_origen)  REFERENCES ubicaciones(id_ubicacion),
    FOREIGN KEY (id_ubicacion_destino) REFERENCES ubicaciones(id_ubicacion),
    FOREIGN KEY (id_usuario)           REFERENCES usuarios(id_usuario),
    INDEX idx_ubicaciones_elemento_fecha (id_elemento, fecha_cambio_ubicacion)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Histórico de cambios de estado
-- ------------------------------------------------------------
CREATE TABLE historial_estados (
    id_historial_estado  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_elemento      INT UNSIGNED NOT NULL,
    estado_anterior  ENUM('alta','baja','pendiente_retirada','obsoleto','deslocalizado') NULL,  -- NULL en el alta inicial
    estado_nuevo     ENUM('alta','baja','pendiente_retirada','obsoleto','deslocalizado') NOT NULL,
    fecha_cambio_estado   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_usuario       INT UNSIGNED NOT NULL,
    motivo_cambio_estado  VARCHAR(255) NULL,
    FOREIGN KEY (id_elemento) REFERENCES elementos(id_elemento),
    FOREIGN KEY (id_usuario)  REFERENCES usuarios(id_usuario),
    INDEX idx_estados_elemento_fecha (id_elemento, fecha_cambio_estado)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Reglas que debe validar el modelo PHP:
--  * Alta de elemento: insertar el elemento y la primera fila de ambos históricos.
--  * Cambio de ubicación o de estado: actualizar elementos + insertar histórico,
--    en una transacción.
--  * fecha_alta no puede ser futura.
--  * Solo se borra una categoría o ubicación que no se use (las claves foráneas
--    lo impiden; hay que mostrar un mensaje comprensible).
--  * Los usuarios no se borran: se desactivan.
-- ------------------------------------------------------------
