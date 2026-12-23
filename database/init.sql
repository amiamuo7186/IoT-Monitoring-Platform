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
    etat ENUM('actif','en maintenance','inactif')  NOT NULL,
    
    id_Location INT NOT NULL,
    CONSTRAINT fk_location_devices
    FOREIGN KEY (id_Location) REFERENCES Locations(id)
    ON DELETE CASCADE
);



CREATE TABLE Sensors (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    type VARCHAR(50) NOT NULL,
    unite VARCHAR(50) NOT NULL,
    id_Devices INT NOT NULL,
    CONSTRAINT fk_devices_sensors
    FOREIGN KEY (id_Devices) REFERENCES Devices(id)
    ON DELETE CASCADE
);


CREATE TABLE Measurements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    valeur FLOAT NOT NULL,
    date DATETIME NOT NULL,
    id_Sensors INT NOT NULL,
    CONSTRAINT fk_sensors_measurements
    FOREIGN KEY (id_Sensors) REFERENCES Sensors(id)
    ON DELETE CASCADE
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
    ON DELETE CASCADE
);




-- 1. Locations
INSERT INTO Locations (nom, adresse, description) VALUES
('Siege Casablanca', '12 Boulevard Zerktouni, Casablanca', 'Bureaux administratifs'),
('Entrepot Tanger', 'Zone franche, Tanger', 'Stockage et chambre froide'),
('Usine Kenitra', 'Zone industrielle, Kenitra', 'Site de production'),
('Centre de donnees Rabat', 'Technopolis, Rabat', 'Salle des serveurs'),
('Agence Marrakech', 'Quartier Gueliz, Marrakech', 'Agence commerciale'),
('Agence Agadir', 'Quartier Talborjt, Agadir', 'Agence en cours d''ouverture');


-- 2. Devices
INSERT INTO Devices (numSerie, nom, etat, id_Location) VALUES
('DEV-001', 'Station meteo toit', 'actif', 1),
('DEV-002', 'Thermostat salle A', 'actif', 1),
('DEV-003', 'Moniteur qualite air', 'actif', 1),
('DEV-004', 'Compteur electrique', 'actif', 1),
('DEV-005', 'Controleur chambre froide', 'actif', 2),
('DEV-006', 'Moniteur entrepot', 'en maintenance', 2),
('DEV-007', 'Analyseur de vibrations', 'actif', 3),
('DEV-008', 'Controleur moteur', 'actif', 3),
('DEV-009', 'Controleur hydraulique', 'actif', 3),
('DEV-010', 'Controleur four', 'inactif', 3),
('DEV-011', 'Moniteur baie serveurs', 'actif', 4),
('DEV-012', 'Passerelle reseau', 'inactif', 5);


-- 3. Sensors
INSERT INTO Sensors (nom, type, unite, id_Devices) VALUES
('Temperature exterieure', 'temperature', 'C', 1),
('Humidite exterieure', 'humidite', '%', 1),
('Pression atmospherique', 'pression', 'hPa', 1),
('Temperature salle A', 'temperature', 'C', 2),
('CO2 bureaux', 'CO2', 'ppm', 3),
('Humidite bureaux', 'humidite', '%', 3),
('Puissance consommee', 'puissance', 'kW', 4),
('Temperature chambre froide', 'temperature', 'C', 5),
('Humidite entrepot', 'humidite', '%', 6),
('Vibration machine', 'vibration', 'mm/s', 7),
('Temperature moteur', 'temperature', 'C', 8),
('Pression circuit', 'pression', 'bar', 9),
('Temperature baie', 'temperature', 'C', 11),
('Temperature four', 'temperature', 'C', 10);


-- 4. Measurements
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
('Surveillance climatique', 'Temperature, humidite et qualite de l''air'),
('Equipements critiques', 'Equipements a surveiller en priorite'),
('Production', 'Equipements de la chaine de production'),
('Energie', 'Suivi de la consommation electrique'),
('Projet pilote', 'Groupe reserve aux futurs tests');


-- 6. Liens equipements / groupes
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
