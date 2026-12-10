CREATE DATABASE IF NOT EXISTS xm_transportes CHARACTER SET utf8 COLLATE utf8_general_ci;

USE xm_transportes;

CREATE TABLE IF NOT EXISTS utilizadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'tesoureiro', 'admin') NOT NULL DEFAULT 'cliente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS rotas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origem VARCHAR(100) NOT NULL,
    destino VARCHAR(100) NOT NULL,
    hora_partida TIME NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    activo TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS bilhetes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    utilizador_id INT NOT NULL,
    rota_id INT NOT NULL,
    data_viagem DATE NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    valor_total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendente', 'confirmado', 'rejeitado', 'cancelado') NOT NULL DEFAULT 'pendente',
    metodo_pagamento ENUM('multicaixa', 'transferencia') NOT NULL,
    referencia_pagamento VARCHAR(100) NOT NULL UNIQUE,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id),
    FOREIGN KEY (rota_id) REFERENCES rotas(id)
);

INSERT INTO rotas (origem, destino, hora_partida, preco) VALUES
('Luanda', 'Benguela', '06:00:00', 7000.00),
('Luanda', 'Benguela', '14:00:00', 7000.00),
('Luanda', 'Huambo',  '06:00:00', 9500.00),
('Luanda', 'Huambo',  '14:00:00', 9500.00),
('Luanda', 'Lobito',  '06:00:00', 11000.00),
('Luanda', 'Lobito',  '14:00:00', 11000.00),
('Benguela', 'Lobito', '08:00:00', 6000.00),
('Benguela', 'Lobito', '15:00:00', 6000.00);

INSERT INTO utilizadores (nome, email, senha, tipo) VALUES
('Administrador', 'admin@xm-transportes.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Tesoureiro', 'tesouraria@xm-transportes.ao', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'tesoureiro');
