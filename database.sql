
CREATE DATABASE green_transport_pool;

USE green_transport_pool;

CREATE TABLE registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    usn VARCHAR(20),
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(10) NOT NULL,
    gender VARCHAR(20),
    start_location VARCHAR(150) NOT NULL,
    destination VARCHAR(150) NOT NULL,
    travel_date DATE NOT NULL,
    ride_type VARCHAR(50) NOT NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
