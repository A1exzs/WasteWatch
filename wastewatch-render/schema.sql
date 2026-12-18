CREATE DATABASE IF NOT EXISTS wastewatch CHARACTER SET utf8mb4;
USE wastewatch;
DROP TABLE IF EXISTS sales, listings, yard_rates, junkyards, materials, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  balance DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE materials (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE
);
CREATE TABLE junkyards (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  address VARCHAR(150) NOT NULL,
  district VARCHAR(60) NOT NULL,
  distance_km DECIMAL(4,1) NOT NULL,
  budget DECIMAL(10,2) NOT NULL DEFAULT 0   -- cash the yard has available to pay sellers
);
CREATE TABLE yard_rates (
  yard_id INT NOT NULL,
  material_id INT NOT NULL,
  rate_per_kg DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (yard_id, material_id),
  FOREIGN KEY (yard_id) REFERENCES junkyards(id),
  FOREIGN KEY (material_id) REFERENCES materials(id)
);
CREATE TABLE listings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  material_id INT NOT NULL,
  weight_kg DECIMAL(8,2) NOT NULL,
  location VARCHAR(100) NOT NULL,
  status ENUM('open','sold') NOT NULL DEFAULT 'open',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (material_id) REFERENCES materials(id)
);
CREATE TABLE sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  listing_id INT NOT NULL,
  seller_id INT NOT NULL,
  yard_id INT NOT NULL,
  weight_kg DECIMAL(8,2) NOT NULL,
  rate_per_kg DECIMAL(8,2) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (seller_id) REFERENCES users(id),
  FOREIGN KEY (yard_id) REFERENCES junkyards(id)
);

INSERT INTO materials (name) VALUES ('Aluminum cans'),('Copper wire'),('Steel'),('Cardboard'),('PET bottles');
INSERT INTO junkyards (name,address,district,distance_km,budget) VALUES
 ('Northline Scrap','18 Foundry Lane','North Quarter',1.2,500),
 ('Brookfield Metals','42 Mill Road','Mill District',2.4,500),
 ('Eastbank Recycling','9 River Park Drive','Eastbank',5.8,500);
INSERT INTO yard_rates VALUES
 (1,1,1.20),(1,2,5.80),(1,3,0.30),(1,4,0.08),(1,5,0.35),
 (2,1,1.50),(2,2,6.20),(2,3,0.35),(2,4,0.10),(2,5,0.40),
 (3,1,1.60),(3,2,6.50),(3,3,0.40),(3,4,0.12),(3,5,0.45);
