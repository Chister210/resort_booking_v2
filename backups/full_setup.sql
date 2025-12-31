-- Simple Resort Booking System Database
CREATE DATABASE IF NOT EXISTS resort_booking_v2;
USE resort_booking_v2;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Resorts table
CREATE TABLE resorts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100) NOT NULL,
    description TEXT,
    price_per_night DECIMAL(10,2) NOT NULL,
    max_guests INT DEFAULT 4,
    image VARCHAR(255),
    amenities TEXT,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE rooms (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resort_id INT NOT NULL,
    room_type VARCHAR(50) NOT NULL,
    capacity INT NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'booked') DEFAULT 'available',
    FOREIGN KEY (resort_id) REFERENCES resorts(id)
);

-- Bookings table
CREATE TABLE bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    resort_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    guests INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    special_requests TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (resort_id) REFERENCES resorts(id),
    FOREIGN KEY (room_id) REFERENCES rooms(id)
);

-- Insert sample data
INSERT INTO resorts (name, location, description, price_per_night, max_guests, image, amenities) VALUES
('Paradise Beach Resort', 'Davao City', 'Beautiful beachfront resort with stunning ocean views', 3500.00, 6, 'beach.jpg', 'WiFi, Pool, Beach Access, Restaurant'),
('Mountain View Resort', 'Davao City', 'Scenic mountain resort perfect for nature lovers', 2800.00, 4, 'mountain.jpg', 'WiFi, Hiking Trails, Restaurant, Spa'),
('City Center Hotel', 'Davao City', 'Convenient downtown location with modern amenities', 2200.00, 4, 'city.jpg', 'WiFi, Gym, Restaurant, Business Center');

INSERT INTO rooms (resort_id, room_type, capacity, price_per_night) VALUES
(1, 'Standard Room', 2, 3500.00),
(1, 'Deluxe Room', 4, 4500.00),
(1, 'Family Suite', 6, 6500.00),
(2, 'Mountain View Room', 2, 2800.00),
(2, 'Cabin', 4, 3800.00),
(3, 'Business Room', 2, 2200.00),
(3, 'Executive Suite', 4, 3200.00);

-- Payments table
CREATE TABLE payments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    reservation_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (reservation_id) REFERENCES bookings(id)
);

-- Create admin user
-- Password: admin123 (hashed)
INSERT INTO users (name, email, phone, password) VALUES
('Admin User', 'admin@resort.com', '+1-555-0123', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');