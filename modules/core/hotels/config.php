<?php
/**
 * HOTELS MODULE - CONFIG (Nhân vật)
 * Cấu hình, dữ liệu cơ bản, hằng số
 */

// Dữ liệu banner khuyến mãi
$HOTELS_BANNERS = [
    ['title' => 'Giảm đến 50%', 'subtitle' => 'Ưu đãi đặc biệt', 'class' => 'salefest', 'emoji' => '🎉'],
    ['title' => 'Flash Sale 50%', 'subtitle' => 'Khách sạn cao cấp', 'class' => 'promotion', 'emoji' => '⚡'],
    ['title' => 'Tặng gấp đôi điểm', 'subtitle' => 'Đặt ngay hôm nay', 'class' => 'special', 'emoji' => '🎁'],
    ['title' => 'Khách sạn 4-5 ⭐', 'subtitle' => 'Giá tốt nhất', 'class' => 'featured', 'emoji' => '✨'],
    ['title' => 'Giảm tới 60%', 'subtitle' => 'Resort sang trọng', 'class' => 'discount', 'emoji' => '🏨']
];

// Hạn chế về số lượng
$HOTELS_LIMITS = [
    'guests_min' => 1,
    'guests_max' => 20,
    'children_max' => 10,
    'rooms_min' => 1,
    'rooms_max' => 10,
    'nights_min' => 1,
    'nights_max' => 7,
    'search_limit' => 20
];

// Thông tin tiền tệ
$HOTELS_CURRENCY = 'VND';
$HOTELS_PRICE_RANGE = ['min' => 200000, 'max' => 1000000];

// Cấu hình màu sắc (Traveloka)
$HOTELS_COLORS = [
    'primary_blue' => '#0072c6',
    'dark_blue' => '#005a9e',
    'button_orange' => '#ff6b35',
    'text_dark' => '#0f172a',
    'text_light' => '#64748b',
    'border_light' => '#e2e8f0'
];
?>
