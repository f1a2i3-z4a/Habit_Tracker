-- Create Database
CREATE DATABASE IF NOT EXISTS habit_tracker;
USE habit_tracker;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    age INT,
    gender ENUM('Male', 'Female') NOT NULL,
    weight FLOAT,
    photo VARCHAR(255),
    goal VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Habits table
CREATE TABLE IF NOT EXISTS habits (
    habit_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    habit_name VARCHAR(100),
    status ENUM('completed','pending') DEFAULT 'pending',
    date DATE,
    UNIQUE(user_id, habit_name, date),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Progress table
CREATE TABLE IF NOT EXISTS progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE,
    streak INT DEFAULT 0,
    xp INT DEFAULT 0,
    level INT DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Style advice table
CREATE TABLE IF NOT EXISTS style_advice (
    style_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    hairstyle VARCHAR(100),
    beard VARCHAR(100),
    outfit VARCHAR(100),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
