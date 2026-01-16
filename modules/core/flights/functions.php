<?php
/**
 * FLIGHTS MODULE - FUNCTIONS (Công năng)
 * Xử lý logic chính
 */

/**
 * Lấy code thành phố
 */
function flights_getCityCode($city) {
    global $FLIGHTS_CITIES;
    return $FLIGHTS_CITIES[$city] ?? 'N/A';
}

/**
 * Tính số hành khách
 */
function flights_getTotalPassengers($adults, $children, $infants) {
    return $adults + $children + $infants;
}

/**
 * Lấy tên loại ghế
 */
function flights_getSeatClassName($class) {
    global $FLIGHTS_SEAT_CLASSES;
    return $FLIGHTS_SEAT_CLASSES[$class] ?? 'Hạng Phổ thông';
}

/**
 * Tính số ngày
 */
function flights_getDays($departure, $return) {
    $dep = new DateTime($departure);
    $ret = new DateTime($return);
    $interval = $dep->diff($ret);
    return $interval->days;
}

/**
 * Lấy danh sách thành phố
 */
function flights_getCities() {
    global $FLIGHTS_CITIES;
    return $FLIGHTS_CITIES;
}

/**
 * Lấy loại chuyến bay
 */
function flights_getTripTypes() {
    global $FLIGHTS_TRIP_TYPES;
    return $FLIGHTS_TRIP_TYPES;
}

/**
 * Kiểm tra xem có thể hiển thị return date field
 */
function flights_showReturnDate($trip_type) {
    return $trip_type === 'round_trip';
}
?>
