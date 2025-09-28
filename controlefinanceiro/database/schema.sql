-- Controle Financeiro · Estrutura inicial

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin','usuario') DEFAULT 'usuario',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projetos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS receitas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    projeto_id INT UNSIGNED NULL,
    cliente VARCHAR(150) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    forma_pagamento VARCHAR(60) NULL,
    status ENUM('pago','pendente') DEFAULT 'pendente',
    data DATE NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE SET NULL,
    INDEX idx_receitas_usuario_data (usuario_id, data),
    INDEX idx_receitas_projeto (projeto_id)
);

CREATE TABLE IF NOT EXISTS despesas (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    projeto_id INT UNSIGNED NULL,
    fornecedor VARCHAR(150) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    categoria VARCHAR(120) NULL,
    tipo VARCHAR(80) NULL,
    status ENUM('pago','pendente') DEFAULT 'pendente',
    vencimento DATE NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE SET NULL,
    INDEX idx_despesas_usuario_vencimento (usuario_id, vencimento),
    INDEX idx_despesas_categoria (categoria)
);

CREATE TABLE IF NOT EXISTS investimentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    tipo VARCHAR(100) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    rentabilidade DECIMAL(5,2) NULL,
    data_aporte DATE NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    INDEX idx_investimentos_usuario_data (usuario_id, data_aporte)
);

CREATE TABLE IF NOT EXISTS orcamentos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    projeto_id INT UNSIGNED NULL,
    cliente VARCHAR(150) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    descricao TEXT NULL,
    status ENUM('rascunho','enviado','aprovado','rejeitado') DEFAULT 'enviado',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE SET NULL,
    INDEX idx_orcamentos_usuario_status (usuario_id, status)
);

CREATE TABLE IF NOT EXISTS contas_bancarias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    banco VARCHAR(120) NOT NULL,
    agencia VARCHAR(45) NOT NULL,
    conta VARCHAR(45) NOT NULL,
    tipo ENUM('corrente','poupanca','investimento') DEFAULT 'corrente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
