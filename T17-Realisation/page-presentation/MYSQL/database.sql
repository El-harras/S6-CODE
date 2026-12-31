CREATE DATABASE IF NOT EXISTS Realisation DEFAULT CHARACTER
SET
    utf8mb4 COLLATE utf8mb4_general_ci;

USE Realisation;

CREATE TABLE
    IF NOT EXISTS options (
        choise VARCHAR(50) NOT NULL,
        icon VARCHAR(50) NOT NULL,
        type VARCHAR(50) NOT NULL,
        travail VARCHAR(250) NOT NULL
    );

CREATE TABLE
    IF NOT EXISTS etapes (
        options VARCHAR(50) NOT NULL,
        actions VARCHAR(250) NOT NULL
    );

INSERT INTO
    options (choise, icon, type, travail)
VALUES
    (
        "Budget",
        "cash-outline",
        "Budget",
        "Revenu, depenses du mois et abonnements. Le reste à depenser se met à jour à chaque saisie."
    ),
    (
        "Maison",
        "home-outline",
        "Maison",
        "Courses, objets à acheter et reparations, avec une archive pour ce qui est termine."
    ),
    (
        "Vehicule",
        "car-sport-outline",
        "Vehicule",
        "Kilometrage, entretiens à venir, assurance et vignette, avec une alerte avant l echeance."
    ),
    (
        "Sante",
        "fitness-outline",
        "Sante",
        "Medicaments et rappels, maladies suivies, medecins et hôpitaux à portee de main."
    ),
    (
        "Taches",
        "checkbox-outline",
        "Taches",
        "Rendez-vous, Taches, routine quotidienne et notes rapides dans une seule page."
    );

INSERT INTO
    etapes (option, action)
VALUES
    (
        "Creez votre compte",
        "Prenom, e-mail et mot de passe. Un code reçu par e-mail confirme ladresse."
    ),
    (
        "Choisissez vos modules",
        "Budget, maison, Vehicule, Sante. Vous pouvez en changer quand vous voulez."
    ),
    (
        "Ouvrez votre journee",
        "L accueil rassemble les priorites et un resume de chaque module actif."
    );