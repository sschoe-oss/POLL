CREATE DATABASE IF NOT EXISTS POLL CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE POLL;

CREATE TABLE IF NOT EXISTS responses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    q1_source VARCHAR(255),
    q1_other VARCHAR(255),
    q2_purpose TEXT,
    q3_impression VARCHAR(50),
    q4_findability VARCHAR(50),
    q5_useful_content TEXT,
    q6_features TEXT,
    q6_other VARCHAR(255),
    q7_score INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45)
);
