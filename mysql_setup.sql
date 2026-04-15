-- mysql_setup.sql
-- Run this once to set up the database and table

CREATE DATABASE IF NOT EXISTS guvi_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE guvi_app;

CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    password   VARCHAR(255)  NOT NULL,
    created_at TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);
