/*CREATE DATABASE*/ 
CREATE DATABASE IF NOT EXISTS Prototype DEFAULT CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_general_ci;

USE Prototype;

/*CREATE TABLE projets*/
CREATE TABLE
    IF NOT EXISTS projets (
        id INT AUTO_INCREMENT PRIMARY KEY,
        titre VARCHAR(50) NOT NULL,
        definition VARCHAR(250) NOT NULL,
        img VARCHAR(50) NOT NULL,
        objectif VARCHAR(50) NOT NULL,
        type VARCHAR(50) NOT NULL
    );

/*CREATE TABLE competences*/
CREATE TABLE
    IF NOT EXISTS competences (
        id INT AUTO_INCREMENT PRIMARY KEY,
        img VARCHAR(50) NOT NULL,
        alt VARCHAR(50) NOT NULL,
        longe VARCHAR(50) NOT NULL,
        role VARCHAR(50) NOT NULL
    );

/*INSERT les donne de les projets */
INSERT INTO
    projets (titre, definition, img, objectif, type)
VALUES
    (
        'LifeFlow',
        'Une application web pour organiser les Taches les rendez-vous et les activites du quotidien',
        'image_projet.png',
        'Organisation',
        'Web app'
    ),
    (
        'SPARK',
        'Application web pour organiser les Taches et suivre les sessions de concentration,afin de mieux gerer les Taches importantes.',
        'spark.png',
        'Organisation',
        'Web app'
    );

/*INSERT les donne de les competences */
INSERT INTO
    competences (img, alt, longe, role)
VALUES
    (
        'html_image.png',
        'html_image',
        'HTML',
        'Structure des pages web'
    ),
    (
        'css_image.png',
        'css_image',
        'CSS',
        'Mise en forme et design'
    ),
    (
        'javascript_image.png',
        'javascript_image',
        'JavaScript',
        'Interactivite et logique'
    ),
    (
        'php_image.png',
        'php_image',
        'PHP',
        'Developpement back-end'
    ),
    (
        'mysql_image.png',
        'mysql_image',
        'MYSQL',
        'Gestion des bases de donnees'
    );