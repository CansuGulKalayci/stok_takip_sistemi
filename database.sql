CREATE DATABASE IF NOT EXISTS stok_takip CHARACTER SET utf8mb4 COLLATE utf8mb4_turkish_ci;
USE stok_takip;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  quantity INT NOT NULL DEFAULT 0,
  price DECIMAL(10,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Kullanıcı: admin  |  Şifre: admin123
INSERT INTO users (username, password) VALUES
('admin', '$2b$12$TY50GTUpCK3NobzfM9caBecoMKy942KF5FefK8rfsjIkXO6K7Y8pG');

INSERT INTO products (name, category, quantity, price) VALUES
('Kablosuz Mouse', 'Elektronik', 25, 349.90),
('Mekanik Klavye', 'Elektronik', 4, 1299.00),
('A4 Fotokopi Kağıdı', 'Kırtasiye', 120, 189.50),
('Tükenmez Kalem (12li)', 'Kırtasiye', 3, 59.90);
