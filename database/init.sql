USE iot_platform;
create table location(
id_location int not null primary key auto_increment,
name varchar(70),
address varchar(70),
description text
);
create table Device ( 
id_device int not null auto_increment primary key,
name varchar(120), 
etat enum('en ligne','hors ligne','en maintenance'),
serie varchar(50) unique, 
id_loct int,
foreign key(id_loct) REFERENCES location(id_location)  ON DELETE CASCADE
);
create table capteur(
id_capteur int not null auto_increment primary key,
name varchar(20),
type enum('Capteur de température','Capteur de humidité', 'Capteur de mouvement', 'Capteur de pression','Capteur de luminosité'),
id_dev int,
foreign key(id_dev) REFERENCES Device(id_device) ON DELETE CASCADE
);

create table Measurements(
id_mes int not null auto_increment primary key,
valeur_mesure decimal(10,2) ,
date_heure DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
id_cpt int,
foreign key(id_cpt) REFERENCES capteur(id_capteur) ON DELETE CASCADE
);

create table Groupes(
id_grp int not null auto_increment primary key,
name varchar(120),
description varchar(200)
);


create table groupetodevice(
id_seconddevice  int,
id_secondgrps  int,
foreign key (id_seconddevice) references Device(id_device) ON DELETE CASCADE, 
foreign key (id_secondgrps) references Groupes(id_grp) ON DELETE CASCADE
);







INSERT INTO location (name, address, description) VALUES
('YouCode Safi', 'Safi, Morocco', 'Ecole de programmation'),
('Maison', 'Casablanca, Morocco', 'Maison intelligente'),
('Bureau', 'Rabat, Morocco', 'Bureau professionnel');



INSERT INTO Device (name, etat, serie, id_loct) VALUES
('Device-A1', 'en ligne', 'SN-1001', 1),
('Device-A2', 'hors ligne', 'SN-1002', 1),
('Device-B1', 'en maintenance', 'SN-2001', 2),
('Device-B2', 'en ligne', 'SN-2002', 2),
('Device-C1', 'en ligne', 'SN-3001', 3);


INSERT INTO capteur (name, type, id_dev) VALUES
('Temp-A1', 'Capteur de température', 1),
('Hum-A1', 'Capteur de humidité', 1),
('Mouv-A1', 'Capteur de mouvement', 1),

('Temp-A2', 'Capteur de température', 2),
('Hum-B1', 'Capteur de humidité', 3),
('Press-B2', 'Capteur de pression', 4),
('Lum-C1', 'Capteur de luminosité', 5);


INSERT INTO Measurements (valeur_mesure, id_cpt) VALUES
(25.50, 1),
(26.20, 1),
(24.80, 1),

(60.50, 2),
(65.20, 2),

(1.00, 3),
(0.00, 3),

(28.50, 4),
(55.30, 5),
(1013.25, 6),
(450.50, 7);


INSERT INTO Groupes (name, description) VALUES
('Groupe Temperature', 'Tous les appareils de temperature'),
('Groupe Securite', 'Appareils de surveillance'),
('Groupe Smart Home', 'Gestion intelligente de la maison');


INSERT INTO groupetodevice (id_seconddevice, id_secondgrps) VALUES
(1, 1),
(2, 1),
(1, 2),
(3, 2),
(4, 3),
(5, 3);

-- create tables ...