CREATE DATABASE IF NOT EXISTS landing_app;

USE landing_app;

CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_name VARCHAR(100),
    client_position VARCHAR(100),
    client_company VARCHAR(100),
    testimonial_text TEXT,
    rating INT,
    client_photo VARCHAR(255)
);