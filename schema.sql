
//Created by Ishimwe kevin reg 25/32696
// role DATABASE + QA + GIT INTERGRATION

CREATE DATABASE service_desk;
USE service_desk;

CREATE TABLE records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client VARCHAR(100),
    service VARCHAR(100),
    quantity INT,
    price DECIMAL(10,2),
    total DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);