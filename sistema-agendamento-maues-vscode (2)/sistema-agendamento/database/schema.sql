CREATE DATABASE IF NOT EXISTS agenda_esportiva CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agenda_esportiva;
CREATE TABLE usuarios (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 senha VARCHAR(255) NOT NULL,
 tipo ENUM('cidadao','administrador') NOT NULL DEFAULT 'cidadao',
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE espacos (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(150) NOT NULL,
 categoria VARCHAR(50) NOT NULL,
 descricao TEXT NULL,
 localizacao VARCHAR(255) NOT NULL,
 capacidade INT UNSIGNED NOT NULL DEFAULT 0,
 hora_abertura TIME NOT NULL,
 hora_fechamento TIME NOT NULL,
 ativo TINYINT(1) NOT NULL DEFAULT 1,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE reservas (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id BIGINT UNSIGNED NOT NULL,
 espaco_id BIGINT UNSIGNED NOT NULL,
 data_reserva DATE NOT NULL,
 hora_inicio TIME NOT NULL,
 hora_fim TIME NOT NULL,
 finalidade VARCHAR(500) NOT NULL,
 status ENUM('pendente','aprovada','recusada','cancelada') NOT NULL DEFAULT 'pendente',
 justificativa VARCHAR(500) NULL,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 atualizado_em TIMESTAMP NULL DEFAULT NULL,
 CONSTRAINT fk_reserva_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
 CONSTRAINT fk_reserva_espaco FOREIGN KEY(espaco_id) REFERENCES espacos(id),
 INDEX idx_reserva_espaco_data_status (espaco_id,data_reserva,status),
 INDEX idx_reserva_usuario (usuario_id)
) ENGINE=InnoDB;
CREATE TABLE indisponibilidades (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 espaco_id BIGINT UNSIGNED NOT NULL,
 data_inicio DATE NOT NULL,
 data_fim DATE NOT NULL,
 hora_inicio TIME NULL,
 hora_fim TIME NULL,
 motivo VARCHAR(255) NOT NULL,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_indisp_espaco FOREIGN KEY(espaco_id) REFERENCES espacos(id),
 INDEX idx_indisp_periodo (espaco_id,data_inicio,data_fim)
) ENGINE=InnoDB;
CREATE TABLE notificacoes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id BIGINT UNSIGNED NOT NULL,
 titulo VARCHAR(150) NOT NULL,
 mensagem TEXT NOT NULL,
 lida TINYINT(1) NOT NULL DEFAULT 0,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_notificacao_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id),
 INDEX idx_notificacao_usuario (usuario_id,criado_em)
) ENGINE=InnoDB;
CREATE TABLE historico_operacoes (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 usuario_id BIGINT UNSIGNED NULL,
 entidade VARCHAR(80) NOT NULL,
 entidade_id BIGINT UNSIGNED NULL,
 acao VARCHAR(80) NOT NULL,
 detalhes JSON NULL,
 criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_historico_usuario FOREIGN KEY(usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;
-- Dados demonstrativos: espaços fictícios para testar a aplicação. Substitua por dados confirmados pela administração municipal.
INSERT INTO espacos (nome,categoria,descricao,localizacao,capacidade,hora_abertura,hora_fechamento) VALUES
('Quadra Poliesportiva Municipal','Quadra','Espaço para práticas esportivas coletivas.','Maués - AM',30,'07:00','22:00'),
('Campo Comunitário','Campo','Campo destinado a partidas e atividades comunitárias.','Maués - AM',40,'07:00','20:00'),
('Ginásio Esportivo','Ginásio','Espaço coberto para eventos e modalidades esportivas.','Maués - AM',100,'08:00','22:00');
