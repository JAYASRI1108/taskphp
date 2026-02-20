-- TaskFlow Database Setup SQL Script
-- Copy and paste this entire script into phpMyAdmin or MySQL command line

-- Create Database
CREATE DATABASE IF NOT EXISTS taskflow_db;
USE taskflow_db;

-- Create Tasks Table
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    taskname VARCHAR(150) NOT NULL,
    taskdesc TEXT,
    category VARCHAR(50) NOT NULL,
    priority VARCHAR(20) NOT NULL,
    sdate DATE,
    ddate DATE,
    etime TIME,
    status VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- (Optional) Insert sample data to test the application
INSERT INTO tasks (name, taskname, taskdesc, category, priority, sdate, ddate, etime, status) VALUES
('John Doe', 'Website Redesign', 'Redesign the company website with new UI/UX', 'Office', 'high', '2025-02-15', '2025-02-25', '09:00:00', 'In Progress'),
('Sarah Smith', 'Mobile App Development', 'Build a mobile app for iOS and Android', 'Office', 'high', '2025-02-10', '2025-03-15', '10:00:00', 'In Progress'),
('Mike Johnson', 'Bug Fixing', 'Fix critical bugs in production', 'Office', 'medium', '2025-02-18', '2025-02-23', '14:00:00', 'In Progress'),
('Lisa Brown', 'Grocery Shopping', 'Buy weekly groceries for home', 'Personal', 'low', '2025-02-19', '2025-02-21', '16:00:00', 'Not Started'),
('Tom Wilson', 'Database Optimization', 'Optimize database queries for performance', 'Office', 'medium', '2025-02-16', '2025-02-28', '11:00:00', 'Not Started'),
('Emma Davis', 'Gym Session', 'Morning workout at gym', 'Personal', 'medium', '2025-02-20', '2025-02-20', '06:30:00', 'Completed'),
('Robert Miller', 'Client Presentation', 'Present Q1 results to client', 'Office', 'high', '2025-02-17', '2025-02-22', '15:00:00', 'Not Started');
