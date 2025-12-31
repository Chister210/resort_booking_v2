<?php
// Add more resorts to the database
require_once 'config.php';

echo "<h1>Add More Resorts</h1>";

// Array of new resorts to add
$new_resorts = [
    [
        'name' => 'Sunset Bay Resort',
        'location' => 'Cebu City',
        'description' => 'Luxurious beach resort with breathtaking sunset views and world-class amenities',
        'price_per_night' => 4200.00,
        'max_guests' => 8,
        'image' => 'sunset-bay.jpg',
        'amenities' => 'WiFi, Infinity Pool, Private Beach, Spa, Restaurant, Bar, Water Sports'
    ],
    [
        'name' => 'Tropical Paradise Resort',
        'location' => 'Boracay',
        'description' => 'Iconic white sand beach resort with vibrant nightlife and water activities',
        'price_per_night' => 3800.00,
        'max_guests' => 6,
        'image' => 'boracay.jpg',
        'amenities' => 'WiFi, Beach Access, Nightclub, Restaurant, Bar, Diving Center, Island Hopping'
    ],
    [
        'name' => 'Mountain Escape Resort',
        'location' => 'Baguio City',
        'description' => 'Cozy mountain retreat with pine-scented air and hiking trails',
        'price_per_night' => 2500.00,
        'max_guests' => 4,
        'image' => 'baguio-mountain.jpg',
        'amenities' => 'WiFi, Fireplace, Hiking Trails, Restaurant, Coffee Shop, Garden'
    ],
    [
        'name' => 'Palawan Paradise Resort',
        'location' => 'El Nido, Palawan',
        'description' => 'Stunning limestone cliffs and crystal-clear lagoons in a UNESCO site',
        'price_per_night' => 4800.00,
        'max_guests' => 6,
        'image' => 'palawan.jpg',
        'amenities' => 'WiFi, Island Hopping, Zipline, Restaurant, Bar, Spa, Kayaking'
    ],
    [
        'name' => 'Metro Luxury Hotel',
        'location' => 'Makati City',
        'description' => 'Premium business hotel in the heart of Manila\'s financial district',
        'price_per_night' => 3500.00,
        'max_guests' => 4,
        'image' => 'makati-luxury.jpg',
        'amenities' => 'WiFi, Business Center, Gym, Restaurant, Rooftop Bar, Concierge, Valet Parking'
    ],
    [
        'name' => 'Siargao Wave Resort',
        'location' => 'Siargao Island',
        'description' => 'Surf paradise with world-class waves and laid-back island vibe',
        'price_per_night' => 2900.00,
        'max_guests' => 4,
        'image' => 'siargao.jpg',
        'amenities' => 'WiFi, Surf School, Restaurant, Bar, Beach Access, Motorcycle Rental'
    ],
    [
        'name' => 'Chocolate Hills Resort',
        'location' => 'Bohol',
        'description' => 'Unique resort surrounded by the famous Chocolate Hills geological formation',
        'price_per_night' => 3200.00,
        'max_guests' => 6,
        'image' => 'bohol-chocolate.jpg',
        'amenities' => 'WiFi, Hills View, Restaurant, Bar, ATV Tours, Butterfly Garden, Tarzan Swing'
    ],
    [
        'name' => 'Subic Bay Resort',
        'location' => 'Subic Bay',
        'description' => 'Former naval base turned into a premier resort destination',
        'price_per_night' => 3600.00,
        'max_guests' => 8,
        'image' => 'subic-bay.jpg',
        'amenities' => 'WiFi, Marina, Yacht Club, Golf Course, Casino, Spa, Multiple Restaurants'
    ],
    [
        'name' => 'Lake Resort Tagaytay',
        'location' => 'Tagaytay City',
        'description' => 'Cool climate retreat with stunning views of Taal Volcano and Lake',
        'price_per_night' => 2800.00,
        'max_guests' => 4,
        'image' => 'tagaytay-lake.jpg',
        'amenities' => 'WiFi, Volcano View, Restaurant, Coffee Shop, Garden, Picnic Areas'
    ],
    [
        'name' => 'Historic Intramuros Hotel',
        'location' => 'Intramuros, Manila',
        'description' => 'Historic Spanish-era hotel within the walls of Intramuros',
        'price_per_night' => 4100.00,
        'max_guests' => 4,
        'image' => 'intramuros.jpg',
        'amenities' => 'WiFi, Historic Tours, Restaurant, Bar, Museum, Cultural Shows, Carriage Rides'
    ]
];

$added_count = 0;
$errors = [];

foreach ($new_resorts as $resort) {
    $query = "INSERT INTO resorts (name, location, description, price_per_night, max_guests, image, amenities, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'active')";

    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "sssdiss",
        $resort['name'],
        $resort['location'],
        $resort['description'],
        $resort['price_per_night'],
        $resort['max_guests'],
        $resort['image'],
        $resort['amenities']
    );

    if (mysqli_stmt_execute($stmt)) {
        $added_count++;
        echo "<p style='color: green;'>✓ Added: " . htmlspecialchars($resort['name']) . " (" . htmlspecialchars($resort['location']) . ")</p>";
    } else {
        $errors[] = "Failed to add " . $resort['name'] . ": " . mysqli_error($conn);
    }

    mysqli_stmt_close($stmt);
}

// Add sample rooms for the new resorts
echo "<h2>Adding Sample Rooms</h2>";
$room_count = 0;

// Get the newly added resort IDs
$result = mysqli_query($conn, "SELECT id, name FROM resorts WHERE id > 3 ORDER BY id");
while ($resort = mysqli_fetch_assoc($result)) {
    $resort_id = $resort['id'];

    // Add 2-3 room types per resort
    $sample_rooms = [
        ['Standard Room', 2, $resort['name'] === 'Palawan Paradise Resort' ? 4800.00 : ($resort['name'] === 'Metro Luxury Hotel' ? 3500.00 : rand(2500, 4000))],
        ['Deluxe Room', 4, $resort['name'] === 'Palawan Paradise Resort' ? 5800.00 : ($resort['name'] === 'Metro Luxury Hotel' ? 4500.00 : rand(3500, 5500))],
        ['Suite', 6, $resort['name'] === 'Palawan Paradise Resort' ? 7800.00 : ($resort['name'] === 'Metro Luxury Hotel' ? 6500.00 : rand(5500, 8500))]
    ];

    foreach ($sample_rooms as $room) {
        $room_query = "INSERT INTO rooms (resort_id, room_type, capacity, price_per_night, status) VALUES (?, ?, ?, ?, 'available')";
        $room_stmt = mysqli_prepare($conn, $room_query);
        mysqli_stmt_bind_param($room_stmt, "isid", $resort_id, $room[0], $room[1], $room[2]);

        if (mysqli_stmt_execute($room_stmt)) {
            $room_count++;
        }
        mysqli_stmt_close($room_stmt);
    }
}

echo "<h2>Summary</h2>";
echo "<p style='color: green;'>✓ Added $added_count new resorts</p>";
echo "<p style='color: green;'>✓ Added $room_count sample rooms</p>";

if (!empty($errors)) {
    echo "<h3>Errors:</h3>";
    foreach ($errors as $error) {
        echo "<p style='color: red;'>✗ $error</p>";
    }
}

// Show total resorts now
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM resorts");
$row = mysqli_fetch_assoc($result);
echo "<p><strong>Total resorts in database: " . $row['count'] . "</strong></p>";

// Show total rooms
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM rooms");
$row = mysqli_fetch_assoc($result);
echo "<p><strong>Total rooms in database: " . $row['count'] . "</strong></p>";

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a> | <a href='resorts.php'>View All Resorts →</a></p>";
?>

