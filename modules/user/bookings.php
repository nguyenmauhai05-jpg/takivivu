<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Kiểm tra đăng nhập
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?group=user&page=login');
    exit;
}

$user_id = $_SESSION['user_id'];

// Lấy danh sách đặt vé máy bay
$query_flights = "SELECT fb.*, f.airline, f.flight_number, f.from_city, f.to_city, 
                  f.departure_time, f.arrival_time
                  FROM flight_bookings fb
                  JOIN flights f ON fb.flight_id = f.id
                  WHERE fb.user_id = ?
                  ORDER BY fb.booking_date DESC";

$stmt = $conn->prepare($query_flights);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$flight_bookings = [];
while ($row = $result->fetch_assoc()) {
    $flight_bookings[] = $row;
}
$stmt->close();
?>

<style>
.bookings-container {
    max-width: 1240px;
    margin: 40px auto;
    padding: 0 20px;
}
.page-header {
    margin-bottom: 30px;
}
.page-header h1 {
    margin: 0 0 10px;
    font-size: 32px;
    color: #0f172a;
}
.page-header p {
    margin: 0;
    color: #64748b;
    font-size: 16px;
}
.tabs {
    display: flex;
    gap: 20px;
    border-bottom: 2px solid #e2e8f0;
    margin-bottom: 30px;
}
.tab {
    padding: 12px 0;
    font-size: 16px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    border-bottom: 3px solid transparent;
    transition: all 0.2s;
}
.tab.active {
    color: #ff6a00;
    border-bottom-color: #ff6a00;
}
.booking-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
    display: grid;
    grid-template-columns: 80px 1fr auto;
    gap: 16px;
    align-items: start;
}
.booking-icon {
    width: 80px;
    height: 80px;
    background: #f8fafc;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
}
.booking-info h3 {
    margin: 0 0 8px;
    font-size: 18px;
    color: #0f172a;
}
.booking-info p {
    margin: 4px 0;
    font-size: 14px;
    color: #64748b;
}
.booking-status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    margin-top: 8px;
}
.booking-status.confirmed {
    background: #d1fae5;
    color: #065f46;
}
.booking-status.pending {
    background: #fef3c7;
    color: #92400e;
}
.booking-status.cancelled {
    background: #fee2e2;
    color: #991b1b;
}
.booking-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.btn-action {
    padding: 8px 16px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.btn-action:hover {
    border-color: #ff6a00;
    color: #ff6a00;
}
.empty-state {
    text-align: center;
    padding: 60px 20px;
}
.empty-state img {
    width: 200px;
    margin-bottom: 20px;
    opacity: 0.6;
}
.empty-state h3 {
    margin: 0 0 10px;
    font-size: 20px;
    color: #0f172a;
}
.empty-state p {
    margin: 0 0 20px;
    color: #64748b;
}
</style>

<div class="bookings-container">
    <div class="page-header">
        <h1>Đặt chỗ của tôi</h1>
        <p>Quản lý tất cả đặt chỗ của bạn tại một nơi</p>
    </div>

    <div class="tabs">
        <div class="tab active">Tất cả</div>
        <div class="tab">Sắp tới</div>
        <div class="tab">Đã hoàn thành</div>
        <div class="tab">Đã hủy</div>
    </div>

    <?php if (count($flight_bookings) > 0): ?>
        <?php foreach ($flight_bookings as $booking): 
            $departure_time = new DateTime($booking['departure_time']);
            $status_class = strtolower($booking['booking_status']);
            $status_text = [
                'pending' => 'Đang xử lý',
                'confirmed' => 'Đã xác nhận',
                'cancelled' => 'Đã hủy',
                'completed' => 'Hoàn thành'
            ];
        ?>
        <div class="booking-card">
            <div class="booking-icon">✈️</div>
            <div class="booking-info">
                <h3>Vé máy bay <?php echo htmlspecialchars($booking['from_city'] . ' - ' . $booking['to_city']); ?></h3>
                <p>Hãng bay: <strong><?php echo htmlspecialchars($booking['airline']); ?></strong> - <?php echo htmlspecialchars($booking['flight_number']); ?></p>
                <p>Ngày khởi hành: <?php echo $departure_time->format('d/m/Y - H:i'); ?></p>
                <p>Mã đặt chỗ: <strong><?php echo htmlspecialchars($booking['booking_reference']); ?></strong></p>
                <p>Hành khách: <?php echo $booking['passengers_count']; ?> người - Hạng <?php echo ($booking['seat_class'] === 'business' ? 'Thương gia' : 'Phổ thông'); ?></p>
                <p>Tổng tiền: <strong style="color: #ff6600;"><?php echo number_format($booking['total_price'], 0, ',', '.'); ?> ₫</strong></p>
                <span class="booking-status <?php echo $status_class; ?>">
                    <?php echo isset($status_text[$booking['booking_status']]) ? $status_text[$booking['booking_status']] : $booking['booking_status']; ?>
                </span>
            </div>
            <div class="booking-actions">
                <a href="index.php?group=core&page=flight-confirmation&ref=<?php echo urlencode($booking['booking_reference']); ?>" class="btn-action">Xem chi tiết</a>
                <?php if ($booking['booking_status'] === 'confirmed' && strtotime($booking['departure_time']) > time()): ?>
                <button class="btn-action" onclick="cancelBooking('<?php echo htmlspecialchars($booking['booking_reference']); ?>')">Hủy đặt chỗ</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <svg width="200" height="200" viewBox="0 0 200 200" fill="none">
                <circle cx="100" cy="100" r="80" fill="#f1f5f9"/>
                <path d="M70 90 L90 110 L130 70" stroke="#cbd5e1" stroke-width="8" stroke-linecap="round"/>
            </svg>
            <h3>Chưa có đặt chỗ nào</h3>
            <p>Hãy bắt đầu khám phá và đặt chỗ ngay hôm nay!</p>
            <a href="index.php?group=core&page=flights" class="btn-action" style="display:inline-block; padding:12px 24px; background:#ff6a00; color:#fff; border:none;">Đặt vé ngay</a>
        </div>
    <?php endif; ?>
</div>

<script>
function cancelBooking(bookingRef) {
    if (confirm('Bạn có chắc muốn hủy đặt chỗ này? Phí hủy có thể được áp dụng.')) {
        // Redirect to cancel booking API
        window.location.href = 'api/cancel-flight-booking.php?ref=' + encodeURIComponent(bookingRef);
    }
}
</script>
