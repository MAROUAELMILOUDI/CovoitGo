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

CREATE TABLE reviews(
    id INT NOT NULL,
    reservation_id INT NOT NULL,
    rating DECIMAL(3,2),
    comment TEXT
);