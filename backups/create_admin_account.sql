-- Add Admin Account
USE resort_booking_v2;

-- Check if admin exists, if not create one
INSERT INTO users (name, email, phone, password, role, created_at) 
SELECT 'Admin User', 'admin@resort.com', '+63 999 999 9999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', NOW()
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@resort.com');

-- Display result
SELECT id, name, email, role, created_at FROM users WHERE role = 'admin';
