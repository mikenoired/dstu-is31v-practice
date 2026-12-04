CREATE DATABASE IF NOT EXISTS vetkal_web
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vetkal_web;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    login VARCHAR(30) NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(30) NULL,
    email VARCHAR(254) NULL,
    PRIMARY KEY (id),
    CONSTRAINT uq_users_login UNIQUE (login),
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    body TEXT NOT NULL,
    PRIMARY KEY (id),
    INDEX ix_posts_author (user_id)
) ENGINE=InnoDB;
