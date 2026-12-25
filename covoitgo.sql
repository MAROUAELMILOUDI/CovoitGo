CREATE DATABASE covoitgo_db;
SHOW DATABASES;

--je vais créer les quatre tables et leurs relations conformément à mon ERD.
USE covoitgo_db;
CREATE TABLE users(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(20) NOT NULL,
    email VARCHAR(50) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(50) NOT NULL UNIQUE
);

CREATE TABLE trips(
    id INT AUTO_INCREMENT PRIMARY KEY,
    departure_city VARCHAR(10) NOT NULL,
    arrival_city VARCHAR(10) NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    available_seats INT NOT NULL,
    driver_id INT NOT NULL,
    FOREIGN KEY (driver_id) REFERENCES users(id)
);

CREATE TABLE reservations(
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    trip_id INT NOT NULL,
    seats INT NOT NULL,
    status ENUM('en_attente','confirmée','refusée','annulée','terminée') NOT NULL DEFAULT 'en_attente',
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (trip_id) REFERENCES trips(id)
);

CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rating DECIMAL(3,2) CHECK (rating BETWEEN 0 AND 5),
    comment TEXT,
    reservation_id INT NOT NULL UNIQUE,
    FOREIGN KEY (reservation_id) REFERENCES reservations(id)
);

SHOW TABLES;

--je vais insérer des données de test
USE covoitgo_db;
INSERT INTO users(name, email, phone, password)
VALUES
('Maroua', 'maroua@gmail.com', '0612345678', 'pass123'),
('Youssef', 'youssef@gmail.com', '0623456789', 'pass456'),
('Salma', 'salma@gmail.com', '0634567890', 'pass789'),
('Omar', 'omar@gmail.com', '0645678901', 'omar123'),
('Aya', 'aya@gmail.com', '0656789012', 'aya123'),
('Hamza', 'hamza@gmail.com', '0667890123', 'hamza123'),
('Sara', 'sara@gmail.com', '0678901234', 'sara123'),
('Mehdi', 'mehdi@gmail.com', '0689012345', 'mehdi123'),
('Imane', 'imane@gmail.com', '0690123456', 'imane123'),
('Anas', 'anas@gmail.com', '0601234567', 'anas123'),
('Kawtar', 'kawtar@gmail.com', '0611122233', 'kawtar123'),
('Bilal', 'bilal@gmail.com', '0622233344', 'bilal123'),
('Nour', 'nour@gmail.com', '0633344455', 'nour123'),
('Rania', 'rania@gmail.com', '0644455566', 'rania123'),
('Adam', 'adam@gmail.com', '0655566677', 'adam123');

INSERT INTO trips (departure_city, arrival_city, date, time, price, available_seats, driver_id)
VALUES
('Casa', 'Rabat', '2026-12-23', '08:00:00', 50.00, 3, 1),
('Rabat', 'Casa', '2026-12-23', '17:30:00', 45.00, 2, 2),
('Casa', 'Marrakech', '2026-12-24', '07:00:00', 120.00, 4, 4),
('Fes', 'Casa', '2026-12-24', '09:30:00', 100.00, 3, 6),
('Tanger', 'Rabat', '2026-12-25', '10:00:00', 90.00, 2, 8),
('Casa', 'El Jadida', '2026-12-25', '14:00:00', 40.00, 3, 10),
('Marrakech', 'Agadir', '2026-12-26', '08:30:00', 80.00, 4, 11),
('Rabat', 'Fes', '2026-12-26', '11:00:00', 85.00, 3, 12),
('Casa', 'Tanger', '2026-12-27', '06:30:00', 150.00, 4, 13),
('Agadir', 'Casa', '2026-12-27', '13:00:00', 130.00, 2, 14),
('Fes', 'Meknes', '2026-12-28', '09:00:00', 35.00, 3, 15),
('Rabat', 'Casa', '2026-12-29', '16:00:00', 50.00, 2, 1);

INSERT INTO reservations (user_id, trip_id, seats, status)
VALUES
(3, 1, 1, 'confirmée'),
(4, 1, 1, 'confirmée'),
(5, 1, 1, 'en_attente'),
(1, 2, 1, 'confirmée'),
(3, 3, 2, 'confirmée'),
(5, 3, 1, 'en_attente'),
(7, 4, 1, 'refusée'),
(9, 4, 2, 'confirmée'),
(2, 5, 1, 'confirmée'),
(3, 5, 1, 'annulée'),
(4, 6, 2, 'confirmée'),
(6, 6, 1, 'terminée'),
(8, 7, 2, 'confirmée'),
(9, 7, 1, 'terminée'),
(10, 8, 1, 'confirmée'),
(11, 8, 2, 'en_attente'),
(12, 9, 1, 'terminée'),
(14, 10, 1, 'confirmée'),
(15, 11, 2, 'terminée'),
(2, 12, 1, 'en_attente');

INSERT INTO reviews(rating, comment, reservation_id)
VALUES
(5.00, 'Excellent trajet, chauffeur très professionnel.', 12),
(4.50, 'Très bonne expérience, je recommande.', 14),
(4.00, 'Voyage agréable et confortable.', 17),
(5.00, 'Chauffeur ponctuel et très sympathique.', 19),
(4.50, 'Très bon service, trajet rapide.', 1),
(3.50, 'Bon voyage mais petit retard au départ.', 2),
(5.00, 'Voiture propre et chauffeur sérieux.', 8),
(4.00, 'Tout sest bien passé.', 9),
(4.50, 'Très satisfait du voyage.', 13),
(5.00, 'Expérience parfaite, merci !', 18);

DESCRIBE reviews;

ALTER TABLE reviews
MODIFY id INT NOT NULL AUTO_INCREMENT,
ADD PRIMARY KEY (id);

--réaliser des requêtes CRUD(affichage, update et delete)
USE covoitgo_db;
SELECT * FROM reservations;
SELECT * FROM trips;
SELECT * FROM reviews;
SELECT * FROM users;
UPDATE reservations
SET status = 'confirmée'
WHERE id = 3;

DELETE FROM reservations WHERE id = 60;

--counting all the trips.
SELECT COUNT(*) AS the_total_number_of_trips FROM trips;

--counting the total price o all the trips.
SELECT SUM(seats)
FROM reservations
WHERE status = 'confirmée';

--je vais afficher les trajets avec le nom de chauffeur.
USE covoitgo_db;
DESCRIBE users;
ALTER TABLE users
DROP role;
ALTER TABLE users
ADD role ENUM('visiteur','passager', 'conducteur') NOT NULL DEFAULT 'visiteur';

--update bach man3awadch insertion.
UPDATE users SET role = 'conducteur'
WHERE email 
IN('maroua@gmail.com', 'youssef@gmail.com', 'omar@gmail.com', 'hamza@gmail.com', 'mehdi@gmail.com', 'bilal@gmail.com');

UPDATE users SET role = 'passager'
WHERE email 
IN('salma@gmail.com', 'aya@gmail.com', 'sara@gmail.com', 'imane@gmail.com', 'anas@gmail.com', 'kawtar@gmail.com');

UPDATE trips
SET driver_id = 6
WHERE id = 6;
UPDATE trips
SET driver_id = 2
WHERE id = 7;
UPDATE trips
SET driver_id = 4
WHERE id = 9;
UPDATE trips
SET driver_id = 8
WHERE id = 10;
UPDATE trips
SET driver_id = 2
WHERE id = 11;

SELECT users.name, trips.id
FROM users
INNER JOIN trips
ON users.id = trips.driver_id AND users.role = 'conducteur';

--j'vais afficher les passagers d'un seul trajet.
USE covoitgo_db;
TRUNCATE TABLE reservations;
INSERT INTO reservations (user_id, trip_id, seats, status)
VALUES
(3, 1, 1, 'confirmée'),
(4, 1, 2, 'confirmée'),
(5, 1, 3, 'en_attente'),
(1, 2, 1, 'confirmée'),
(3, 3, 1, 'confirmée'),
(5, 3, 2, 'en_attente'),
(7, 4, 1, 'refusée'),
(9, 4, 2, 'confirmée'),
(2, 5, 1, 'confirmée'),
(3, 5, 2, 'annulée'),
(4, 6, 1, 'confirmée'),
(6, 6, 2, 'terminée'),
(8, 7, 1, 'confirmée'),
(9, 7, 2, 'terminée'),
(10, 8, 1, 'confirmée'),
(11, 8, 2, 'en_attente'),
(12, 9, 1, 'terminée'),
(14, 10, 1, 'confirmée'),
(15, 11, 1, 'terminée'),
(2, 12, 1, 'en_attente');
SELECT u.name, u.phone, r.seats
FROM reservations r
INNER JOIN users u ON u.id = r.user_id
WHERE r.trip_id = 1;

--j'vais afficher tout les utilisateurs avec leur trajets.
USE covoitgo_db;
SELECT users.name, trips.departure_city, trips.arrival_city
FROM users
LEFT JOIN trips
ON users.id = trips.driver_id;

--j'vais afficher les reservations qui n'ont pas un review.
USE covoitgo_db;
SELECT reservations.id, reviews.comment 
FROM reservations
LEFT JOIN reviews
ON reservations.id = reviews.reservation_id
ORDER BY reservations.id ASC;

USE covoitgo_db;

ALTER TABLE users
MODIFY password VARCHAR(255) NOT NULL;

ALTER TABLE users
ADD UNIQUE (email);