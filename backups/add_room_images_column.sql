-- Add image column to rooms table
USE resort_booking_v2;

-- Add image column if it doesn't exist
ALTER TABLE rooms ADD COLUMN IF NOT EXISTS image VARCHAR(255) DEFAULT NULL;

-- Update existing rooms with sample images
UPDATE rooms SET image = 'images/standardroom1.jpg' WHERE room_type LIKE '%Standard%' AND image IS NULL;
UPDATE rooms SET image = 'images/deluxeroom1.jpg' WHERE room_type LIKE '%Deluxe%' AND image IS NULL;
UPDATE rooms SET image = 'images/familysuite1.jpg' WHERE room_type LIKE '%Suite%' OR room_type LIKE '%Family%' AND image IS NULL;

-- Show results
SELECT id, room_type, image FROM rooms;
