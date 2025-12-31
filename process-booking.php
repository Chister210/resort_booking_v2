<?php
require_once 'config.php';
require_once 'includes/notification_functions.php';

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit;
    }
    redirect('index.php');
}

// Check if user is logged in (only for non-AJAX requests)
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) !== 'xmlhttprequest') {
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

// Get form data
$user_id = isset($_POST['user_id']) ? (int)$_POST['user_id'] : get_user_id();

// Validate user_id
if (!$user_id) {
    $error_msg = 'Session expired. Please login again.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    redirect('login.php');
}

// For AJAX requests, verify the user_id matches the session if session is available
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    $session_user_id = get_user_id();
    if ($session_user_id && $user_id !== $session_user_id) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Session validation failed.']);
        exit;
    }
}

// Get form data
$resort_id = (int)$_POST['resort_id'];
$room_id = (int)$_POST['room_id'];
$check_in = sanitize($_POST['check_in']);
$check_out = sanitize($_POST['check_out']);
$guests = (int)$_POST['guests'];
$total_amount = (float)$_POST['total_amount'];
$special_requests = sanitize($_POST['special_requests']);
$payment_method = sanitize($_POST['payment_method']);

// Validate required fields
if (!$room_id || !$check_in || !$check_out || !$guests) {
    $error_msg = 'Please fill in all required fields.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    $_SESSION['error'] = $error_msg;
    redirect('booking.php?' . http_build_query($_GET));
}

// Calculate nights
$nights = (strtotime($check_out) - strtotime($check_in)) / (60 * 60 * 24);
if ($nights < 1) {
    $error_msg = 'Invalid dates selected.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    $_SESSION['error'] = $error_msg;
    redirect('booking.php?' . http_build_query($_GET));
}

// Verify room is still available and get room details
$check_query = "SELECT r.* FROM rooms r
                WHERE r.id = ?
                AND r.status = 'available'
                AND r.capacity >= ?
                AND r.id NOT IN (
                    SELECT room_id FROM bookings
                    WHERE status IN ('pending', 'confirmed')
                    AND (
                        (check_in <= ? AND check_out > ?) OR
                        (check_in < ? AND check_out >= ?) OR
                        (check_in >= ? AND check_out <= ?)
                    )
                )";

$check_stmt = mysqli_prepare($conn, $check_query);
mysqli_stmt_bind_param($check_stmt, "iissssss",
    $room_id, $guests, $check_in, $check_in, $check_out, $check_out, $check_in, $check_out
);
mysqli_stmt_execute($check_stmt);
$check_result = mysqli_stmt_get_result($check_stmt);
$room_details = mysqli_fetch_assoc($check_result);

if (!$room_details) {
    $error_msg = 'Sorry, this room is no longer available for the selected dates.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    $_SESSION['error'] = $error_msg;
    redirect('resort-details.php?id=' . $resort_id);
}

// Validate total amount matches room price
$expected_total = $room_details['price_per_night'] * $nights;
if (abs($total_amount - $expected_total) > 0.01) { // Allow for small floating point differences
    $error_msg = 'Invalid total amount. Please refresh the page and try again.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    $_SESSION['error'] = $error_msg;
    redirect('booking.php?' . http_build_query($_GET));
}

// Create booking
$insert_query = "INSERT INTO bookings (user_id, resort_id, room_id, check_in, check_out, guests, total_amount, special_requests, status, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";

$insert_stmt = mysqli_prepare($conn, $insert_query);
mysqli_stmt_bind_param($insert_stmt, "iiissids",
    $user_id, $resort_id, $room_id, $check_in, $check_out, $guests, $total_amount, $special_requests
);

if (mysqli_stmt_execute($insert_stmt)) {
    $booking_id = mysqli_insert_id($conn);

    // Create notifications for admins
    $admin_users = get_admin_users();
    foreach ($admin_users as $admin) {
        add_notification($admin['id'], "New booking request from user ID {$user_id} for room ID {$room_id}", 'booking');
    }

    // Create payment record
    $payment_query = "INSERT INTO payments (reservation_id, amount, payment_method, status, created_at)
                     VALUES (?, ?, ?, 'pending', NOW())";
    $payment_stmt = mysqli_prepare($conn, $payment_query);
    mysqli_stmt_bind_param($payment_stmt, "ids", $booking_id, $total_amount, $payment_method);
    mysqli_stmt_execute($payment_stmt);

    // Get booking details for response
    $booking_query = "SELECT b.*, r.name as resort_name, r.location, rm.room_type
                     FROM bookings b
                     JOIN resorts r ON b.resort_id = r.id
                     JOIN rooms rm ON b.room_id = rm.id
                     WHERE b.id = ?";

    $booking_stmt = mysqli_prepare($conn, $booking_query);
    mysqli_stmt_bind_param($booking_stmt, "i", $booking_id);
    mysqli_stmt_execute($booking_stmt);
    $booking_result = mysqli_stmt_get_result($booking_stmt);
    $booking = mysqli_fetch_assoc($booking_result);

    // Return JSON response for AJAX
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'message' => 'Your booking has been created successfully!',
            'booking' => [
                'id' => $booking['id'],
                'resort_name' => $booking['resort_name'],
                'location' => $booking['location'],
                'room_type' => $booking['room_type'],
                'check_in' => date('M j, Y', strtotime($booking['check_in'])),
                'check_out' => date('M j, Y', strtotime($booking['check_out'])),
                'guests' => $booking['guests'],
                'total_amount' => number_format($booking['total_amount']),
                'status' => ucfirst($booking['status']),
                'nights' => $nights
            ]
        ]);
        exit;
    }

    // For regular form submission, redirect to confirmation page
    $_SESSION['success'] = 'Your booking has been created successfully!';
    redirect('booking-confirmation.php?id=' . $booking_id);
} else {
    $error_msg = 'Failed to create booking. Please try again.';
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error_msg]);
        exit;
    }
    $_SESSION['error'] = $error_msg;
    redirect('booking.php?' . http_build_query($_GET));
}
?>

