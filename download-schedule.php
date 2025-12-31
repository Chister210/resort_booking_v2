<?php
require_once 'config.php';

// Check if user is logged in
if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = get_user_id();

// Get booking details
$query = "SELECT b.*, r.name as resort_name, r.location, r.description, rm.room_type, rm.capacity
          FROM bookings b
          JOIN resorts r ON b.resort_id = r.id
          JOIN rooms rm ON b.room_id = rm.id
          WHERE b.id = ? AND b.user_id = ?";

$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);

if (!$booking) {
    header('Location: my-bookings.php');
    exit();
}

// Generate schedule content
$schedule_content = "
RESERVATION SCHEDULE
===================

Booking ID: #" . str_pad($booking['id'], 6, '0', STR_PAD_LEFT) . "
Status: " . ucfirst($booking['status']) . "
Created: " . date('F j, Y g:i A', strtotime($booking['created_at'])) . "

RESORT INFORMATION
==================
Name: " . $booking['resort_name'] . "
Location: " . $booking['location'] . "
Description: " . strip_tags($booking['description']) . "

STAY DETAILS
============
Room Type: " . $booking['room_type'] . "
Capacity: " . $booking['capacity'] . " guests
Guests: " . $booking['guests'] . "

Check-in: " . date('l, F j, Y', strtotime($booking['check_in'])) . " (2:00 PM)
Check-out: " . date('l, F j, Y', strtotime($booking['check_out'])) . " (12:00 PM)

Duration: " . ((strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24)) . " nights

PAYMENT INFORMATION
==================
Total Amount: ₱" . number_format($booking['total_amount'], 2) . "
Payment Status: " . ucfirst($booking['status']) . "

IMPORTANT NOTES
===============
• Please arrive at check-in time (2:00 PM) on your arrival date
• Check-out time is 12:00 PM on your departure date
• Bring a valid ID and this schedule when checking in
• Payment will be collected upon check-in
• Contact the resort directly for any changes or cancellations

Generated on: " . date('F j, Y \a\t g:i A') . "
";

if ($booking['special_requests']) {
    $schedule_content .= "\nSPECIAL REQUESTS\n================\n" . $booking['special_requests'] . "\n";
}

// Set headers for file download
header('Content-Type: text/plain');
header('Content-Disposition: attachment; filename="reservation-schedule-' . $booking['id'] . '.txt"');
header('Content-Length: ' . strlen($schedule_content));
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

echo $schedule_content;
exit();
?>

