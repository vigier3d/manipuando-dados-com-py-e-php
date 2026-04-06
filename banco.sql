-- Cria banco
CREATE DATABASE sistema;

-- Usa o banco
USE sistema;

-- Tabela de usuários
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    senha VARCHAR(100)
);

-- Inserindo um usuário de teste
INSERT INTO usuarios (nome, senha) VALUES ('admin', '1234');