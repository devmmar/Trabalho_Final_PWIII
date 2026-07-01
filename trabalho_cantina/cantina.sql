CREATE DATABASE IF NOT EXISTS cantina CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cantina;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(8,2) NOT NULL,
    foto VARCHAR(255) NULL,
    tipo VARCHAR(255) NOT NULL DEFAULT '',
    disponivel BOOLEAN NOT NULL DEFAULT TRUE,
    promocao DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    estoque INT NOT NULL DEFAULT 0,
    estoque_limite INT NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL,
    tipo VARCHAR(255) NOT NULL DEFAULT 'usuario',
    reset_token VARCHAR(255) NULL,
    reset_token_date DATETIME NULL
);

ALTER TABLE produtos ADD COLUMN IF NOT EXISTS foto VARCHAR(255) NULL;
ALTER TABLE produtos ADD COLUMN IF NOT EXISTS tipo VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE produtos ADD COLUMN IF NOT EXISTS disponivel BOOLEAN NOT NULL DEFAULT TRUE;
ALTER TABLE produtos ADD COLUMN IF NOT EXISTS promocao DECIMAL(5,2) NOT NULL DEFAULT 0.00;
ALTER TABLE produtos ADD COLUMN IF NOT EXISTS estoque INT NOT NULL DEFAULT 0;
ALTER TABLE produtos ADD COLUMN IF NOT EXISTS estoque_limite INT NOT NULL DEFAULT 0;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS tipo VARCHAR(255) NOT NULL DEFAULT 'usuario';
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS reset_token VARCHAR(255) NULL;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS reset_token_date DATETIME NULL;

TRUNCATE TABLE produtos;

INSERT INTO produtos (nome, preco, created_at, updated_at) VALUES
('Xis Salada', 14.50, NOW(), NOW()),
('Xis Bacon', 16.00, NOW(), NOW()),
('Pastel de Carne', 9.00, NOW(), NOW()),
('Pastel de Queijo', 8.50, NOW(), NOW()),
('Cachorro-quente', 10.00, NOW(), NOW()),
('Sanduiche Natural', 11.50, NOW(), NOW()),
('Torrada com Requeijao', 6.00, NOW(), NOW()),
('Enroladinho de Salsicha', 7.50, NOW(), NOW()),
('Bauru', 12.00, NOW(), NOW()),
('Misto Quente', 8.00, NOW(), NOW());

INSERT INTO usuarios (email, senha_hash, tipo, created_at, updated_at)
VALUES
('admin@email.com', '$2y$10$v1i6GElRQQQbwR7HFFeAwOirBt1D4/HI4BpqkGECGGltKHj5bNnU2', 'admin', NOW(), NOW())
ON DUPLICATE KEY UPDATE senha_hash = VALUES(senha_hash), tipo = 'admin';
