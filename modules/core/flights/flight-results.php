<?php
// Flight Results Page - Hiển thị kết quả tìm kiếm

$from_city = isset($_GET['from_city']) ? trim($_GET['from_city']) : '';
$to_city = isset($_GET['to_city']) ? trim($_GET['to_city']) : '';
$departure_date = isset($_GET['departure_date']) ? $_GET['departure_date'] : '';
$passengers = isset($_GET['passengers']) ? (int)$_GET['passengers'] : 1;
$seat_class = isset($_GET['seat_class']) ? $_GET['seat_class'] : 'economy';

// Validate parameters
if (empty($from_city) || empty($to_city) || empty($departure_date)) {
    echo '<div style="padding: 40px; text-align: center;">
            <h3>Thông tin tìm kiếm không hợp lệ</h3>
            <p><a href="index.php?group=core&page=flights">Quay lại tìm kiếm</a></p>
          </div>';
    exit;
}

// Query flights from database
$price_field = ($seat_class === 'business') ? 'business_price' : 'economy_price';
$seat_field = ($seat_class === 'business') ? 'business_seats' : 'economy_seats';

$query = "SELECT * FROM flights 
          WHERE from_city = ? 
          AND to_city = ? 
          AND DATE(departure_time) = ?
          AND $seat_field >= ?
          ORDER BY $price_field ASC, departure_time ASC";

$stmt = $conn->prepare($query);
$stmt->bind_param("sssi", $from_city, $to_city, $departure_date, $passengers);
$stmt->execute();
$result = $stmt->get_result();
$flights = [];
while ($row = $result->fetch_assoc()) {
    $flights[] = $row;
}
$stmt->close();
?>

<style>
.results-container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 20px;
}

.search-summary {
  background: #fff;
  border-radius: 12px;
  padding: 20px 24px;
  margin-bottom: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 16px;
}

.search-summary-info {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
}

.search-info-item {
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.search-info-label {
  font-size: 12px;
  color: #64748b;
  font-weight: 600;
  text-transform: uppercase;
}

.search-info-value {
  font-size: 16px;
  color: #0f172a;
  font-weight: 700;
}

.btn-modify-search {
  background: #0072c6;
  color: #fff;
  border: none;
  padding: 10px 24px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-modify-search:hover {
  background: #005a9e;
}

.results-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.results-count {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
}

.sort-options {
  display: flex;
  gap: 8px;
  align-items: center;
}

.sort-options label {
  font-size: 14px;
  color: #64748b;
  font-weight: 600;
}

.sort-options select {
  border: 2px solid #e2e8f0;
  border-radius: 8px;
  padding: 8px 12px;
  font-size: 14px;
  color: #0f172a;
}

.flight-list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.flight-card {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
  transition: all 0.2s;
  display: grid;
  grid-template-columns: auto 1fr auto;
  gap: 24px;
  align-items: center;
}

.flight-card:hover {
  box-shadow: 0 4px 16px rgba(0,0,0,0.12);
  transform: translateY(-2px);
}

.flight-airline {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 8px;
  min-width: 120px;
}

.airline-logo {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: #f1f5f9;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
}

.airline-name {
  font-size: 14px;
  font-weight: 700;
  color: #0f172a;
  text-align: center;
}

.flight-details {
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  gap: 16px;
  align-items: center;
}

.flight-time {
  text-align: center;
}

.time {
  font-size: 24px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 4px;
}

.city {
  font-size: 13px;
  color: #64748b;
}

.flight-duration {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 4px;
  position: relative;
}

.duration-time {
  font-size: 12px;
  color: #64748b;
  font-weight: 600;
}

.duration-line {
  width: 100%;
  height: 2px;
  background: #cbd5e1;
  position: relative;
}

.duration-line::before {
  content: '✈️';
  position: absolute;
  top: -10px;
  right: -10px;
  font-size: 16px;
}

.flight-price-section {
  text-align: right;
  display: flex;
  flex-direction: column;
  gap: 12px;
  align-items: flex-end;
  min-width: 180px;
}

.price {
  font-size: 24px;
  font-weight: 700;
  color: #ff6600;
}

.price-note {
  font-size: 12px;
  color: #64748b;
}

.seats-available {
  font-size: 12px;
  color: #10b981;
  font-weight: 600;
}

.seats-low {
  color: #f59e0b;
}

.btn-select-flight {
  background: #ff6600;
  color: #fff;
  border: none;
  padding: 12px 32px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-select-flight:hover {
  background: #ff5500;
  transform: scale(1.05);
}

.no-results {
  background: #fff;
  border-radius: 12px;
  padding: 60px 40px;
  text-align: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}

.no-results-icon {
  font-size: 64px;
  margin-bottom: 20px;
}

.no-results h3 {
  font-size: 24px;
  color: #0f172a;
  margin: 0 0 12px;
}

.no-results p {
  font-size: 16px;
  color: #64748b;
  margin: 0 0 24px;
}
</style>

<div class="results-container">
  <!-- Search Summary -->
  <div class="search-summary">
    <div class="search-summary-info">
      <div class="search-info-item">
        <span class="search-info-label">Từ</span>
        <span class="search-info-value"><?php echo htmlspecialchars($from_city); ?></span>
      </div>
      <div class="search-info-item">
        <span class="search-info-label">→</span>
      </div>
      <div class="search-info-item">
        <span class="search-info-label">Đến</span>
        <span class="search-info-value"><?php echo htmlspecialchars($to_city); ?></span>
      </div>
      <div class="search-info-item">
        <span class="search-info-label">Ngày đi</span>
        <span class="search-info-value"><?php echo date('d/m/Y', strtotime($departure_date)); ?></span>
      </div>
      <div class="search-info-item">
        <span class="search-info-label">Hành khách</span>
        <span class="search-info-value"><?php echo $passengers; ?> người</span>
      </div>
      <div class="search-info-item">
        <span class="search-info-label">Hạng</span>
        <span class="search-info-value"><?php echo ($seat_class === 'business' ? 'Thương gia' : 'Phổ thông'); ?></span>
      </div>
    </div>
    <a href="index.php?group=core&page=flights" class="btn-modify-search">Sửa tìm kiếm</a>
  </div>

  <?php if (count($flights) > 0): ?>
    <!-- Results Header -->
    <div class="results-header">
      <div class="results-count">
        Tìm thấy <?php echo count($flights); ?> chuyến bay
      </div>
      <div class="sort-options">
        <label>Sắp xếp:</label>
        <select id="sortSelect">
          <option value="price_asc">Giá tăng dần</option>
          <option value="price_desc">Giá giảm dần</option>
          <option value="time_asc">Giờ khởi hành sớm nhất</option>
          <option value="time_desc">Giờ khởi hành muộn nhất</option>
        </select>
      </div>
    </div>

    <!-- Flight List -->
    <div class="flight-list">
      <?php foreach ($flights as $flight): 
        $departure_time_obj = new DateTime($flight['departure_time']);
        $arrival_time_obj = new DateTime($flight['arrival_time']);
        $duration = $departure_time_obj->diff($arrival_time_obj);
        $duration_text = $duration->h . 'h ' . $duration->i . 'p';
        
        $price = ($seat_class === 'business') ? $flight['business_price'] : $flight['economy_price'];
        $seats = ($seat_class === 'business') ? $flight['business_seats'] : $flight['economy_seats'];
        $seat_class_low = ($seats < 5);
      ?>
      <div class="flight-card">
        <!-- Airline -->
        <div class="flight-airline">
          <div class="airline-logo">✈️</div>
          <div class="airline-name"><?php echo htmlspecialchars($flight['airline']); ?></div>
          <div style="font-size: 12px; color: #94a3b8;"><?php echo htmlspecialchars($flight['flight_number']); ?></div>
        </div>

        <!-- Flight Details -->
        <div class="flight-details">
          <div class="flight-time">
            <div class="time"><?php echo $departure_time_obj->format('H:i'); ?></div>
            <div class="city"><?php echo htmlspecialchars($flight['from_city']); ?></div>
          </div>
          
          <div class="flight-duration">
            <div class="duration-time"><?php echo $duration_text; ?></div>
            <div class="duration-line"></div>
          </div>
          
          <div class="flight-time">
            <div class="time"><?php echo $arrival_time_obj->format('H:i'); ?></div>
            <div class="city"><?php echo htmlspecialchars($flight['to_city']); ?></div>
          </div>
        </div>

        <!-- Price Section -->
        <div class="flight-price-section">
          <div class="price"><?php echo number_format($price, 0, ',', '.'); ?> ₫</div>
          <div class="price-note">/ khách</div>
          <div class="seats-available <?php echo $seat_class_low ? 'seats-low' : ''; ?>">
            Còn <?php echo $seats; ?> ghế
          </div>
          <button class="btn-select-flight" onclick="selectFlight(<?php echo $flight['id']; ?>)">
            Chọn chuyến bay
          </button>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <!-- No Results -->
    <div class="no-results">
      <div class="no-results-icon">✈️</div>
      <h3>Không tìm thấy chuyến bay phù hợp</h3>
      <p>Rất tiếc, không có chuyến bay nào từ <?php echo htmlspecialchars($from_city); ?> đến <?php echo htmlspecialchars($to_city); ?> vào ngày <?php echo date('d/m/Y', strtotime($departure_date)); ?>.</p>
      <a href="index.php?group=core&page=flights" class="btn-modify-search">Tìm kiếm lại</a>
    </div>
  <?php endif; ?>
</div>

<script>
function selectFlight(flightId) {
  // Redirect to booking page with flight info
  const params = new URLSearchParams({
    flight_id: flightId,
    passengers: <?php echo $passengers; ?>,
    seat_class: '<?php echo $seat_class; ?>'
  });
  
  window.location.href = 'index.php?group=core&page=flight-booking&' + params.toString();
}

// Sorting functionality
document.getElementById('sortSelect').addEventListener('change', function() {
  const sortValue = this.value;
  const flightList = document.querySelector('.flight-list');
  const flights = Array.from(flightList.children);
  
  flights.sort((a, b) => {
    const priceA = parseInt(a.querySelector('.price').textContent.replace(/\D/g, ''));
    const priceB = parseInt(b.querySelector('.price').textContent.replace(/\D/g, ''));
    const timeA = a.querySelector('.flight-time .time').textContent;
    const timeB = b.querySelector('.flight-time .time').textContent;
    
    switch(sortValue) {
      case 'price_asc':
        return priceA - priceB;
      case 'price_desc':
        return priceB - priceA;
      case 'time_asc':
        return timeA.localeCompare(timeB);
      case 'time_desc':
        return timeB.localeCompare(timeA);
      default:
        return 0;
    }
  });
  
  flights.forEach(flight => flightList.appendChild(flight));
});
</script>
