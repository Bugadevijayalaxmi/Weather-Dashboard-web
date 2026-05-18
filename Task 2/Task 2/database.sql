-- RealEstateAI schema and seed data

CREATE DATABASE IF NOT EXISTS realestate_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE realestate_db;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS property_types (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS properties (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  description TEXT NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  property_type_id INT NOT NULL,
  city VARCHAR(100) NOT NULL,
  featured_image VARCHAR(255) DEFAULT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (property_type_id) REFERENCES property_types(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS enquiries (
  id INT AUTO_INCREMENT PRIMARY KEY,
  property_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  mobile VARCHAR(50) NOT NULL,
  email VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$CLXobSeMr.Pd/GBD7q7CH.E5cQl0WEt2wkTFqLa/cNJqDLPVtV9Ba');

INSERT INTO property_types (name) VALUES
('Apartment'),
('Villa'),
('House'),
('Land');

INSERT INTO properties (title, description, price, property_type_id, city, featured_image, is_featured) VALUES
('Modern 2BHK Apartment', 'A bright apartment with open-plan living, near local amenities and transport.', 82000.00, 1, 'San Diego', '', 1),
('Luxury Beachfront Villa', 'A stunning villa with sea views, private pool, and a modern kitchen.', 420000.00, 2, 'Miami', '', 1),
('Family Home with Garden', 'A cozy house in a quiet neighborhood, ideal for families with children.', 195000.00, 3, 'Austin', '', 0),
('Open Land Parcel', 'A versatile land plot ideal for development or long-term investment.', 95000.00, 4, 'Phoenix', '', 0);
