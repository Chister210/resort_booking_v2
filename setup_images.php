<?php
// Generate placeholder images for resorts using Lorem Picsum
require_once 'config.php';

echo "<h1>Resort Image Setup</h1>";

// Get all resorts
$query = "SELECT id, name, location FROM resorts WHERE status = 'active' ORDER BY id";
$result = mysqli_query($conn, $query);

echo "<p>Setting up images for resorts...</p>";
echo "<table border='1' cellpadding='5'>";
echo "<tr><th>ID</th><th>Resort Name</th><th>Location</th><th>Image URL</th><th>Status</th></tr>";

while ($resort = mysqli_fetch_assoc($result)) {
    // Create a descriptive text for the image
    $image_text = urlencode($resort['name'] . ' - ' . $resort['location']);
    $image_url = "https://picsum.photos/800/600?random=" . $resort['id'] . "&text=" . $image_text;

    // Update the resort with a proper image filename
    $image_filename = 'resort-' . $resort['id'] . '.jpg';

    $update_query = "UPDATE resorts SET image = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "si", $image_filename, $resort['id']);

    if (mysqli_stmt_execute($stmt)) {
        echo "<tr>";
        echo "<td>" . $resort['id'] . "</td>";
        echo "<td>" . htmlspecialchars($resort['name']) . "</td>";
        echo "<td>" . htmlspecialchars($resort['location']) . "</td>";
        echo "<td><a href='" . $image_url . "' target='_blank'>View Image</a></td>";
        echo "<td style='color: green;'>✓ Updated</td>";
        echo "</tr>";
    } else {
        echo "<tr>";
        echo "<td>" . $resort['id'] . "</td>";
        echo "<td>" . htmlspecialchars($resort['name']) . "</td>";
        echo "<td>" . htmlspecialchars($resort['location']) . "</td>";
        echo "<td>-</td>";
        echo "<td style='color: red;'>✗ Failed</td>";
        echo "</tr>";
    }

    mysqli_stmt_close($stmt);
}

echo "</table>";

// Create a sample image download script
echo "<h2>Optional: Download Real Images</h2>";
echo "<p>If you want to use real resort images, you can:</p>";
echo "<ol>";
echo "<li>Visit <a href='https://unsplash.com' target='_blank'>Unsplash.com</a> and search for resort/beach images</li>";
echo "<li>Download high-quality images (800x600px recommended)</li>";
echo "<li>Save them in the <code>images/</code> folder with the filenames shown above</li>";
echo "<li>The system will automatically use real images if they exist, otherwise fall back to generated placeholders</li>";
echo "</ol>";

echo "<h2>Current Image Setup</h2>";
echo "<p>The system now uses:</p>";
echo "<ul>";
echo "<li><strong>Primary:</strong> Real images from <code>images/</code> folder if they exist</li>";
echo "<li><strong>Fallback:</strong> Generated placeholder images from Lorem Picsum service</li>";
echo "<li><strong>Features:</strong> Hover effects, responsive design, location overlays</li>";
echo "</ul>";

echo "<hr>";
echo "<p><a href='index.php'>← Back to Home</a> | <a href='resorts.php'>View Resorts →</a></p>";
?>

