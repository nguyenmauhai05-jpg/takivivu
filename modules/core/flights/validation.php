<?php
/**
 * FLIGHTS MODULE - VALIDATION (Kiểm tra)
 * Xác thực dữ liệu đầu vào
 */

/**
 * Lấy tham số từ POST/GET
 */
function flights_getParams() {
    global $FLIGHTS_CITIES, $FLIGHTS_LIMITS;
    
    return [
        'trip_type' => isset($_POST['trip_type']) ? $_POST['trip_type'] : (isset($_GET['trip_type']) ? $_GET['trip_type'] : 'one_way'),
        'from_city' => isset($_POST['from_city']) ? trim($_POST['from_city']) : (isset($_GET['from_city']) ? trim($_GET['from_city']) : ''),
        'to_city' => isset($_POST['to_city']) ? trim($_POST['to_city']) : (isset($_GET['to_city']) ? trim($_GET['to_city']) : ''),
        'departure_date' => isset($_POST['departure_date']) ? $_POST['departure_date'] : (isset($_GET['departure_date']) ? $_GET['departure_date'] : ''),
        'return_date' => isset($_POST['return_date']) ? $_POST['return_date'] : (isset($_GET['return_date']) ? $_GET['return_date'] : ''),
        'adults' => isset($_POST['adults']) ? (int)$_POST['adults'] : (isset($_GET['adults']) ? (int)$_GET['adults'] : 1),
        'children' => isset($_POST['children']) ? (int)$_POST['children'] : (isset($_GET['children']) ? (int)$_GET['children'] : 0),
        'infants' => isset($_POST['infants']) ? (int)$_POST['infants'] ? (int)$_POST['infants'] : 0,
        'seat_class' => isset($_POST['seat_class']) ? $_POST['seat_class'] : (isset($_GET['seat_class']) ? $_GET['seat_class'] : 'economy')
    ];
}

/**
 * Kiểm tra thành phố hợp lệ
 */
function flights_validateCity($city) {
    global $FLIGHTS_CITIES;
    return array_key_exists($city, $FLIGHTS_CITIES) || in_array($city, $FLIGHTS_CITIES);
}

/**
 * Kiểm tra số hành khách
 */
function flights_validatePassengers($adults, $children, $infants) {
    global $FLIGHTS_LIMITS;
    $total = $adults + $children + $infants;
    
    return $adults >= $FLIGHTS_LIMITS['adults_min'] && 
           $adults <= $FLIGHTS_LIMITS['adults_max'] &&
           $children >= 0 && 
           $children <= $FLIGHTS_LIMITS['children_max'] &&
           $infants >= 0 && 
           $infants <= $FLIGHTS_LIMITS['infants_max'] &&
           $total >= 1 && 
           $total <= $FLIGHTS_LIMITS['passengers_max'];
}

/**
 * Kiểm tra loại ghế
 */
function flights_validateSeatClass($class) {
    global $FLIGHTS_SEAT_CLASSES;
    return array_key_exists($class, $FLIGHTS_SEAT_CLASSES);
}

/**
 * Kiểm tra ngày khởi hành
 */
function flights_validateDepartureDate($date) {
    $departure = strtotime($date);
    $today = strtotime('today');
    return $departure >= $today;
}

/**
 * Kiểm tra ngày trở về
 */
function flights_validateReturnDate($departure, $return, $trip_type) {
    if ($trip_type === 'one_way') {
        return true;
    }
    
    $departure_time = strtotime($departure);
    $return_time = strtotime($return);
    
    return $return_time > $departure_time;
}

/**
 * Escape string
 */
function flights_escape($str) {
    global $conn;
    if (!isset($conn)) return addslashes($str);
    return mysqli_real_escape_string($conn, $str);
}

/**
 * Escape HTML
 */
function flights_html($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/**
 * Kiểm tra toàn bộ dữ liệu
 */
function flights_validateAll($params) {
    $errors = [];
    
    if (empty($params['from_city'])) {
        $errors[] = 'Vui lòng chọn điểm đi';
    }
    
    if (empty($params['to_city'])) {
        $errors[] = 'Vui lòng chọn điểm đến';
    }
    
    if ($params['from_city'] === $params['to_city']) {
        $errors[] = 'Điểm đi và điểm đến không được trùng nhau';
    }
    
    if (empty($params['departure_date'])) {
        $errors[] = 'Vui lòng chọn ngày khởi hành';
    }
    
    if (!flights_validateDepartureDate($params['departure_date'])) {
        $errors[] = 'Ngày khởi hành không hợp lệ';
    }
    
    if ($params['trip_type'] === 'round_trip' && !flights_validateReturnDate($params['departure_date'], $params['return_date'], 'round_trip')) {
        $errors[] = 'Ngày trở về phải sau ngày khởi hành';
    }
    
    $passengers = $params['adults'] + $params['children'] + $params['infants'];
    if (!flights_validatePassengers($params['adults'], $params['children'], $params['infants'])) {
        $errors[] = 'Số hành khách không hợp lệ (1-9)';
    }
    
    return $errors;
}
?>
