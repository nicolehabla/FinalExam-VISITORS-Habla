-- visitor.sql
CREATE DATABASE IF NOT EXISTS salecodb;
USE salecodb;

CREATE TABLE IF NOT EXISTS visitor (
    visitor_id INT AUTO_INCREMENT PRIMARY KEY,
    id_number VARCHAR(50) DEFAULT NULL,
    date_of_visit DATE NOT NULL,
    time_of_visit TIME NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(50) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    school_office VARCHAR(150) DEFAULT NULL,
    purpose ENUM('Inquiry','Exam','Visit') NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff'
);

-- default admin
INSERT INTO users (username, password, role) VALUES ('admin','123','admin');

-- sample visitors
INSERT INTO visitor (id_number, date_of_visit, time_of_visit, first_name, last_name, contact_number, address, school_office, purpose)
VALUES
('ID001', CURDATE(), '09:00:00', 'John', 'Doe', '09171234567', '123 Main St', 'ABC School', 'Exam'),
('ID002', CURDATE(), '10:30:00', 'Jane', 'Santos', '09179876543', '456 Market St', 'XYZ Office', 'Inquiry');
