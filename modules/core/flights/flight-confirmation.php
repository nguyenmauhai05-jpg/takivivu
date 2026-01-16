<?php
// Trang xác nhận đặt vé thành công
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$booking_reference = isset($_GET['ref']) ? trim($_GET['ref']) : '';

if (empty($booking_reference)) {
    header('Location: index.php?group=core&page=flights');
    exit;
}

// Fetch booking details
$query = "SELECT fb.*, f.*, 
          f.airline, f.flight_number, f.from_city, f.to_city, 
          f.departure_time, f.arrival_time
          FROM flight_bookings fb
          JOIN flights f ON fb.flight_id = f.id
          WHERE fb.booking_reference = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("s", $booking_reference);
$stmt->execute();
$result = $stmt->get_result();
$booking = $result->fetch_assoc();
$stmt->close();

if (!$booking) {
    echo '<div style="padding: 40px; text-align: center;">
            <h3>Không tìm thấy thông tin đặt chỗ</h3>
            <p><a href="index.php?group=core&page=flights">Quay lại trang chủ</a></p>
          </div>';
    exit;
}

// Fetch passengers
$query_passengers = "SELECT * FROM flight_passengers WHERE booking_id = ?";
$stmt = $conn->prepare($query_passengers);
$stmt->bind_param("i", $booking['id']);
$stmt->execute();
$result = $stmt->get_result();
$passengers = [];
while ($row = $result->fetch_assoc()) {
    $passengers[] = $row;
}
$stmt->close();

// Fetch payment info
$query_payment = "SELECT * FROM flight_payments WHERE booking_id = ? ORDER BY payment_date DESC LIMIT 1";
$stmt = $conn->prepare($query_payment);
$stmt->bind_param("i", $booking['id']);
$stmt->execute();
$result = $stmt->get_result();
$payment = $result->fetch_assoc();
$stmt->close();

$departure_time = new DateTime($booking['departure_time']);
$arrival_time = new DateTime($booking['arrival_time']);
$duration = $departure_time->diff($arrival_time);
?>

<style>
.confirmation-container {
  max-width: 900px;
  margin: 0 auto;
  padding: 20px;
}

.success-header {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
  color: #fff;
  border-radius: 12px;
  padding: 40px;
  text-align: center;
  margin-bottom: 24px;
  box-shadow: 0 4px 16px rgba(16, 185, 129, 0.2);
}

.success-icon {
  font-size: 64px;
  margin-bottom: 16px;
  animation: checkmark 0.5s ease;
}

@keyframes checkmark {
  0% { transform: scale(0); }
  50% { transform: scale(1.2); }
  100% { transform: scale(1); }
}

.success-title {
  font-size: 28px;
  font-weight: 700;
  margin-bottom: 12px;
}

.success-subtitle {
  font-size: 16px;
  opacity: 0.95;
}

.booking-ref {
  display: inline-block;
  background: rgba(255, 255, 255, 0.2);
  padding: 8px 16px;
  border-radius: 8px;
  font-size: 20px;
  font-weight: 700;
  margin-top: 16px;
  letter-spacing: 2px;
}

.confirmation-card {
  background: #fff;
  border-radius: 12px;
  padding: 32px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  margin-bottom: 20px;
}

.section-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
  padding-bottom: 12px;
  border-bottom: 2px solid #e2e8f0;
}

.flight-details {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  gap: 24px;
  align-items: center;
  padding: 24px;
  background: #f8fafc;
  border-radius: 8px;
  margin-bottom: 20px;
}

.flight-point {
  text-align: center;
}

.flight-time-large {
  font-size: 32px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 8px;
}

.flight-city-large {
  font-size: 16px;
  color: #64748b;
  font-weight: 600;
}

.flight-date {
  font-size: 14px;
  color: #94a3b8;
  margin-top: 4px;
}

.flight-arrow-large {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
}

.arrow-line-large {
  width: 100px;
  height: 3px;
  background: #cbd5e1;
  position: relative;
}

.arrow-line-large::after {
  content: '✈️';
  position: absolute;
  right: -15px;
  top: -12px;
  font-size: 20px;
}

.duration-large {
  font-size: 14px;
  color: #64748b;
  font-weight: 600;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
  margin-bottom: 20px;
}

.info-item {
  padding: 16px;
  background: #f8fafc;
  border-radius: 8px;
  border-left: 4px solid #0072c6;
}

.info-label {
  font-size: 12px;
  color: #64748b;
  margin-bottom: 6px;
  text-transform: uppercase;
  font-weight: 600;
}

.info-value {
  font-size: 16px;
  color: #0f172a;
  font-weight: 700;
}

.passengers-list {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.passenger-item {
  padding: 16px;
  background: #f8fafc;
  border-radius: 8px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.passenger-name {
  font-size: 15px;
  font-weight: 600;
  color: #0f172a;
}

.passenger-extras {
  display: flex;
  gap: 8px;
  font-size: 12px;
}

.extra-badge {
  padding: 4px 8px;
  background: #e0f2fe;
  color: #0369a1;
  border-radius: 4px;
  font-weight: 600;
}

.price-breakdown {
  padding: 20px;
  background: #f8fafc;
  border-radius: 8px;
}

.price-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  font-size: 14px;
}

.price-label {
  color: #64748b;
}

.price-value {
  font-weight: 600;
  color: #0f172a;
}

.price-total {
  margin-top: 12px;
  padding-top: 12px;
  border-top: 2px solid #cbd5e1;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.total-label {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
}

.total-value {
  font-size: 24px;
  font-weight: 700;
  color: #10b981;
}

.action-buttons {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-top: 24px;
}

.btn-action {
  padding: 14px 24px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  text-align: center;
  text-decoration: none;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-primary {
  background: #0072c6;
  color: #fff;
  border: none;
}

.btn-primary:hover {
  background: #005a9e;
  transform: translateY(-2px);
}

.btn-secondary {
  background: #fff;
  color: #0072c6;
  border: 2px solid #0072c6;
}

.btn-secondary:hover {
  background: #f8fafc;
}

.important-notice {
  background: #fef3c7;
  border-left: 4px solid #f59e0b;
  padding: 16px;
  border-radius: 8px;
  margin-top: 20px;
}

.notice-title {
  font-size: 14px;
  font-weight: 700;
  color: #92400e;
  margin-bottom: 8px;
}

.notice-text {
  font-size: 13px;
  color: #78350f;
  line-height: 1.6;
}

.payment-status {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 6px 12px;
  background: #d1fae5;
  color: #065f46;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
}

@media print {
  .action-buttons, .btn-action {
    display: none;
  }
}
</style>

<div class="confirmation-container">
  <!-- Success Header -->
  <div class="success-header">
    <div class="success-icon">✅</div>
    <h1 class="success-title">Đặt vé thành công!</h1>
    <p class="success-subtitle">Cảm ơn bạn đã đặt vé với Takivivu. Thông tin đặt chỗ đã được gửi đến email của bạn.</p>
    <div class="booking-ref"><?php echo htmlspecialchars($booking_reference); ?></div>
  </div>

  <!-- Flight Details -->
  <div class="confirmation-card">
    <div class="section-title">✈️ Thông tin chuyến bay</div>
    
    <div class="flight-details">
      <div class="flight-point">
        <div class="flight-time-large"><?php echo $departure_time->format('H:i'); ?></div>
        <div class="flight-city-large"><?php echo htmlspecialchars($booking['from_city']); ?></div>
        <div class="flight-date"><?php echo $departure_time->format('d/m/Y'); ?></div>
      </div>
      
      <div class="flight-arrow-large">
        <div class="duration-large"><?php echo $duration->h . 'h ' . $duration->i . 'p'; ?></div>
        <div class="arrow-line-large"></div>
      </div>
      
      <div class="flight-point">
        <div class="flight-time-large"><?php echo $arrival_time->format('H:i'); ?></div>
        <div class="flight-city-large"><?php echo htmlspecialchars($booking['to_city']); ?></div>
        <div class="flight-date"><?php echo $arrival_time->format('d/m/Y'); ?></div>
      </div>
    </div>
    
    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">Hãng hàng không</div>
        <div class="info-value"><?php echo htmlspecialchars($booking['airline']); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Số hiệu chuyến bay</div>
        <div class="info-value"><?php echo htmlspecialchars($booking['flight_number']); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Hạng ghế</div>
        <div class="info-value"><?php echo ($booking['seat_class'] === 'business' ? 'Thương gia' : 'Phổ thông'); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Số lượng hành khách</div>
        <div class="info-value"><?php echo $booking['passengers_count']; ?> người</div>
      </div>
    </div>
  </div>

  <!-- Contact Information -->
  <div class="confirmation-card">
    <div class="section-title">📧 Thông tin liên hệ</div>
    
    <div class="info-grid">
      <div class="info-item">
        <div class="info-label">Tên liên hệ</div>
        <div class="info-value">
          <?php echo htmlspecialchars($booking['contact_first_name'] . ' ' . $booking['contact_last_name']); ?>
        </div>
      </div>
      <div class="info-item">
        <div class="info-label">Email</div>
        <div class="info-value"><?php echo htmlspecialchars($booking['contact_email']); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Số điện thoại</div>
        <div class="info-value"><?php echo htmlspecialchars($booking['contact_phone']); ?></div>
      </div>
      <div class="info-item">
        <div class="info-label">Trạng thái thanh toán</div>
        <div class="info-value">
          <span class="payment-status">✓ Đã thanh toán</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Passengers -->
  <div class="confirmation-card">
    <div class="section-title">👥 Danh sách hành khách</div>
    
    <div class="passengers-list">
      <?php foreach ($passengers as $index => $passenger): ?>
      <div class="passenger-item">
        <div>
          <div class="passenger-name">
            <?php echo ($index + 1); ?>. 
            <?php echo htmlspecialchars($passenger['title'] . ' ' . $passenger['first_name'] . ' ' . $passenger['last_name']); ?>
          </div>
          <div style="font-size: 12px; color: #94a3b8; margin-top: 4px;">
            Ngày sinh: <?php echo date('d/m/Y', strtotime($passenger['date_of_birth'])); ?>
          </div>
        </div>
        <div class="passenger-extras">
          <?php if ($passenger['has_baggage']): ?>
          <span class="extra-badge">🧳 Hành lý</span>
          <?php endif; ?>
          <?php if ($passenger['has_meal']): ?>
          <span class="extra-badge">🍽️ Suất ăn</span>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Payment Details -->
  <div class="confirmation-card">
    <div class="section-title">💰 Chi tiết thanh toán</div>
    
    <div class="price-breakdown">
      <div class="price-row">
        <span class="price-label">Giá vé (<?php echo $booking['passengers_count']; ?> người)</span>
        <span class="price-value"><?php echo number_format($booking['subtotal'], 0, ',', '.'); ?> ₫</span>
      </div>
      <div class="price-row">
        <span class="price-label">Thuế VAT (10%)</span>
        <span class="price-value"><?php echo number_format($booking['vat'], 0, ',', '.'); ?> ₫</span>
      </div>
      <div class="price-row">
        <span class="price-label">Phí dịch vụ</span>
        <span class="price-value"><?php echo number_format($booking['service_fee'], 0, ',', '.'); ?> ₫</span>
      </div>
      <div class="price-row">
        <span class="price-label">Bảo hiểm</span>
        <span class="price-value"><?php echo number_format($booking['insurance'], 0, ',', '.'); ?> ₫</span>
      </div>
      <?php if ($booking['baggage_fee'] > 0): ?>
      <div class="price-row">
        <span class="price-label">Phí hành lý</span>
        <span class="price-value"><?php echo number_format($booking['baggage_fee'], 0, ',', '.'); ?> ₫</span>
      </div>
      <?php endif; ?>
      <?php if ($booking['meal_fee'] > 0): ?>
      <div class="price-row">
        <span class="price-label">Phí suất ăn</span>
        <span class="price-value"><?php echo number_format($booking['meal_fee'], 0, ',', '.'); ?> ₫</span>
      </div>
      <?php endif; ?>
      
      <div class="price-total">
        <span class="total-label">Tổng thanh toán</span>
        <span class="total-value"><?php echo number_format($booking['total_price'], 0, ',', '.'); ?> ₫</span>
      </div>
    </div>
    
    <?php if ($payment): ?>
    <div style="margin-top: 16px; padding: 12px; background: #f1f5f9; border-radius: 8px; font-size: 13px; color: #64748b;">
      <strong>Mã giao dịch:</strong> <?php echo htmlspecialchars($payment['transaction_id']); ?><br>
      <strong>Phương thức:</strong> 
      <?php 
        $methods = [
          'card' => 'Thẻ tín dụng/ghi nợ',
          'bank_transfer' => 'Chuyển khoản ngân hàng',
          'e_wallet' => 'Ví điện tử'
        ];
        echo isset($methods[$payment['payment_method']]) ? $methods[$payment['payment_method']] : $payment['payment_method'];
      ?><br>
      <strong>Ngày thanh toán:</strong> <?php echo date('d/m/Y H:i', strtotime($payment['payment_date'])); ?>
    </div>
    <?php endif; ?>
  </div>

  <!-- Important Notice -->
  <div class="important-notice">
    <div class="notice-title">⚠️ Lưu ý quan trọng</div>
    <div class="notice-text">
      • Vui lòng có mặt tại sân bay trước giờ khởi hành ít nhất 2 giờ đối với chuyến bay nội địa và 3 giờ đối với chuyến bay quốc tế.<br>
      • Mang theo giấy tờ tùy thân hợp lệ (CMND/CCCD/Hộ chiếu).<br>
      • Tên hành khách phải trùng khớp với giấy tờ tùy thân.<br>
      • Liên hệ tổng đài <strong>1900-xxxx</strong> nếu cần hỗ trợ.
    </div>
  </div>

  <!-- Action Buttons -->
  <div class="action-buttons">
    <button class="btn-action btn-primary" onclick="window.print()">
      🖨️ In vé
    </button>
    <a href="index.php?group=user&page=bookings" class="btn-action btn-secondary">
      📋 Xem đặt chỗ của tôi
    </a>
    <button class="btn-action btn-primary" onclick="downloadTicket()">
      📥 Tải vé PDF
    </button>
    <a href="index.php?group=core&page=flights" class="btn-action btn-secondary">
      🔍 Đặt vé mới
    </a>
  </div>
</div>

<script>
function downloadTicket() {
  alert('Chức năng tải vé PDF đang được phát triển. Hiện tại bạn có thể dùng chức năng In vé.');
  // In production, this would trigger a PDF download
  // window.location.href = 'api/download-ticket.php?ref=<?php echo $booking_reference; ?>';
}
</script>
