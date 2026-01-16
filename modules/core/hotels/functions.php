<?php
/**
 * HOTELS MODULE - FUNCTIONS (Công năng)
 * Các hàm xử lý logic chính
 */

/**
 * Tìm kiếm khách sạn từ CSDL
 */
function hotels_search($search, $limit = 20) {
    global $conn;
    
    if (!isset($conn) || empty($search)) {
        return [];
    }
    
    $search_esc = hotels_escape($search);
    $sql = "SELECT id_khach_san, ten_khach_san, dia_chi, so_sao, anh_dai_dien, so_phong, mo_ta 
            FROM khach_san 
            WHERE ten_khach_san LIKE '%$search_esc%' OR dia_chi LIKE '%$search_esc%'
            LIMIT $limit";
    
    $res = mysqli_query($conn, $sql);
    $hotels = [];
    
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $hotels[] = $row;
        }
    }
    
    return $hotels;
}

/**
 * Lấy chi tiết khách sạn
 */
function hotels_getDetail($id) {
    global $conn;
    
    if (!isset($conn) || empty($id)) {
        return null;
    }
    
    $id = (int)$id;
    $sql = "SELECT * FROM khach_san WHERE id_khach_san = $id LIMIT 1";
    $res = mysqli_query($conn, $sql);
    
    return $res ? mysqli_fetch_assoc($res) : null;
}

/**
 * Tính giá ngẫu nhiên cho phòng (giả lập)
 */
function hotels_getRandomPrice() {
    global $HOTELS_PRICE_RANGE;
    return $HOTELS_PRICE_RANGE['min'] + rand(0, $HOTELS_PRICE_RANGE['max'] - $HOTELS_PRICE_RANGE['min']);
}

/**
 * Định dạng giá tiền
 */
function hotels_formatPrice($price) {
    return number_format((int)$price);
}

/**
 * Hiển thị sao đánh giá
 */
function hotels_formatStars($stars) {
    $stars = min((int)$stars, 5);
    return str_repeat('⭐', $stars) . ' ' . $stars;
}

/**
 * Lấy hình ảnh mặc định cho khách sạn
 */
function hotels_getImage($imageUrl) {
    if (!empty($imageUrl)) {
        return hotels_html($imageUrl);
    }
    return 'https://via.placeholder.com/130x130/ddd/fff?text=Hotel';
}

/**
 * Xử lý tìm kiếm và trả về kết quả
 */
function hotels_processSearch($params) {
    $result = [
        'success' => true,
        'errors' => [],
        'hotels' => [],
        'count' => 0
    ];
    
    // Kiểm tra lỗi
    $errors = hotels_validateAll($params);
    if (!empty($errors)) {
        $result['errors'] = $errors;
    }
    
    // Tìm kiếm nếu có từ khóa
    if (!empty($params['search'])) {
        $result['hotels'] = hotels_search($params['search']);
        $result['count'] = count($result['hotels']);
    }
    
    return $result;
}

/**
 * Lấy banner khuyến mãi
 */
function hotels_getBanners() {
    global $HOTELS_BANNERS;
    return $HOTELS_BANNERS;
}

/**
 * Tính checkout date từ checkin + nights
 */
function hotels_calculateCheckout($checkin, $nights) {
    $checkout = new DateTime($checkin);
    $checkout->modify("+{$nights} day");
    return $checkout->format('Y-m-d');
}

/**
 * Lấy số đêm giữa hai ngày
 */
function hotels_getNights($checkin, $checkout) {
    $date1 = new DateTime($checkin);
    $date2 = new DateTime($checkout);
    $interval = $date1->diff($date2);
    return $interval->days;
}

/**
 * Lấy ID từ URL parameter
 */
function hotels_getId() {
    return isset($_GET['id']) ? (int)$_GET['id'] : 0;
}

/**
 * Lấy thông tin tìm kiếm được lưu vào localStorage
 */
function hotels_getRecentlyViewedScript() {
    return <<<'JS'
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
JS;
}
?>
