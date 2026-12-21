USE iot_platform;


CREATE TABLE Locations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    adresse VARCHAR(100) NOT NULL,
    description VARCHAR(255)
);


CREATE TABLE Devices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numSerie VARCHAR(100) NOT NULL UNIQUE,
    nom VARCHAR(50) NOT NULL,
    etat VARCHAR(50) NOT NULL,
    id_Location INT NOT NULL,
    CONSTRAINT fk_location_devices
    FOREIGN KEY (id_Location) REFERENCES Locations(id)
);



CREATE TABLE Sensors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    unite VARCHAR(50) NOT NULL,
    id_Devices INT NOT NULL,
    CONSTRAINT fk_devices_sensors
    FOREIGN KEY (id_Devices) REFERENCES Devices(id)
);


CREATE TABLE Measurements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    valeur FLOAT NOT NULL,
    date DATETIME NOT NULL,
    id_Sensors INT NOT NULL,
    CONSTRAINT fk_sensors_measurements
    FOREIGN KEY (id_Sensors) REFERENCES Sensors(id)
);


CREATE TABLE Groupes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    description VARCHAR(255)
);


CREATE TABLE deviceGroup (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_Group INT NOT NULL,
    id_Device INT NOT NULL,
    CONSTRAINT fk_group_devicegroup
    FOREIGN KEY (id_Group) REFERENCES Groupes(id),
    CONSTRAINT fk_devices_devicegroup
    FOREIGN KEY (id_Device) REFERENCES Devices(id)
);



-- 1. Locations
INSERT INTO Locations (nom, adresse, description) VALUES
('Siège Casablanca', '12 Boulevard Zerktouni, Casablanca', 'Bureaux administratifs'),
('Entrepôt Tanger', 'Zone franche, Tanger', 'Stockage et chambre froide'),
('Usine Kénitra', 'Zone industrielle, Kénitra', 'Site de production'),
('Centre de données Rabat', 'Technopolis, Rabat', 'Salle des serveurs'),
('Agence Marrakech', 'Quartier Guéliz, Marrakech', 'Agence commerciale'),
('Agence Agadir', 'Quartier Talborjt, Agadir', 'Agence en cours d''ouverture');


-- 2. Devices
INSERT INTO Devices (numSerie, nom, etat, id_Location) VALUES
('DEV-001', 'Station météo toit', 'actif', 1),
('DEV-002', 'Thermostat salle A', 'actif', 1),
('DEV-003', 'Moniteur qualité air', 'actif', 1),
('DEV-004', 'Compteur électrique', 'actif', 1),
('DEV-005', 'Contrôleur chambre froide', 'actif', 2),
('DEV-006', 'Moniteur entrepôt', 'en maintenance', 2),
('DEV-007', 'Analyseur de vibrations', 'actif', 3),
('DEV-008', 'Contrôleur moteur', 'actif', 3),
('DEV-009', 'Contrôleur hydraulique', 'actif', 3),
('DEV-010', 'Contrôleur four', 'inactif', 3),
('DEV-011', 'Moniteur baie serveurs', 'actif', 4),
('DEV-012', 'Passerelle réseau', 'inactif', 5);


-- 3. Sensors
-- id_Devices correspond a Devices.id
-- Les equipements ont ete inseres dans l'ordre 1 a 12.

INSERT INTO Sensors (nom, type, unite, id_Devices) VALUES
('Température extérieure', 'température', '°C', 1),
('Humidité extérieure', 'humidité', '%', 1),
('Pression atmosphérique', 'pression', 'hPa', 1),
('Température salle A', 'température', '°C', 2),
('CO2 bureaux', 'CO2', 'ppm', 3),
('Humidité bureaux', 'humidité', '%', 3),
('Puissance consommée', 'puissance', 'kW', 4),
('Température chambre froide', 'température', '°C', 5),
('Humidité entrepôt', 'humidité', '%', 6),
('Vibration machine', 'vibration', 'mm/s', 7),
('Température moteur', 'température', '°C', 8),
('Pression circuit', 'pression', 'bar', 9),
('Température baie', 'température', '°C', 11),
('Température four', 'température', '°C', 10);


-- 4. Measurements
-- id et id_Sensors sont geres automatiquement / references numeriques.
-- Les capteurs ont ete inseres dans l'ordre 1 a 14.

INSERT INTO Measurements (valeur, date, id_Sensors) VALUES
(14.5, '2026-12-01 08:00:00', 1),
(18.0, '2026-12-01 14:00:00', 1),
(13.5, '2026-12-02 08:00:00', 1),
(17.0, '2026-12-02 14:00:00', 1),

(72.0, '2026-12-01 08:00:00', 2),
(60.0, '2026-12-01 14:00:00', 2),
(75.0, '2026-12-02 08:00:00', 2),

(1015.0, '2026-12-01 08:00:00', 3),
(1018.5, '2026-12-01 14:00:00', 3),
(1021.0, '2026-12-02 08:00:00', 3),

(23.5, '2026-12-03 09:00:00', 4),
(20.0, '2026-12-01 09:00:00', 4),
(21.5, '2026-12-02 09:00:00', 4),
(22.0, '2026-12-02 15:00:00', 4),

(450.0, '2026-12-01 08:30:00', 5),
(820.0, '2026-12-01 11:30:00', 5),
(1250.0, '2026-12-01 16:30:00', 5),
(480.0, '2026-12-02 08:30:00', 5),

(45.0, '2026-12-01 08:30:00', 6),
(48.0, '2026-12-01 11:30:00', 6),
(51.0, '2026-12-01 16:30:00', 6),

(12.5, '2026-12-01 10:00:00', 7),
(18.0, '2026-12-01 18:00:00', 7),
(14.5, '2026-12-02 10:00:00', 7),

(-18.0, '2026-12-01 06:00:00', 8),
(-15.5, '2026-12-03 06:00:00', 8),
(-19.0, '2026-12-01 18:00:00', 8),
(-17.5, '2026-12-02 06:00:00', 8),

(55.0, '2026-12-01 07:00:00', 9),
(58.5, '2026-12-02 07:00:00', 9),
(62.0, '2026-12-03 07:00:00', 9),

(2.5, '2026-12-01 09:15:00', 10),
(3.0, '2026-12-02 09:15:00', 10),
(6.5, '2026-12-03 09:15:00', 10),

(65.0, '2026-12-01 10:00:00', 11),
(88.0, '2026-12-02 16:00:00', 11),
(71.0, '2026-12-01 16:00:00', 11),
(76.0, '2026-12-02 10:00:00', 11),

(5.5, '2026-12-01 10:30:00', 12),
(6.0, '2026-12-02 10:30:00', 12),
(6.5, '2026-12-03 10:30:00', 12),

(22.0, '2026-12-01 00:00:00', 13),
(24.5, '2026-12-02 00:00:00', 13),
(27.0, '2026-12-03 00:00:00', 13);


-- 5. Groupes
INSERT INTO Groupes (nom, description) VALUES
('Surveillance climatique', 'Température, humidité et qualité de l''air'),
('Équipements critiques', 'Équipements à surveiller en priorité'),
('Production', 'Équipements de la chaîne de production'),
('Énergie', 'Suivi de la consommation électrique'),
('Projet pilote', 'Groupe réservé aux futurs tests');


-- 6. Liens equipements / groupes
-- id_Device correspond a Devices.id
-- id_Group correspond a Groupes.id

INSERT INTO deviceGroup (id_Device, id_Group) VALUES
(1, 1),
(2, 1),
(3, 1),
(5, 1),
(6, 1),
(11, 1),

(5, 2),
(8, 2),
(9, 2),
(11, 2),

(7, 3),
(8, 3),
(9, 3),
(10, 3),

(4, 4),
(8, 4);


COMMIT;