CREATE DATABASE IF NOT EXISTS skilllance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE skilllance;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) UNIQUE NOT NULL,
 password VARCHAR(255) NOT NULL,
 role ENUM('client','freelancer','admin') NOT NULL DEFAULT 'client',
 bio TEXT,
 skills VARCHAR(500),
 avatar VARCHAR(255) DEFAULT NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE services (
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 title VARCHAR(180) NOT NULL,
 category VARCHAR(80) NOT NULL,
 description TEXT NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 delivery_days INT NOT NULL DEFAULT 3,
 image VARCHAR(255) DEFAULT NULL,
 status ENUM('pending','approved','rejected') DEFAULT 'approved',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE orders (
 id INT AUTO_INCREMENT PRIMARY KEY,
 service_id INT NOT NULL,
 client_id INT NOT NULL,
 freelancer_id INT NOT NULL,
 message TEXT,
 amount DECIMAL(10,2) NOT NULL,
 status ENUM('requested','accepted','in_progress','completed','cancelled') DEFAULT 'requested',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(service_id) REFERENCES services(id) ON DELETE CASCADE,
 FOREIGN KEY(client_id) REFERENCES users(id) ON DELETE CASCADE,
 FOREIGN KEY(freelancer_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 client_id INT NOT NULL,
 freelancer_id INT NOT NULL,
 rating INT NOT NULL,
 comment TEXT,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 UNIQUE KEY one_review_per_order(order_id),
 FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE
);

INSERT INTO users(name,email,password,role,bio,skills)
VALUES ('Admin','admin@skilllance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC8bY9v8j8zQ7Z4Z0K6G', 'admin', 'Platform administrator', 'Administration');
