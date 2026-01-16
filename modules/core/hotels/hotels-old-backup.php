<?php
/**
 * Hotel Search & Booking Module
 * Enhanced with React Hotel Landing Features
 * - Traveloka-style UI
 * - Advanced search box with guest/room selection
 * - Promotional banners with carousel
 * - Recently viewed hotels tracking
 * - Responsive design
 */

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$checkin = isset($_GET['checkin']) ? $_GET['checkin'] : date('Y-m-d', strtotime('+1 day'));
$checkout = isset($_GET['checkout']) ? $_GET['checkout'] : date('Y-m-d', strtotime('+2 days'));
$nights = isset($_GET['nights']) ? (int)$_GET['nights'] : 1;
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 2;
$rooms = isset($_GET['rooms']) ? (int)$_GET['rooms'] : 1;

// Lấy danh sách khách sạn khi tìm kiếm
$hotels_list = [];
if ($search) {
    $search_esc = mysqli_real_escape_string($conn, $search);
    $sql = "SELECT id_khach_san, ten_khach_san, dia_chi, so_sao, anh_dai_dien, so_phong, mo_ta 
            FROM khach_san 
            WHERE ten_khach_san LIKE '%$search_esc%' OR dia_chi LIKE '%$search_esc%'
            LIMIT 20";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $hotels_list[] = $row;
        }
    }
}

// Promotional banners data
$banners = [
    ['title' => 'Giảm đến 50%', 'subtitle' => 'Ưu đãi đặc biệt', 'class' => 'salefest'],
    ['title' => 'Flash Sale 50%', 'subtitle' => 'Khách sạn cao cấp', 'class' => 'promotion'],
    ['title' => 'Tặng gấp đôi điểm I Triệu Xu', 'subtitle' => 'Đặt ngay hôm nay', 'class' => 'special'],
    ['title' => 'Khách sạn 4-5 ⭐', 'subtitle' => 'Giá tốt nhất', 'class' => 'featured'],
    ['title' => 'Giảm tới 60%', 'subtitle' => 'Resort sang trọng', 'class' => 'discount']
];
?>

<style>
/* ========================================
   GLOBAL & RESET
   ======================================== */
* {
  box-sizing: border-box;
}

html, body {
  margin: 0;
  padding: 0;
}

/* ========================================
   HERO SECTION - TRAVELOKA STYLE
   ======================================== */
.hero-hotels {
  background: linear-gradient(135deg, #0072c6 0%, #005a9e 100%);
  color: #fff;
  padding: 2rem 0 3rem;
  position: relative;
  overflow: hidden;
}

.hero-hotels::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  z-index: 0;
}

.hero__container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 1.25rem;
  position: relative;
  z-index: 1;
}

/* ========================================
   CAROUSEL BANNER - RESPONSIVE
   ======================================== */
.banner-carousel-wrapper {
  margin-bottom: 2rem;
}

.banner-carousel {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
  overflow-x: auto;
  scroll-behavior: smooth;
  scrollbar-width: none;
  -ms-overflow-style: none;
  padding: 0.5rem 0;
}

.banner-carousel::-webkit-scrollbar {
  display: none;
}

.banner-card {
  flex: 0 0 280px;
  background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%);
  border-radius: 12px;
  overflow: hidden;
  height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 700;
  text-align: center;
  cursor: pointer;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  padding: 1.25rem;
  position: relative;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  flex-direction: column;
  gap: 0.5rem;
}

.banner-card:hover {
  transform: translateY(-6px) scale(1.02);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}
.banner-card.salefest {
  background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
}
.banner-card.promotion {
  background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
}
.banner-card.special {
  background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
}
.banner-card.featured {
  background: linear-gradient(135deg, #dc2626 0%, #f43f5e 100%);
}
.banner-card.discount {
  background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
}

.banner-card-text {
  z-index: 2;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.banner-card-title {
  font-size: 20px;
  margin: 0;
  font-weight: 700;
  line-height: 1.3;
}

.banner-card-subtitle {
  font-size: 13px;
  opacity: 0.95;
  margin: 0;
  font-weight: 500;
}

/* Carousel Controls */
.carousel-controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 1rem;
  flex-wrap: wrap;
}

.carousel-nav-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: rgba(255, 255, 255, 0.25);
  color: #fff;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  font-weight: 600;
}

.carousel-nav-btn:hover:not(:disabled) {
  background: rgba(255, 255, 255, 0.4);
  transform: scale(1.08);
}

.carousel-nav-btn:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.carousel-dots-wrapper {
  display: flex;
  gap: 0.5rem;
  justify-content: center;
  flex: 1;
  min-width: 100px;
}

.carousel-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.4);
  cursor: pointer;
  transition: all 0.3s ease;
  border: none;
  padding: 0;
}

.carousel-dot.active {
  background: #fff;
  width: 24px;
  border-radius: 4px;
  transform: scaleY(1.2);
}

.carousel-dot:hover {
  background: rgba(255, 255, 255, 0.7);
}

.carousel-link {
  color: #fff;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  white-space: nowrap;
}

.carousel-link:hover {
  opacity: 0.85;
  transform: translateX(2px);
}

.carousel-link::after {
  content: '→';
}

/* ========================================
   SEARCH CARD - TRAVELOKA STYLE
   ======================================== */
.tlk-search {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
  padding: 2rem;
  max-width: 1100px;
  margin: 0 auto;
}

@media (max-width: 768px) {
  .tlk-search {
    padding: 1.5rem;
    border-radius: 12px;
  }
}

@media (max-width: 480px) {
  .tlk-search {
    padding: 1rem;
  }
}

.search-title {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  margin-bottom: 1.5rem;
  font-size: 18px;
  font-weight: 700;
  color: #0072c6;
  cursor: pointer;
  user-select: none;
  transition: all 0.2s ease;
}

.search-title:hover {
  opacity: 0.8;
  transform: translateX(2px);
}

.search-title::before {
  content: '👀';
  font-size: 20px;
}

.search-form-group {
  margin-bottom: 1.25rem;
}

.search-form-label {
  display: block;
  font-size: 14px;
  color: #1e293b;
  font-weight: 600;
  margin-bottom: 0.625rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.location-field {
  background: #f8fafc;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  padding: 0.875rem 1rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  transition: all 0.3s ease;
}

.location-field:focus-within {
  border-color: #0072c6;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.location-field::before {
  content: '📍';
  font-size: 20px;
  flex-shrink: 0;
}

.location-field input {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  font-size: 14px;
  color: #0f172a;
  font-weight: 500;
}

.location-field input::placeholder {
  color: #94a3b8;
}

/* Responsive Grid Layout */
.tlk-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 1.25rem;
}

@media (max-width: 1024px) {
  .tlk-row {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  }
}

@media (max-width: 768px) {
  .tlk-row {
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .tlk-row {
    grid-template-columns: 1fr;
  }
}

.tlk-field {
  background: #f8fafc;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  padding: 0.75rem 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  transition: all 0.3s ease;
  cursor: pointer;
}

.tlk-field:hover {
  border-color: #cbd5e1;
  background: #f1f5f9;
}

.tlk-field:focus-within {
  border-color: #0072c6;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.tlk-field-label {
  font-size: 12px;
  color: #64748b;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.375rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.tlk-field-value {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
}

/* Guests and Rooms Display */
.guests-rooms-field {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  cursor: pointer;
  position: relative;
}

.guests-rooms-value {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
}
.tlk-field input, .tlk-field select {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
  cursor: pointer;
}

/* Guest Modal */
.guest-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  animation: fadeIn 0.2s ease-in;
}

.guest-modal.show {
  display: flex;
  align-items: center;
  justify-content: center;
}

.guest-modal-content {
  background: #fff;
  border-radius: 16px;
  padding: 1.5rem;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUp 0.3s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.guest-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}

.guest-modal-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
}

.guest-modal-close {
  background: none;
  border: none;
  font-size: 24px;
  color: #64748b;
  cursor: pointer;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  border-radius: 6px;
}

.guest-modal-close:hover {
  color: #0f172a;
  background: #f1f5f9;
}

.guest-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 0;
  border-bottom: 1px solid #f1f5f9;
}

.guest-row:last-of-type {
  border-bottom: none;
}

.guest-label {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  font-size: 16px;
  font-weight: 600;
  color: #0f172a;
}

.guest-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.guest-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 2px solid #0072c6;
  background: #fff;
  color: #0072c6;
  font-size: 18px;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.guest-btn:hover:not(:disabled) {
  background: #0072c6;
  color: #fff;
  transform: scale(1.05);
}

.guest-btn:disabled {
  border-color: #cbd5e1;
  color: #cbd5e1;
  cursor: not-allowed;
}

.guest-count-display {
  font-size: 18px;
  font-weight: 600;
  color: #0f172a;
  min-width: 30px;
  text-align: center;
}

.guest-modal-footer {
  margin-top: 1.5rem;
  display: flex;
  justify-content: flex-end;
}

.guest-done-btn {
  padding: 0.75rem 2rem;
  background: #0072c6;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
}

.guest-done-btn:hover {
  background: #005a9e;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.3);
}

/* ========================================
   SEARCH ACTION ROW - RESPONSIVE
   ======================================== */
.search-action-row {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: stretch;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e2e8f0;
}

@media (min-width: 768px) {
  .search-action-row {
    flex-direction: row;
    align-items: center;
  }
}

.pay-at-hotel {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  cursor: pointer;
  user-select: none;
}

.pay-at-hotel input[type="checkbox"] {
  width: 18px;
  height: 18px;
  cursor: pointer;
  accent-color: #0072c6;
}

.pay-at-hotel label {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 0.375rem;
  margin: 0;
}

.pay-at-hotel label::before {
  content: '💳';
  font-size: 16px;
}

.btn-search {
  padding: 1rem 3rem;
  background: #ff6600;
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.625rem;
  box-shadow: 0 4px 12px rgba(255, 102, 0, 0.3);
  white-space: nowrap;
}

.btn-search:hover {
  background: #ff5500;
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255, 102, 0, 0.4);
}

.btn-search:active {
  transform: translateY(0);
}

.btn-search::before {
  content: '🔍';
  font-size: 18px;
}

@media (max-width: 480px) {
  .btn-search {
    width: 100%;
    padding: 0.875rem 1.5rem;
  }
}

/* ========================================
   RECENTLY VIEWED MODAL
   ======================================== */
.recently-viewed-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.2s ease-in;
}

.recently-viewed-modal.show {
  display: flex;
}

.recently-viewed-content {
  background: #fff;
  border-radius: 16px;
  width: 90%;
  max-width: 600px;
  max-height: 80vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUp 0.3s ease-out;
}

.recently-viewed-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e2e8f0;
  position: sticky;
  top: 0;
  background: #fff;
  z-index: 10;
}

.recently-viewed-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
}

.recently-viewed-close {
  background: none;
  border: none;
  font-size: 28px;
  color: #64748b;
  cursor: pointer;
  padding: 0;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  border-radius: 6px;
}

.recently-viewed-close:hover {
  color: #0f172a;
  background: #f1f5f9;
}

.recently-viewed-body {
  padding: 1.5rem;
}

.recently-viewed-item {
  display: flex;
  gap: 1rem;
  padding: 1rem;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  margin-bottom: 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  color: inherit;
}

.recently-viewed-item:last-child {
  margin-bottom: 0;
}

.recently-viewed-item:hover {
  border-color: #0072c6;
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.15);
  transform: translateX(4px);
  background: #f8fafc;
}

.recently-viewed-img {
  width: 100px;
  height: 100px;
  border-radius: 8px;
  object-fit: cover;
  background: #f0f0f0;
  flex-shrink: 0;
}

.recently-viewed-info {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.recently-viewed-name {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.375rem;
}

.recently-viewed-location {
  font-size: 13px;
  color: #64748b;
  display: flex;
  align-items: center;
  gap: 0.25rem;
  margin-bottom: 0.5rem;
}

.recently-viewed-rating {
  font-size: 13px;
  color: #ff9800;
  font-weight: 600;
}

.recently-viewed-empty {
  text-align: center;
  padding: 2.5rem 1.25rem;
  color: #64748b;
}

.recently-viewed-empty p {
  margin: 0;
  font-size: 16px;
}

/* ========================================
   RESULTS SECTION - RESPONSIVE
   ======================================== */
.section-wrapper {
  max-width: 1240px;
  margin: 0 auto;
  padding: 2rem 1.25rem;
}

@media (max-width: 768px) {
  .section-wrapper {
    padding: 1.5rem 1rem;
  }
}

.section-title {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 0.5rem;
  color: #0f172a;
}

.section-subtitle {
  color: #64748b;
  margin: 0 0 1.25rem;
  font-size: 14px;
  line-height: 1.5;
}

.hotel-grid {
  display: grid;
  gap: 1rem;
  grid-auto-flow: row;
}

.hotel-item {
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1rem;
  background: #fff;
  display: grid;
  grid-template-columns: 130px 1fr auto;
  gap: 1rem;
  align-items: start;
  transition: all 0.3s ease;
  cursor: pointer;
}

@media (max-width: 768px) {
  .hotel-item {
    grid-template-columns: 100px 1fr;
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .hotel-item {
    grid-template-columns: 1fr;
    padding: 0.75rem;
  }
}

.hotel-item:hover {
  border-color: #0089d1;
  box-shadow: 0 4px 16px rgba(0, 137, 209, 0.15);
  transform: translateY(-2px);
}

.hotel-img {
  width: 130px;
  height: 130px;
  border-radius: 8px;
  object-fit: cover;
  background: #f0f0f0;
}

@media (max-width: 768px) {
  .hotel-img {
    width: 100px;
    height: 100px;
  }
}

@media (max-width: 480px) {
  .hotel-img {
    width: 100%;
    height: 200px;
    order: -1;
  }
}

.hotel-info h4 {
  margin: 0 0 0.375rem;
  color: #0f172a;
  font-size: 16px;
  font-weight: 700;
  line-height: 1.4;
}

.hotel-info p {
  margin: 0.25rem 0;
  font-size: 13px;
  color: #64748b;
  line-height: 1.5;
}

.hotel-info p:last-child {
  margin-bottom: 0;
}

.hotel-stars {
  color: #ff9800;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.hotel-price-right {
  text-align: right;
  min-width: 120px;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

@media (max-width: 768px) {
  .hotel-price-right {
    min-width: 100px;
  }
}

@media (max-width: 480px) {
  .hotel-price-right {
    text-align: left;
    align-items: flex-start;
    width: 100%;
    padding-top: 0.5rem;
    border-top: 1px solid #e2e8f0;
  }
}

.hotel-price {
  color: #ff6b35;
  font-weight: 700;
  font-size: 18px;
  line-height: 1.2;
}

.hotel-price-small {
  font-size: 12px;
  color: #64748b;
  font-weight: 400;
}

.hotel-btn {
  padding: 0.5rem 0.875rem;
  background: #ff6b35;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: nowrap;
  text-decoration: none;
  display: inline-block;
}

.hotel-btn:hover {
  background: #ff5520;
  transform: translateY(-1px);
  box-shadow: 0 2px 8px rgba(255, 107, 53, 0.2);
}

.hotel-btn:active {
  transform: translateY(0);
}

@media (max-width: 480px) {
  .hotel-btn {
    width: 100%;
    padding: 0.625rem;
  }
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 1.25rem;
}

.empty-state h3 {
  margin: 0 0 0.625rem;
  font-size: 24px;
  color: #0f172a;
  font-weight: 700;
}

.empty-state p {
  margin: 0;
  color: #64748b;
  font-size: 16px;
}
</style>

<section class="hero-hotels">
  <div class="hero__container">
    <!-- Carousel Banner -->
    <div class="banner-carousel-wrapper">
      <div class="banner-carousel" id="bannerCarousel">
        <?php foreach ($banners as $banner): ?>
        <div class="banner-card <?php echo $banner['class']; ?>">
          <div class="banner-card-text">
            <div class="banner-card-title"><?php echo $banner['title']; ?></div>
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
        <a href="index.php?group=core&page=promotion" class="carousel-link">Xem thêm khuyến mãi</a>
        <button class="carousel-nav-btn" onclick="carouselNext()">▶</button>
      </div>
    </div>

    <!-- Search Card - Traveloka Style -->
    <div class="tlk-search">
      <div class="search-title" onclick="showRecentlyViewed()">Khách sạn xem gần đây</div>

      <form method="get" action="index.php">
        <input type="hidden" name="group" value="core" />
        <input type="hidden" name="page" value="hotels" />

        <!-- Location Field -->
        <div class="search-form-group">
          <label class="search-form-label">Thành phố, địa điểm hoặc tên khách sạn:</label>
          <div class="location-field">
            <input type="text" name="search" placeholder="Thành phố, khách sạn, địa điểm" value="<?php echo htmlspecialchars($search); ?>" />
          </div>
        </div>

        <!-- Date and Nights Row -->
        <div class="tlk-row">
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Nhận phòng:</label>
            <input type="date" name="checkin" id="checkinDate" value="<?php echo htmlspecialchars($checkin); ?>" class="tlk-field-value" onchange="calculateCheckout()" />
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">🌙 Số đêm:</label>
            <select name="nights" id="nightsSelect" class="tlk-field-value" onchange="calculateCheckout()">
              <?php for ($i = 1; $i <= 7; $i++): ?>
                <option value="<?php echo $i; ?>" <?php echo ($nights === $i ? 'selected' : ''); ?>><?php echo $i; ?> đêm</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Trả phòng:</label>
            <input type="date" name="checkout" id="checkoutDate" value="<?php echo htmlspecialchars($checkout); ?>" class="tlk-field-value" readonly style="background: #f1f5f9; cursor: not-allowed;" />
          </div>
        </div>

        <!-- Guests and Rooms Row -->
        <div class="tlk-row">
          <div class="tlk-field guests-rooms-field" onclick="openGuestModal()">
            <label class="tlk-field-label">👥 Khách và Phòng</label>
            <div class="guests-rooms-value" id="guestRoomDisplay">
              <span id="guestsDisplay"><?php echo $guests; ?></span> người lớn, <span id="childrenDisplay">0</span> Trẻ em, <span id="roomsDisplay"><?php echo $rooms; ?></span> phòng
            </div>
            <input type="hidden" name="guests" id="guestsInput" value="<?php echo $guests; ?>" />
            <input type="hidden" name="rooms" id="roomsInput" value="<?php echo $rooms; ?>" />
          </div>
        </div>

        <!-- Search Action -->
        <div class="search-action-row">
          <div class="pay-at-hotel">
            <input type="checkbox" id="payAtHotel" name="pay_at_hotel" />
            <label for="payAtHotel">Thanh Toán Tại Khách Sạn</label>
          </div>
          <button type="submit" class="btn-search">Tìm kiếm</button>
        </div>
      </form>
    </div>
  </div>
</section>

<div class="section-wrapper">
  <?php if ($search && !empty($hotels_list)): ?>
    <h2 class="section-title">🏨 Hãy tìm kiếm khách sạn yêu thích</h2>
    <p class="section-subtitle">Nhập thành phố, khách sạn hoặc địa điểm để xem danh sách khách sạn có sẵn</p>
    <div class="hotel-grid">
      <?php foreach ($hotels_list as $hotel): ?>
        <div class="hotel-item">
          <img class="hotel-img" src="<?php echo !empty($hotel['anh_dai_dien']) ? htmlspecialchars($hotel['anh_dai_dien']) : 'https://via.placeholder.com/130x130/ddd/fff?text=Hotel'; ?>" alt="<?php echo htmlspecialchars($hotel['ten_khach_san']); ?>" />
          <div class="hotel-info">
            <h4><?php echo htmlspecialchars($hotel['ten_khach_san']); ?></h4>
            <div class="hotel-stars">
              <?php 
              $stars = (int)($hotel['so_sao'] ?? 0);
              echo str_repeat('⭐', min($stars, 5)) . ($stars > 0 ? ' ' . $stars : '');
              ?>
            </div>
            <p>📍 <?php echo htmlspecialchars($hotel['dia_chi']); ?></p>
            <p><?php echo htmlspecialchars(substr($hotel['mo_ta'] ?? 'Khách sạn', 0, 60)); ?></p>
          </div>
          <div class="hotel-price-right">
            <div class="hotel-price"><?php echo number_format(200000 + rand(0, 800000)); ?> VND</div>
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
      <h3 class="recently-viewed-title">Khách sạn xem gần đây</h3>
      <button class="recently-viewed-close" onclick="closeRecentlyViewed()">×</button>
    </div>
    <div class="recently-viewed-body" id="recentlyViewedBody">
      <div class="recently-viewed-empty">
        <p>Chưa có khách sạn nào được xem gần đây</p>
      </div>
    </div>
  </div>
</div>

<!-- Guest Modal -->
<div class="guest-modal" id="guestModal">
  <div class="guest-modal-content">
    <div class="guest-modal-header">
      <h3 class="guest-modal-title">Khách và Phòng</h3>
      <button class="guest-modal-close" onclick="closeGuestModal()">×</button>
    </div>
    
    <div class="guest-row">
      <div class="guest-label" style="--icon: '👤';">👤 Người lớn</div>
      <div class="guest-controls">
        <button type="button" class="guest-btn" onclick="changeGuests(-1)" id="guestMinusBtn">−</button>
        <span class="guest-count-display" id="guestCount">2</span>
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
        <span class="guest-count-display" id="roomCount">1</span>
        <button type="button" class="guest-btn" onclick="changeRooms(1)">+</button>
      </div>
    </div>
    
    <div class="guest-modal-footer">
      <button type="button" class="guest-done-btn" onclick="closeGuestModal()">Xong</button>
    </div>
  </div>
</div>

<script>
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

// Guest Modal Functions
let guestCount = <?php echo $guests; ?>;
let childCount = 0;
let roomCount = <?php echo $rooms; ?>;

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
  if (newCount >= 1 && newCount <= 20) {
    guestCount = newCount;
    updateGuestDisplay();
  }
}

function changeChildren(delta) {
  const newCount = childCount + delta;
  if (newCount >= 0 && newCount <= 10) {
    childCount = newCount;
    updateGuestDisplay();
  }
}

function changeRooms(delta) {
  const newCount = roomCount + delta;
  if (newCount >= 1 && newCount <= 10) {
    roomCount = newCount;
    updateGuestDisplay();
  }
}

function updateGuestDisplay() {
  document.getElementById('guestCount').textContent = guestCount;
  document.getElementById('childCount').textContent = childCount;
  document.getElementById('roomCount').textContent = roomCount;
  
  // Update button states
  document.getElementById('guestMinusBtn').disabled = guestCount <= 1;
  document.getElementById('childMinusBtn').disabled = childCount <= 0;
  document.getElementById('roomMinusBtn').disabled = roomCount <= 1;
}

function updateFormDisplay() {
  // Update display text
  let displayText = `${guestCount} người lớn`;
  if (childCount > 0) {
    displayText += `, ${childCount} Trẻ em`;
  }
  displayText += `, ${roomCount} phòng`;
  
  document.getElementById('guestRoomDisplay').innerHTML = displayText;
  
  // Update hidden inputs
  document.getElementById('guestsInput').value = guestCount;
  document.getElementById('roomsInput').value = roomCount;
}

// Close modal when clicking outside
document.getElementById('guestModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeGuestModal();
  }
});

// Calculate checkout date based on checkin + nights
function calculateCheckout() {
  const checkinInput = document.getElementById('checkinDate');
  const nightsSelect = document.getElementById('nightsSelect');
  const checkoutInput = document.getElementById('checkoutDate');
  
  if (checkinInput.value && nightsSelect.value) {
    const checkinDate = new Date(checkinInput.value);
    const nights = parseInt(nightsSelect.value);
    
    // Add nights to checkin date
    const checkoutDate = new Date(checkinDate);
    checkoutDate.setDate(checkoutDate.getDate() + nights);
    
    // Format date as YYYY-MM-DD
    const year = checkoutDate.getFullYear();
    const month = String(checkoutDate.getMonth() + 1).padStart(2, '0');
    const day = String(checkoutDate.getDate()).padStart(2, '0');
    
    checkoutInput.value = `${year}-${month}-${day}`;
  }
}

// Recently Viewed Hotels Management
function addRecentlyViewed(hotelId, hotelName, hotelLocation, hotelImage, hotelRating) {
  let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewedHotels') || '[]');
  
  // Remove if already exists
  recentlyViewed = recentlyViewed.filter(h => h.id !== hotelId);
  
  // Add to beginning
  recentlyViewed.unshift({
    id: hotelId,
    name: hotelName,
    location: hotelLocation,
    image: hotelImage,
    rating: hotelRating,
    timestamp: new Date().getTime()
  });
  
  // Keep only last 10
  recentlyViewed = recentlyViewed.slice(0, 10);
  
  localStorage.setItem('recentlyViewedHotels', JSON.stringify(recentlyViewed));
}

function getRecentlyViewed() {
  return JSON.parse(localStorage.getItem('recentlyViewedHotels') || '[]');
}

function showRecentlyViewed() {
  const modal = document.getElementById('recentlyViewedModal');
  const body = document.getElementById('recentlyViewedBody');
  const recentlyViewed = getRecentlyViewed();
  
  if (recentlyViewed.length === 0) {
    body.innerHTML = '<div class="recently-viewed-empty"><p>Chưa có khách sạn nào được xem gần đây</p></div>';
  } else {
    let html = '';
    recentlyViewed.forEach(hotel => {
      const imgSrc = hotel.image || 'https://via.placeholder.com/100x100/ddd/fff?text=Hotel';
      html += `
        <a href="#" class="recently-viewed-item" onclick="searchHotel('${hotel.name}'); closeRecentlyViewed(); return false;">
          <img src="${imgSrc}" alt="${hotel.name}" class="recently-viewed-img" />
          <div class="recently-viewed-info">
            <div class="recently-viewed-name">${hotel.name}</div>
            <div class="recently-viewed-location">📍 ${hotel.location}</div>
            <div class="recently-viewed-rating">⭐ ${hotel.rating || 'N/A'}</div>
          </div>
        </a>
      `;
    });
    body.innerHTML = html;
  }
  
  modal.classList.add('show');
}

function closeRecentlyViewed() {
  document.getElementById('recentlyViewedModal').classList.remove('show');
}

function searchHotel(hotelName) {
  const searchInput = document.querySelector('input[name="search"]');
  if (searchInput) {
    searchInput.value = hotelName;
    // Submit the form or trigger search
    const form = searchInput.closest('form');
    if (form) form.submit();
  }
}

// Close modal when clicking outside
document.getElementById('recentlyViewedModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeRecentlyViewed();
  }
});

// Initialize
document.addEventListener('DOMContentLoaded', function() {
  updateGuestDisplay();
  calculateCheckout(); // Calculate initial checkout date
});

// Auto rotate every 5 seconds
setInterval(carouselNext, 5000);
</script>
