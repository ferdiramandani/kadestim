CREATE DATABASE IF NOT EXISTS kadestim CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kadestim;
CREATE TABLE IF NOT EXISTS users(
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('super_admin','admin','admin_event','admin_edukasi','admin_galeri','admin_pembelajaran') NOT NULL DEFAULT 'admin',
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 last_login DATETIME NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS content_items(
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 type ENUM('education','event','gallery','learning') NOT NULL,
 title VARCHAR(220) NOT NULL,
 summary TEXT NULL,
 body LONGTEXT NULL,
 status ENUM('draft','review','published','archived') NOT NULL DEFAULT 'draft',
 author_id BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_type_status(type,status),
 CONSTRAINT fk_content_author FOREIGN KEY(author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;
