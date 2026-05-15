CREATE DATABASE sistema_EVE;

USE sistema_EVE;


CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    organizador VARCHAR(50) NOT NULL UNIQUE,
    data_eve DATE NOT NULL,
    hora TIME NOT NULL
    local_eve VARCHAR(100) NOT NULL,
    capacidade_max INT NOT NULL,
    descricao TEXT NOT NULL,
    ingresso_valor DECIMAL(10,2) NOT NULL
);