
CREATE DATABASE IF NOT EXISTS cleaning_booking
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cleaning_booking;

DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS cleaners;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','client') NOT NULL DEFAULT 'client',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE cleaners (
  cleaner_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name  VARCHAR(100) NOT NULL,
  phone      VARCHAR(20)  NOT NULL UNIQUE,
  rating     DECIMAL(2,1) NOT NULL DEFAULT 0.0,
  CONSTRAINT chk_rating CHECK (rating BETWEEN 0 AND 5)
) ENGINE=InnoDB;

CREATE TABLE services (
  service_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name           VARCHAR(100)  NOT NULL UNIQUE,
  price          DECIMAL(10,2) NOT NULL,
  duration_hours DECIMAL(3,1)  NOT NULL,
  CONSTRAINT chk_price CHECK (price >= 0),
  CONSTRAINT chk_duration CHECK (duration_hours > 0)
) ENGINE=InnoDB;

CREATE TABLE bookings (
  booking_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  client_name  VARCHAR(100) NOT NULL,
  client_phone VARCHAR(20)  NOT NULL,
  cleaner_id   INT UNSIGNED NOT NULL,
  service_id   INT UNSIGNED NOT NULL,
  booking_date DATETIME NOT NULL,
  status       ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  CONSTRAINT fk_booking_user FOREIGN KEY (user_id)
    REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_booking_cleaner FOREIGN KEY (cleaner_id)
    REFERENCES cleaners(cleaner_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_booking_service FOREIGN KEY (service_id)
    REFERENCES services(service_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  INDEX idx_booking_date (booking_date),
  INDEX idx_booking_cleaner (cleaner_id),
  INDEX idx_booking_service (service_id)
) ENGINE=InnoDB;