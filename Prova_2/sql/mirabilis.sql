CREATE DATABASE IF NOT EXISTS mirabilis CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mirabilis;


CREATE TABLE IF NOT EXISTS especialidades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(60) NOT NULL UNIQUE,
  exige_maquiagem TINYINT(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS artistas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  nome_artistico VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  especialidade_id INT NOT NULL,
  nivel ENUM('Aprendiz','Performer','Mestre') NOT NULL DEFAULT 'Aprendiz',
  maquiagem ENUM('nenhuma','branca','preta') NOT NULL DEFAULT 'nenhuma',
  status ENUM('Ativo','Inativo') NOT NULL DEFAULT 'Ativo',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (especialidade_id) REFERENCES especialidades(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT IGNORE INTO especialidades (id, nome, exige_maquiagem) VALUES
(1,'Mágica de Rua',0),(2,'Mímica',0),(4,'Marionetismo',0),(5,'Estátua Viva',0),(6,'Palhaçaria',0);

INSERT IGNORE INTO artistas (nome,nome_artistico,email,especialidade_id,nivel,maquiagem,status) VALUES
('Lucas Prado','Mestre Vanish','vanish@mirabilis.edu',1,'Mestre','nenhuma','Ativo'),
('Marina Costa','Pierrot Noir','marina@mirabilis.edu',2,'Performer','preta','Ativo'),
('Caio Mendes','Silêncio Branco','caio@mirabilis.edu',2,'Aprendiz','branca','Ativo'),
('Ana Duarte','Fênix das Moedas','ana@mirabilis.edu',1,'Performer','nenhuma','Ativo'),
('Bia Santos','Dona Voz','bia@mirabilis.edu',4,'Performer','nenhuma','Ativo'),
('Téo Alves','Monumento Dourado','teo@mirabilis.edu',5,'Aprendiz','branca','Inativo'),
('Paula Rocha','Zazá','paula@mirabilis.edu',6,'Performer','nenhuma','Ativo'),
('Davi Nunes','Carta na Manga','davi@mirabilis.edu',1,'Aprendiz','nenhuma','Ativo'),
('Lia Ferraz','Espelho Mudo','lia@mirabilis.edu',2,'Aprendiz','branca','Ativo'),
('Nina Vaz','Estátua da Praça','nina@mirabilis.edu',5,'Performer','preta','Ativo');

USE mirabilis;
CREATE TABLE IF NOT EXISTS administradores (id INT AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(80) NOT NULL UNIQUE, senha_hash VARCHAR(255) NOT NULL) ENGINE=InnoDB;
INSERT IGNORE INTO administradores (usuario, senha_hash) VALUES ('admin', '$2y$12$sOR//Ig/FXGgu9RGo6LK3OzL4yDIq5AQnFzSaUV3IpeKsSSt8XEie');
