USE emeya_db;
SET NAMES utf8mb4;

UPDATE site_settings
SET slogan = 'Cultiver l’avenir autrement.',
    address = 'Goma – Mugunga / Lac-Vert'
WHERE id = 1;

UPDATE hero_section
SET title = 'Cultiver l’avenir autrement.',
    subtitle = 'EMEYA accompagne les jeunes et les femmes à travers une agriculture intelligente, moderne et rentable à Goma.',
    button1_text = 'Découvrir le projet'
WHERE id = 1;

UPDATE about_section
SET title = 'À propos du projet EMEYA',
    content = 'EMEYA est un projet d’agriculture intelligente qui vise à améliorer les conditions de vie des jeunes et des femmes grâce à la formation pratique, l’agriculture sous serre, l’entrepreneuriat agricole et la commercialisation des produits agricoles.'
WHERE id = 1;

UPDATE statistics SET label = 'bénéficiaires formés' WHERE id = 1;
UPDATE statistics SET icon = 'groups' WHERE id = 1;
UPDATE statistics SET icon = 'psychiatry' WHERE id = 2;
UPDATE statistics SET icon = 'calendar_month' WHERE id = 3;
UPDATE statistics SET icon = 'autorenew' WHERE id = 4;

UPDATE activities SET icon = 'psychiatry', description = 'Production contrôlée pour améliorer la qualité, réduire les pertes et augmenter la rentabilité.' WHERE id = 1;
UPDATE activities SET icon = 'agriculture', title = 'Agriculture à ciel ouvert', description = 'Mise en culture durable des espaces disponibles avec des pratiques adaptées au contexte local.' WHERE id = 2;
UPDATE activities SET icon = 'school', description = 'Apprentissage sur le terrain pour les jeunes et les femmes, de la pépinière à la récolte.' WHERE id = 3;
UPDATE activities SET icon = 'handshake', description = 'Appui aux bénéficiaires pour structurer des activités agricoles viables et génératrices de revenus.' WHERE id = 4;
UPDATE activities SET icon = 'storefront', description = 'Organisation des circuits de vente pour connecter production locale et demande du marché.' WHERE id = 5;
UPDATE activities SET icon = 'engineering', description = 'Encadrement régulier pour garantir la progression, la qualité et la pérennité des activités.' WHERE id = 6;
UPDATE activities SET icon = 'water_drop', description = 'Gestion raisonnée de l’eau pour soutenir la productivité et limiter le gaspillage.' WHERE id = 7;

UPDATE impacts SET icon = 'diversity_3', title = 'Autonomisation des jeunes', description = 'Des compétences pratiques pour transformer l’agriculture en opportunité professionnelle.' WHERE id = 1;
UPDATE impacts SET icon = 'woman', title = 'Inclusion des femmes', description = 'Une participation active des femmes dans la production, la gestion et la commercialisation.' WHERE id = 2;
UPDATE impacts SET icon = 'restaurant', title = 'Sécurité alimentaire', description = 'Une production locale plus régulière pour soutenir les ménages et les marchés de proximité.' WHERE id = 3;
UPDATE impacts SET icon = 'payments', title = 'Revenus durables', description = 'Des cycles de production structurés pour améliorer les revenus des bénéficiaires.' WHERE id = 4;
UPDATE impacts SET icon = 'smart_toy', title = 'Agriculture moderne', description = 'Des méthodes intelligentes, économes et adaptées à une nouvelle génération agricole.' WHERE id = 5;

UPDATE gallery SET title = 'Serres agricoles', description = 'Un environnement de production contrôlé pour des cultures plus régulières.' WHERE id = 1;
UPDATE gallery SET title = 'Formation pratique', description = 'Des sessions terrain pour apprendre par la pratique et renforcer les compétences.' WHERE id = 2;
UPDATE gallery SET title = 'Production durable', description = 'Des cycles agricoles organisés pour soutenir les revenus et la sécurité alimentaire.' WHERE id = 3;
