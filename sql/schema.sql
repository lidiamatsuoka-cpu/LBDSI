-- Primeiro Passo / Controle - schema do MVP
-- Cria banco e tabelas necessárias para login, atividades e micro-passos.

CREATE DATABASE IF NOT EXISTS controle
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE controle;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS micro_passos;
DROP TABLE IF EXISTS atividades;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  papel ENUM('pai', 'terapeuta') NOT NULL DEFAULT 'pai',
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE atividades (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  icone VARCHAR(16) NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  concluida TINYINT(1) NOT NULL DEFAULT 0,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_atividades_usuario (usuario_id),
  KEY idx_atividades_usuario_ordem (usuario_id, ordem, id),
  CONSTRAINT fk_atividades_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE micro_passos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  atividade_id INT UNSIGNED NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  texto VARCHAR(255) NOT NULL,
  duracao_segundos INT NOT NULL,
  PRIMARY KEY (id),
  KEY idx_micro_passos_atividade (atividade_id),
  KEY idx_micro_passos_atividade_ordem (atividade_id, ordem, id),
  CONSTRAINT fk_micro_passos_atividade
    FOREIGN KEY (atividade_id) REFERENCES atividades (id)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário padrão (senha: Contr013)
INSERT INTO usuarios (nome, email, senha_hash, papel)
VALUES (
  'Administrador',
  'admin@controle.com.br',
  '$2y$10$2.wGEIsL9FIgXIGpAqSkrelQJ5f2o00gi404aF7KEN2MH9B1C8sHG',
  'pai'
);
