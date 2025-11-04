-- House Complaint System Database Schema
CREATE DATABASE IF NOT EXISTS house_complaint_system;
USE house_complaint_system;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('tenant', 'admin', 'staff') NOT NULL,
    full_name VARCHAR(100),
    email VARCHAR(100),
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Complaints Table
CREATE TABLE complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tenant_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    category ENUM('electrical', 'plumbing', 'carpentry', 'cleaning', 'painting', 'other') NOT NULL,
    urgency ENUM('low', 'medium', 'high', 'emergency') DEFAULT 'medium',
    status ENUM('pending', 'assigned', 'in_progress', 'resolved') DEFAULT 'pending',
    assigned_staff_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    resolved_at TIMESTAMP NULL
);

-- Sample Data
INSERT INTO users (username, password, user_type, full_name) VALUES
('tenant1', '123', 'tenant', 'Rahim Khan'),
('admin1', '123', 'admin', 'System Admin'),
('staff1', '123', 'staff', 'John Doe');

INSERT INTO complaints (tenant_id, title, description, category, urgency, status) VALUES
(1, 'Water leakage in bathroom', 'Water is leaking from ceiling in bathroom', 'plumbing', 'high', 'pending'),
(1, 'Bedroom light not working', 'Main light in bedroom stopped working', 'electrical', 'medium', 'in_progress');