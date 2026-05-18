# EMEYA

Site vitrine dynamique en PHP 8+, MySQL/MariaDB, HTML, CSS et JavaScript vanilla pour le projet EMEYA.

## Installation locale avec Laragon

1. Copiez le dossier `emeya` dans le dossier `www` de Laragon.
2. Démarrez Apache ou Nginx, puis MySQL depuis Laragon.
3. Créez la base de données `emeya_db`.
4. Importez le fichier `database/emeya_db.sql` dans MySQL.
5. Vérifiez les identifiants dans `config/database.php`.
6. Ouvrez le site local : `http://emeya.test`
7. Ouvrez l’administration : `http://emeya.test/admin/login`

## Production

URL prévue : `https://emeya.silusangana.group`

Après déploiement, importez la base de données, configurez les accès MySQL dans `config/database.php`, puis vérifiez que la réécriture d’URL Apache est activée.

## Compte administrateur par défaut

- Nom d’utilisateur : `admin`
- Mot de passe : `admin123`

Changez ce mot de passe immédiatement après l’installation. Vous pouvez créer un nouveau hash avec `password_hash()` puis mettre à jour la colonne `password` dans la table `admins`.

## Fonctionnalités

- Landing page en français avec contenu dynamique.
- Navigation responsive et URLs propres sans extension `.php`.
- Gestion du hero, de la section à propos, des statistiques, activités, impacts, galerie, partenaires, messages et réglages.
- Gestion du blog avec articles dynamiques et pages individuelles.
- Connexion admin avec sessions, `password_hash`, `password_verify` et protection CSRF.
- Requêtes PDO préparées.
- Validation des images téléversées avec taille maximale de 2 Mo.
- Blocage de l’exécution PHP dans `assets/uploads`.

## URLs utiles

- Site : `http://emeya.test`
- Admin : `http://emeya.test/admin/login`
- Tableau de bord : `http://emeya.test/admin/dashboard`
- Galerie : `http://emeya.test/admin/gallery`
- Blog : `http://emeya.test/admin/blog`
- Réglages : `http://emeya.test/admin/settings`
