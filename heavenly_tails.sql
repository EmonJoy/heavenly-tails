CREATE DATABASE IF NOT EXISTS heavenly_tails;
USE heavenly_tails;

CREATE TABLE IF NOT EXISTS general_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    gender ENUM('male','female','other') DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vet_users (
    vet_id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    gender ENUM('Male','Female','Other') NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    qualification VARCHAR(100) NOT NULL DEFAULT '',
    license_number VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    clinic_name VARCHAR(100) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS rescue_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(150) NOT NULL,
    animal_type VARCHAR(50) NOT NULL,
    description TEXT NOT NULL,
    photo LONGTEXT NOT NULL,
    share_phone TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS awareness_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(100) NOT NULL,
    animal_type VARCHAR(50) NOT NULL,
    details TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vet_appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_id INT NOT NULL,
    user_email VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS emergency_guides (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    situation VARCHAR(200) NOT NULL,
    first_aid TEXT NOT NULL,
    urgent_care TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS medical_guidance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vet_license VARCHAR(100) NOT NULL,
    title VARCHAR(200) NOT NULL,
    urgency_level VARCHAR(50) NOT NULL,
    advice TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
