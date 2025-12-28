-- Create database
CREATE DATABASE IF NOT EXISTS vishi_db;
USE vishi_db;

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    program_of_study VARCHAR(100) NOT NULL,
    level VARCHAR(50) NOT NULL,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data (optional)
INSERT INTO students (first_name, last_name, email, phone, program_of_study, level) VALUES
('John', 'Doe', 'john.doe@example.com', '1234567890', 'Computer Science', 'Level 200'),
('Jane', 'Smith', 'jane.smith@example.com', '0987654321', 'Business Administration', 'Level 100');