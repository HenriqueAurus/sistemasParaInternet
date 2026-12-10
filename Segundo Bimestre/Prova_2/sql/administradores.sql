USE mirabilis;
CREATE TABLE IF NOT EXISTS administradores (id INT AUTO_INCREMENT PRIMARY KEY, usuario VARCHAR(80) NOT NULL UNIQUE, senha_hash VARCHAR(255) NOT NULL) ENGINE=InnoDB;
INSERT IGNORE INTO administradores (usuario, senha_hash) VALUES ('admin', '$2y$12$sOR//Ig/FXGgu9RGo6LK3OzL4yDIq5AQnFzSaUV3IpeKsSSt8XEie');
