-- ============================================
-- SISTEMA DE REGISTRO Y DISTRIBUCIÓN DE DOCUMENTOS
-- Base de Datos: sistema_documentos
-- ============================================

CREATE DATABASE IF NOT EXISTS sistema_documentos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_documentos;

-- ============================================
-- TABLA: despacho
-- ============================================
CREATE TABLE despacho (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    responsable VARCHAR(100),
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO despacho (nombre, responsable) VALUES
('Fiscalía 1', 'Dr. Carlos Mendoza'),
('Fiscalía 2', 'Dra. Ana Torres'),
('Secretaría General', 'Lic. Pedro Ramos'),
('Jefatura de Área', 'Ing. María López');

-- ============================================
-- TABLA: usuario
-- ============================================
CREATE TABLE usuario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','operador','consultor') DEFAULT 'operador',
    activo TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Password: admin123 (hashed)
INSERT INTO usuario (nombre, username, password, rol) VALUES
('Administrador', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Operador Mesa', 'operador', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'operador');

-- ============================================
-- TABLA: documento
-- ============================================
CREATE TABLE documento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    tipo ENUM('Oficio','Memorando','Informe','Carta','Resolución','Expediente','Otro') NOT NULL,
    asunto VARCHAR(255),
    fecha_recepcion DATE NOT NULL,
    remitente VARCHAR(150) NOT NULL,
    id_despacho INT NOT NULL,
    estado ENUM('Pendiente de entrega','Cargo de envío','Cargo devuelto entregado','No recepcionado') DEFAULT 'Pendiente de entrega',
    observaciones TEXT,
    id_usuario_registro INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_despacho) REFERENCES despacho(id),
    FOREIGN KEY (id_usuario_registro) REFERENCES usuario(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: guia_remito
-- ============================================
CREATE TABLE guia_remito (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(20) NOT NULL UNIQUE,
    id_despacho INT NOT NULL,
    fecha_envio DATE NOT NULL,
    fecha_devolucion DATE,
    estado ENUM('Generada','Enviada','Devuelta','Anulada') DEFAULT 'Generada',
    responsable_entrega VARCHAR(100),
    observaciones TEXT,
    id_usuario INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_despacho) REFERENCES despacho(id),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: detalle_guia
-- ============================================
CREATE TABLE detalle_guia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_guia INT NOT NULL,
    id_documento INT NOT NULL,
    FOREIGN KEY (id_guia) REFERENCES guia_remito(id) ON DELETE CASCADE,
    FOREIGN KEY (id_documento) REFERENCES documento(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: seguimiento
-- ============================================
CREATE TABLE seguimiento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_documento INT NOT NULL,
    estado_anterior VARCHAR(60),
    estado_nuevo VARCHAR(60) NOT NULL,
    observacion TEXT,
    id_usuario INT,
    fecha_cambio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_documento) REFERENCES documento(id),
    FOREIGN KEY (id_usuario) REFERENCES usuario(id)
) ENGINE=InnoDB;

-- ============================================
-- TABLA: auditoria
-- ============================================
CREATE TABLE auditoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tabla VARCHAR(50),
    accion ENUM('INSERT','UPDATE','DELETE'),
    id_registro INT,
    datos_anteriores JSON,
    datos_nuevos JSON,
    id_usuario INT,
    ip_usuario VARCHAR(45),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuario(id)
) ENGINE=InnoDB;
