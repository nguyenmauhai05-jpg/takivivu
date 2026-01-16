<?php
// Trang đặt vé máy bay - Trang chính tìm kiếm chuyến bay

$cities = [
    'Hà Nội' => 'HAN',
    'TP.HCM' => 'SGN',
    'Đà Nẵng' => 'DAD',
    'Phú Quốc' => 'PQC',
];

$error = '';
$trip_type = isset($_POST['trip_type']) ? $_POST['trip_type'] : 'one_way';

// Xử lý tìm kiếm
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $from_city = isset($_POST['from_city']) ? trim($_POST['from_city']) : '';
    $to_city = isset($_POST['to_city']) ? trim($_POST['to_city']) : '';
    $departure_date = isset($_POST['departure_date']) ? $_POST['departure_date'] : '';
    $return_date = isset($_POST['return_date']) && $trip_type === 'round_trip' ? $_POST['return_date'] : '';
    $adults = isset($_POST['adults']) ? (int)$_POST['adults'] : 1;
    $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
    $infants = isset($_POST['infants']) ? (int)$_POST['infants'] : 0;
    $seat_class = isset($_POST['seat_class']) ? $_POST['seat_class'] : 'economy';
    
    $passengers = $adults + $children + $infants;
    
    // Validate
    if (empty($from_city) || empty($to_city)) {
        $error = 'Vui lòng chọn điểm đi và điểm đến';
    } elseif (empty($departure_date)) {
        $error = 'Vui lòng chọn ngày khởi hành';
    } elseif ($passengers < 1 || $passengers > 9) {
        $error = 'Số hành khách phải từ 1 đến 9';
    } elseif ($from_city === $to_city) {
        $error = 'Điểm đi và điểm đến không được trùng nhau';
    } else {
        // Redirect to results page
        $query_string = http_build_query([
            'from_city' => $from_city,
            'to_city' => $to_city,
            'departure_date' => $departure_date,
            'passengers' => $passengers,
            'seat_class' => $seat_class,
            'trip_type' => $trip_type,
            'return_date' => $return_date
        ]);
        
        header("Location: index.php?group=core&page=flight-results&$query_string");
        exit;
    }
}
?>

<style>
.flights-hero {
  background: linear-gradient(135deg, rgba(0, 114, 198, 0.75) 0%, rgba(0, 90, 158, 0.75) 100%), 
              url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1600&h=600&fit=crop');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  color: #fff;
  padding: 60px 0 80px;
  position: relative;
  overflow: hidden;
  min-height: 500px;
  display: flex;
  align-items: center;
}

.flights-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.2);
  z-index: 1;
}

.flights-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 20px;
  position: relative;
  z-index: 2;
  width: 100%;
}

.flights-header {
  text-align: center;
  margin-bottom: 50px;
}

.flights-title {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 20px;
  text-align: center;
  line-height: 1.3;
  text-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
}

.flights-subtitle {
  font-size: 16px;
  text-align: center;
  opacity: 0.95;
  text-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
}

.search-tabs {
  display: flex;
  gap: 20px;
  margin-bottom: 30px;
  justify-content: center;
}

.search-tab {
  padding: 10px 20px;
  background: rgba(255, 255, 255, 0.2);
  border: 2px solid transparent;
  border-radius: 8px;
  color: #fff;
  cursor: pointer;
  font-weight: 600;
  transition: all 0.3s;
  font-size: 15px;
}

.search-tab:hover {
  background: rgba(255, 255, 255, 0.3);
}

.search-tab.active {
  background: #fff;
  color: #0072c6;
  border-color: #fff;
}

.search-card {
  background: #fff;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
  max-width: 1100px;
  margin: 0 auto;
}

.search-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.search-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 16px;
  align-items: flex-end;
}

.search-field {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.search-field label {
  font-size: 13px;
  font-weight: 700;
  color: #0f172a;
  text-transform: capitalize;
}

.search-field select,
.search-field input {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 14px 12px;
  font-size: 15px;
  font-weight: 500;
  color: #0f172a;
  transition: all 0.2s;
  background: #fff;
}

.search-field select:hover,
.search-field input:hover {
  border-color: #cbd5e1;
}

.search-field select:focus,
.search-field input:focus {
  outline: none;
  border-color: #0072c6;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.search-field.full-width {
  grid-column: 1 / -1;
}

.passenger-selector {
  position: relative;
}

.passenger-selector-btn {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 14px 12px;
  font-size: 15px;
  font-weight: 500;
  color: #0f172a;
  background: #fff;
  cursor: pointer;
  transition: all 0.2s;
  width: 100%;
  text-align: left;
}

.passenger-selector-btn:hover {
  border-color: #cbd5e1;
}

.passenger-selector-btn:focus {
  outline: none;
  border-color: #0072c6;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.passenger-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  right: 0;
  background: #fff;
  border: 2px solid #0072c6;
  border-top: none;
  border-radius: 0 0 8px 8px;
  padding: 16px;
  z-index: 10;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  min-width: 280px;
  display: none;
}

.passenger-dropdown.active {
  display: block;
}

.passenger-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 12px;
}

.passenger-item:last-child {
  margin-bottom: 0;
}

.passenger-label {
  font-size: 14px;
  font-weight: 600;
  color: #0f172a;
}

.passenger-counter {
  display: flex;
  align-items: center;
  gap: 8px;
}

.counter-btn {
  width: 32px;
  height: 32px;
  border: 1px solid #e2e8f0;
  background: #f8fafc;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 700;
  color: #0f172a;
  transition: all 0.2s;
}

.counter-btn:hover {
  background: #e2e8f0;
}

.counter-value {
  min-width: 30px;
  text-align: center;
  font-weight: 600;
  color: #0f172a;
}

.passenger-note {
  font-size: 12px;
  color: #64748b;
  margin-top: 12px;
  padding-top: 12px;
  border-top: 1px solid #e2e8f0;
}

.swap-cities {
  display: flex;
  align-items: flex-end;
  padding-bottom: 0;
}

.btn-swap {
  background: none;
  border: 2px solid #0072c6;
  color: #0072c6;
  width: 45px;
  height: 45px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s;
  flex-shrink: 0;
}

.btn-swap:hover {
  background: #f0f7ff;
  transform: scale(1.05);
}

.search-bottom {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr auto;
  gap: 16px;
  align-items: flex-end;
}

.btn-search {
  padding: 16px 48px;
  background: #0072c6;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.3);
  white-space: nowrap;
}

.btn-search:hover {
  background: #005a9e;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(0, 114, 198, 0.4);
}

.error-message {
  background: #fee;
  color: #c33;
  padding: 14px 16px;
  border-radius: 8px;
  margin-bottom: 20px;
  border-left: 4px solid #c33;
  font-size: 15px;
  font-weight: 500;
}

.offers-section {
  max-width: 1240px;
  margin: 60px auto 0;
  padding: 40px 20px;
}

.offers-title {
  font-size: 24px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 24px;
}

.offers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.offer-card {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  border-left: 4px solid #0072c6;
  transition: all 0.3s;
  cursor: pointer;
}

.offer-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
}

.offer-icon {
  font-size: 32px;
  margin-bottom: 12px;
}

.offer-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 8px;
}

.offer-desc {
  font-size: 14px;
  color: #64748b;
  line-height: 1.5;
}

@media (max-width: 768px) {
  .flights-title {
    font-size: 28px;
  }
  
  .search-row {
    grid-template-columns: 1fr;
  }
  
  .search-bottom {
    grid-template-columns: 1fr;
  }
  
  .btn-search {
    width: 100%;
  }
  
  .search-tabs {
    flex-wrap: wrap;
    gap: 12px;
  }
}
</style>

</style>

<section class="flights-hero">
  <div class="flights-container">
    <div class="flights-header">
      <h1 class="flights-title">Tìm & đặt vé máy bay giá rẻ, deal bay hập dẫn cùng Takivivu</h1>
    </div>
    
    <div class="search-tabs">
      <button type="button" class="search-tab active" onclick="selectTripType(this, 'one_way')">
        🛫 Một chiều
      </button>
      <button type="button" class="search-tab" onclick="selectTripType(this, 'round_trip')">
        🔄 Khứ hồi
      </button>
      <button type="button" class="search-tab" onclick="selectTripType(this, 'multi_city')">
        🌍 Nhiều thành phố
      </button>
    </div>
    
    <div class="search-card">
      <?php if ($error): ?>
      <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>
      
      <form method="POST" class="search-form" id="searchForm">
        <input type="hidden" name="trip_type" id="tripType" value="one_way">
        
        <!-- Row 1: From, To, Departure Date -->
        <div class="search-row">
          <!-- Từ -->
          <div class="search-field">
            <label>Từ</label>
            <select name="from_city" required>
              <option value="">Chọn thành phố</option>
              <?php foreach ($cities as $city => $code): ?>
              <option value="<?php echo htmlspecialchars($city); ?>"><?php echo htmlspecialchars($city); ?> (<?php echo $code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <!-- Swap Button -->
          <div class="swap-cities">
            <button type="button" class="btn-swap" title="Đảo chiều chuyến bay" onclick="swapCities()">⇄</button>
          </div>
          
          <!-- Đến -->
          <div class="search-field">
            <label>Đến</label>
            <select name="to_city" required>
              <option value="">Chọn thành phố</option>
              <?php foreach ($cities as $city => $code): ?>
              <option value="<?php echo htmlspecialchars($city); ?>"><?php echo htmlspecialchars($city); ?> (<?php echo $code; ?>)</option>
              <?php endforeach; ?>
            </select>
          </div>
          
          <!-- Ngày đi -->
          <div class="search-field">
            <label>Ngày khởi hành</label>
            <input type="date" name="departure_date" required min="<?php echo date('Y-m-d'); ?>" />
          </div>
          
          <!-- Ngày về (ẩn mặc định) -->
          <div class="search-field" id="returnDateField" style="display: none;">
            <label>Ngày về</label>
            <input type="date" name="return_date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" />
          </div>
        </div>
        
        <!-- Row 2: Passengers and Seat Class -->
        <div class="search-bottom">
          <!-- Passengers Selector -->
          <div class="passenger-selector">
            <button type="button" class="passenger-selector-btn" id="passengerBtn" onclick="togglePassengerDropdown()">
              <span id="passengerText">1 Người lớn, 0 Trẻ em, 0 Em bé</span>
            </button>
            
            <div class="passenger-dropdown" id="passengerDropdown">
              <div class="passenger-item">
                <span class="passenger-label">👨 Người lớn (≥12 tuổi)</span>
                <div class="passenger-counter">
                  <button type="button" class="counter-btn" onclick="changePassenger('adults', -1)">−</button>
                  <span class="counter-value" id="adultsCount">1</span>
                  <button type="button" class="counter-btn" onclick="changePassenger('adults', 1)">+</button>
                </div>
              </div>
              
              <div class="passenger-item">
                <span class="passenger-label">👧 Trẻ em (2-11 tuổi)</span>
                <div class="passenger-counter">
                  <button type="button" class="counter-btn" onclick="changePassenger('children', -1)">−</button>
                  <span class="counter-value" id="childrenCount">0</span>
                  <button type="button" class="counter-btn" onclick="changePassenger('children', 1)">+</button>
                </div>
              </div>
              
              <div class="passenger-item">
                <span class="passenger-label">👶 Em bé (<2 tuổi)</span>
                <div class="passenger-counter">
                  <button type="button" class="counter-btn" onclick="changePassenger('infants', -1)">−</button>
                  <span class="counter-value" id="infantsCount">0</span>
                  <button type="button" class="counter-btn" onclick="changePassenger('infants', 1)">+</button>
                </div>
              </div>
              
              <div class="passenger-note">
                💡 Mỗi người lớn có thể mang 1 em bé
              </div>
            </div>
            
            <input type="hidden" name="adults" id="adultsInput" value="1">
            <input type="hidden" name="children" id="childrenInput" value="0">
            <input type="hidden" name="infants" id="infantsInput" value="0">
          </div>
          
          <!-- Hạng ghế -->
          <div class="search-field">
            <label>Hạng ghế</label>
            <select name="seat_class" required>
              <option value="economy">Phổ thông</option>
              <option value="business">Thương gia</option>
            </select>
          </div>
          
          <!-- Nút tìm -->
          <button type="submit" class="btn-search">
            Tìm chuyến bay
          </button>
        </div>
      </form>
      
      <div style="text-align: center; margin-top: 16px; font-size: 14px; color: #64748b;">
        💡 <a href="#" style="color: #0072c6; text-decoration: none;">Tìm ý tưởng chuyến bay thứ vị ở đây</a>
      </div>
    </div>
  </div>
</section>

<!-- Offers Section -->
<div class="offers-section">
  <h2 class="offers-title">🎉 Ưu đãi đặc biệt hôm nay</h2>
  <div class="offers-grid">
    <div class="offer-card">
      <div class="offer-icon">✈️</div>
      <div class="offer-title">Giảm đến 50%</div>
      <div class="offer-desc">Các chuyến bay nội địa với giá tốt nhất. Đặt ngay hôm nay!</div>
    </div>
    <div class="offer-card">
      <div class="offer-icon">⚡</div>
      <div class="offer-title">Flash Sale</div>
      <div class="offer-desc">Mua vé nhanh để nhận giá tốt nhất chỉ có hôm nay.</div>
    </div>
    <div class="offer-card">
      <div class="offer-icon">💰</div>
      <div class="offer-title">Hoàn tiền 20%</div>
      <div class="offer-desc">Hoàn lại tiền cho những khách hàng thân thiết Takivivu.</div>
    </div>
    <div class="offer-card">
      <div class="offer-icon">🎁</div>
      <div class="offer-title">Điểm thưởng</div>
      <div class="offer-desc">Kiếm điểm từ mỗi lần đặt vé và đổi lấy ưu đãi.</div>
    </div>
  </div>
</div>

<script>
let passengersState = {
  adults: 1,
  children: 0,
  infants: 0
};

function selectTripType(btn, type) {
  // Update button state
  document.querySelectorAll('.search-tab').forEach(tab => tab.classList.remove('active'));
  btn.classList.add('active');
  
  // Update hidden input
  document.getElementById('tripType').value = type;
  
  // Show/hide return date field
  const returnDateField = document.getElementById('returnDateField');
  if (type === 'round_trip') {
    returnDateField.style.display = 'block';
    document.querySelector('input[name="return_date"]').required = true;
  } else {
    returnDateField.style.display = 'none';
    document.querySelector('input[name="return_date"]').required = false;
  }
}

function swapCities() {
  const fromSelect = document.querySelector('select[name="from_city"]');
  const toSelect = document.querySelector('select[name="to_city"]');
  
  const temp = fromSelect.value;
  fromSelect.value = toSelect.value;
  toSelect.value = temp;
}

function togglePassengerDropdown() {
  const dropdown = document.getElementById('passengerDropdown');
  dropdown.classList.toggle('active');
  
  // Close on click outside
  document.addEventListener('click', (e) => {
    if (!e.target.closest('.passenger-selector')) {
      dropdown.classList.remove('active');
    }
  }, { once: true });
}

function changePassenger(type, delta) {
  let newValue = passengersState[type] + delta;
  
  // Validation
  if (newValue < 0) return;
  if (type === 'infants' && newValue > passengersState.adults) {
    alert('Số em bé không thể vượt quá số người lớn');
    return;
  }
  if ((passengersState.adults + passengersState.children + newValue) > 9) {
    alert('Tối đa 9 hành khách');
    return;
  }
  
  passengersState[type] = newValue;
  
  // Update display
  document.getElementById(type + 'Count').textContent = newValue;
  document.getElementById(type + 'Input').value = newValue;
  updatePassengerText();
}

function updatePassengerText() {
  const { adults, children, infants } = passengersState;
  const text = `${adults} Người lớn, ${children} Trẻ em, ${infants} Em bé`;
  document.getElementById('passengerText').textContent = text;
}

// Initialize hidden inputs
document.addEventListener('DOMContentLoaded', function() {
  updatePassengerText();
});
</script>
