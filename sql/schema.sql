-- sql/schema.sql
CREATE DATABASE IF NOT EXISTS cuadrados CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cuadrados;

CREATE TABLE IF NOT EXISTS cuadrados (
  id_cuadrado INT AUTO_INCREMENT PRIMARY KEY,
  lado FLOAT NOT NULL,
  area FLOAT NOT NULL,
  perimetro FLOAT NOT NULL,
  fecha DATE NOT NULL,
  detalle VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);