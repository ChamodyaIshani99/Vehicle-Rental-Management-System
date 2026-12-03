CREATE DATABASE IF NOT EXISTS vehicle_rental CHARACTER SET utf8mb4;
USE vehicle_rental;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  type VARCHAR(30) NOT NULL,
  seats INT NOT NULL,
  fuel VARCHAR(20) NOT NULL,
  transmission VARCHAR(20) NOT NULL,
  price_per_day DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  status ENUM('available','unavailable') NOT NULL DEFAULT 'available'
);
CREATE TABLE bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  pickup_date DATE NOT NULL,
  return_date DATE NOT NULL,
  total_cost DECIMAL(10,2) NOT NULL,
  status ENUM('pending','approved','rejected','cancelled','completed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id)
);
INSERT INTO vehicles (name,type,seats,fuel,transmission,price_per_day) VALUES
('Toyota Axio','Car',5,'Petrol','Auto',9000),
('Suzuki Wagon R','Car',4,'Hybrid','Auto',7000),
('Toyota KDH','Van',14,'Diesel','Manual',15000),
('Mitsubishi Montero','SUV',7,'Diesel','Auto',22000),
('Honda Dio','Bike',2,'Petrol','Auto',2500);
