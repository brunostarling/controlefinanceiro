# Controle Financeiro

Aplicação web para freelancers de design/web gerenciarem receitas, despesas, investimentos e projetos. Desenvolvida em PHP 8+, MySQL, HTML5, Tailwind CSS e Chart.js.

## Recursos

- Autenticação com cadastro, login, logout e tela de recuperação de senha
- Dashboard interativo com gráficos (saldo x receitas x despesas, pizza por categoria, barras comparativas, alertas)
- Módulos para Receitas, Despesas, Investimentos, Projetos, Orçamentos, Relatórios e Configurações
- Estrutura MVC utilizando PDO e consultas preparadas
- Layout responsivo e minimalista com Tailwind CSS

## Requisitos

- PHP 8.1+
- MySQL 8+ ou MariaDB equivalente
- Composer (opcional, apenas para futuras dependências)

## Configuração

1. Copie o arquivo `.env.example` para `.env` e ajuste as credenciais de banco de dados e e-mail.
2. Crie o banco de dados MySQL executando o script em `database/schema.sql` (ver abaixo).
3. Defina o diretório público (`public/`) como raiz do servidor web (Apache/Nginx) ou use o servidor embutido do PHP:

```bash
php -S localhost:8080 -t public
```

4. Acesse `http://localhost:8080` e cadastre um novo usuário.

## Estrutura de pastas

```
├── app
│   ├── Controllers      # Lógica dos módulos
│   ├── Core             # Router, View, Database, Auth, helpers
│   ├── Models           # Acesso ao banco (PDO)
│   └── Views            # Layouts e páginas (PHP + Tailwind)
├── bootstrap            # Inicialização
├── config               # Configurações (ex.: database.php)
├── public               # Arquivos públicos (index.php, assets)
├── routes               # Definições de rotas
├── storage/logs         # Logs da aplicação
└── database/schema.sql  # Script de criação das tabelas
```

## Banco de dados (schema)

O arquivo `database/schema.sql` abaixo cria as tabelas principais e chaves estrangeiras:

```sql
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil ENUM('admin','usuario') DEFAULT 'usuario',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE projetos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE receitas (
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

CREATE TABLE despesas (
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

CREATE TABLE investimentos (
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

CREATE TABLE orcamentos (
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

CREATE TABLE contas_bancarias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    banco VARCHAR(120) NOT NULL,
    agencia VARCHAR(45) NOT NULL,
    conta VARCHAR(45) NOT NULL,
    tipo ENUM('corrente','poupanca','investimento') DEFAULT 'corrente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

> **Dica:** adicione índices conforme a necessidade (ex.: `usuario_id`, `status`, `vencimento`) para otimizar relatórios.

## Próximos passos

- Implementar persistência completa dos formulários (CRUD para cada módulo)
- Configurar envio de e-mails para recuperação de senha (PHPMailer / SMTP)
- Criar exportação em PDF/Excel (dompdf, PhpSpreadsheet)
- Adicionar testes automatizados e CI/CD
