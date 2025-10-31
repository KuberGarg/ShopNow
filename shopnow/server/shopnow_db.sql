-- shopnow_db schema and sample data
CREATE DATABASE IF NOT EXISTS shopnow_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE shopnow_db;

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  category VARCHAR(100),
  price DECIMAL(10,2) NOT NULL,
  description TEXT,
  image VARCHAR(255),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS cart (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  session_id VARCHAR(255),
  added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

INSERT INTO products (name, category, price, description, image) VALUES
('Men\'s Cotton T-shirt', 'T-shirts', 499.00, 'Soft cotton tee with modern fit', 'i1.jpg'),
('Women\'s Denim Jacket', 'Jackets', 1299.00, 'Stylish denim jacket for all seasons', 'i2.jpg'),
('Sports Shoes', 'Footwear', 1999.00, 'Comfortable running shoes with grip sole', 'i3.jpg');
