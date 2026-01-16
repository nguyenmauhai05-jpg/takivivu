<?php
/**
 * TRANSFERS MODULE - VALIDATION (Kiểm tra)
 */

function transfers_getParams() {
    return [
        'pickup_location' => isset($_GET['pickup']) ? trim($_GET['pickup']) : '',
        'dropoff_location' => isset($_GET['dropoff']) ? trim($_GET['dropoff']) : '',
        'pickup_date' => isset($_GET['date']) ? $_GET['date'] : date('Y-m-d', strtotime('+1 day')),
        'passengers' => isset($_GET['passengers']) ? (int)$_GET['passengers'] : 1,
        'vehicle_type' => isset($_GET['vehicle']) ? $_GET['vehicle'] : 'sedan'
    ];
}

function transfers_validatePassengers($passengers) {
    global $TRANSFERS_LIMITS;
    return $passengers >= $TRANSFERS_LIMITS['passengers_min'] && 
           $passengers <= $TRANSFERS_LIMITS['passengers_max'];
}

function transfers_validateVehicleType($type) {
    global $TRANSFERS_VEHICLE_TYPES;
    return array_key_exists($type, $TRANSFERS_VEHICLE_TYPES);
}

function transfers_validateDate($date) {
    $pickup = strtotime($date);
    $today = strtotime('today');
    return $pickup >= $today;
}

function transfers_html($str) {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function transfers_escape($str) {
    global $conn;
    if (!isset($conn)) return addslashes($str);
    return mysqli_real_escape_string($conn, $str);
}
?>
