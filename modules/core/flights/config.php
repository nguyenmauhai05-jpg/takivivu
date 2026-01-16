<?php
/**
 * FLIGHTS MODULE - CONFIG (Nhân vật)
 * Cấu hình, dữ liệu cơ bản, hằng số
 */

// Danh sách thành phố
$FLIGHTS_CITIES = [
    'Hà Nội' => 'HAN',
    'TP.HCM' => 'SGN',
    'Đà Nẵng' => 'DAD',
    'Phú Quốc' => 'PQC',
];

// Hạn chế về số lượng
$FLIGHTS_LIMITS = [
    'adults_min' => 1,
    'adults_max' => 9,
    'children_max' => 8,
    'infants_max' => 6,
    'passengers_max' => 9
];

// Loại ghế
$FLIGHTS_SEAT_CLASSES = [
    'economy' => 'Hạng Phổ thông',
    'premium' => 'Hạng Thương gia',
    'business' => 'Hạng Thương mại'
];

// Loại chuyến bay
$FLIGHTS_TRIP_TYPES = [
    'one_way' => 'Một chiều',
    'round_trip' => 'Khứ hồi'
];

// Cấu hình màu sắc (Traveloka)
$FLIGHTS_COLORS = [
    'primary_blue' => '#0072c6',
    'dark_blue' => '#005a9e',
    'button_orange' => '#ff6b35',
    'text_dark' => '#0f172a',
    'text_light' => '#64748b',
    'border_light' => '#e2e8f0'
];
?>
