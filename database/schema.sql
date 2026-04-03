CREATE DATABASE IF NOT EXISTS prueba_mvc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE prueba_mvc;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    manager VARCHAR(120) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    department_id INT NOT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id),
    CONSTRAINT fk_users_department FOREIGN KEY (department_id) REFERENCES departments(id)
);

INSERT INTO roles (name, description) VALUES
('Administrador', 'Acceso completo al sistema'),
('RRHH', 'Gestión de personal y nómina'),
('Analista', 'Consulta y análisis de reportes');

INSERT INTO departments (name, manager) VALUES
('Tecnología', 'Carlos Ruiz'),
('Recursos Humanos', 'Laura Pérez'),
('Finanzas', 'Andrea Gómez');

INSERT INTO users (full_name, email, password, role_id, department_id, status) VALUES
('Administrador General', 'admin@empresa.com', '$2y$12$eR5N6GAIgh/K2GmcQ1JXg.1LjWl2bWPvr1T/XRzxXKMy7xt.Im8Va', 1, 1, 'active');
