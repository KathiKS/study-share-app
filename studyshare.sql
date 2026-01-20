-- Create Database
CREATE DATABASE IF NOT EXISTS studyshare;
USE studyshare;

-- Materials Table
CREATE TABLE IF NOT EXISTS materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject VARCHAR(100) NOT NULL,
    year VARCHAR(50) NOT NULL,
    department VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    uploader VARCHAR(100) DEFAULT 'Anonymous',
    file_url VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Comments Table
CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    file_id INT NOT NULL,
    comment_text TEXT NOT NULL,
    username VARCHAR(100) DEFAULT 'Anonymous',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (file_id) REFERENCES materials(id) ON DELETE CASCADE
);
