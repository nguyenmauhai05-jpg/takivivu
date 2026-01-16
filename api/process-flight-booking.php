<?php
// API xử lý đặt vé máy bay
session_start();
require_once __DIR__ . '/../config/db.php';

header('Content-Type: application/json');

// Check if booking data exists in session
if (!isset($_SESSION['pending_booking'])) {
    header('Location: ../index.php?group=core&page=flights');
    exit;
}

$booking_data = $_SESSION['pending_booking'];
$flight_id = $booking_data['flight_id'];
$passengers_count = $booking_data['passengers_count'];
$seat_class = $booking_data['seat_class'];
$total_price = $booking_data['total_price'];
$contact = $booking_data['contact'];
$passengers = $booking_data['passengers'];
$flight = $booking_data['flight_data'];

// Get payment method
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'card';

// Start transaction
$conn->begin_transaction();

try {
    // Generate booking reference
    $booking_reference = 'TB' . strtoupper(substr(md5(uniqid()), 0, 8));
    
    // Check if user is logged in
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    
    // Calculate prices
    $price_per_ticket = ($seat_class === 'business') ? $flight['business_price'] : $flight['economy_price'];
    $subtotal = $price_per_ticket * $passengers_count;
    $vat = $subtotal * 0.10;
    $service_fee = 50000;
    $insurance = 20000 * $passengers_count;
    
    // Calculate extras
    $baggage_total = 0;
    $meal_total = 0;
    foreach ($passengers as $passenger) {
        if (isset($passenger['add_baggage']) && $passenger['add_baggage']) {
            $baggage_total += 200000;
        }
        if (isset($passenger['meal']) && $passenger['meal']) {
            $meal_total += 150000;
        }
    }
    
    $final_total = $subtotal + $vat + $service_fee + $insurance + $baggage_total + $meal_total;
    
    // Insert booking
    $status = 'confirmed'; // In production, this would be 'pending' until payment is verified
    $payment_status = 'completed'; // Simulated payment
    
    $insert_booking = "INSERT INTO flight_bookings 
        (user_id, flight_id, booking_reference, passengers_count, seat_class, 
         contact_first_name, contact_last_name, contact_email, contact_phone,
         subtotal, vat, service_fee, insurance, baggage_fee, meal_fee, total_price,
         payment_method, payment_status, booking_status, booking_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
    
    $stmt = $conn->prepare($insert_booking);
    $stmt->bind_param("iisisssssdddddddsss", 
        $user_id, $flight_id, $booking_reference, $passengers_count, $seat_class,
        $contact['first_name'], $contact['last_name'], $contact['email'], $contact['phone'],
        $subtotal, $vat, $service_fee, $insurance, $baggage_total, $meal_total, $final_total,
        $payment_method, $payment_status, $status
    );
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to create booking: " . $stmt->error);
    }
    
    $booking_id = $conn->insert_id;
    $stmt->close();
    
    // Insert passengers
    foreach ($passengers as $passenger) {
        $has_baggage = isset($passenger['add_baggage']) && $passenger['add_baggage'] ? 1 : 0;
        $has_meal = isset($passenger['meal']) && $passenger['meal'] ? 1 : 0;
        
        $insert_passenger = "INSERT INTO flight_passengers 
            (booking_id, title, first_name, last_name, date_of_birth, has_baggage, has_meal)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($insert_passenger);
        $stmt->bind_param("issssii",
            $booking_id,
            $passenger['title'],
            $passenger['first_name'],
            $passenger['last_name'],
            $passenger['dob'],
            $has_baggage,
            $has_meal
        );
        
        if (!$stmt->execute()) {
            throw new Exception("Failed to add passenger: " . $stmt->error);
        }
        $stmt->close();
    }
    
    // Update flight seats
    $seat_field = ($seat_class === 'business') ? 'business_seats' : 'economy_seats';
    $update_seats = "UPDATE flights SET $seat_field = $seat_field - ? WHERE id = ?";
    $stmt = $conn->prepare($update_seats);
    $stmt->bind_param("ii", $passengers_count, $flight_id);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to update seats: " . $stmt->error);
    }
    $stmt->close();
    
    // Create payment record
    $transaction_id = 'TXN' . strtoupper(substr(md5(uniqid()), 0, 12));
    $insert_payment = "INSERT INTO flight_payments 
        (booking_id, transaction_id, payment_method, amount, payment_status, payment_date)
        VALUES (?, ?, ?, ?, 'completed', NOW())";
    
    $stmt = $conn->prepare($insert_payment);
    $stmt->bind_param("issd", $booking_id, $transaction_id, $payment_method, $final_total);
    
    if (!$stmt->execute()) {
        throw new Exception("Failed to record payment: " . $stmt->error);
    }
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    // Clear session data
    unset($_SESSION['pending_booking']);
    
    // Store success data
    $_SESSION['booking_success'] = [
        'booking_id' => $booking_id,
        'booking_reference' => $booking_reference,
        'transaction_id' => $transaction_id
    ];
    
    // Redirect to confirmation page
    header('Location: ../index.php?group=core&page=flight-confirmation&ref=' . $booking_reference);
    exit;
    
} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    
    // Log error
    error_log("Flight booking error: " . $e->getMessage());
    
    // Redirect back with error
    $_SESSION['booking_error'] = "Có lỗi xảy ra khi xử lý đặt chỗ. Vui lòng thử lại.";
    header('Location: ../index.php?group=core&page=flight-payment');
    exit;
}
?>
