<?php
// API hủy đặt vé máy bay
session_start();
require_once __DIR__ . '/../config/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = 'Vui lòng đăng nhập để hủy đặt chỗ';
    header('Location: ../index.php?group=user&page=login');
    exit;
}

$user_id = $_SESSION['user_id'];
$booking_ref = isset($_GET['ref']) ? trim($_GET['ref']) : '';

if (empty($booking_ref)) {
    $_SESSION['error_message'] = 'Mã đặt chỗ không hợp lệ';
    header('Location: ../index.php?group=user&page=bookings');
    exit;
}

// Start transaction
$conn->begin_transaction();

try {
    // Get booking details
    $query = "SELECT * FROM flight_bookings WHERE booking_reference = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $booking_ref, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $booking = $result->fetch_assoc();
    $stmt->close();
    
    if (!$booking) {
        throw new Exception("Không tìm thấy đặt chỗ");
    }
    
    // Check if booking can be cancelled
    if ($booking['booking_status'] === 'cancelled') {
        throw new Exception("Đặt chỗ này đã được hủy trước đó");
    }
    
    if ($booking['booking_status'] === 'completed') {
        throw new Exception("Không thể hủy đặt chỗ đã hoàn thành");
    }
    
    // Update booking status
    $update_booking = "UPDATE flight_bookings SET booking_status = 'cancelled', updated_at = NOW() WHERE id = ?";
    $stmt = $conn->prepare($update_booking);
    $stmt->bind_param("i", $booking['id']);
    
    if (!$stmt->execute()) {
        throw new Exception("Không thể cập nhật trạng thái đặt chỗ");
    }
    $stmt->close();
    
    // Return seats to flight
    $seat_field = ($booking['seat_class'] === 'business') ? 'business_seats' : 'economy_seats';
    $update_seats = "UPDATE flights SET $seat_field = $seat_field + ? WHERE id = ?";
    $stmt = $conn->prepare($update_seats);
    $stmt->bind_param("ii", $booking['passengers_count'], $booking['flight_id']);
    
    if (!$stmt->execute()) {
        throw new Exception("Không thể cập nhật số ghế");
    }
    $stmt->close();
    
    // Update payment status (in real app, process refund here)
    $update_payment = "UPDATE flight_payments SET payment_status = 'refunded' WHERE booking_id = ?";
    $stmt = $conn->prepare($update_payment);
    $stmt->bind_param("i", $booking['id']);
    $stmt->execute();
    $stmt->close();
    
    // Commit transaction
    $conn->commit();
    
    $_SESSION['success_message'] = 'Đặt chỗ đã được hủy thành công. Số tiền sẽ được hoàn lại trong 5-7 ngày làm việc.';
    header('Location: ../index.php?group=user&page=bookings');
    exit;
    
} catch (Exception $e) {
    // Rollback transaction
    $conn->rollback();
    
    error_log("Cancel booking error: " . $e->getMessage());
    $_SESSION['error_message'] = $e->getMessage();
    header('Location: ../index.php?group=user&page=bookings');
    exit;
}
?>
