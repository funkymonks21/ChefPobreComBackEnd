-- Cria o banco de dados (se já não existir) e o seleciona
CREATE DATABASE IF NOT EXISTS chef_pobre CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE chef_pobre;

-- =====================================================================
-- 1. CADASTROS SIMPLES (Regra do Professor: 2 Cadastros Simples)
-- =====================================================================

-- Tabela 1: Usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL, -- Guardará o hash da senha via PHP
    data_cadastro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabela 2: Categorias
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE
);

-- =====================================================================
-- 2. CADASTRO 1..N (Regra do Professor: 1 Cadastro 1..N)
-- =====================================================================

-- Tabela 3: Receitas (1 Usuário tem N Receitas / 1 Categoria tem N Receitas)
CREATE TABLE receitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    custo_total DECIMAL(10, 2) NOT NULL, -- O custo estimado total que você pediu
    porcoes INT NOT NULL,
    modo_preparo TEXT NOT NULL,
    link_video VARCHAR(255),
    foto VARCHAR(255) DEFAULT 'default.jpg', -- Caminho da imagem (upload)
    id_categoria INT NOT NULL,
    id_usuario INT NOT NULL,
    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    -- Chaves Estrangeiras
    FOREIGN KEY (id_categoria) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Tabela 4: Ingredientes (1 Receita tem N Ingredientes)
CREATE TABLE ingredientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_receita INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    quantidade DECIMAL(10, 2) NOT NULL,
    unidade_medida ENUM('g', 'mL') NOT NULL, -- Força apenas g ou mL, como você pediu!
    FOREIGN KEY (id_receita) REFERENCES receitas(id) ON DELETE CASCADE
);

-- =====================================================================
-- 3. CADASTROS N..N (Regra do Professor: 2 Cadastros N..N)
-- =====================================================================

-- Tabela 5: Avaliações (Usuários avaliam Receitas)
CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_receita INT NOT NULL,
    nota INT NOT NULL CHECK (nota >= 1 AND nota <= 5), -- Força nota de 1 a 5
    comentario TEXT, -- Pode ser nulo/vazio
    data_avaliacao DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_receita) REFERENCES receitas(id) ON DELETE CASCADE,
    -- Impede que o mesmo usuário avalie a mesma receita duas vezes
    UNIQUE KEY uk_usuario_receita (id_usuario, id_receita) 
);

-- Tabela 6: Favoritos (Usuários salvam Receitas)
CREATE TABLE favoritos (
    id_usuario INT NOT NULL,
    id_receita INT NOT NULL,
    data_favorito DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario, id_receita), -- Chave primária composta
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (id_receita) REFERENCES receitas(id) ON DELETE CASCADE
);

-- =====================================================================
-- INSERÇÕES BÁSICAS PARA TESTE (Mock Data)
-- =====================================================================

-- Inserindo as categorias
INSERT INTO categorias (nome) VALUES 
('Café da Manhã'), 
('Almoço'), 
('Jantar');

-- Inserindo um usuário de teste (Senha é '123456' hasheada com password_hash nativo do PHP)
INSERT INTO usuarios (nome, email, senha) VALUES 
('Chef Admin', 'admin@chefpobre.com.br', '$2y$10$wN2J2F6yYhK.A.qC0hBq/eVrXQh9g4J8D4R8YxJ7ZlK6Z4ZqZ4ZqW');