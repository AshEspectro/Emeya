USE emeya_db;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS blog_posts (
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

INSERT INTO blog_posts (title, slug, excerpt, content, image, status, published_at)
SELECT 'Pourquoi l’agriculture sous serre change la donne à Mugunga',
       'agriculture-sous-serre-mugunga',
       'La serre permet de mieux contrôler l’eau, la qualité et les cycles de production au bénéfice des communautés locales.',
       'À Mugunga / Lac-Vert, l’agriculture sous serre offre une réponse concrète aux défis de productivité et de régularité. Elle permet de protéger les cultures, de mieux gérer l’irrigation et de créer un cadre d’apprentissage pratique pour les jeunes et les femmes accompagnés par EMEYA.\n\nCette approche soutient une agriculture moderne, rentable et adaptée au contexte local.',
       'assets/images/gallery-serre.svg',
       'active',
       CURDATE()
WHERE NOT EXISTS (SELECT 1 FROM blog_posts WHERE slug = 'agriculture-sous-serre-mugunga');

INSERT INTO blog_posts (title, slug, excerpt, content, image, status, published_at)
SELECT 'Former pour produire autrement',
       'former-pour-produire-autrement',
       'EMEYA mise sur la pratique pour transformer la formation agricole en compétences directement utiles.',
       'La formation pratique est au cœur du modèle EMEYA. Les bénéficiaires apprennent sur le terrain, observent les cycles de production et développent des réflexes techniques qui favorisent l’autonomie.\n\nL’objectif est simple : faire de l’agriculture une opportunité professionnelle crédible, structurée et durable.',
       'assets/images/gallery-formation.svg',
       'active',
       CURDATE()
WHERE NOT EXISTS (SELECT 1 FROM blog_posts WHERE slug = 'former-pour-produire-autrement');

INSERT INTO blog_posts (title, slug, excerpt, content, image, status, published_at)
SELECT 'Des revenus durables grâce aux cycles de production',
       'revenus-durables-cycles-production',
       'Une production organisée peut renforcer les revenus, la sécurité alimentaire et la confiance des bénéficiaires.',
       'En structurant les cycles de production, EMEYA aide les bénéficiaires à planifier, vendre et réinvestir. Cette logique réduit l’improvisation et encourage une vision entrepreneuriale de l’agriculture.\n\nChaque cycle devient une occasion de produire, d’apprendre et d’améliorer les résultats.',
       'assets/images/gallery-production.svg',
       'active',
       CURDATE()
WHERE NOT EXISTS (SELECT 1 FROM blog_posts WHERE slug = 'revenus-durables-cycles-production');
