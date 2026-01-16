<?php
/**
 * Trang Tìm Kiếm & Đặt Khách Sạn - TakiVivu
 * Hiển thị danh sách khách sạn theo tìm kiếm
 * 
 * Tham số GET:
 * - location: Địa điểm/thành phố
 * - checkIn: Ngày nhận phòng (YYYY-MM-DD)
 * - checkOut: Ngày trả phòng (YYYY-MM-DD)
 * - adults: Số người lớn
 * - children: Số trẻ em
 * - rooms: Số phòng
 */

// Clean all previous output
while (ob_get_level()) {
    ob_end_clean();
}

// Turn off error reporting for cleaner output
error_reporting(0);
ini_set('display_errors', 0);

// Send cache control headers
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');
header('Content-Type: text/html; charset=UTF-8');

// Start fresh output buffering
ob_start();

// ===== LẤY THAM SỐ TÌM KIẾM =====
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : 'Việt Nam';
$checkIn = isset($_GET['checkIn']) ? $_GET['checkIn'] : date('Y-m-d');
$checkOut = isset($_GET['checkOut']) ? $_GET['checkOut'] : date('Y-m-d', strtotime('+1 day'));
$checkin = isset($_GET['checkin']) ? $_GET['checkin'] : date('Y-m-d', strtotime('+1 day'));
$checkout = isset($_GET['checkout']) ? $_GET['checkout'] : date('Y-m-d', strtotime('+2 days'));
$adults = isset($_GET['adults']) ? (int)$_GET['adults'] : 2;
$children = isset($_GET['children']) ? (int)$_GET['children'] : 0;
$rooms = isset($_GET['rooms']) ? (int)$_GET['rooms'] : 1;
$guests = isset($_GET['guests']) ? (int)$_GET['guests'] : 2;

// Tính số đêm
$checkInTime = strtotime($checkIn);
$checkOutTime = strtotime($checkOut);
$nights = max(1, ($checkOutTime - $checkInTime) / 86400);

// ===== BANNERS KHUYẾN MÃI =====
$banners = [
    ['title' => 'Giảm đến 50%', 'subtitle' => 'Ưu đãi đặc biệt', 'class' => 'salefest', 'emoji' => '🎉'],
    ['title' => 'Flash Sale 50%', 'subtitle' => 'Khách sạn cao cấp', 'class' => 'promotion', 'emoji' => '⚡'],
    ['title' => 'Tặng gấp đôi điểm', 'subtitle' => 'Đặt ngay hôm nay', 'class' => 'special', 'emoji' => '🎁'],
    ['title' => 'Khách sạn 4-5 ⭐', 'subtitle' => 'Giá tốt nhất', 'class' => 'featured', 'emoji' => '✨'],
    ['title' => 'Giảm tới 60%', 'subtitle' => 'Resort sang trọng', 'class' => 'discount', 'emoji' => '🏨']
];

// ===== KẾT NỐI DATABASE (NẾU CÓ) =====
$hotels_list = [];
if ($search && isset($conn)) {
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

// ===== DỮ LIỆU KHÁCH SẠN MẪU =====
$hotels = [
    [
        'id' => 1,
        'name' => 'Luxury Beach Resort Phú Quốc',
        'location' => 'Phú Quốc',
        'price_per_night' => 2500000,
        'rating' => 5,
        'reviews' => 2450,
        'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=400&h=300&fit=crop',
        'discount' => 33,
        'amenities' => ['WiFi miễn phí', 'Bể bơi', 'Bãi biển riêng', 'Phục vụ 24/7']
    ],
    [
        'id' => 2,
        'name' => 'Modern City Hotel Hà Nội',
        'location' => 'Hà Nội',
        'price_per_night' => 1500000,
        'rating' => 4,
        'reviews' => 1890,
        'image' => 'https://images.unsplash.com/photo-1618970908256-deb7c85a9b0d?w=400&h=300&fit=crop',
        'discount' => 40,
        'amenities' => ['WiFi', 'Phòng gym', 'Nhà hàng', 'Bãi đỗ xe']
    ],
    [
        'id' => 3,
        'name' => 'Boutique Mountain Lodge Sapa',
        'location' => 'Sapa',
        'price_per_night' => 950000,
        'rating' => 5,
        'reviews' => 890,
        'image' => 'https://images.unsplash.com/photo-1520591026534-5c89cf94d5b4?w=400&h=300&fit=crop',
        'discount' => 0,
        'amenities' => ['WiFi', 'Spa', 'View núi', 'Nhà hàng']
    ],
    [
        'id' => 4,
        'name' => 'Tropical Paradise Resort Nha Trang',
        'location' => 'Nha Trang',
        'price_per_night' => 2800000,
        'rating' => 5,
        'reviews' => 3200,
        'image' => 'https://images.unsplash.com/photo-1571896349842-b48080b98d93?w=400&h=300&fit=crop',
        'discount' => 30,
        'amenities' => ['WiFi', 'Bể bơi', 'Thể thao nước', 'View hoàng hôn']
    ],
    [
        'id' => 5,
        'name' => 'Urban Boutique Hotel TP.HCM',
        'location' => 'TP Hồ Chí Minh',
        'price_per_night' => 1800000,
        'rating' => 4,
        'reviews' => 1560,
        'image' => 'https://images.unsplash.com/photo-1564540592199-0dd8b136d3a9?w=400&h=300&fit=crop',
        'discount' => 37,
        'amenities' => ['WiFi', 'Lễ tân 24h', 'Giặt là', 'Trung tâm thương mại']
    ],
    [
        'id' => 6,
        'name' => 'Riverside Heritage Hotel Hội An',
        'location' => 'Hội An',
        'price_per_night' => 1200000,
        'rating' => 4,
        'reviews' => 1120,
        'image' => 'https://images.unsplash.com/photo-1517457373614-b7152f800eb1?w=400&h=300&fit=crop',
        'discount' => 38,
        'amenities' => ['WiFi', 'View sông', 'Nhà hàng', 'Tour du lịch']
    ],
    [
        'id' => 7,
        'name' => 'Seaside Dream Villa Đà Nẵng',
        'location' => 'Đà Nẵng',
        'price_per_night' => 1950000,
        'rating' => 5,
        'reviews' => 2100,
        'image' => 'https://images.unsplash.com/photo-1561958489-aaf4ac8b94a7?w=400&h=300&fit=crop',
        'discount' => 39,
        'amenities' => ['WiFi', 'Bãi biển riêng', 'Nhà hàng', 'Spa']
    ],
    [
        'id' => 8,
        'name' => 'Smart Budget Inn Cần Thơ',
        'location' => 'Cần Thơ',
        'price_per_night' => 650000,
        'rating' => 3,
        'reviews' => 680,
        'image' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=400&h=300&fit=crop',
        'discount' => 25,
        'amenities' => ['WiFi', 'Ăn sáng', 'Điều hòa', 'Nhân viên thân thiện']
    ],
    // ==== BỔ SUNG THÀNH PHỐ THIẾU CHO DEAL NỘI ĐỊA ====
    [
      'id' => 9,
      'name' => 'Pine View Boutique Đà Lạt',
      'location' => 'Đà Lạt',
      'price_per_night' => 980000,
      'rating' => 4,
      'reviews' => 1320,
      'image' => 'https://images.unsplash.com/photo-1551776235-dde6d4829808?w=400&h=300&fit=crop',
      'discount' => 18,
      'amenities' => ['WiFi', 'View đồi thông', 'Ăn sáng', 'Sưởi ấm']
    ],
    [
      'id' => 10,
      'name' => 'Lakeside Garden Villa Đà Lạt',
      'location' => 'Đà Lạt',
      'price_per_night' => 1250000,
      'rating' => 5,
      'reviews' => 880,
      'image' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=400&h=300&fit=crop',
      'discount' => 20,
      'amenities' => ['WiFi', 'Khu vườn', 'Ban công', 'Bếp riêng']
    ],
    [
      'id' => 11,
      'name' => 'Seaside Pearl Vũng Tàu',
      'location' => 'Vũng Tàu',
      'price_per_night' => 1150000,
      'rating' => 4,
      'reviews' => 1460,
      'image' => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?w=400&h=300&fit=crop',
      'discount' => 22,
      'amenities' => ['WiFi', 'Bãi biển', 'Hồ bơi', 'Nhà hàng hải sản']
    ],
    [
      'id' => 12,
      'name' => 'Sunrise Dunes Resort Phan Thiết',
      'location' => 'Phan Thiết',
      'price_per_night' => 1350000,
      'rating' => 4,
      'reviews' => 1040,
      'image' => 'https://images.unsplash.com/photo-1571896349842-b48080b98d93?w=400&h=300&fit=crop',
      'discount' => 19,
      'amenities' => ['WiFi', 'Kite-surfing', 'Hồ bơi', 'Spa']
    ],
    [
      'id' => 13,
      'name' => 'Imperial Riverside Hotel Huế',
      'location' => 'Huế',
      'price_per_night' => 1050000,
      'rating' => 4,
      'reviews' => 990,
      'image' => 'https://images.unsplash.com/photo-1517457373614-b7152f800eb1?w=400&h=300&fit=crop',
      'discount' => 21,
      'amenities' => ['WiFi', 'View sông Hương', 'Nhà hàng', 'Xe đạp miễn phí']
    ],
    // ==== DEAL TẾT HÀ NỘI (THEO YÊU CẦU) ====
    [
      'id' => 14,
      'name' => 'Ha Noi Le Grand Hotel',
      'location' => 'Hà Nội',
      'price_per_night' => 480000,
      'rating' => 4,
      'reviews' => 959,
      'image' => 'https://ik.imagekit.io/tvlk/apr-asset/Ixf4aptF5N2Qdfmh4fGGYhTN274kJXuNMkUAzpL5HuD9jzSxIGG5kZNhhHY-p7nw/hotel/asset/67843880-499a69f9f68034a3de4ca1581fd20569.jpeg?_src=imagekit&tr=q-75,w-800',
      'discount' => 25,
      'amenities' => ['WiFi miễn phí', 'Gần trung tâm', 'Lễ tân 24h']
    ],
    [
      'id' => 15,
      'name' => 'Nature Hotel - Lac Long Quan',
      'location' => 'Hà Nội',
      'price_per_night' => 992209,
      'rating' => 4,
      'reviews' => 26,
      'image' => 'https://ik.imagekit.io/tvlk/apr-asset/Ixf4aptF5N2Qdfmh4fGGYhTN274kJXuNMkUAzpL5HuD9jzSxIGG5kZNhhHY-p7nw/hotel/asset/20090749-e1f7eddc3f9f9f7900153cfd3f53ba5d.jpeg?_src=imagekit&tr=q-75,w-1200',
      'discount' => 25,
      'amenities' => ['WiFi', 'Bữa sáng', 'Ban công', 'Phòng gia đình']
    ],
    [
      'id' => 16,
      'name' => 'The Bloom Classic - An Excellent Blend of Cozy Living',
      'location' => 'Hà Nội',
      'price_per_night' => 654880, // Traveloka base rate ~654.880 VND -> 25% off to ~491.160 VND
      'rating' => 5,
      'reviews' => 145,
      'image' => 'https://ik.imagekit.io/tvlk/apr-asset/dgXfoyh24ryQLRcGq00cIdKHRmotrWLNlvG-TxlcLxGkiDwaUSggleJNPRgIHCX6/hotel/asset/10035168-34f9af6c268231012bf9d615628a2b51.jpeg?_src=imagekit&tr=q-75,w-1200',
      'discount' => 25,
      'amenities' => ['WiFi', 'Căn hộ mini', 'Gần trung tâm', 'Phù hợp gia đình']
    ],
    [
      'id' => 17,
      'name' => 'Granda Lake View Hotel & Apartment',
      'location' => 'Hà Nội',
      'price_per_night' => 643571,
      'rating' => 4,
      'reviews' => 96,
      'image' => 'https://images.unsplash.com/photo-1496417263034-38ec4f0b665a?w=800&h=600&fit=crop',
      'discount' => 5,
      'amenities' => ['WiFi', 'Căn hộ dịch vụ', 'Bãi đỗ xe', 'View hồ']
    ],
    [
      'id' => 18,
      'name' => 'Khách sạn Millennium Hà Nội',
      'location' => 'Hà Nội',
      'price_per_night' => 746077,
      'rating' => 4,
      'reviews' => 1200,
      'image' => 'https://images.unsplash.com/photo-1500048993953-d23a436266cf?w=800&h=600&fit=crop',
      'discount' => 25,
      'amenities' => ['WiFi', 'Ăn sáng', 'Phòng gia đình', 'Trung tâm Hà Nội']
    ],
    [
      'id' => 19,
      'name' => 'Khách sạn Western Hanoi Boutique',
      'location' => 'Hà Nội',
      'price_per_night' => 855643, // Traveloka banner ~855.643 VND base -> 25% off to ~641.732 VND
      'rating' => 4, // 8.4/10 user rating
      'reviews' => 92,
      'image' => 'https://ik.imagekit.io/tvlk/generic-asset/hotel/asset/20019407-95f7684dddf9127e3c34fe7b1418a241.jpeg?_src=imagekit&tr=q-75,w-1200',
      'discount' => 25,
      'amenities' => ['WiFi', 'Phong cách boutique', 'Ăn sáng', 'Dịch vụ phòng']
    ],
    [
      'id' => 20,
      'name' => 'Khách sạn New Style House',
      'location' => 'Hà Nội',
      'price_per_night' => 346032, // Traveloka base 346.032 VND -> 25% off to ~259.524 VND
      'rating' => 4, // 8.1/10 user rating
      'reviews' => 201,
      'image' => 'https://ik.imagekit.io/tvlk/generic-asset/hotel/asset/20043895-47fe0bf6cbf4eb2ecd18d94c05f3a7db.jpeg?_src=imagekit&tr=q-75,w-1200',
      'discount' => 25,
      'amenities' => ['WiFi', 'Giá tiết kiệm', 'Dọn phòng hằng ngày']
    ],
    [
      'id' => 21,
      'name' => 'Khách sạn Le Grand Hanoi - The Central Park',
      'location' => 'Hà Nội',
      'price_per_night' => 1599650, // Traveloka base 1.599.650 VND -> 25% off to ~1.199.737 VND
      'rating' => 4, // 8.6/10 user rating
      'reviews' => 50,
      'image' => 'https://ik.imagekit.io/tvlk/generic-asset/hotel/asset/20081693-5947e4ccace42e7e60981fbc3c105fb2.jpeg?_src=imagekit&tr=q-75,w-1200',
      'discount' => 25,
      'amenities' => ['WiFi', 'Gần công viên', 'Nhà hàng', 'Phòng rộng rãi']
    ],
];

// Lọc khách sạn theo địa điểm
$filtered_hotels = $hotels;
if ($location && $location !== 'Việt Nam') {
    $filtered_hotels = array_filter($hotels, function($hotel) use ($location) {
        return stripos($hotel['location'], $location) !== false || 
               stripos($hotel['name'], $location) !== false;
    });
    $filtered_hotels = array_values($filtered_hotels);
}

// Hàm định dạng tiền tệ
function formatPrice($price) {
    return number_format($price, 0, ',', '.');
}

// Hàm tính giá sau giảm
function getDiscountedPrice($price, $discount) {
    return $discount > 0 ? $price * (1 - $discount / 100) : $price;
}

// Hàm hiển thị sao đánh giá
function renderStars($rating) {
    $html = '';
    for ($i = 1; $i <= 5; $i++) {
        $html .= $i <= $rating ? '⭐' : '☆';
    }
    return $html;
}

// Clear any output buffer and start fresh
ob_end_clean();
ob_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tìm Khách Sạn - TakiVivu</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>

<!-- Navigation Header -->
<header class="topbar">
    <div class="topbar__inner">
        <div class="brand">
            <a href="index.php?group=core&page=home">
                <img src="img/logo.jpg" alt="Takivivu" class="brand__logo" />
            </a>
        </div>
        <div class="topbar__menu">
            <button class="topbar__link">🇻🇳 VND | VI ▼</button>
            <a href="index.php?group=core&page=promotion" class="topbar__link">Khuyến mãi</a>
            <a href="#" class="topbar__link">Hỗ trợ ▼</a>
            <a href="#" class="topbar__link">Hợp tác với chúng tôi</a>
            <a href="#" class="topbar__link">Đặt chỗ của tôi</a>
        </div>
        <div class="topbar__actions">
            <?php if ($is_logged_in): ?>
                <div class="nav-dropdown">
                    <button class="btn ghost">👤 <?php echo htmlspecialchars($user_name); ?> ▼</button>
                    <div class="dropdown-menu" style="right:0; left:auto;">
                        <a href="index.php?group=user&page=profile">👤 Tài khoản của tôi</a>
                        <a href="index.php?group=user&page=bookings">📋 Đặt chỗ của tôi</a>
                        <a href="index.php?group=user&page=points">⭐ Điểm tích lũy</a>
                        <a href="index.php?group=user&page=auth&action=logout">🚪 Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="index.php?group=user&page=login" class="btn ghost">Đăng nhập</a>
                <a href="index.php?group=user&page=register" class="btn primary">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<nav class="mainmenu">
    <div class="mainmenu__inner">
        <a href="index.php?group=core&page=hotels">Khách sạn</a>
        <a href="index.php?group=core&page=flights">Vé máy bay</a>
        <a href="index.php?group=core&page=transports">Vé xe khách</a>
        <a href="index.php?group=core&page=transfer">Đưa đón sân bay</a>
        <a href="index.php?group=core&page=rental">Cho thuê xe</a>
        <a href="index.php?group=core&page=xperience">Hoạt động & Vui chơi</a>
        <div class="nav-dropdown">
            <a href="#">More ▼</a>
            <div class="dropdown-menu">
                <a href="index.php?group=core&page=promotion&category=sale">⚡ Chiến Dịch Đặc Biệt</a>
                <a href="index.php?group=core&page=promotion">🎁 Tất cả Khuyến Mãi</a>
                <a href="#">🛡️ Bảo hiểm du lịch</a>
                <a href="#">🎟️ Phiếu quà tặng</a>
            </div>
        </div>
    </div>
</nav>

<style>
/* ================================================================
   ENHANCED HOTELS PAGE - React Hotel Landing Applied
   ================================================================ */

/* ========================================
   GLOBAL STYLES
   ======================================== */
* {
  box-sizing: border-box;
}

html, body {
  margin: 0;
  padding: 0;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

/* ========================================
   HERO SECTION - TRAVELOKA BLUE
   ======================================== */
.hero-hotels {
  background: linear-gradient(135deg, rgba(0, 114, 198, 0.95) 0%, rgba(0, 90, 158, 0.95) 100%),
              url('https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&h=600&fit=crop') center/cover;
  color: #fff;
  padding: 3rem 0 4rem;
  position: relative;
  overflow: hidden;
  min-height: 500px;
}

.hero-hotels::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 600px;
  height: 600px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  z-index: 0;
}

.hero-hotels::after {
  content: '';
  position: absolute;
  bottom: -30%;
  left: -10%;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.03);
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
   CAROUSEL BANNER - SCROLLABLE
   ======================================== */
.banner-carousel-wrapper {
  margin-bottom: 2.5rem;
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
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  padding: 1.25rem;
  position: relative;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  flex-direction: column;
  gap: 0.5rem;
  background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%);
}

.banner-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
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
  background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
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
  transform: scale(1.1);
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
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
  padding: 2rem;
  max-width: 1100px;
  margin: 0 auto;
  animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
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
  animation: blink 2s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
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
  margin-bottom: 1.25rem;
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

/* Responsive Grid */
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

.tlk-field input,
.tlk-field select {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
  cursor: pointer;
}

.guests-rooms-field {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  cursor: pointer;
}

.guests-rooms-value {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
}

/* ========================================
   GUEST MODAL
   ======================================== */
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

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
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
   SEARCH ACTION ROW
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
  margin: 0;
}

.pay-at-hotel label::before {
  content: '💳 ';
  font-size: 16px;
}

.btn-search {
  padding: 1rem 3rem;
  background: linear-gradient(135deg, #ff6600 0%, #ff5500 100%);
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
  box-shadow: 0 4px 16px rgba(255, 102, 0, 0.3);
  white-space: nowrap;
}

.btn-search:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(255, 102, 0, 0.4);
}

.btn-search:active {
  transform: translateY(0);
}

.btn-search::before {
  content: '🔍 ';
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
   RESULTS SECTION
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
  box-shadow: 0 6px 20px rgba(0, 137, 209, 0.15);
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
  background: linear-gradient(135deg, #ff6b35 0%, #ff5520 100%);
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
  box-shadow: 0 2px 8px rgba(255, 107, 53, 0.1);
}

.hotel-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(255, 107, 53, 0.2);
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

/* ========================================
   DEAL TẾT SỚM NỘI ĐỊA
   ======================================== */
.deal-section {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
}

.deal-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  margin-bottom: 1rem;
}

.deal-title {
  margin: 0;
  font-size: 22px;
  font-weight: 800;
  color: #0f172a;
}

.filter-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 0.5rem;
}

.filter-chip {
  padding: 0.5rem 0.75rem;
  border-radius: 999px;
  border: 1px solid #e2e8f0;
  background: #f8fafc;
  color: #0f172a;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}

.filter-chip:hover { background: #eef2f7; }
.filter-chip.active {
  background: #0072c6;
  border-color: #0072c6;
  color: #fff;
}

.deal-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 1rem;
}

.deal-card {
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  overflow: hidden;
  background: #fff;
  display: flex;
  flex-direction: column;
  cursor: pointer;
  transition: box-shadow 0.2s ease, transform 0.2s ease;
}

.deal-card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); transform: translateY(-2px); }

.deal-img { width: 100%; height: 150px; object-fit: cover; background: #f0f0f0; }
.deal-body { padding: 0.75rem; display: flex; flex-direction: column; gap: 0.375rem; }
.deal-name { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0; }
.deal-location { font-size: 12px; color: #64748b; }
.deal-rating { font-size: 12px; color: #ff9800; font-weight: 700; }
.deal-price { font-size: 16px; font-weight: 800; color: #ff6b35; }
.deal-price-note { font-size: 12px; color: #64748b; }
.deal-badge {
  position: absolute;
  top: 8px;
  left: 8px;
  background: #0ea5e9;
  color: #fff;
  font-size: 11px;
  font-weight: 800;
  padding: 4px 8px;
  border-radius: 6px;
}
.deal-card-top { position: relative; }
.hidden { display: none; }

.deal-empty { text-align: center; padding: 1.25rem; color: #64748b; font-size: 14px; }
</style>

<section class="hero-hotels">
  <div class="hero__container">
    <!-- Hero Title -->
    <div style="text-align: center; margin-bottom: 2.5rem; position: relative; z-index: 1;">
      <h1 style="font-size: 2.5rem; font-weight: 700; margin: 0 0 0.5rem; color: #fff; text-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        Điểm đến tiếp theo của bạn? Đặt khách sạn giá tốt với Traveloka
      </h1>
      <p style="font-size: 1.125rem; color: rgba(255,255,255,0.95); margin: 0; text-shadow: 0 1px 4px rgba(0,0,0,0.1);">
        Khám phá nhiều lựa chọn từ khách sạn, biệt thự, resort và hơn thế nữa
      </p>
    </div>

    <!-- Carousel Banner -->
    <div class="banner-carousel-wrapper">
      <div class="banner-carousel" id="bannerCarousel">
        <?php foreach ($banners as $i => $banner): ?>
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
            <input type="text" name="search" placeholder="Thành phố, khách sạn, địa điểm" value="<?php echo htmlspecialchars($search); ?>" />
          </div>
        </div>

        <!-- Date and Nights Row -->
        <div class="tlk-row">
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Nhận phòng</label>
            <input type="date" name="checkin" id="checkinDate" value="<?php echo htmlspecialchars($checkin); ?>" onchange="calculateCheckout()" />
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">🌙 Số đêm</label>
            <select name="nights" id="nightsSelect" onchange="calculateCheckout()">
              <?php for ($i = 1; $i <= 7; $i++): ?>
                <option value="<?php echo $i; ?>" <?php echo ($nights === $i ? 'selected' : ''); ?>><?php echo $i; ?> đêm</option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="tlk-field">
            <label class="tlk-field-label">📅 Trả phòng</label>
            <input type="date" name="checkout" id="checkoutDate" value="<?php echo htmlspecialchars($checkout); ?>" readonly style="background: #f1f5f9; cursor: not-allowed;" />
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
            <input type="checkbox" id="payAtHotel" name="pay_at_hotel" />
            <label for="payAtHotel">Thanh Toán Tại Khách Sạn</label>
          </div>
          <button type="submit" class="btn-search">Tìm kiếm khách sạn</button>
        </div>
      </form>
    </div>
  </div>
</section>

<!-- DEAL TẾT SECTION -->
<div class="section-wrapper deal-section" id="dealTetSection">
  <div class="deal-header">
    <h2 class="deal-title">🎉 Deal Tết sớm nội địa</h2>
    <div class="filter-chips" id="cityChips">
      <?php
        $cities = ['Hà Nội','TP. Hồ Chí Minh','Phú Quốc','Đà Nẵng','Đà Lạt','Vũng Tàu','Nha Trang','Phan Thiết','Huế','Hội An','Sa Pa'];
        foreach ($cities as $i => $city):
      ?>
        <button class="filter-chip<?php echo $i===0 ? ' active' : ''; ?>" data-city="<?php echo htmlspecialchars($city); ?>"><?php echo htmlspecialchars($city); ?></button>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="deal-grid" id="dealGrid">
    <?php foreach ($hotels as $h):
      $price = getDiscountedPrice($h['price_per_night'], $h['discount']);
    ?>
      <a class="deal-card" data-city="<?php echo htmlspecialchars($h['location']); ?>" href="#" onclick="addRecentlyViewed(<?php echo (int)$h['id']; ?>,'<?php echo htmlspecialchars($h['name'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($h['location'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($h['image'], ENT_QUOTES); ?>', '<?php echo (int)$h['rating']; ?>'); return false;">
        <div class="deal-card-top">
          <img class="deal-img" src="<?php echo htmlspecialchars($h['image']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>" />
          <span class="deal-badge">Sale Tết 2026</span>
        </div>
        <div class="deal-body">
          <p class="deal-name"><?php echo htmlspecialchars($h['name']); ?></p>
          <p class="deal-location">📍 <?php echo htmlspecialchars($h['location']); ?></p>
          <p class="deal-rating"><?php echo renderStars($h['rating']); ?> · <?php echo number_format($h['reviews']); ?> đánh giá</p>
          <p class="deal-price"><?php echo formatPrice($price); ?> VND</p>
          <p class="deal-price-note">/đêm <?php echo $h['discount']>0 ? '(Tiết kiệm '.$h['discount'].'%)' : ''; ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="deal-empty hidden" id="dealEmpty">Không có ưu đãi cho thành phố này</div>
</div>

<!-- DEAL TẾT QUỐC TẾ SECTION -->
<div class="section-wrapper deal-section" id="dealTetIntlSection">
  <div class="deal-header">
    <h2 class="deal-title">🌏 Deal Tết sớm quốc tế</h2>
    <div class="filter-chips" id="intlCityChips">
      <?php
        $intlCities = ['Bangkok','Singapore','Kuala Lumpur','Seoul','Busan','Tokyo','Kyoto','Osaka','Đài Bắc','Thượng Hải','Hồng Kông'];
        foreach ($intlCities as $i => $city):
      ?>
        <button class="filter-chip<?php echo $i===0 ? ' active' : ''; ?>" data-city="<?php echo htmlspecialchars($city); ?>"><?php echo htmlspecialchars($city); ?></button>
      <?php endforeach; ?>
    </div>
  </div>
  <?php
    // Sample international hotel deals
    $intl_hotels = [
      ['id'=>101,'name'=>'First House Bangkok','location'=>'Bangkok','price_per_night'=>950000,'rating'=>4,'reviews'=>3000,'image'=>'https://images.unsplash.com/photo-1551776235-dde6d4829808?w=800&h=600&fit=crop','discount'=>10],
      ['id'=>102,'name'=>'Patra Boutique','location'=>'Bangkok','price_per_night'=>780000,'rating'=>4,'reviews'=>2200,'image'=>'https://images.unsplash.com/photo-1505692794403-34f1614c6f63?w=800&h=600&fit=crop','discount'=>12],
      ['id'=>103,'name'=>'Ascella Bangkok','location'=>'Bangkok','price_per_night'=>2000000,'rating'=>5,'reviews'=>300,'image'=>'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=800&h=600&fit=crop','discount'=>13],
      ['id'=>104,'name'=>'12 The Residence (Don Mueang)','location'=>'Bangkok','price_per_night'=>560000,'rating'=>4,'reviews'=>749,'image'=>'https://images.unsplash.com/photo-1521782462920-90f2054f7120?w=800&h=600&fit=crop','discount'=>19],
      ['id'=>105,'name'=>'Marina Bay Stay','location'=>'Singapore','price_per_night'=>2400000,'rating'=>5,'reviews'=>1800,'image'=>'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=800&h=600&fit=crop','discount'=>15],
      ['id'=>106,'name'=>'KLCC View Hotel','location'=>'Kuala Lumpur','price_per_night'=>1100000,'rating'=>4,'reviews'=>950,'image'=>'https://images.unsplash.com/photo-1535827841776-223bedd4b077?w=800&h=600&fit=crop','discount'=>18],
      ['id'=>107,'name'=>'Seoul Downtown Inn','location'=>'Seoul','price_per_night'=>1300000,'rating'=>4,'reviews'=>1200,'image'=>'https://images.unsplash.com/photo-1519710164239-da123dc03ef4?w=800&h=600&fit=crop','discount'=>20],
      ['id'=>108,'name'=>'Tokyo Cozy Hotel','location'=>'Tokyo','price_per_night'=>2600000,'rating'=>5,'reviews'=>2100,'image'=>'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800&h=600&fit=crop','discount'=>17],
      ['id'=>109,'name'=>'Osaka Garden Stay','location'=>'Osaka','price_per_night'=>1750000,'rating'=>4,'reviews'=>860,'image'=>'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&h=600&fit=crop','discount'=>16],
      ['id'=>110,'name'=>'Taipei Sky Hotel','location'=>'Đài Bắc','price_per_night'=>1450000,'rating'=>4,'reviews'=>670,'image'=>'https://images.unsplash.com/photo-1528909514045-2fa4ac7a08ba?w=800&h=600&fit=crop','discount'=>14],
      ['id'=>111,'name'=>'Shanghai Bund Suites','location'=>'Thượng Hải','price_per_night'=>1550000,'rating'=>4,'reviews'=>930,'image'=>'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=800&h=600&fit=crop','discount'=>12],
      ['id'=>112,'name'=>'Hong Kong Harbour Inn','location'=>'Hồng Kông','price_per_night'=>1900000,'rating'=>4,'reviews'=>1240,'image'=>'https://images.unsplash.com/photo-1486739985386-d4fae04ca6d6?w=800&h=600&fit=crop','discount'=>15],
    ];
  ?>
  <div class="deal-grid" id="intlDealGrid">
    <?php foreach ($intl_hotels as $h):
      $price = getDiscountedPrice($h['price_per_night'], $h['discount']);
    ?>
      <a class="deal-card" data-city="<?php echo htmlspecialchars($h['location']); ?>" href="#" onclick="addRecentlyViewed(<?php echo (int)$h['id']; ?>,'<?php echo htmlspecialchars($h['name'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($h['location'], ENT_QUOTES); ?>','<?php echo htmlspecialchars($h['image'], ENT_QUOTES); ?>', '<?php echo (int)$h['rating']; ?>'); return false;">
        <div class="deal-card-top">
          <img class="deal-img" src="<?php echo htmlspecialchars($h['image']); ?>" alt="<?php echo htmlspecialchars($h['name']); ?>" />
          <span class="deal-badge">Sale Tết 2026</span>
        </div>
        <div class="deal-body">
          <p class="deal-name"><?php echo htmlspecialchars($h['name']); ?></p>
          <p class="deal-location">📍 <?php echo htmlspecialchars($h['location']); ?></p>
          <p class="deal-rating"><?php echo renderStars($h['rating']); ?> · <?php echo number_format($h['reviews']); ?> đánh giá</p>
          <p class="deal-price"><?php echo formatPrice($price); ?> VND</p>
          <p class="deal-price-note">/đêm <?php echo $h['discount']>0 ? '(Tiết kiệm '.$h['discount'].'%)' : ''; ?></p>
        </div>
      </a>
    <?php endforeach; ?>
  </div>
  <div class="deal-empty hidden" id="intlDealEmpty">Không có ưu đãi cho thành phố này</div>
</div>

<!-- RESULTS SECTION -->
<div class="section-wrapper">
  <?php if ($search && !empty($hotels_list)): ?>
    <h2 class="section-title">🏨 Kết quả tìm kiếm</h2>
    <p class="section-subtitle"><?php echo count($hotels_list); ?> khách sạn phù hợp với tiêu chí của bạn</p>
    <div class="hotel-grid">
      <?php foreach ($hotels_list as $hotel): ?>
        <div class="hotel-item">
          <img class="hotel-img" src="<?php echo !empty($hotel['anh_dai_dien']) ? htmlspecialchars($hotel['anh_dai_dien']) : 'https://via.placeholder.com/130x130/ddd/fff?text=Hotel'; ?>" alt="<?php echo htmlspecialchars($hotel['ten_khach_san']); ?>" />
          <div class="hotel-info">
            <h4><?php echo htmlspecialchars($hotel['ten_khach_san']); ?></h4>
            <div class="hotel-stars">
              <?php 
              $stars = (int)($hotel['so_sao'] ?? 4);
              echo str_repeat('⭐', min($stars, 5)) . ' ' . $stars;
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
  
  document.getElementById('guestMinusBtn').disabled = guestCount <= 1;
  document.getElementById('childMinusBtn').disabled = childCount <= 0;
  document.getElementById('roomMinusBtn').disabled = roomCount <= 1;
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
  const checkinDate = document.getElementById('checkinDate').value;
  const nights = parseInt(document.getElementById('nightsSelect').value);
  
  if (checkinDate) {
    const date = new Date(checkinDate);
    date.setDate(date.getDate() + nights);
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    document.getElementById('checkoutDate').value = `${year}-${month}-${day}`;
  }
}

// Initialize on page load
calculateCheckout();

// ========================================
// RECENTLY VIEWED MODAL
// ========================================
function showRecentlyViewed() {
  document.getElementById('recentlyViewedModal').classList.add('show');
}

function closeRecentlyViewed() {
  document.getElementById('recentlyViewedModal').classList.remove('show');
}

// Close modal when clicking outside
document.getElementById('recentlyViewedModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeRecentlyViewed();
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
function addRecentlyViewed(hotelId, hotelName, hotelLocation, hotelImage, hotelRating) {
  let recentlyViewed = JSON.parse(localStorage.getItem('recentlyViewedHotels') || '[]');
  
  recentlyViewed = recentlyViewed.filter(h => h.id !== hotelId);
  
  recentlyViewed.unshift({
    id: hotelId,
    name: hotelName,
    location: hotelLocation,
    image: hotelImage,
    rating: hotelRating,
    timestamp: new Date().getTime()
  });
  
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
        <a href="#" class="recently-viewed-item" onclick="searchHotel('${hotel.name.replace(/'/g, "\\'")}'); closeRecentlyViewed(); return false;">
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
    const form = searchInput.closest('form');
    if (form) form.submit();
  }
}

document.getElementById('recentlyViewedModal').addEventListener('click', function(e) {
  if (e.target === this) {
    closeRecentlyViewed();
  }
});

// ========================================
// INITIALIZATION
// ========================================
document.addEventListener('DOMContentLoaded', function() {
  updateGuestDisplay();
  calculateCheckout();
  // Initialize Deal Tết filters (nội địa + quốc tế)
  initDealTetFilters();
  initIntlDealTetFilters();
});

// ========================================
// DEAL TẾT FILTERS
// ========================================
function initDealTetFilters() {
  const chips = document.querySelectorAll('#cityChips .filter-chip');
  const grid = document.getElementById('dealGrid');
  if (!chips.length || !grid) return;
  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      const city = chip.getAttribute('data-city');
      filterDealCards(city);
    });
  });
  // Default: first chip city
  filterDealCards(chips[0].getAttribute('data-city'));
}

function filterDealCards(city) {
  const cards = document.querySelectorAll('#dealGrid .deal-card');
  const emptyDiv = document.getElementById('dealEmpty');
  let shown = 0;
  cards.forEach(card => {
    const cardCity = card.getAttribute('data-city') || '';
    const match = cardCity.toLowerCase().indexOf(city.toLowerCase()) !== -1;
    card.classList.toggle('hidden', !match);
    if (match) shown++;
  });
  // Show empty message when no results
  if (emptyDiv) emptyDiv.classList.toggle('hidden', shown !== 0);
}

// International deals filters
function initIntlDealTetFilters() {
  const chips = document.querySelectorAll('#intlCityChips .filter-chip');
  const grid = document.getElementById('intlDealGrid');
  if (!chips.length || !grid) return;
  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      chips.forEach(c => c.classList.remove('active'));
      chip.classList.add('active');
      const city = chip.getAttribute('data-city');
      filterIntlDealCards(city);
    });
  });
  filterIntlDealCards(chips[0].getAttribute('data-city'));
}

function filterIntlDealCards(city) {
  const cards = document.querySelectorAll('#intlDealGrid .deal-card');
  const emptyDiv = document.getElementById('intlDealEmpty');
  let shown = 0;
  cards.forEach(card => {
    const cardCity = card.getAttribute('data-city') || '';
    const match = cardCity.toLowerCase().indexOf(city.toLowerCase()) !== -1;
    card.classList.toggle('hidden', !match);
    if (match) shown++;
  });
  if (emptyDiv) emptyDiv.classList.toggle('hidden', shown !== 0);
}
</script>

</body>
</html>
