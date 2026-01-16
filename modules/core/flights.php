<?php
// Trang đặt vé máy bay - Trang chính tìm kiếm chuyến bay (Traveloka Style)

$cities = [
    'Hà Nội' => 'HAN',
    'TP.HCM' => 'SGN',
    'Đà Nẵng' => 'DAD',
    'Phú Quốc' => 'PQC',
];

$error = '';
$trip_type = isset($_REQUEST['trip_type']) ? $_REQUEST['trip_type'] : 'one_way';

// Xử lý tìm kiếm
if (($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') && !empty($_REQUEST)) {
    $from_city = isset($_REQUEST['from_city']) ? trim($_REQUEST['from_city']) : '';
    $to_city = isset($_REQUEST['to_city']) ? trim($_REQUEST['to_city']) : '';
    $departure_date = isset($_REQUEST['departure_date']) ? $_REQUEST['departure_date'] : '';
    $return_date = isset($_REQUEST['return_date']) && $trip_type === 'round_trip' ? $_REQUEST['return_date'] : '';
    $adults = isset($_REQUEST['adults']) ? (int)$_REQUEST['adults'] : 1;
    $children = isset($_REQUEST['children']) ? (int)$_REQUEST['children'] : 0;
    $infants = isset($_REQUEST['infants']) ? (int)$_REQUEST['infants'] : 0;
    $seat_class = isset($_REQUEST['seat_class']) ? $_REQUEST['seat_class'] : 'economy';
    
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
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', sans-serif;
  background: #f8f9fa;
  color: #2c3e50;
  line-height: 1.6;
}

.flight-hero {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
  background-image: linear-gradient(135deg, rgba(102, 126, 234, 0.9) 0%, rgba(118, 75, 162, 0.9) 50%, rgba(240, 147, 251, 0.85) 100%), 
                    url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1920&q=80');
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  color: white;
  padding: 90px 0 110px;
  position: relative;
  overflow: hidden;
  animation: gradientShift 15s ease infinite;
}

.flight-hero::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.15);
  z-index: 0;
}

.flight-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
  position: relative;
  z-index: 1;
}

.flight-header {
  text-align: center;
  margin-bottom: 50px;
}

.flight-title {
  font-size: 52px;
  font-weight: 800;
  line-height: 1.1;
  margin-bottom: 20px;
  text-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
  animation: slideDown 0.8s ease-out;
}

.flight-subtitle {
  font-size: 20px;
  opacity: 0.98;
  font-weight: 300;
  letter-spacing: 0.3px;
  animation: slideUp 0.8s ease-out 0.1s both;
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes gradientShift {
  0%, 100% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
}

.trip-tabs {
  display: flex;
  gap: 15px;
  margin-bottom: 30px;
  justify-content: center;
}

.trip-tab {
  padding: 12px 24px;
  background: rgba(255, 255, 255, 0.2);
  border: 2px solid transparent;
  border-radius: 8px;
  color: white;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 15px;
  backdrop-filter: blur(10px);
}

.trip-tab:hover {
  background: rgba(255, 255, 255, 0.35);
  transform: translateY(-2px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}

.trip-tab.active {
  background: white;
  color: #667eea;
  border-color: white;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
  transform: translateY(-2px);
}

.search-card {
  background: white;
  border-radius: 16px;
  padding: 40px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
  max-width: 1100px;
  margin: 0 auto;
  animation: scaleIn 0.6s ease-out 0.2s both;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

@keyframes scaleIn {
  from { opacity: 0; transform: scale(0.95); }
  to { opacity: 1; transform: scale(1); }
}

.search-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.search-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 15px;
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
  color: #333;
  text-transform: capitalize;
}

.search-field input,
.search-field select {
  border: 2px solid #e8e8e8;
  border-radius: 8px;
  padding: 14px 12px;
  font-size: 15px;
  color: #333;
  background: white;
  transition: all 0.2s ease;
  font-family: inherit;
}

.search-field input::placeholder {
  color: #999;
}

.search-field input:hover,
.search-field select:hover {
  border-color: #0072c6;
}

.search-field input:focus,
.search-field select:focus {
  outline: none;
  border-color: #0072c6;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.swap-cities {
  display: flex;
  align-items: flex-end;
  padding-bottom: 0;
}

.btn-swap {
  background: white;
  border: 2px solid #0072c6;
  color: #0072c6;
  width: 50px;
  height: 50px;
  border-radius: 8px;
  cursor: pointer;
  font-size: 22px;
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

.passenger-selector {
  position: relative;
}

.passenger-display {
  border: 2px solid #e8e8e8;
  border-radius: 8px;
  padding: 14px 12px;
  background: white;
  cursor: pointer;
  display: flex;
  justify-content: space-between;
  align-items: center;
  transition: all 0.2s;
}

.passenger-display:hover {
  border-color: #0072c6;
}

.passenger-dropdown {
  position: absolute;
  top: 100%;
  left: 0;
  background: white;
  border: 2px solid #e8e8e8;
  border-radius: 8px;
  min-width: 250px;
  padding: 20px;
  margin-top: 8px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  display: none;
  z-index: 100;
}

.passenger-dropdown.active {
  display: block;
}

.passenger-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-bottom: 1px solid #f0f0f0;
}

.passenger-item:last-child {
  border-bottom: none;
}

.passenger-label {
  font-weight: 600;
  color: #333;
}

.passenger-counter {
  display: flex;
  align-items: center;
  gap: 10px;
}

.counter-btn {
  background: #f0f0f0;
  border: none;
  border-radius: 4px;
  width: 32px;
  height: 32px;
  cursor: pointer;
  font-size: 16px;
  font-weight: bold;
  color: #0072c6;
  transition: all 0.2s;
}

.counter-btn:hover {
  background: #0072c6;
  color: white;
}

.counter-value {
  min-width: 30px;
  text-align: center;
  font-weight: 600;
  color: #333;
}

.passenger-note {
  padding: 12px;
  background: #f0f7ff;
  border-radius: 6px;
  font-size: 13px;
  color: #0072c6;
  margin-top: 12px;
}

.search-row-full {
  grid-column: 1 / -1;
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 15px;
  align-items: flex-end;
}

.btn-search {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 16px 48px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
  white-space: nowrap;
  position: relative;
  overflow: hidden;
}

.btn-search::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.btn-search:hover {
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
}

.btn-search:hover::before {
  left: 100%;
}

.error-message {
  background: #fee;
  color: #c33;
  padding: 16px;
  border-radius: 8px;
  border-left: 4px solid #c33;
  margin-bottom: 20px;
  font-weight: 500;
}

.info-link {
  text-align: center;
  margin-top: 16px;
  font-size: 14px;
}

.info-link a {
  color: #0072c6;
  text-decoration: none;
  font-weight: 600;
}

.info-link a:hover {
  text-decoration: underline;
}

.offers-section {
  max-width: 1200px;
  margin: 60px auto 0;
  padding: 40px 20px;
}

.offers-title {
  font-size: 28px;
  font-weight: 700;
  color: #333;
  margin-bottom: 30px;
}

.offers-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 20px;
}

.offer-card {
  background: white;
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
  font-size: 36px;
  margin-bottom: 12px;
}

.offer-title {
  font-size: 18px;
  font-weight: 700;
  color: #333;
  margin-bottom: 8px;
}

.offer-desc {
  font-size: 14px;
  color: #666;
  line-height: 1.5;
}

@media (max-width: 768px) {
  .flight-title {
    font-size: 28px;
  }

  .search-row,
  .search-row-full {
    grid-template-columns: 1fr;
  }

  .swap-cities {
    padding-bottom: 14px;
  }

  .btn-swap {
    width: 45px;
    height: 45px;
    font-size: 18px;
  }

  .btn-search {
    width: 100%;
  }

  .trip-tabs {
    flex-wrap: wrap;
    gap: 10px;
  }

  .search-card {
    padding: 20px;
  }
}
</style>

<section class="flight-hero">
  <div class="flight-container">
    <div class="flight-header">
      <h1 class="flight-title">🌍 Tìm & đặt vé máy bay giá rẻ</h1>
      <p class="flight-subtitle">Hàng trăm hãng hàng không - Giá tốt nhất - Đặt ngay hôm nay</p>
    </div>

    <!-- Trip Type Tabs -->
    <div class="trip-tabs">
      <button type="button" class="trip-tab active" onclick="selectTripType(this, 'one_way')">
        🛫 Một chiều
      </button>
      <button type="button" class="trip-tab" onclick="selectTripType(this, 'round_trip')">
        🔄 Khứ hồi
      </button>
      <button type="button" class="trip-tab" onclick="selectTripType(this, 'multi_city')">
        📍 Nhiều thành phố
      </button>
    </div>

    <!-- Search Card -->
    <div class="search-card">
      <?php if (!empty($error)): ?>
        <div class="error-message">⚠️ <?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="GET" action="index.php" class="search-form">
        <input type="hidden" name="group" value="core">
        <input type="hidden" name="page" value="flights">
        <input type="hidden" name="trip_type" id="tripType" value="one_way">

        <!-- Row 1: From, To, Swap -->
        <div class="search-row">
          <div class="search-field">
            <label>Từ</label>
            <select name="from_city" required>
              <option value="">Chọn thành phố</option>
              <?php foreach ($cities as $name => $code): ?>
                <option value="<?php echo htmlspecialchars($name); ?>" <?php echo isset($_REQUEST['from_city']) && $_REQUEST['from_city'] === $name ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="swap-cities">
            <button type="button" class="btn-swap" title="Đổi chuyến" onclick="swapCities()">⇄</button>
          </div>

          <div class="search-field">
            <label>Đến</label>
            <select name="to_city" required>
              <option value="">Chọn thành phố</option>
              <?php foreach ($cities as $name => $code): ?>
                <option value="<?php echo htmlspecialchars($name); ?>" <?php echo isset($_REQUEST['to_city']) && $_REQUEST['to_city'] === $name ? 'selected' : ''; ?>>
                  <?php echo htmlspecialchars($name); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <!-- Row 2: Dates -->
        <div class="search-row">
          <div class="search-field">
            <label>Ngày khởi hành</label>
            <input type="date" name="departure_date" required value="<?php echo isset($_REQUEST['departure_date']) ? htmlspecialchars($_REQUEST['departure_date']) : ''; ?>">
          </div>

          <div class="search-field" id="returnDateField" style="display: none;">
            <label>Ngày về</label>
            <input type="date" name="return_date" value="<?php echo isset($_REQUEST['return_date']) ? htmlspecialchars($_REQUEST['return_date']) : ''; ?>">
          </div>
        </div>

        <!-- Row 3: Passengers & Class -->
        <div class="search-row">
          <div class="search-field">
            <label>Hành khách</label>
            <div class="passenger-selector">
              <div class="passenger-display" onclick="togglePassengerDropdown()">
                <span id="passengerText">1 Người lớn, 0 Trẻ em, 0 Em bé</span>
                <span style="color: #999;">▼</span>
              </div>
              <div class="passenger-dropdown" id="passengerDropdown">
                <div class="passenger-item">
                  <span class="passenger-label">👨 Người lớn</span>
                  <div class="passenger-counter">
                    <button type="button" class="counter-btn" onclick="changePassenger('adults', -1)">−</button>
                    <span class="counter-value" id="adultsCount">1</span>
                    <button type="button" class="counter-btn" onclick="changePassenger('adults', 1)">+</button>
                  </div>
                </div>

                <div class="passenger-item">
                  <span class="passenger-label">👧 Trẻ em (2-12 tuổi)</span>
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
          </div>

          <div class="search-field">
            <label>Hạng ghế</label>
            <select name="seat_class">
              <option value="economy" <?php echo isset($_REQUEST['seat_class']) && $_REQUEST['seat_class'] === 'economy' ? 'selected' : ''; ?>>Phổ thông</option>
              <option value="business" <?php echo isset($_REQUEST['seat_class']) && $_REQUEST['seat_class'] === 'business' ? 'selected' : ''; ?>>Thương gia</option>
            </select>
          </div>
        </div>

        <!-- Search Button -->
        <button type="submit" class="btn-search">
          🔍 Tìm chuyến bay
        </button>
      </form>

      <div class="info-link">
        ✨ <a href="#">Tìm ý tưởng chuyến bay thú vị ở đây</a>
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
  document.querySelectorAll('.trip-tab').forEach(tab => tab.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tripType').value = type;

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
}

document.addEventListener('click', (e) => {
  if (!e.target.closest('.passenger-selector')) {
    document.getElementById('passengerDropdown').classList.remove('active');
  }
});

function changePassenger(type, delta) {
  let newValue = passengersState[type] + delta;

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
  document.getElementById(type + 'Count').textContent = newValue;
  document.getElementById(type + 'Input').value = newValue;
  updatePassengerText();
}

function updatePassengerText() {
  const { adults, children, infants } = passengersState;
  const text = `${adults} Người lớn, ${children} Trẻ em, ${infants} Em bé`;
  document.getElementById('passengerText').textContent = text;
}

document.addEventListener('DOMContentLoaded', function() {
  updatePassengerText();
});
</script>

<!-- Promotional Banners Section -->
<div class="promo-banners">
  <div class="promo-banner banner-primary">
    <div class="promo-content">
      <h3>🎉 Flash Sale - Giảm đến 50%</h3>
      <p>Những chuyến bay nội địa tuyệt vời chỉ hôm nay</p>
      <span class="promo-code">Mã: FLASHSALE50</span>
    </div>
  </div>
  <div class="promo-banner banner-secondary">
    <div class="promo-content">
      <h3>🎁 Mua 1 Tặng 1</h3>
      <p>Giảm 20% cho vé thứ hai khi mua 2 vé chuyến bay</p>
      <span class="promo-code">Mã: BUY2SAVE20</span>
    </div>
  </div>
</div>

<!-- Popular Flights Section -->
<section class="popular-flights-section">
  <div class="flight-container">
    <h2 class="section-title">✈️ Chuyến bay phổ biến - Giá tốt nhất</h2>
    
    <div class="flights-grid">
      <div class="flight-card">
        <div class="flight-route">TP.HCM → Hà Nội</div>
        <div class="flight-price">từ <strong>768.981</strong> VND</div>
        <div class="flight-info">
          <span class="airline">Vietnam Airlines</span>
          <span class="duration">~2h 30m</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>

      <div class="flight-card">
        <div class="flight-route">Hà Nội → TP.HCM</div>
        <div class="flight-price">từ <strong>768.981</strong> VND</div>
        <div class="flight-info">
          <span class="airline">VietJet Air</span>
          <span class="duration">~2h 30m</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>

      <div class="flight-card">
        <div class="flight-route">TP.HCM → Đà Nẵng</div>
        <div class="flight-price">từ <strong>645.123</strong> VND</div>
        <div class="flight-info">
          <span class="airline">Bamboo Airways</span>
          <span class="duration">~1h 15m</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>

      <div class="flight-card">
        <div class="flight-route">TP.HCM → Phú Quốc</div>
        <div class="flight-price">từ <strong>534.567</strong> VND</div>
        <div class="flight-info">
          <span class="airline">Vietravel Airlines</span>
          <span class="duration">~1h</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>

      <div class="flight-card">
        <div class="flight-route">Hà Nội → Đà Nẵng</div>
        <div class="flight-price">từ <strong>587.234</strong> VND</div>
        <div class="flight-info">
          <span class="airline">Pacific Airlines</span>
          <span class="duration">~1h 10m</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>

      <div class="flight-card">
        <div class="flight-route">Hà Nội → Phú Quốc</div>
        <div class="flight-price">từ <strong>892.345</strong> VND</div>
        <div class="flight-info">
          <span class="airline">Vietnam Airlines</span>
          <span class="duration">~2h 30m</span>
        </div>
        <button class="flight-btn">Tìm chuyến bay →</button>
      </div>
    </div>
  </div>
</section>

<!-- Airlines Section -->
<section class="airlines-section">
  <div class="flight-container">
    <h2 class="section-title">🛫 Các hãng hàng không đối tác</h2>
    <p class="section-subtitle">Hơn 20 hãng hàng không tin tưởng Takivivu</p>
    
    <div class="airlines-grid">
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">Vietnam Airlines</div>
        <div class="airline-desc">Hãng hàng không quốc gia</div>
      </div>
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">VietJet Air</div>
        <div class="airline-desc">Hãng bay giá rẻ</div>
      </div>
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">Bamboo Airways</div>
        <div class="airline-desc">Hãng bay hiện đại</div>
      </div>
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">Vietravel Airlines</div>
        <div class="airline-desc">Hãng bay chuyên du lịch</div>
      </div>
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">Pacific Airlines</div>
        <div class="airline-desc">Bay quốc tế</div>
      </div>
      <div class="airline-card">
        <div class="airline-logo">✈️</div>
        <div class="airline-name">Thai Airways</div>
        <div class="airline-desc">Bay quốc tế đến Thái Lan</div>
      </div>
    </div>
  </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-section">
  <div class="flight-container">
    <h2 class="section-title">💪 Tại sao chọn Takivivu?</h2>
    
    <div class="features-grid">
      <div class="feature-card">
        <div class="feature-icon">💰</div>
        <div class="feature-title">Giá Tốt Nhất</div>
        <div class="feature-desc">So sánh giá từ tất cả hãng hàng không và tìm đề xuất tốt nhất cho bạn</div>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">🔒</div>
        <div class="feature-title">An Toàn & Bảo Mật</div>
        <div class="feature-desc">Thanh toán an toàn với công nghệ mã hóa 256-bit SSL</div>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">⚡</div>
        <div class="feature-title">Nhanh Chóng & Dễ</div>
        <div class="feature-desc">Đặt vé chỉ trong vài phút mà không cần rắc rối</div>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">📞</div>
        <div class="feature-title">Hỗ Trợ 24/7</div>
        <div class="feature-desc">Đội ngũ hỗ trợ sẵn sàng giúp bạn bất kỳ lúc nào</div>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">🎁</div>
        <div class="feature-title">Điểm Thưởng</div>
        <div class="feature-desc">Kiếm điểm từ mỗi lần đặt vé và đổi lấy ưu đãi</div>
      </div>
      
      <div class="feature-card">
        <div class="feature-icon">✅</div>
        <div class="feature-title">Hủy Miễn Phí</div>
        <div class="feature-desc">Hủy hoặc thay đổi chuyến bay dễ dàng mà không mất phí</div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials-section">
  <div class="flight-container">
    <h2 class="section-title">⭐ Khách hàng nói về chúng tôi</h2>
    
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-text">
          "Takivivu là trang web tốt nhất để đặt vé máy bay. Giao diện rất dễ sử dụng và giá luôn tốt nhất!"
        </div>
        <div class="testimonial-author">
          <div class="author-avatar">NH</div>
          <div class="author-info">
            <h4>Nguyễn Hồng</h4>
            <p>TP.HCM</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-text">
          "Dịch vụ hỗ trợ khách hàng rất tuyệt vời. Họ giúp tôi giải quyết vấn đề trong vòng 5 phút!"
        </div>
        <div class="testimonial-author">
          <div class="author-avatar">TV</div>
          <div class="author-info">
            <h4>Trần Văn</h4>
            <p>Hà Nội</p>
          </div>
        </div>
      </div>

      <div class="testimonial-card">
        <div class="testimonial-stars">★★★★★</div>
        <div class="testimonial-text">
          "Tiết kiệm được rất nhiều tiền nhờ các khuyến mãi trên Takivivu. Sẽ tiếp tục sử dụng!"
        </div>
        <div class="testimonial-author">
          <div class="author-avatar">PM</div>
          <div class="author-info">
            <h4>Phạm Minh</h4>
            <p>Đà Nẵng</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Section -->
<section class="stats-section">
  <div class="flight-container">
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-number">500K+</div>
        <div class="stat-label">Hành khách hài lòng</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">1M+</div>
        <div class="stat-label">Vé đã bán</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">20+</div>
        <div class="stat-label">Hãng hàng không</div>
      </div>
      <div class="stat-card">
        <div class="stat-number">100+</div>
        <div class="stat-label">Tuyến bay</div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
  <div class="flight-container">
    <div class="cta-content">
      <h2>Sẵn sàng bay đến thế giới?</h2>
      <p>Tìm vé máy bay giá rẻ nhất và đặt ngay hôm nay!</p>
      <a href="#" class="cta-button">🛫 Bắt đầu tìm kiếm</a>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer">
  <div class="flight-container">
    <div class="footer-content">
      <div class="footer-section">
        <h4>🛫 Takivivu</h4>
        <p>Trang web đặt vé máy bay hàng đầu Việt Nam. Giá rẻ, an toàn, nhanh chóng.</p>
        <div class="social-icons">
          <a href="#" class="social-icon">f</a>
          <a href="#" class="social-icon">t</a>
          <a href="#" class="social-icon">i</a>
        </div>
      </div>

      <div class="footer-section">
        <h4>Sản phẩm</h4>
        <ul>
          <li><a href="#">Vé máy bay</a></li>
          <li><a href="#">Khách sạn</a></li>
          <li><a href="#">Xe khách</a></li>
          <li><a href="#">Hoạt động</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Hỗ trợ</h4>
        <ul>
          <li><a href="#">Liên hệ chúng tôi</a></li>
          <li><a href="#">FAQ</a></li>
          <li><a href="#">Điều khoản sử dụng</a></li>
          <li><a href="#">Chính sách bảo mật</a></li>
        </ul>
      </div>

      <div class="footer-section">
        <h4>Công ty</h4>
        <ul>
          <li><a href="#">Về chúng tôi</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Tuyển dụng</a></li>
          <li><a href="#">Tin tức</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2026 Takivivu. All rights reserved. | Designed with ❤️ for travelers</p>
    </div>
  </div>
</footer>

<style>
/* Promo Banners */
.promo-banners {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 20px;
  max-width: 1200px;
  margin: 60px auto;
  padding: 0 20px;
}

.promo-banner {
  border-radius: 12px;
  padding: 30px;
  color: white;
  position: relative;
  overflow: hidden;
  cursor: pointer;
  transition: all 0.3s;
}

.promo-banner::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  opacity: 0.1;
  z-index: 0;
}

.promo-banner:hover {
  transform: translateY(-6px);
  box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
}

.banner-primary {
  background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.banner-secondary {
  background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.promo-content {
  position: relative;
  z-index: 1;
}

.promo-content h3 {
  font-size: 24px;
  font-weight: 700;
  margin-bottom: 8px;
}

.promo-content p {
  font-size: 14px;
  opacity: 0.95;
  margin-bottom: 12px;
}

.promo-code {
  display: inline-block;
  background: rgba(255, 255, 255, 0.2);
  padding: 8px 16px;
  border-radius: 6px;
  font-weight: 600;
  font-size: 13px;
}

/* Popular Flights Section */
.popular-flights-section {
  background: #f5f5f5;
  padding: 60px 0;
}

.section-title {
  font-size: 32px;
  font-weight: 700;
  color: #333;
  margin-bottom: 40px;
  text-align: center;
}

.section-subtitle {
  text-align: center;
  color: #666;
  font-size: 16px;
  margin-bottom: 30px;
}

.flights-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 20px;
}

.flight-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
  transition: all 0.3s;
  display: flex;
  flex-direction: column;
  gap: 12px;
  border-left: 4px solid #667eea;
}

.flight-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 40px rgba(102, 126, 234, 0.2);
  border-left-color: #f5576c;
}

.flight-route {
  font-size: 16px;
  font-weight: 700;
  color: #2c3e50;
}

.flight-price {
  font-size: 14px;
  color: #666;
}

.flight-price strong {
  font-size: 24px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  font-weight: 700;
}

.flight-info {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 12px 0;
  border-top: 1px solid #f0f0f0;
  border-bottom: 1px solid #f0f0f0;
  font-size: 13px;
}

.airline {
  color: #666;
  font-weight: 600;
}

.duration {
  color: #667eea;
  font-weight: 600;
}

.flight-btn {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  padding: 12px;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s;
  font-size: 14px;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.flight-btn:hover {
  background: linear-gradient(135deg, #764ba2 0%, #f093fb 100%);
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
}

/* Airlines Section */
.airlines-section {
  padding: 60px 0;
}

.airlines-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 20px;
}

.airline-card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  transition: all 0.3s;
  border: 2px solid transparent;
}

.airline-card:hover {
  border-color: #667eea;
  transform: translateY(-6px);
  box-shadow: 0 15px 35px rgba(102, 126, 234, 0.2);
}

.airline-logo {
  font-size: 40px;
  margin-bottom: 12px;
  transition: transform 0.3s;
}

.airline-card:hover .airline-logo {
  transform: scale(1.15) rotate(5deg);
}

.airline-name {
  font-size: 16px;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 8px;
}

.airline-desc {
  font-size: 13px;
  color: #666;
}

/* Why Choose Us Section */
.why-choose-section {
  background: #f5f5f5;
  padding: 60px 0;
}

.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 24px;
}

.feature-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  transition: all 0.3s;
}

.feature-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 20px 50px rgba(102, 126, 234, 0.15);
}

.feature-icon {
  font-size: 48px;
  margin-bottom: 16px;
  transition: transform 0.3s;
  animation: float 3s ease-in-out infinite;
}

.feature-card:hover .feature-icon {
  transform: scale(1.2);
}

@keyframes float {
  0%, 100% { transform: translateY(0px); }
  50% { transform: translateY(-8px); }
}

.feature-title {
  font-size: 18px;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 12px;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.feature-desc {
  font-size: 14px;
  color: #666;
  line-height: 1.6;
}

@media (max-width: 768px) {
  .promo-banners {
    grid-template-columns: 1fr;
  }

  .flights-grid,
  .airlines-grid,
  .features-grid {
    grid-template-columns: 1fr;
  }

  .section-title {
    font-size: 24px;
  }
}

/* Testimonials Section */
.testimonials-section {
  padding: 60px 0;
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 24px;
}

.testimonial-card {
  background: white;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  transition: all 0.3s;
  position: relative;
}

.testimonial-card::before {
  content: '"';
  position: absolute;
  top: 10px;
  left: 20px;
  font-size: 60px;
  color: rgba(102, 126, 234, 0.2);
  font-family: Georgia, serif;
}

.testimonial-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 15px 40px rgba(102, 126, 234, 0.15);
}

.testimonial-stars {
  color: #ffc107;
  font-size: 16px;
  margin-bottom: 12px;
  letter-spacing: 2px;
}

.testimonial-text {
  font-size: 15px;
  color: #666;
  margin-bottom: 16px;
  line-height: 1.7;
  font-style: italic;
}

.testimonial-author {
  display: flex;
  align-items: center;
  gap: 12px;
}

.author-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-weight: 700;
  font-size: 18px;
}

.author-info h4 {
  font-size: 14px;
  font-weight: 700;
  color: #2c3e50;
  margin-bottom: 2px;
}

.author-info p {
  font-size: 12px;
  color: #999;
}

/* Stats Section */
.stats-section {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 60px 0;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 40px;
}

.stat-card {
  text-align: center;
}

.stat-number {
  font-size: 48px;
  font-weight: 800;
  margin-bottom: 8px;
}

.stat-label {
  font-size: 16px;
  opacity: 0.95;
}

/* CTA Section */
.cta-section {
  background: white;
  padding: 60px 0;
  text-align: center;
}

.cta-content h2 {
  font-size: 42px;
  font-weight: 800;
  color: #2c3e50;
  margin-bottom: 16px;
}

.cta-content p {
  font-size: 18px;
  color: #666;
  margin-bottom: 30px;
}

.cta-button {
  display: inline-block;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 16px 48px;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  text-decoration: none;
  transition: all 0.3s;
  box-shadow: 0 10px 30px rgba(102, 126, 234, 0.4);
}

.cta-button:hover {
  transform: translateY(-3px);
  box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
}

/* Footer */
.footer {
  background: #2c3e50;
  color: white;
  padding: 50px 0 20px;
}

.footer-content {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 40px;
  margin-bottom: 40px;
}

.footer-section h4 {
  font-size: 16px;
  font-weight: 700;
  margin-bottom: 20px;
  color: #f0f0f0;
}

.footer-section ul {
  list-style: none;
}

.footer-section ul li {
  margin-bottom: 12px;
}

.footer-section a {
  color: #bbb;
  text-decoration: none;
  transition: color 0.3s;
}

.footer-section a:hover {
  color: #667eea;
}

.social-icons {
  display: flex;
  gap: 12px;
}

.social-icon {
  width: 40px;
  height: 40px;
  background: rgba(102, 126, 234, 0.2);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #667eea;
  transition: all 0.3s;
  text-decoration: none;
  font-size: 18px;
}

.social-icon:hover {
  background: #667eea;
  color: white;
  transform: translateY(-3px);
}

.footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  padding-top: 20px;
  text-align: center;
  color: #999;
}

.footer-bottom p {
  margin: 0;
  font-size: 14px;
}
