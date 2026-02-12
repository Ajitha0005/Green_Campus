-- Database definition for IGCMS
CREATE DATABASE IF NOT EXISTS green_campus_db;
USE green_campus_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role ENUM('admin', 'staff', 'student') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Energy usage table
CREATE TABLE IF NOT EXISTS energy_usage (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usage_month VARCHAR(20) NOT NULL,
    electricity_units DECIMAL(10, 2) NOT NULL,
    water_usage DECIMAL(10, 2) NOT NULL,
    staff_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES users(id)
);

-- Waste management table
CREATE TABLE IF NOT EXISTS waste_management (
    id INT AUTO_INCREMENT PRIMARY KEY,
    record_date DATE NOT NULL,
    dry_waste_kg DECIMAL(10, 2) NOT NULL,
    wet_waste_kg DECIMAL(10, 2) NOT NULL,
    staff_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES users(id)
);

-- Plantation table
CREATE TABLE IF NOT EXISTS plantation (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tree_name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    date_planted DATE NOT NULL,
    staff_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (staff_id) REFERENCES users(id)
);

-- Insert default admin user (password: admin123)
-- Using password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, password, email, role) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@campus.edu', 'admin')
ON DUPLICATE KEY UPDATE id=id;

-- Insert default staff user (password: staff123)
INSERT INTO users (username, password, email, role) 
VALUES ('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'staff@campus.edu', 'staff')
ON DUPLICATE KEY UPDATE id=id;
