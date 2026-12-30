CREATE DATABASE IF NOT EXISTS nepal_tax_calculator CHARACTER
SET
    utf8mb4;

USE nepal_tax_calculator;

CREATE TABLE
    IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(254) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role ENUM ('citizen', 'admin') NOT NULL DEFAULT 'citizen',
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE
    IF NOT EXISTS tax_slabs (
        fiscal_year VARCHAR(12) NOT NULL,
        band_order TINYINT UNSIGNED NOT NULL,
        upper_income DECIMAL(15, 2) NULL,
        rate DECIMAL(8, 6) NOT NULL,
        PRIMARY KEY (fiscal_year, band_order)
    );

INSERT IGNORE INTO tax_slabs (fiscal_year, band_order, upper_income, rate)
VALUES
    ('2083/84', 1, 1000000, 0.010000),
    ('2083/84', 2, 1500000, 0.100000),
    ('2083/84', 3, 2500000, 0.200000),
    ('2083/84', 4, 4000000, 0.270000),
    ('2083/84', 5, NULL, 0.290000);

CREATE TABLE
    IF NOT EXISTS calculations (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        calculator ENUM ('income', 'vat', 'business') NOT NULL,
        fiscal_year VARCHAR(12) NOT NULL,
        result_text TEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
    );