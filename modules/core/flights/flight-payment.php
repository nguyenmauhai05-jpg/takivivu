<?php
// Trang thanh toán vé máy bay
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php?group=core&page=flights');
    exit;
}

// Get booking data
$flight_id = isset($_POST['flight_id']) ? (int)$_POST['flight_id'] : 0;
$passengers_count = isset($_POST['passengers_count']) ? (int)$_POST['passengers_count'] : 0;
$seat_class = isset($_POST['seat_class']) ? $_POST['seat_class'] : 'economy';
$total_price = isset($_POST['total_price']) ? (float)$_POST['total_price'] : 0;

$contact_first_name = isset($_POST['contact_first_name']) ? trim($_POST['contact_first_name']) : '';
$contact_last_name = isset($_POST['contact_last_name']) ? trim($_POST['contact_last_name']) : '';
$contact_email = isset($_POST['contact_email']) ? trim($_POST['contact_email']) : '';
$contact_phone = isset($_POST['contact_phone']) ? trim($_POST['contact_phone']) : '';

$passengers = isset($_POST['passengers']) ? $_POST['passengers'] : [];

// Validate
if (!$flight_id || !$passengers_count || !$total_price || empty($passengers)) {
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

// Store booking data in session
$_SESSION['pending_booking'] = [
    'flight_id' => $flight_id,
    'passengers_count' => $passengers_count,
    'seat_class' => $seat_class,
    'total_price' => $total_price,
    'contact' => [
        'first_name' => $contact_first_name,
        'last_name' => $contact_last_name,
        'email' => $contact_email,
        'phone' => $contact_phone
    ],
    'passengers' => $passengers,
    'flight_data' => $flight
];

$departure_time = new DateTime($flight['departure_time']);
?>

<style>
.payment-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 20px;
  display: grid;
  grid-template-columns: 1fr 400px;
  gap: 24px;
}

.payment-main {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.payment-card {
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

.payment-methods {
  display: grid;
  gap: 12px;
}

.payment-method {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 16px;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  gap: 12px;
}

.payment-method:hover {
  border-color: #0072c6;
  background: #f8fafc;
}

.payment-method.active {
  border-color: #0072c6;
  background: #eff6ff;
}

.payment-method input[type="radio"] {
  width: 20px;
  height: 20px;
  cursor: pointer;
}

.payment-method-info {
  flex: 1;
}

.payment-method-name {
  font-size: 15px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 4px;
}

.payment-method-desc {
  font-size: 13px;
  color: #64748b;
}

.payment-method-icon {
  font-size: 32px;
}

.card-form {
  display: none;
  margin-top: 16px;
  padding: 20px;
  background: #f8fafc;
  border-radius: 8px;
}

.card-form.active {
  display: block;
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

.form-field input {
  padding: 12px;
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  transition: all 0.2s;
}

.form-field input:focus {
  outline: none;
  border-color: #0072c6;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.terms-checkbox {
  display: flex;
  align-items: start;
  gap: 12px;
  padding: 16px;
  background: #f8fafc;
  border-radius: 8px;
  margin-top: 16px;
}

.terms-checkbox input[type="checkbox"] {
  width: 20px;
  height: 20px;
  margin-top: 2px;
  cursor: pointer;
}

.terms-checkbox label {
  font-size: 14px;
  color: #475569;
  line-height: 1.6;
  cursor: pointer;
}

.terms-checkbox a {
  color: #0072c6;
  text-decoration: none;
}

.terms-checkbox a:hover {
  text-decoration: underline;
}

.booking-summary {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.summary-section {
  margin-bottom: 20px;
  padding-bottom: 20px;
  border-bottom: 1px solid #e2e8f0;
}

.summary-section:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

.summary-header {
  font-size: 14px;
  font-weight: 700;
  color: #64748b;
  margin-bottom: 12px;
  text-transform: uppercase;
}

.summary-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 8px 0;
  font-size: 14px;
}

.summary-label {
  color: #64748b;
}

.summary-value {
  font-weight: 600;
  color: #0f172a;
}

.total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px;
  background: #f8fafc;
  border-radius: 8px;
  margin-top: 16px;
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

.btn-pay {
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

.btn-pay:hover:not(:disabled) {
  background: #ff5500;
  transform: translateY(-2px);
}

.btn-pay:disabled {
  background: #cbd5e1;
  cursor: not-allowed;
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

.secure-badge {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px;
  background: #f0fdf4;
  border-radius: 8px;
  margin-top: 16px;
  font-size: 13px;
  color: #15803d;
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
  .payment-container {
    grid-template-columns: 1fr;
  }
}
</style>

<div class="payment-container">
  <!-- Main Content -->
  <div class="payment-main">
    <!-- Payment Method -->
    <div class="payment-card">
      <div class="card-title">💳 Phương thức thanh toán</div>
      
      <form id="paymentForm" method="POST" action="api/process-flight-booking.php">
        <div id="errorContainer"></div>
        
        <div class="payment-methods">
          <!-- Credit/Debit Card -->
          <label class="payment-method active" for="method_card">
            <input type="radio" name="payment_method" id="method_card" value="card" checked onchange="toggleCardForm()">
            <div class="payment-method-info">
              <div class="payment-method-name">Thẻ tín dụng / Thẻ ghi nợ</div>
              <div class="payment-method-desc">Visa, MasterCard, JCB, American Express</div>
            </div>
            <div class="payment-method-icon">💳</div>
          </label>
          
          <!-- Bank Transfer -->
          <label class="payment-method" for="method_bank">
            <input type="radio" name="payment_method" id="method_bank" value="bank_transfer" onchange="toggleCardForm()">
            <div class="payment-method-info">
              <div class="payment-method-name">Chuyển khoản ngân hàng</div>
              <div class="payment-method-desc">Vietcombank, BIDV, VietinBank, Techcombank</div>
            </div>
            <div class="payment-method-icon">🏦</div>
          </label>
          
          <!-- E-Wallet -->
          <label class="payment-method" for="method_wallet">
            <input type="radio" name="payment_method" id="method_wallet" value="e_wallet" onchange="toggleCardForm()">
            <div class="payment-method-info">
              <div class="payment-method-name">Ví điện tử</div>
              <div class="payment-method-desc">MoMo, ZaloPay, VNPay, ShopeePay</div>
            </div>
            <div class="payment-method-icon">📱</div>
          </label>
        </div>
        
        <!-- Card Details Form -->
        <div class="card-form active" id="cardForm">
          <div class="form-grid">
            <div class="form-field full-width">
              <label>Số thẻ *</label>
              <input type="text" name="card_number" placeholder="1234 5678 9012 3456" maxlength="19" pattern="\d{4}\s\d{4}\s\d{4}\s\d{4}">
            </div>
            <div class="form-field">
              <label>Tên trên thẻ *</label>
              <input type="text" name="card_name" placeholder="NGUYEN VAN A">
            </div>
            <div class="form-field">
              <label>Ngày hết hạn *</label>
              <input type="text" name="card_expiry" placeholder="MM/YY" maxlength="5" pattern="\d{2}/\d{2}">
            </div>
            <div class="form-field">
              <label>CVV *</label>
              <input type="text" name="card_cvv" placeholder="123" maxlength="3" pattern="\d{3}">
            </div>
          </div>
        </div>
        
        <!-- Terms & Conditions -->
        <div class="terms-checkbox">
          <input type="checkbox" id="accept_terms" name="accept_terms" required>
          <label for="accept_terms">
            Tôi đồng ý với <a href="#" target="_blank">Điều khoản & Điều kiện</a> và 
            <a href="#" target="_blank">Chính sách bảo mật</a> của Takivivu
          </label>
        </div>
        
        <!-- Hidden fields to pass booking data -->
        <input type="hidden" name="booking_data" value="from_session">
      </form>
    </div>
  </div>

  <!-- Sidebar Summary -->
  <div class="booking-summary">
    <div class="card-title" style="margin-bottom: 20px;">Tóm tắt đặt chỗ</div>
    
    <!-- Flight Info -->
    <div class="summary-section">
      <div class="summary-header">Chuyến bay</div>
      <div class="summary-row">
        <span class="summary-label">Hãng bay</span>
        <span class="summary-value"><?php echo htmlspecialchars($flight['airline']); ?></span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Số hiệu</span>
        <span class="summary-value"><?php echo htmlspecialchars($flight['flight_number']); ?></span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Tuyến bay</span>
        <span class="summary-value">
          <?php echo htmlspecialchars($flight['from_city']); ?> → <?php echo htmlspecialchars($flight['to_city']); ?>
        </span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Ngày bay</span>
        <span class="summary-value"><?php echo $departure_time->format('d/m/Y'); ?></span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Giờ khởi hành</span>
        <span class="summary-value"><?php echo $departure_time->format('H:i'); ?></span>
      </div>
    </div>
    
    <!-- Contact Info -->
    <div class="summary-section">
      <div class="summary-header">Liên hệ</div>
      <div class="summary-row">
        <span class="summary-label">Tên</span>
        <span class="summary-value"><?php echo htmlspecialchars($contact_first_name . ' ' . $contact_last_name); ?></span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Email</span>
        <span class="summary-value"><?php echo htmlspecialchars($contact_email); ?></span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Điện thoại</span>
        <span class="summary-value"><?php echo htmlspecialchars($contact_phone); ?></span>
      </div>
    </div>
    
    <!-- Passengers -->
    <div class="summary-section">
      <div class="summary-header">Hành khách</div>
      <div class="summary-row">
        <span class="summary-label">Số lượng</span>
        <span class="summary-value"><?php echo $passengers_count; ?> người</span>
      </div>
      <div class="summary-row">
        <span class="summary-label">Hạng vé</span>
        <span class="summary-value"><?php echo ($seat_class === 'business' ? 'Thương gia' : 'Phổ thông'); ?></span>
      </div>
    </div>
    
    <!-- Total -->
    <div class="total-row">
      <span class="total-label">Tổng thanh toán</span>
      <span class="total-value"><?php echo number_format($total_price, 0, ',', '.'); ?> ₫</span>
    </div>
    
    <button type="button" class="btn-pay" id="btnPay" onclick="submitPayment()">
      Thanh toán ngay
    </button>
    
    <button type="button" class="btn-back" onclick="history.back()">
      ← Quay lại
    </button>
    
    <div class="secure-badge">
      🔒 Giao dịch được bảo mật bởi SSL 256-bit
    </div>
  </div>
</div>

<script>
function toggleCardForm() {
  const cardForm = document.getElementById('cardForm');
  const cardRadio = document.getElementById('method_card');
  
  if (cardRadio.checked) {
    cardForm.classList.add('active');
    // Make card fields required
    cardForm.querySelectorAll('input').forEach(input => input.setAttribute('required', 'required'));
  } else {
    cardForm.classList.remove('active');
    // Make card fields optional
    cardForm.querySelectorAll('input').forEach(input => input.removeAttribute('required'));
  }
  
  // Update active state
  document.querySelectorAll('.payment-method').forEach(method => {
    method.classList.remove('active');
  });
  document.querySelector('input[name="payment_method"]:checked').closest('.payment-method').classList.add('active');
}

function submitPayment() {
  const form = document.getElementById('paymentForm');
  const errorContainer = document.getElementById('errorContainer');
  const btnPay = document.getElementById('btnPay');
  
  // Clear previous errors
  errorContainer.innerHTML = '';
  
  // Check terms
  if (!document.getElementById('accept_terms').checked) {
    errorContainer.innerHTML = '<div class="error-message">Vui lòng đồng ý với điều khoản & điều kiện</div>';
    return;
  }
  
  // Validate card form if card payment is selected
  const cardRadio = document.getElementById('method_card');
  if (cardRadio.checked) {
    if (!form.checkValidity()) {
      errorContainer.innerHTML = '<div class="error-message">Vui lòng điền đầy đủ thông tin thẻ</div>';
      form.reportValidity();
      return;
    }
  }
  
  // Disable button
  btnPay.disabled = true;
  btnPay.textContent = 'Đang xử lý...';
  
  // Submit form
  form.submit();
}

// Format card number
document.querySelector('input[name="card_number"]')?.addEventListener('input', function(e) {
  let value = e.target.value.replace(/\s/g, '');
  let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
  e.target.value = formattedValue;
});

// Format expiry date
document.querySelector('input[name="card_expiry"]')?.addEventListener('input', function(e) {
  let value = e.target.value.replace(/\D/g, '');
  if (value.length >= 2) {
    value = value.substring(0, 2) + '/' + value.substring(2, 4);
  }
  e.target.value = value;
});

// Only allow numbers for CVV
document.querySelector('input[name="card_cvv"]')?.addEventListener('input', function(e) {
  e.target.value = e.target.value.replace(/\D/g, '');
});
</script>
