-- ==========================================
-- Eco Footprint & Habit Tracker
-- Database: eco_tracker_db
-- ==========================================

CREATE DATABASE IF NOT EXISTS eco_tracker_db;

USE eco_tracker_db;

-- ==========================================
-- Table: users
-- ==========================================

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- Table: habits
-- ==========================================

CREATE TABLE habits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    habit_name VARCHAR(100) NOT NULL,
    category ENUM(
        'Recycling',
        'Water Saving',
        'Energy Saving',
        'Public Transport',
        'Plantation',
        'Plastic Reduction'
    ) NOT NULL,
    habit_date DATE NOT NULL,
    status ENUM('Completed','Pending') DEFAULT 'Pending',
    eco_points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- ==========================================
-- Indexes
-- ==========================================

CREATE INDEX idx_user ON habits(user_id);
CREATE INDEX idx_category ON habits(category);
CREATE INDEX idx_status ON habits(status);