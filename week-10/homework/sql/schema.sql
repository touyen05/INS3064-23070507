-- INS3064 Homework 10 - Contact Manager schema
-- Student: Do To Uyen (23070507)
-- Re-runnable: drops and recreates the database.

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE contact_manager;

CREATE TABLE contacts (
    id          INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    phone       VARCHAR(20)  NULL,
    group_name  VARCHAR(50)  NOT NULL DEFAULT 'General',
    notes       TEXT         NULL,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
