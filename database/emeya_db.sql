CREATE DATABASE IF NOT EXISTS emeya_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE emeya_db;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS contact_messages;
DROP TABLE IF EXISTS visitor_logs;
DROP TABLE IF EXISTS partners;
DROP TABLE IF EXISTS blog_posts;
DROP TABLE IF EXISTS gallery;
DROP TABLE IF EXISTS impacts;
DROP TABLE IF EXISTS activities;
DROP TABLE IF EXISTS statistics;
DROP TABLE IF EXISTS about_section;
DROP TABLE IF EXISTS hero_section;
DROP TABLE IF EXISTS site_settings;
DROP TABLE IF EXISTS admins;

CREATE TABLE admins (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    site_name VARCHAR(120) NOT NULL,
    slogan VARCHAR(180) DEFAULT NULL,
    email VARCHAR(160) DEFAULT NULL,
    phone VARCHAR(80) DEFAULT NULL,
    whatsapp VARCHAR(80) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    facebook VARCHAR(255) DEFAULT NULL,
    instagram VARCHAR(255) DEFAULT NULL,
    tiktok VARCHAR(255) DEFAULT NULL,
    linkedin VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE hero_section (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(190) NOT NULL,
    subtitle TEXT NOT NULL,
    button1_text VARCHAR(80) DEFAULT NULL,
    button1_link VARCHAR(160) DEFAULT NULL,
    button2_text VARCHAR(80) DEFAULT NULL,
    button2_link VARCHAR(160) DEFAULT NULL,
    background_image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE about_section (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(190) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE statistics (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    number VARCHAR(60) NOT NULL,
    label VARCHAR(160) NOT NULL,
    icon VARCHAR(60) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE activities (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(60) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE impacts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    icon VARCHAR(60) DEFAULT NULL,
    sort_order INT NOT NULL DEFAULT 0,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE gallery (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(160) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE blog_posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(190) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    excerpt TEXT NOT NULL,
    content LONGTEXT NOT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    published_at DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE partners (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(160) NOT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    website VARCHAR(255) DEFAULT NULL,
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE contact_messages (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(160) NOT NULL,
    phone VARCHAR(80) DEFAULT NULL,
    subject VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('unread', 'read') NOT NULL DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE visitor_logs (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_hash CHAR(64) NOT NULL,
    ip_hash CHAR(64) DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    page_url VARCHAR(255) DEFAULT NULL,
    visited_at DATETIME NOT NULL,
    INDEX idx_visited_at (visited_at),
    INDEX idx_session_hash (session_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO admins (username, password) VALUES
('admin', '$2y$10$kmN08zF43WDOFzo1VDLE0O2OFFAXq7rG2YM31oRSstJCukXv9dudm');

INSERT INTO site_settings (site_name, slogan, email, phone, whatsapp, address, facebook, instagram, tiktok, linkedin) VALUES
('EMEYA', 'Cultiver l’avenir autrement.', 'contact@silusangana.group', '+243 000 000 000', '+243000000000', 'Goma – Mugunga / Lac-Vert', '#', '#', '#', '#');

INSERT INTO hero_section (title, subtitle, button1_text, button1_link, button2_text, button2_link, background_image) VALUES
('Cultiver l’avenir autrement.', 'EMEYA accompagne les jeunes et les femmes à travers une agriculture intelligente, moderne et rentable à Goma.', 'Découvrir le projet', '#apropos', 'Nous contacter', '#contact', 'assets/images/hero-emeya.svg');

INSERT INTO about_section (title, content, image) VALUES
('À propos du projet EMEYA', 'EMEYA est un projet d’agriculture intelligente qui vise à améliorer les conditions de vie des jeunes et des femmes grâce à la formation pratique, l’agriculture sous serre, l’entrepreneuriat agricole et la commercialisation des produits agricoles.', 'assets/images/about-emeya.svg');

INSERT INTO statistics (number, label, icon, sort_order, status) VALUES
('30', 'bénéficiaires formés', 'groups', 1, 'active'),
('2', 'serres agricoles', 'psychiatry', 2, 'active'),
('3 mois', 'de phase pilote', 'calendar_month', 3, 'active'),
('3', 'cycles de production/an', 'autorenew', 4, 'active');

INSERT INTO activities (title, description, icon, sort_order, status) VALUES
('Agriculture sous serre', 'Production contrôlée pour améliorer la qualité, réduire les pertes et augmenter la rentabilité.', 'psychiatry', 1, 'active'),
('Agriculture à ciel ouvert', 'Mise en culture durable des espaces disponibles avec des pratiques adaptées au contexte local.', 'agriculture', 2, 'active'),
('Formation pratique', 'Apprentissage sur le terrain pour les jeunes et les femmes, de la pépinière à la récolte.', 'school', 3, 'active'),
('Accompagnement entrepreneurial', 'Appui aux bénéficiaires pour structurer des activités agricoles viables et génératrices de revenus.', 'handshake', 4, 'active'),
('Commercialisation agricole', 'Organisation des circuits de vente pour connecter production locale et demande du marché.', 'storefront', 5, 'active'),
('Suivi technique', 'Encadrement régulier pour garantir la progression, la qualité et la pérennité des activités.', 'engineering', 6, 'active'),
('Irrigation intelligente', 'Gestion raisonnée de l’eau pour soutenir la productivité et limiter le gaspillage.', 'water_drop', 7, 'active');

INSERT INTO impacts (title, description, icon, sort_order, status) VALUES
('Autonomisation des jeunes', 'Des compétences pratiques pour transformer l’agriculture en opportunité professionnelle.', 'diversity_3', 1, 'active'),
('Inclusion des femmes', 'Une participation active des femmes dans la production, la gestion et la commercialisation.', 'woman', 2, 'active'),
('Sécurité alimentaire', 'Une production locale plus régulière pour soutenir les ménages et les marchés de proximité.', 'restaurant', 3, 'active'),
('Revenus durables', 'Des cycles de production structurés pour améliorer les revenus des bénéficiaires.', 'payments', 4, 'active'),
('Agriculture moderne', 'Des méthodes intelligentes, économes et adaptées à une nouvelle génération agricole.', 'smart_toy', 5, 'active');

INSERT INTO gallery (title, description, image, status) VALUES
('Serres agricoles', 'Un environnement de production contrôlé pour des cultures plus régulières.', 'assets/images/gallery-serre.svg', 'active'),
('Formation pratique', 'Des sessions terrain pour apprendre par la pratique et renforcer les compétences.', 'assets/images/gallery-formation.svg', 'active'),
('Production durable', 'Des cycles agricoles organisés pour soutenir les revenus et la sécurité alimentaire.', 'assets/images/gallery-production.svg', 'active');

INSERT INTO blog_posts (title, slug, excerpt, content, image, status, published_at) VALUES
('Pourquoi l’agriculture sous serre change la donne à Mugunga', 'agriculture-sous-serre-mugunga', 'La serre permet de mieux contrôler l’eau, la qualité et les cycles de production au bénéfice des communautés locales.', 'À Mugunga / Lac-Vert, l’agriculture sous serre offre une réponse concrète aux défis de productivité et de régularité. Elle permet de protéger les cultures, de mieux gérer l’irrigation et de créer un cadre d’apprentissage pratique pour les jeunes et les femmes accompagnés par EMEYA.\n\nCette approche soutient une agriculture moderne, rentable et adaptée au contexte local.', 'assets/images/gallery-serre.svg', 'active', CURDATE()),
('Former pour produire autrement', 'former-pour-produire-autrement', 'EMEYA mise sur la pratique pour transformer la formation agricole en compétences directement utiles.', 'La formation pratique est au cœur du modèle EMEYA. Les bénéficiaires apprennent sur le terrain, observent les cycles de production et développent des réflexes techniques qui favorisent l’autonomie.\n\nL’objectif est simple : faire de l’agriculture une opportunité professionnelle crédible, structurée et durable.', 'assets/images/gallery-formation.svg', 'active', CURDATE()),
('Des revenus durables grâce aux cycles de production', 'revenus-durables-cycles-production', 'Une production organisée peut renforcer les revenus, la sécurité alimentaire et la confiance des bénéficiaires.', 'En structurant les cycles de production, EMEYA aide les bénéficiaires à planifier, vendre et réinvestir. Cette logique réduit l’improvisation et encourage une vision entrepreneuriale de l’agriculture.\n\nChaque cycle devient une occasion de produire, d’apprendre et d’améliorer les résultats.', 'assets/images/gallery-production.svg', 'active', CURDATE());

INSERT INTO partners (name, logo, website, status) VALUES
('SILUSANGANA', 'assets/images/partner-silusangana.svg', 'https://silusangana.group', 'active'),
('AVEC SOWETO', 'assets/images/partner-avec.svg', '#', 'active'),
('EYAP', 'assets/images/partner-eyap.svg', '#', 'active'),
('Partenaires locaux', 'assets/images/partner-local.svg', '#', 'active');
