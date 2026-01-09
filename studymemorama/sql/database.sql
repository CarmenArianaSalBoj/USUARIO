CREATE DATABASE studymemorama;
USE studymemorama;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255)
);

CREATE TABLE conceptos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    palabra VARCHAR(100),
    concepto VARCHAR(255)
);

INSERT INTO conceptos (palabra, concepto) VALUES
('PHP', 'Lenguaje de programación del lado del servidor'),
('AWS', 'Plataforma de servicios en la nube'),
('HTML', 'Lenguaje de marcado para páginas web'),
('CSS', 'Lenguaje de estilos para diseño web');
