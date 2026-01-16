<?php
// Trang điền thông tin đặt vé máy bay
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get parameters
$flight_id = isset($_GET['flight_id']) ? (int)$_GET['flight_id'] : 0;
$passengers = isset($_GET['passengers']) ? (int)$_GET['passengers'] : 1;
$seat_class = isset($_GET['seat_class']) ? $_GET['seat_class'] : 'economy';

if (!$flight_id) {
    header('Location: index.php?group=core&page=flights');
    exit;
}

// Fetch flight details
$query = "SELECT * FROM flights WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $flight_id);
$stmt->execute();
$result = $stmt->get_result();
$flight = $result->fetch_assoc();
$stmt->close();

if (!$flight) {
    header('Location: index.php?group=core&page=flights');
    exit;
}

$price_per_ticket = ($seat_class === 'business') ? $flight['business_price'] : $flight['economy_price'];
$total_price = $price_per_ticket * $passengers;

// VAT and fees
$vat_rate = 0.10; // 10% VAT
$service_fee = 50000; // 50,000 VND service fee
$insurance_fee = 20000; // 20,000 VND per person

$vat_amount = $total_price * $vat_rate;
$total_insurance = $insurance_fee * $passengers;
$final_total = $total_price + $vat_amount + $service_fee + $total_insurance;

$departure_time = new DateTime($flight['departure_time']);
$arrival_time = new DateTime($flight['arrival_time']);
?>

<style>
.booking-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 20px;
  display: grid;
  grid-template-columns: 1fr 400px;
  gap: 24px;
}

.booking-main {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.booking-card {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.card-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 20px;
  display: flex;
  align-items: center;
  gap: 10px;
}

.flight-summary {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  gap: 16px;
  align-items: center;
  padding: 20px;
  background: #f8fafc;
  border-radius: 8px;
  margin-bottom: 16px;
}

.flight-info {
  text-align: center;
}

.flight-time-big {
  font-size: 28px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 4px;
}

.flight-city {
  font-size: 14px;
  color: #64748b;
}

.flight-arrow {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
}

.arrow-line {
  width: 80px;
  height: 2px;
  background: #cbd5e1;
  position: relative;
}

.arrow-line::after {
  content: '▶';
  position: absolute;
  right: -10px;
  top: -8px;
  color: #cbd5e1;
}

.duration-text {
  font-size: 12px;
  color: #64748b;
}

.flight-meta {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
  padding: 16px;
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
}

.meta-item {
  text-align: center;
}

.meta-label {
  font-size: 12px;
  color: #64748b;
  margin-bottom: 4px;
}

.meta-value {
  font-size: 14px;
  font-weight: 600;
  color: #0f172a;
}

.form-section {
  margin-bottom: 24px;
}

.section-header {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 16px;
  padding-bottom: 8px;
  border-bottom: 2px solid #e2e8f0;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 16px;
}

.form-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.form-field.full-width {
  grid-column: 1 / -1;
}

.form-field label {
  font-size: 13px;
  font-weight: 600;
  color: #475569;
}

.form-field input,
.form-field select {
  padding: 12px;
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.2s;
}

.form-field input:focus,
.form-field select:focus {
  outline: none;
  border-color: #0072c6;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.passenger-card {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 20px;
  margin-bottom: 16px;
}

.passenger-header {
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.checkbox-field {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
}

.checkbox-field input[type="checkbox"] {
  width: 18px;
  height: 18px;
  cursor: pointer;
}

.checkbox-field label {
  font-size: 14px;
  color: #475569;
  cursor: pointer;
}

.booking-sidebar {
  position: sticky;
  top: 20px;
  height: fit-content;
}

.summary-card {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.summary-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 20px;
}

.summary-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f1f5f9;
}

.summary-item:last-child {
  border-bottom: none;
}

.summary-label {
  font-size: 14px;
  color: #64748b;
}

.summary-value {
  font-size: 14px;
  font-weight: 600;
  color: #0f172a;
}

.summary-total {
  margin-top: 16px;
  padding-top: 16px;
  border-top: 2px solid #e2e8f0;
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
  color: #ff6600;
}

.btn-continue {
  width: 100%;
  padding: 16px;
  background: #ff6600;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  margin-top: 20px;
  transition: all 0.2s;
}

.btn-continue:hover {
  background: #ff5500;
  transform: translateY(-2px);
}

.btn-back {
  width: 100%;
  padding: 12px;
  background: #fff;
  color: #0072c6;
  border: 2px solid #0072c6;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  margin-top: 12px;
  transition: all 0.2s;
}

.btn-back:hover {
  background: #f8fafc;
}

.error-message {
  background: #fee;
  color: #c33;
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
  border-left: 4px solid #c33;
  font-size: 14px;
}

@media (max-width: 968px) {
  .booking-container {
    grid-template-columns: 1fr;
  }
  
  .booking-sidebar {
    position: static;
  }
}
</style>

<div class="booking-container">
  <!-- Main Content -->
  <div class="booking-main">
    <!-- Flight Details Card -->
    <div class="booking-card">
      <div class="card-title">✈️ Chi tiết chuyến bay</div>
      
      <div class="flight-summary">
        <div class="flight-info">
          <div class="flight-time-big"><?php echo $departure_time->format('H:i'); ?></div>
          <div class="flight-city"><?php echo htmlspecialchars($flight['from_city']); ?></div>
          <div class="flight-city"><?php echo $departure_time->format('d/m/Y'); ?></div>
        </div>
        
        <div class="flight-arrow">
          <div class="duration-text">
            <?php 
            $duration = $departure_time->diff($arrival_time);
            echo $duration->h . 'h ' . $duration->i . 'p';
            ?>
          </div>
          <div class="arrow-line"></div>
        </div>
        
        <div class="flight-info">
          <div class="flight-time-big"><?php echo $arrival_time->format('H:i'); ?></div>
          <div class="flight-city"><?php echo htmlspecialchars($flight['to_city']); ?></div>
          <div class="flight-city"><?php echo $arrival_time->format('d/m/Y'); ?></div>
        </div>
      </div>
      
      <div class="flight-meta">
        <div class="meta-item">
          <div class="meta-label">Hãng bay</div>
          <div class="meta-value"><?php echo htmlspecialchars($flight['airline']); ?></div>
        </div>
        <div class="meta-item">
          <div class="meta-label">Số hiệu</div>
          <div class="meta-value"><?php echo htmlspecialchars($flight['flight_number']); ?></div>
        </div>
        <div class="meta-item">
          <div class="meta-label">Hạng vé</div>
          <div class="meta-value"><?php echo ($seat_class === 'business' ? 'Thương gia' : 'Phổ thông'); ?></div>
        </div>
      </div>
    </div>

    <!-- Contact Information -->
    <div class="booking-card">
      <div class="card-title">📧 Thông tin liên hệ</div>
      
      <form id="bookingForm" method="POST" action="index.php?group=core&page=flight-payment">
        <div id="errorContainer"></div>
        
        <div class="form-section">
          <div class="form-grid">
            <div class="form-field">
              <label>Họ và tên đệm *</label>
              <input type="text" name="contact_first_name" required placeholder="Nguyễn Văn">
            </div>
            <div class="form-field">
              <label>Tên *</label>
              <input type="text" name="contact_last_name" required placeholder="A">
            </div>
            <div class="form-field">
              <label>Email *</label>
              <input type="email" name="contact_email" required placeholder="email@example.com">
            </div>
            <div class="form-field">
              <label>Số điện thoại *</label>
              <input type="tel" name="contact_phone" required placeholder="0912345678">
            </div>
          </div>
        </div>

        <!-- Passengers Information -->
        <div class="form-section">
          <div class="section-header">👤 Thông tin hành khách</div>
          
          <?php for ($i = 1; $i <= $passengers; $i++): ?>
          <div class="passenger-card">
            <div class="passenger-header">Hành khách <?php echo $i; ?></div>
            
            <div class="form-grid">
              <div class="form-field">
                <label>Danh xưng *</label>
                <select name="passengers[<?php echo $i; ?>][title]" required>
                  <option value="">Chọn</option>
                  <option value="Mr">Ông</option>
                  <option value="Mrs">Bà</option>
                  <option value="Ms">Cô/Chị</option>
                </select>
              </div>
              <div class="form-field">
                <label>Họ và tên đệm *</label>
                <input type="text" name="passengers[<?php echo $i; ?>][first_name]" required placeholder="NGUYEN VAN">
              </div>
              <div class="form-field">
                <label>Tên *</label>
                <input type="text" name="passengers[<?php echo $i; ?>][last_name]" required placeholder="A">
              </div>
              <div class="form-field">
                <label>Ngày sinh *</label>
                <input type="date" name="passengers[<?php echo $i; ?>][dob]" required max="<?php echo date('Y-m-d'); ?>">
              </div>
            </div>
            
            <div class="checkbox-field">
              <input type="checkbox" name="passengers[<?php echo $i; ?>][add_baggage]" id="baggage<?php echo $i; ?>">
              <label for="baggage<?php echo $i; ?>">Thêm hành lý ký gửi 20kg (+200,000 ₫)</label>
            </div>
            
            <div class="checkbox-field">
              <input type="checkbox" name="passengers[<?php echo $i; ?>][meal]" id="meal<?php echo $i; ?>">
              <label for="meal<?php echo $i; ?>">Đặt suất ăn đặc biệt (+150,000 ₫)</label>
            </div>
          </div>
          <?php endfor; ?>
        </div>

        <!-- Hidden fields -->
        <input type="hidden" name="flight_id" value="<?php echo $flight_id; ?>">
        <input type="hidden" name="passengers_count" value="<?php echo $passengers; ?>">
        <input type="hidden" name="seat_class" value="<?php echo $seat_class; ?>">
        <input type="hidden" name="total_price" value="<?php echo $final_total; ?>">
      </form>
    </div>
  </div>

  <!-- Sidebar -->
  <div class="booking-sidebar">
    <div class="summary-card">
      <div class="summary-title">Tóm tắt giá</div>
      
      <div class="summary-item">
        <span class="summary-label">Giá vé (<?php echo $passengers; ?> người)</span>
        <span class="summary-value"><?php echo number_format($total_price, 0, ',', '.'); ?> ₫</span>
      </div>
      
      <div class="summary-item">
        <span class="summary-label">Thuế VAT (10%)</span>
        <span class="summary-value"><?php echo number_format($vat_amount, 0, ',', '.'); ?> ₫</span>
      </div>
      
      <div class="summary-item">
        <span class="summary-label">Phí dịch vụ</span>
        <span class="summary-value"><?php echo number_format($service_fee, 0, ',', '.'); ?> ₫</span>
      </div>
      
      <div class="summary-item">
        <span class="summary-label">Bảo hiểm (<?php echo $passengers; ?> người)</span>
        <span class="summary-value"><?php echo number_format($total_insurance, 0, ',', '.'); ?> ₫</span>
      </div>
      
      <div class="summary-total">
        <span class="total-label">Tổng cộng</span>
        <span class="total-value"><?php echo number_format($final_total, 0, ',', '.'); ?> ₫</span>
      </div>
      
      <button type="button" class="btn-continue" onclick="submitBooking()">
        Tiếp tục thanh toán
      </button>
      
      <button type="button" class="btn-back" onclick="history.back()">
        ← Quay lại
      </button>
    </div>
  </div>
</div>

<script>
function submitBooking() {
  const form = document.getElementById('bookingForm');
  const errorContainer = document.getElementById('errorContainer');
  
  // Clear previous errors
  errorContainer.innerHTML = '';
  
  // Validate form
  if (!form.checkValidity()) {
    errorContainer.innerHTML = '<div class="error-message">Vui lòng điền đầy đủ thông tin bắt buộc (*)</div>';
    form.reportValidity();
    return;
  }
  
  // Submit form
  form.submit();
}

// Auto-uppercase passenger names
document.querySelectorAll('input[name*="[first_name]"], input[name*="[last_name]"]').forEach(input => {
  input.addEventListener('input', function() {
    this.value = this.value.toUpperCase();
  });
});
</script>
