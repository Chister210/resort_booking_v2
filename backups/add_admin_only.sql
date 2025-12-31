-- Create admin user
-- Password: admin123 (hashed)
INSERT INTO users (name, email, phone, password) VALUES
('Admin User', 'admin@resort.com', '+1-555-0123', '$2y$10$dOlO8PEVCFpJhhkrJbZQHOGuGjNn5NCIKZ3m6scsJVsL9GiVLJAyG');