-- Créer la base de données si elle n'existe pas déjà
CREATE DATABASE IF NOT EXISTS guideme;
USE guideme;

-- Table: Destinations
CREATE TABLE IF NOT EXISTS Destinations (
    ID INT PRIMARY KEY,
    Nom VARCHAR(255) NOT NULL,
    Type ENUM('Naturelle', 'Culturelle') NOT NULL,
    Categorie VARCHAR(255),
    Details TEXT,
    Budget_Estimatif DECIMAL(10,2),
    Adresse VARCHAR(255),
    Profil VARCHAR(255),
    Heure_ouverture TIME,
    Heure_fermeture TIME
);

-- Table: Mois
CREATE TABLE IF NOT EXISTS Mois (
    ID INT PRIMARY KEY,
    Nom VARCHAR(255) NOT NULL
);

-- Table: Periodes_visite
CREATE TABLE IF NOT EXISTS Periodes_visite (
    ID INT PRIMARY KEY,
    ID_mois INT,
    ID_destination INT,
    FOREIGN KEY (ID_mois) REFERENCES Mois(ID),
    FOREIGN KEY (ID_destination) REFERENCES Destinations(ID)
);

-- Table: Partenaires
CREATE TABLE IF NOT EXISTS Partenaires (
    ID_Partenaire INT PRIMARY KEY,
    Nom VARCHAR(255) NOT NULL,
    Tel VARCHAR(15),
    Mail VARCHAR(255),
    Activites_partenaire TEXT
);

-- Table: Partenaires_Destinations
CREATE TABLE IF NOT EXISTS Partenaires_Destinations (
    ID INT PRIMARY KEY,
    ID_partenaire INT,
    ID_Destination INT,
    FOREIGN KEY (ID_partenaire) REFERENCES Partenaires(ID_Partenaire),
    FOREIGN KEY (ID_Destination) REFERENCES Destinations(ID)
);

-- Table: Images
CREATE TABLE IF NOT EXISTS Images (
    ID INT PRIMARY KEY,
    url VARCHAR(255) NOT NULL,
    ID_destinations INT,
    ID_Partenaire INT,
    FOREIGN KEY (ID_destinations) REFERENCES Destinations(ID),
    FOREIGN KEY (ID_Partenaire) REFERENCES Partenaires(ID_Partenaire)
);

-- Table: Reservations
CREATE TABLE IF NOT EXISTS Reservations (
    ID INT PRIMARY KEY,
    ID_Destination INT,
    ID_Partenaire INT,
    Nom VARCHAR(255) NOT NULL,
    Prenom VARCHAR(255) NOT NULL,
    Email VARCHAR(255),
    Telephone VARCHAR(15),
    Formule VARCHAR(255),
    Date_Reservation DATE,
    Date_Visite DATE,
    FOREIGN KEY (ID_Destination) REFERENCES Destinations(ID),
    FOREIGN KEY (ID_Partenaire) REFERENCES Partenaires(ID_Partenaire)
);