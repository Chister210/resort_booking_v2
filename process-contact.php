<?php
// Only start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Validate required fields
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $resort_id = intval($_POST['resort_id'] ?? 0);

    if (empty($name) || empty($email) || empty($message) || $resort_id <= 0) {
        throw new Exception('All required fields must be filled');
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Get resort information
    $stmt = $conn->prepare("SELECT name, email FROM resorts WHERE id = ?");
    if (!$stmt) {
        throw new Exception('Database prepare error: ' . $conn->error);
    }

    $stmt->bind_param("i", $resort_id);
    if (!$stmt->execute()) {
        throw new Exception('Database execute error: ' . $stmt->error);
    }

    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        throw new Exception('Resort not found');
    }

    $resort = $result->fetch_assoc();
    $stmt->close();

    // Insert contact message into database
    $stmt = $conn->prepare("INSERT INTO contact_messages (resort_id, name, email, phone, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
    if (!$stmt) {
        throw new Exception('Database prepare error: ' . $conn->error);
    }

    $stmt->bind_param("issss", $resort_id, $name, $email, $phone, $message);

    if (!$stmt->execute()) {
        throw new Exception('Failed to save message: ' . $stmt->error);
    }

    $stmt->close();

    // Send email notification to resort (if email is available)
    if (!empty($resort['email'])) {
        $subject = "New Contact Inquiry - " . $resort['name'];
        $email_message = "You have received a new contact inquiry:\n\n";
        $email_message .= "From: $name\n";
        $email_message .= "Email: $email\n";
        if (!empty($phone)) {
            $email_message .= "Phone: $phone\n";
        }
        $email_message .= "\nMessage:\n$message\n\n";
        $email_message .= "Please respond to this inquiry as soon as possible.\n\n";
        $email_message .= "Best regards,\nResortBooking Team";

        $headers = "From: noreply@resortbooking.com\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        // Note: In a production environment, you should use a proper email service
        // For now, we'll just log the email that would be sent
        error_log("Email would be sent to: " . $resort['email'] . " with subject: " . $subject);
    }

    echo json_encode(['success' => true, 'message' => 'Message sent successfully']);

} catch (Exception $e) {
    error_log('Contact form error: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if (isset($conn) && $conn) {
        $conn->close();
    }
}
?>

