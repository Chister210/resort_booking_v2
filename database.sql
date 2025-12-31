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
    role ENUM('user', 'admin') DEFAULT 'user',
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
    phone VARCHAR(20),
    email VARCHAR(100),
    address TEXT,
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
    image VARCHAR(255) DEFAULT NULL,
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
-- Default admin account (password: password)
INSERT INTO users (name, email, phone, password, role) VALUES
('Admin User', 'admin@resort.com', '+63 999 999 9999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO resorts (name, location, description, price_per_night, max_guests, image, amenities, phone, email, address) VALUES
('Bahandi sa Baybayon Resort', 'Davao Oriental', 'World-class beach destination in Davao Oriental featuring pristine shores, luxury accommodations, and unforgettable coastal adventures. Located in one of the Philippines premier beach spots.', 4500.00, 8, 'dahican-surf.jpg', 'WiFi, Pool, Restaurant, Beach Bar, Yoga Classes, Massage Spa', '+63 917 123 4567', 'info@bahandisabaybayon.com', 'Dahican Beach, Caraga, Davao Oriental, Philippines');

INSERT INTO rooms (resort_id, room_type, capacity, price_per_night, image) VALUES
(1, 'Surf Shack Standard', 2, 4500.00, 'images/standardroom1.jpg'),
(1, 'Ocean View Deluxe', 4, 6500.00, 'images/deluxeroom1.jpg'),
(1, 'Family Surf Suite', 6, 8500.00, 'images/familysuite1.jpg'),
(1, 'VIP Surf Villa', 8, 12000.00, 'images/familysuite2.jpeg');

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

-- Contact messages table
CREATE TABLE contact_messages (
    id INT PRIMARY KEY AUTO_INCREMENT,
    resort_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    message TEXT NOT NULL,
    status ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resort_id) REFERENCES resorts(id)
);

-- Notifications table
CREATE TABLE notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info', 'success', 'warning', 'booking') DEFAULT 'info',
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);