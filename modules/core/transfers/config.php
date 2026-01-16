<?php
/**
 * TRANSFERS MODULE - CONFIG (Nhân vật)
 * Cấu hình, dữ liệu cơ bản
 */

// Loại phương tiện
$TRANSFERS_VEHICLE_TYPES = [
    'sedan' => ['name' => 'Xe Sedan', 'icon' => '🚗', 'seats' => 4],
    'van' => ['name' => 'Xe Van', 'icon' => '🚐', 'seats' => 7],
    'bus' => ['name' => 'Xe Bus', 'icon' => '🚌', 'seats' => 50],
];

// Hạn chế
$TRANSFERS_LIMITS = [
    'passengers_min' => 1,
    'passengers_max' => 50
];

// Giá cơ sở (VND)
$TRANSFERS_BASE_PRICE = [
    'sedan' => 150000,
    'van' => 250000,
    'bus' => 500000
];

// Cấu hình màu sắc
$TRANSFERS_COLORS = [
    'primary_blue' => '#0072c6',
    'dark_blue' => '#005a9e',
    'button_orange' => '#ff6b35',
];
?>
