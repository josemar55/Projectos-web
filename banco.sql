-- ================================================================
--  Elizama Cosméticos — banco.sql v2
--  Correcções: itens_pedido, campo stock, admins separados
-- ================================================================
CREATE DATABASE IF NOT EXISTS elizama_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elizama_db;

-- ── Clientes ─────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS clientes (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(100) NOT NULL,
    email     VARCHAR(100) NOT NULL UNIQUE,
    senha     VARCHAR(255) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── Admins (separado de clientes) ────────────────────────────────
CREATE TABLE IF NOT EXISTS admins (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    usuario   VARCHAR(80)  NOT NULL UNIQUE,
    senha     VARCHAR(255) NOT NULL,  -- bcrypt, nunca hash fraco
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-- Senha inicial: Elizama@2026  (troque após primeiro login)
INSERT IGNORE INTO admins (usuario, senha) VALUES
('admin', '$2y$12$YQN7xvwq9K8mVzJv1eH3OeZB5jN0nO2jQpLgdFsPbVHqTgU6sELyO');

-- ── Produtos (com stock) ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS produtos (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nome      VARCHAR(150)  NOT NULL,
    preco     DECIMAL(10,2) NOT NULL,
    imagem    VARCHAR(255),
    descricao VARCHAR(255),
    categoria VARCHAR(80),
    stock     INT NOT NULL DEFAULT 0
);

-- ── Carrinho ──────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS carrinho (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL DEFAULT 1,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE CASCADE,
    UNIQUE KEY unico_item (cliente_id, produto_id)
);

-- ── Pedidos (cabeçalho) ───────────────────────────────────────────
-- Um pedido = uma encomenda completa (1..N itens em itens_pedido)
CREATE TABLE IF NOT EXISTS pedidos (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id   INT NOT NULL,
    cliente_nome VARCHAR(100) NOT NULL,
    endereco     VARCHAR(255) NOT NULL,
    metodo_pag   VARCHAR(100) NOT NULL,
    status       ENUM('pendente','pago','enviado','entregue','cancelado')
                 DEFAULT 'pendente',
    transacao_id VARCHAR(100) DEFAULT NULL,
    realizado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- ── Itens do Pedido ───────────────────────────────────────────────
-- Snapshot dos dados do produto no momento da compra
CREATE TABLE IF NOT EXISTS itens_pedido (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id  INT NOT NULL,
    produto_id INT DEFAULT NULL,          -- NULL se produto for removido
    nome_prod  VARCHAR(150) NOT NULL,     -- snapshot
    preco_unit DECIMAL(10,2) NOT NULL,    -- snapshot
    categoria  VARCHAR(80),              -- snapshot
    imagem     VARCHAR(255),             -- snapshot
    quantidade INT NOT NULL DEFAULT 1,
    FOREIGN KEY (pedido_id)  REFERENCES pedidos(id)  ON DELETE CASCADE,
    FOREIGN KEY (produto_id) REFERENCES produtos(id) ON DELETE SET NULL
);

-- ── Dados de exemplo ──────────────────────────────────────────────
INSERT INTO produtos (nome, preco, imagem, descricao, categoria, stock) VALUES
('Perfume La Vie Est Belle',   35000, '../assets/img/prod1.jpg', 'Floral gourmand com íris',        'Perfumes Femininos', 20),
('Perfume Invictus',           40000, '../assets/img/prod2.jpg', 'Aquático e amaderado',            'Perfumes Masculinos', 15),
('Batom Vermelho Luxo',         3500, '../assets/img/prod3.jpg', 'Batom cremoso longa duração',     'Maquilhagem',        50),
('Base Líquida Cobertura Total',8500, '../assets/img/prod4.jpg', 'Acabamento natural',              'Maquilhagem',        30),
('Creme Hidratante Facial',     6000, '../assets/img/prod5.jpg', 'Hidratação 24h vitamina E',       'Cuidado da Pele',    25),
('Sérum Vitamina C',            9500, '../assets/img/prod6.jpg', 'Clareia manchas',                 'Cuidado da Pele',    20),
('Shampoo Hidratação Intensa',  4200, '../assets/img/prod7.jpg', 'Nutre cabelos ressecados',        'Cuidado do Cabelo',  35),
('Kit Perfume + Hidratante',   25000, '../assets/img/prod8.jpg', 'Conjunto presente completo',      'Kits e Presentes',   10);
