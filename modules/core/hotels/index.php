<?php
/**
 * HOTELS MODULE - MAIN INDEX
 * Tổng hợp tất cả các phần theo cấu trúc NVC
 * N: Config (Nhân vật/dữ liệu)
 * V: Validation (kiểm tra)
 * C: Controller + View (Công năng + giao diện)
 */

// ========================================
// NHÂN VẬT (N) - CONFIG & DỮ LIỆU
// ========================================
require_once __DIR__ . '/config.php';

// ========================================
// VALIDATION (V) - KIỂM TRA
// ========================================
require_once __DIR__ . '/validation.php';

// ========================================
// CÔNG NĂNG (C) - FUNCTIONS
// ========================================
require_once __DIR__ . '/functions.php';

// ========================================
// CONTROLLER - XỬ LÝ LOGIC
// ========================================

// Lấy tham số từ request
$params = hotels_getParams();

// Xử lý tìm kiếm
$search_result = hotels_processSearch($params);
$hotels_list = $search_result['hotels'];

// Extract các tham số để dùng trong view
extract($params);
?>

<style>
<?php echo hotels_getInlineCSS(); ?>
</style>

<!-- ========================================
     VIEW - GIAO DIỆN
     ======================================== -->

<!-- HERO SECTION -->
<section class="hero-hotels">
  <div class="hero__container">
    <!-- Carousel Banner -->
    <div class="banner-carousel-wrapper">
      <div class="banner-carousel" id="bannerCarousel">
        <?php foreach (hotels_getBanners() as $banner): ?>
        <div class="banner-card <?php echo $banner['class']; ?>">
          <div class="banner-card-text">
            <div class="banner-card-title"><?php echo $banner['emoji'] . ' ' . $banner['title']; ?></div>
            <div class="banner-card-subtitle"><?php echo $banner['subtitle']; ?></div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <div class="carousel-controls">
        <button class="carousel-nav-btn" onclick="carouselPrev()">◀</button>
        <div class="carousel-dots-wrapper" id="dotsContainer">
          <button class="carousel-dot active" onclick="carouselGo(0)"></button>
          <button class="carousel-dot" onclick="carouselGo(1)"></button>
          <button class="carousel-dot" onclick="carouselGo(2)"></button>
        </div>
        <a href="index.php?group=core&page=promotion" class="carousel-link">Xem khuyến mãi thêm</a>
        <button class="carousel-nav-btn" onclick="carouselNext()">▶</button>
      </div>
    </div>

    <!-- Search Card - Traveloka Style -->
    <div class="tlk-search">
      <div class="search-title" onclick="showRecentlyViewed()">👀 Khách sạn xem gần đây</div>

      <form method="get" action="index.php">
        <input type="hidden" name="group" value="core" />
        <input type="hidden" name="page" value="hotels" />

        <!-- Location Field -->
        <div>
          <label class="search-form-label">Thành phố, địa điểm hoặc tên khách sạn:</label>
          <div class="location-field">
            <input type="text" name="search" placeholder="Thành phố, khách sạn, địa điểm" value="<?php echo hotels_html($search); ?>" />
          </div>
        </div>

        <!-- Date and Nights Row -->
        <div class="tlk-row">
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Nhận phòng</label>
            <input type="date" name="checkin" id="checkinDate" value="<?php echo hotels_html($checkin); ?>" onchange="calculateCheckout()" />
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">🌙 Số đêm</label>
            <select name="nights" id="nightsSelect" onchange="calculateCheckout()">
              <?php 
              global $HOTELS_LIMITS;
              for ($i = $HOTELS_LIMITS['nights_min']; $i <= $HOTELS_LIMITS['nights_max']; $i++): 
              ?>
                <option value="<?php echo $i; ?>" <?php echo ($nights === $i ? 'selected' : ''); ?>><?php echo $i; ?> đêm</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Trả phòng</label>
            <input type="date" name="checkout" id="checkoutDate" value="<?php echo hotels_html($checkout); ?>" readonly style="background: #f1f5f9; cursor: not-allowed;" />
          </div>
        </div>

        <!-- Guests and Rooms Row -->
        <div class="tlk-row">
          <div class="tlk-field guests-rooms-field" onclick="openGuestModal()">
            <label class="tlk-field-label">👥 Khách & Phòng</label>
            <div class="guests-rooms-value" id="guestRoomDisplay">
              <?php echo $guests; ?> người lớn, 0 Trẻ em, <?php echo $rooms; ?> phòng
            </div>
            <input type="hidden" name="guests" id="guestsInput" value="<?php echo $guests; ?>" />
            <input type="hidden" name="rooms" id="roomsInput" value="<?php echo $rooms; ?>" />
          </div>
        </div>

        <!-- Search Action -->
        <div class="search-action-row">
          <div class="pay-at-hotel">
            <input type="checkbox" id="payAtHotel" name="pay_at_hotel" <?php echo ($pay_at_hotel ? 'checked' : ''); ?> />
            <label for="payAtHotel">Thanh Toán Tại Khách Sạn</label>
          </div>
          <button type="submit" class="btn-search">Tìm kiếm khách sạn</button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- RESULTS SECTION -->
<div class="section-wrapper">
  <?php if ($search && !empty($hotels_list)): ?>
    <h2 class="section-title">🏨 Kết quả tìm kiếm</h2>
    <p class="section-subtitle"><?php echo count($hotels_list); ?> khách sạn phù hợp với tiêu chí của bạn</p>
    <div class="hotel-grid">
      <?php foreach ($hotels_list as $hotel): ?>
        <div class="hotel-item">
          <img class="hotel-img" src="<?php echo hotels_getImage($hotel['anh_dai_dien'] ?? ''); ?>" alt="<?php echo hotels_html($hotel['ten_khach_san']); ?>" />
          <div class="hotel-info">
            <h4><?php echo hotels_html($hotel['ten_khach_san']); ?></h4>
            <div class="hotel-stars">
              <?php echo hotels_formatStars($hotel['so_sao'] ?? 4); ?>
            </div>
            <p>📍 <?php echo hotels_html($hotel['dia_chi'] ?? 'Không rõ'); ?></p>
            <p><?php echo hotels_html(substr($hotel['mo_ta'] ?? 'Khách sạn', 0, 60)); ?></p>
          </div>
          <div class="hotel-price-right">
            <div class="hotel-price"><?php echo hotels_formatPrice(hotels_getRandomPrice()); ?> VND</div>
            <div class="hotel-price-small">/đêm</div>
            <a href="index.php?group=core&page=hotel-detail&id=<?php echo $hotel['id_khach_san']; ?>" class="hotel-btn">Xem chi tiết</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php elseif ($search): ?>
    <div class="empty-state">
      <h3>❌ Không tìm thấy khách sạn phù hợp</h3>
      <p>Vui lòng thử tìm kiếm với từ khóa khác</p>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <h3>🏨 Hãy tìm kiếm khách sạn yêu thích</h3>
      <p>Nhập thành phố, khách sạn hoặc địa điểm để xem danh sách khách sạn có sẵn</p>
    </div>
  <?php endif; ?>
</div>

<!-- Recently Viewed Hotels Modal -->
<div class="recently-viewed-modal" id="recentlyViewedModal">
  <div class="recently-viewed-content">
    <div class="recently-viewed-header">
      <h3 class="recently-viewed-title">👁️ Khách sạn xem gần đây</h3>
      <button class="recently-viewed-close" onclick="closeRecentlyViewed()">×</button>
    </div>
    <div class="recently-viewed-body" id="recentlyViewedBody">
      <div class="recently-viewed-empty">
        <p>Chưa có khách sạn nào được xem gần đây</p>
      </div>
    </div>
  </div>
</div>

<!-- Guest Selection Modal -->
<div class="guest-modal" id="guestModal">
  <div class="guest-modal-content">
    <div class="guest-modal-header">
      <h3 class="guest-modal-title">👥 Khách và Phòng</h3>
      <button class="guest-modal-close" onclick="closeGuestModal()">×</button>
    </div>
    
    <div class="guest-row">
      <div class="guest-label">👤 Người lớn</div>
      <div class="guest-controls">
        <button type="button" class="guest-btn" onclick="changeGuests(-1)" id="guestMinusBtn">−</button>
        <span class="guest-count-display" id="guestCount"><?php echo $guests; ?></span>
        <button type="button" class="guest-btn" onclick="changeGuests(1)">+</button>
      </div>
    </div>
    
    <div class="guest-row">
      <div class="guest-label">👶 Trẻ em</div>
      <div class="guest-controls">
        <button type="button" class="guest-btn" onclick="changeChildren(-1)" id="childMinusBtn">−</button>
        <span class="guest-count-display" id="childCount">0</span>
        <button type="button" class="guest-btn" onclick="changeChildren(1)">+</button>
      </div>
    </div>
    
    <div class="guest-row">
      <div class="guest-label">🚪 Phòng</div>
      <div class="guest-controls">
        <button type="button" class="guest-btn" onclick="changeRooms(-1)" id="roomMinusBtn">−</button>
        <span class="guest-count-display" id="roomCount"><?php echo $rooms; ?></span>
        <button type="button" class="guest-btn" onclick="changeRooms(1)">+</button>
      </div>
    </div>
    
    <div class="guest-modal-footer">
      <button type="button" class="guest-done-btn" onclick="closeGuestModal()">✓ Xong</button>
    </div>
  </div>
</div>

<script>
// ========================================
// CAROUSEL FUNCTIONS
// ========================================
let currentBannerIndex = 0;
const bannerCards = document.querySelectorAll('#bannerCarousel .banner-card');
const totalBanners = bannerCards.length;
const cardsPerView = 4;
const totalSlides = Math.ceil(totalBanners / cardsPerView);

function updateCarouselDots() {
  const dots = document.querySelectorAll('.carousel-dot');
  dots.forEach((dot, index) => {
    dot.classList.toggle('active', index === currentBannerIndex);
  });
}

function updateCarousel() {
  const offset = currentBannerIndex * (100 / cardsPerView);
  document.getElementById('bannerCarousel').style.transform = `translateX(-${offset}%)`;
  updateCarouselDots();
}

function carouselPrev() {
  currentBannerIndex = (currentBannerIndex - 1 + totalSlides) % totalSlides;
  updateCarousel();
}

function carouselNext() {
  currentBannerIndex = (currentBannerIndex + 1) % totalSlides;
  updateCarousel();
}

function carouselGo(index) {
  currentBannerIndex = index;
  updateCarousel();
}

// Auto-rotate carousel every 5 seconds
setInterval(carouselNext, 5000);

// ========================================
// GUEST MODAL FUNCTIONS
// ========================================
let guestCount = <?php echo $guests; ?>;
let childCount = 0;
let roomCount = <?php echo $rooms; ?>;

const limits = {
  guests_min: <?php echo $HOTELS_LIMITS['guests_min']; ?>,
  guests_max: <?php echo $HOTELS_LIMITS['guests_max']; ?>,
  children_max: <?php echo $HOTELS_LIMITS['children_max']; ?>,
  rooms_min: <?php echo $HOTELS_LIMITS['rooms_min']; ?>,
  rooms_max: <?php echo $HOTELS_LIMITS['rooms_max']; ?>
};

function openGuestModal() {
  document.getElementById('guestModal').classList.add('show');
  updateGuestDisplay();
}

function closeGuestModal() {
  document.getElementById('guestModal').classList.remove('show');
  updateFormDisplay();
}

function changeGuests(delta) {
  const newCount = guestCount + delta;
  if (newCount >= limits.guests_min && newCount <= limits.guests_max) {
    guestCount = newCount;
    updateGuestDisplay();
  }
}

function changeChildren(delta) {
  const newCount = childCount + delta;
  if (newCount >= 0 && newCount <= limits.children_max) {
    childCount = newCount;
    updateGuestDisplay();
  }
}

function changeRooms(delta) {
  const newCount = roomCount + delta;
  if (newCount >= limits.rooms_min && newCount <= limits.rooms_max) {
    roomCount = newCount;
    updateGuestDisplay();
  }
}

function updateGuestDisplay() {
  document.getElementById('guestCount').textContent = guestCount;
  document.getElementById('childCount').textContent = childCount;
  document.getElementById('roomCount').textContent = roomCount;
  
  document.getElementById('guestMinusBtn').disabled = guestCount <= limits.guests_min;
  document.getElementById('childMinusBtn').disabled = childCount <= 0;
  document.getElementById('roomMinusBtn').disabled = roomCount <= limits.rooms_min;
}

function updateFormDisplay() {
  let displayText = `${guestCount} người lớn`;
  if (childCount > 0) {
    displayText += `, ${childCount} Trẻ em`;
  }
  displayText += `, ${roomCount} phòng`;
  
  document.getElementById('guestRoomDisplay').innerHTML = displayText;
  document.getElementById('guestsInput').value = guestCount;
  document.getElementById('roomsInput').value = roomCount;
}

// Close modal when clicking outside
document.getElementById('guestModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeGuestModal();
  }
});

// ========================================
// DATE CALCULATION
// ========================================
function calculateCheckout() {
  const checkinInput = document.getElementById('checkinDate');
  const nightsSelect = document.getElementById('nightsSelect');
  const checkoutInput = document.getElementById('checkoutDate');
  
  if (checkinInput.value && nightsSelect.value) {
    const checkinDate = new Date(checkinInput.value);
    const nights = parseInt(nightsSelect.value);
    
    const checkoutDate = new Date(checkinDate);
    checkoutDate.setDate(checkoutDate.getDate() + nights);
    
    const year = checkoutDate.getFullYear();
    const month = String(checkoutDate.getMonth() + 1).padStart(2, '0');
    const day = String(checkoutDate.getDate()).padStart(2, '0');
    
    checkoutInput.value = `${year}-${month}-${day}`;
  }
}

// ========================================
// RECENTLY VIEWED HOTELS
// ========================================
<?php echo hotels_getRecentlyViewedScript(); ?>

// ========================================
// INITIALIZATION
// ========================================
document.addEventListener('DOMContentLoaded', function() {
  updateGuestDisplay();
  calculateCheckout();
});
</script>
