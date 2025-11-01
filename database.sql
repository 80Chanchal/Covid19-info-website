-- Database: covid19_db
CREATE DATABASE IF NOT EXISTS covid19_db;
USE covid19_db;

-- Table structure for users
CREATE TABLE IF NOT EXISTS users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Table structure for comments
CREATE TABLE IF NOT EXISTS comments (
  comment_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  comment_text TEXT NOT NULL,
  comment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id)
);

-- Table structure for covid_updates
CREATE TABLE IF NOT EXISTS covid_updates (
  update_id INT AUTO_INCREMENT PRIMARY KEY,
  total_cases INT NOT NULL,
  recovered INT NOT NULL,
  deaths INT NOT NULL,
  update_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Table structure for admin
CREATE TABLE IF NOT EXISTS admin (
  admin_id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Insert default admin account
INSERT INTO admin (email, password)
VALUES ('chanchaldeore8080@gmail.com', '$2y$10$4U8xXIDrA7VgCFSoA42a9u8g9RjC0v9oYqkGm5VxNQwznOrDhqHrK'); 
-- Password: admin123

-- Insert sample COVID data
INSERT INTO covid_updates (total_cases, recovered, deaths, update_date)
VALUES (500000, 490000, 10000, NOW());
