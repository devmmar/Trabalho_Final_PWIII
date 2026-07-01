CREATE DATABASE IF NOT EXISTS trabalho_final CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trabalho_final;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS pedidos_produtos;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS produtos;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    preco DECIMAL(8,2) NOT NULL,
    foto VARCHAR(255) NULL,
    tipo VARCHAR(100) NOT NULL,
    disponivel BOOLEAN NOT NULL DEFAULT TRUE,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL
);

CREATE TABLE pedidos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    identificador_totem VARCHAR(50) NOT NULL DEFAULT 'TOTEM-01',
    status ENUM('novo', 'em_preparo', 'finalizado', 'cancelado') NOT NULL DEFAULT 'novo',
    total DECIMAL(8,2) NOT NULL DEFAULT 0,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL,
    deleted_at DATETIME DEFAULT NULL
);

CREATE TABLE pedidos_produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT UNSIGNED NOT NULL,
    id_produto INT UNSIGNED NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(8,2) NOT NULL,
    created_at DATETIME DEFAULT NULL,
    updated_at DATETIME DEFAULT NULL,
    deleted_at DATETIME DEFAULT NULL,
    CONSTRAINT fk_pedidos_produtos_pedido
        FOREIGN KEY (id_pedido) REFERENCES pedidos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_pedidos_produtos_produto
        FOREIGN KEY (id_produto) REFERENCES produtos(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
);

INSERT INTO produtos (nome, preco, tipo, disponivel, created_at, updated_at) VALUES
('Xis Salada', 18.00, 'Lanches', 1, NOW(), NOW()),
('Xis Bacon', 22.00, 'Lanches', 1, NOW(), NOW()),
('Cachorro Quente', 14.00, 'Lanches', 1, NOW(), NOW()),
('Pastel de Carne', 10.00, 'Salgados', 1, NOW(), NOW()),
('Pastel de Queijo', 9.00, 'Salgados', 1, NOW(), NOW()),
('Coxinha', 7.00, 'Salgados', 1, NOW(), NOW()),
('Refrigerante Lata', 6.00, 'Bebidas', 1, NOW(), NOW()),
('Suco Natural', 8.00, 'Bebidas', 1, NOW(), NOW()),
('Agua Mineral', 4.00, 'Bebidas', 1, NOW(), NOW()),
('Brownie', 7.50, 'Doces', 1, NOW(), NOW()),
('Brigadeiro', 3.50, 'Doces', 1, NOW(), NOW());
