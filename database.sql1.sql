CREATE DATABASE proyecto_inf5170;
USE proyecto_inf5170;
CREATE TABLE usuarios (
 id INT AUTO_INCREMENT PRIMARY KEY,
 usuario VARCHAR(50),
 clave VARCHAR(255)
);
CREATE TABLE estudiantes (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(100),
 matricula VARCHAR(30),
 correo VARCHAR(100)
);
CREATE TABLE menu (
 id INT AUTO_INCREMENT PRIMARY KEY,
 nombre VARCHAR(50),
 enlace VARCHAR(100)
);
INSERT INTO menu (nombre,enlace) VALUES
('Inicio','index.php'),
('Estudiantes','index.php?pagina=estudiantes'),
('Cerrar sesión','index.php?salir=1');


