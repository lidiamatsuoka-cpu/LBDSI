-- Primeiro Passo / Controle - schema do MVP
-- Cria banco e tabelas necessárias para login, crianças, atividades, micro-passos e histórico de conclusão.

CREATE DATABASE IF NOT EXISTS controle
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE controle;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS registros_conclusao_atividade;
DROP TABLE IF EXISTS micro_passos;
DROP TABLE IF EXISTS atividades;
DROP TABLE IF EXISTS criancas;
DROP TABLE IF EXISTS usuarios;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  telefone VARCHAR(20) NULL DEFAULT NULL,
  senha_hash VARCHAR(255) NOT NULL,
  papel ENUM('pai', 'terapeuta') NOT NULL DEFAULT 'pai',
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  primeiro_acesso TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_usuarios_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE criancas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  nome VARCHAR(120) NOT NULL,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_criancas_usuario (usuario_id),
  CONSTRAINT fk_criancas_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE atividades (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  crianca_id INT UNSIGNED NOT NULL,
  titulo VARCHAR(150) NOT NULL,
  icone VARCHAR(16) NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  concluida TINYINT(1) NOT NULL DEFAULT 0,
  passo_atual_id INT UNSIGNED NULL DEFAULT NULL,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_atividades_crianca_ordem (crianca_id, ordem),
  KEY idx_atividades_crianca (crianca_id),
  KEY idx_atividades_crianca_ordem (crianca_id, ordem, id),
  CONSTRAINT fk_atividades_crianca
    FOREIGN KEY (crianca_id) REFERENCES criancas (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE micro_passos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  atividade_id INT UNSIGNED NOT NULL,
  ordem INT NOT NULL DEFAULT 0,
  texto VARCHAR(255) NOT NULL,
  duracao_segundos INT NOT NULL,
  concluido TINYINT(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  UNIQUE KEY uk_micro_passos_atividade_ordem (atividade_id, ordem),
  KEY idx_micro_passos_atividade (atividade_id),
  KEY idx_micro_passos_atividade_ordem (atividade_id, ordem, id),
  CONSTRAINT fk_micro_passos_atividade
    FOREIGN KEY (atividade_id) REFERENCES atividades (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT ck_micro_passos_duracao
    CHECK (duracao_segundos >= 1 AND duracao_segundos <= 3600)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Referência circular: atividade aponta para o passo atual (0..1).
ALTER TABLE atividades
  ADD CONSTRAINT fk_atividades_passo_atual
    FOREIGN KEY (passo_atual_id) REFERENCES micro_passos (id)
    ON DELETE SET NULL
    ON UPDATE CASCADE;

CREATE TABLE registros_conclusao_atividade (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  atividade_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  concluida_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_registros_atividade_data (atividade_id, concluida_em),
  KEY idx_registros_usuario (usuario_id),
  CONSTRAINT fk_registros_atividade
    FOREIGN KEY (atividade_id) REFERENCES atividades (id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,
  CONSTRAINT fk_registros_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuário padrão (senha: Contr013)
INSERT INTO usuarios (nome, email, senha_hash, papel)
VALUES (
  'Administrador',
  'admin@controle.com.br',
  '$2y$10$2.wGEIsL9FIgXIGpAqSkrelQJ5f2o00gi404aF7KEN2MH9B1C8sHG',
  'pai'
);

