<?php
/**
 * HOTELS MODULE - VALIDATION (Kiểm tra)
 * Xác thực dữ liệu đầu vào từ người dùng
 */

/**
 * Kiểm tra và lấy tham số từ GET request
 */
function hotels_getParams() {
    global $HOTELS_LIMITS;
    
    return [
        'search' => isset($_GET['search']) ? trim($_GET['search']) : '',
        'checkin' => isset($_GET['checkin']) ? $_GET['checkin'] : date('Y-m-d', strtotime('+1 day')),
        'checkout' => isset($_GET['checkout']) ? $_GET['checkout'] : date('Y-m-d', strtotime('+2 days')),
        'nights' => isset($_GET['nights']) ? (int)$_GET['nights'] : 1,
        'guests' => isset($_GET['guests']) ? (int)$_GET['guests'] : 2,
        'rooms' => isset($_GET['rooms']) ? (int)$_GET['rooms'] : 1,
        'pay_at_hotel' => isset($_GET['pay_at_hotel']) ? true : false
    ];
}

/**
 * Kiểm tra xem số khách có hợp lệ không
 */
function hotels_validateGuests($guests) {
    global $HOTELS_LIMITS;
    return $guests >= $HOTELS_LIMITS['guests_min'] && $guests <= $HOTELS_LIMITS['guests_max'];
}

/**
 * Kiểm tra số phòng
 */
function hotels_validateRooms($rooms) {
    global $HOTELS_LIMITS;
    return $rooms >= $HOTELS_LIMITS['rooms_min'] && $rooms <= $HOTELS_LIMITS['rooms_max'];
}

/**
 * Kiểm tra số đêm
 */
function hotels_validateNights($nights) {
    global $HOTELS_LIMITS;
    return $nights >= $HOTELS_LIMITS['nights_min'] && $nights <= $HOTELS_LIMITS['nights_max'];
}

/**
 * Kiểm tra ngày nhận phòng (phải >= ngày hôm nay)
 */
function hotels_validateCheckinDate($checkin) {
    $checkin_time = strtotime($checkin);
    $today = strtotime('today');
    return $checkin_time >= $today;
}

/**
 * Kiểm tra tìm kiếm
 */
function hotels_validateSearch($search) {
    return !empty(trim($search)) && strlen($search) >= 2 && strlen($search) <= 100;
}

/**
 * Kiểm tra toàn bộ tham số
 */
function hotels_validateAll($params) {
    $errors = [];
    
    if (!empty($params['search']) && !hotels_validateSearch($params['search'])) {
        $errors[] = 'Từ khóa tìm kiếm không hợp lệ';
    }
    
    if (!hotels_validateCheckinDate($params['checkin'])) {
        $errors[] = 'Ngày nhận phòng không hợp lệ';
    }
    
    if (!hotels_validateNights($params['nights'])) {
        $errors[] = 'Số đêm không hợp lệ';
    }
    
    if (!hotels_validateGuests($params['guests'])) {
        $errors[] = 'Số khách không hợp lệ';
    }
    
    if (!hotels_validateRooms($params['rooms'])) {
        $errors[] = 'Số phòng không hợp lệ';
    }
    
    return $errors;
}

/**
 * Escape string an toàn cho SQL
 */
function hotels_escape($str) {
    global $conn;
    if (!isset($conn)) return addslashes($str);
    return mysqli_real_escape_string($conn, $str);
}

/**
 * Escape HTML để hiển thị an toàn
 */
function hotels_html($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
?>
