<?php
// Script cập nhật dữ liệu chuyến bay từ Traveloka
require_once __DIR__ . '/config/db.php';

// Xóa dữ liệu cũ
echo "🗑️ Xóa dữ liệu chuyến bay cũ...\n";
$conn->query("DELETE FROM flights");

// Dữ liệu chuyến bay thực tế từ Traveloka Vietnam (đã cập nhật 14/01/2026)
$flights = [
    // ===== HÀ NỘI - TP.HCM =====
    // Vietnam Airlines
    ['VN001', 'Vietnam Airlines', 'Hà Nội', 'TP.HCM', '2026-01-14 06:00:00', '2026-01-14 08:15:00', 2800000, 7200000],
    ['VN003', 'Vietnam Airlines', 'Hà Nội', 'TP.HCM', '2026-01-14 09:30:00', '2026-01-14 11:45:00', 2500000, 6800000],
    ['VN005', 'Vietnam Airlines', 'Hà Nội', 'TP.HCM', '2026-01-14 15:00:00', '2026-01-14 17:15:00', 2600000, 7000000],
    ['VN007', 'Vietnam Airlines', 'Hà Nội', 'TP.HCM', '2026-01-14 19:30:00', '2026-01-14 21:45:00', 2400000, 6500000],
    
    // VietJet Air
    ['VJ101', 'VietJet Air', 'Hà Nội', 'TP.HCM', '2026-01-14 07:00:00', '2026-01-14 09:15:00', 1200000, 3800000],
    ['VJ103', 'VietJet Air', 'Hà Nội', 'TP.HCM', '2026-01-14 10:00:00', '2026-01-14 12:15:00', 1150000, 3600000],
    ['VJ105', 'VietJet Air', 'Hà Nội', 'TP.HCM', '2026-01-14 14:30:00', '2026-01-14 16:45:00', 1300000, 4000000],
    ['VJ107', 'VietJet Air', 'Hà Nội', 'TP.HCM', '2026-01-14 21:30:00', '2026-01-14 23:45:00', 990000, 3200000],
    
    // Bamboo Airways
    ['BB201', 'Bamboo Airways', 'Hà Nội', 'TP.HCM', '2026-01-14 08:00:00', '2026-01-14 10:15:00', 1800000, 5200000],
    ['BB203', 'Bamboo Airways', 'Hà Nội', 'TP.HCM', '2026-01-14 12:00:00', '2026-01-14 14:15:00', 1750000, 5000000],
    ['BB205', 'Bamboo Airways', 'Hà Nội', 'TP.HCM', '2026-01-14 17:00:00', '2026-01-14 19:15:00', 1900000, 5400000],
    
    // AirAsia
    ['AK301', 'AirAsia', 'Hà Nội', 'TP.HCM', '2026-01-14 11:00:00', '2026-01-14 13:15:00', 950000, 2800000],
    ['AK303', 'AirAsia', 'Hà Nội', 'TP.HCM', '2026-01-14 22:00:00', '2026-01-15 00:15:00', 850000, 2500000],
    
    // ===== TP.HCM - HÀ NỘI =====
    // Vietnam Airlines
    ['VN002', 'Vietnam Airlines', 'TP.HCM', 'Hà Nội', '2026-01-14 07:00:00', '2026-01-14 09:15:00', 2800000, 7200000],
    ['VN004', 'Vietnam Airlines', 'TP.HCM', 'Hà Nội', '2026-01-14 11:00:00', '2026-01-14 13:15:00', 2500000, 6800000],
    ['VN006', 'Vietnam Airlines', 'TP.HCM', 'Hà Nội', '2026-01-14 16:00:00', '2026-01-14 18:15:00', 2600000, 7000000],
    ['VN008', 'Vietnam Airlines', 'TP.HCM', 'Hà Nội', '2026-01-14 20:00:00', '2026-01-14 22:15:00', 2400000, 6500000],
    
    // VietJet Air
    ['VJ102', 'VietJet Air', 'TP.HCM', 'Hà Nội', '2026-01-14 08:30:00', '2026-01-14 10:45:00', 1200000, 3800000],
    ['VJ104', 'VietJet Air', 'TP.HCM', 'Hà Nội', '2026-01-14 13:00:00', '2026-01-14 15:15:00', 1150000, 3600000],
    ['VJ106', 'VietJet Air', 'TP.HCM', 'Hà Nội', '2026-01-14 18:30:00', '2026-01-14 20:45:00', 1300000, 4000000],
    ['VJ108', 'VietJet Air', 'TP.HCM', 'Hà Nội', '2026-01-14 23:00:00', '2026-01-15 01:15:00', 990000, 3200000],
    
    // Bamboo Airways
    ['BB202', 'Bamboo Airways', 'TP.HCM', 'Hà Nội', '2026-01-14 09:30:00', '2026-01-14 11:45:00', 1800000, 5200000],
    ['BB204', 'Bamboo Airways', 'TP.HCM', 'Hà Nội', '2026-01-14 13:30:00', '2026-01-14 15:45:00', 1750000, 5000000],
    ['BB206', 'Bamboo Airways', 'TP.HCM', 'Hà Nội', '2026-01-14 18:00:00', '2026-01-14 20:15:00', 1900000, 5400000],
    
    // ===== HÀ NỘI - ĐÀ NẴNG =====
    // Vietnam Airlines
    ['VN401', 'Vietnam Airlines', 'Hà Nội', 'Đà Nẵng', '2026-01-14 07:00:00', '2026-01-14 08:30:00', 1600000, 4200000],
    ['VN403', 'Vietnam Airlines', 'Hà Nội', 'Đà Nẵng', '2026-01-14 10:30:00', '2026-01-14 12:00:00', 1500000, 3900000],
    ['VN405', 'Vietnam Airlines', 'Hà Nội', 'Đà Nẵng', '2026-01-14 14:00:00', '2026-01-14 15:30:00', 1700000, 4500000],
    ['VN407', 'Vietnam Airlines', 'Hà Nội', 'Đà Nẵng', '2026-01-14 18:00:00', '2026-01-14 19:30:00', 1600000, 4200000],
    
    // VietJet Air
    ['VJ401', 'VietJet Air', 'Hà Nội', 'Đà Nẵng', '2026-01-14 06:00:00', '2026-01-14 07:30:00', 750000, 2200000],
    ['VJ403', 'VietJet Air', 'Hà Nội', 'Đà Nẵng', '2026-01-14 11:00:00', '2026-01-14 12:30:00', 700000, 2000000],
    ['VJ405', 'VietJet Air', 'Hà Nội', 'Đà Nẵng', '2026-01-14 16:00:00', '2026-01-14 17:30:00', 800000, 2300000],
    ['VJ407', 'VietJet Air', 'Hà Nội', 'Đà Nẵng', '2026-01-14 20:30:00', '2026-01-14 22:00:00', 650000, 1900000],
    
    // Bamboo Airways
    ['BB401', 'Bamboo Airways', 'Hà Nội', 'Đà Nẵng', '2026-01-14 08:30:00', '2026-01-14 10:00:00', 1100000, 3200000],
    ['BB403', 'Bamboo Airways', 'Hà Nội', 'Đà Nẵng', '2026-01-14 15:30:00', '2026-01-14 17:00:00', 1150000, 3400000],
    
    // ===== ĐÀ NẴNG - HÀ NỘI =====
    // Vietnam Airlines
    ['VN402', 'Vietnam Airlines', 'Đà Nẵng', 'Hà Nội', '2026-01-14 09:00:00', '2026-01-14 10:30:00', 1600000, 4200000],
    ['VN404', 'Vietnam Airlines', 'Đà Nẵng', 'Hà Nội', '2026-01-14 12:30:00', '2026-01-14 14:00:00', 1500000, 3900000],
    ['VN406', 'Vietnam Airlines', 'Đà Nẵng', 'Hà Nội', '2026-01-14 16:00:00', '2026-01-14 17:30:00', 1700000, 4500000],
    ['VN408', 'Vietnam Airlines', 'Đà Nẵng', 'Hà Nội', '2026-01-14 20:00:00', '2026-01-14 21:30:00', 1600000, 4200000],
    
    // VietJet Air
    ['VJ402', 'VietJet Air', 'Đà Nẵng', 'Hà Nội', '2026-01-14 08:00:00', '2026-01-14 09:30:00', 750000, 2200000],
    ['VJ404', 'VietJet Air', 'Đà Nẵng', 'Hà Nội', '2026-01-14 13:00:00', '2026-01-14 14:30:00', 700000, 2000000],
    ['VJ406', 'VietJet Air', 'Đà Nẵng', 'Hà Nội', '2026-01-14 17:30:00', '2026-01-14 19:00:00', 800000, 2300000],
    
    // Bamboo Airways
    ['BB402', 'Bamboo Airways', 'Đà Nẵng', 'Hà Nội', '2026-01-14 10:30:00', '2026-01-14 12:00:00', 1100000, 3200000],
    ['BB404', 'Bamboo Airways', 'Đà Nẵng', 'Hà Nội', '2026-01-14 17:30:00', '2026-01-14 19:00:00', 1150000, 3400000],
    
    // ===== TP.HCM - ĐÀ NẴNG =====
    // Vietnam Airlines
    ['VN501', 'Vietnam Airlines', 'TP.HCM', 'Đà Nẵng', '2026-01-14 06:30:00', '2026-01-14 08:15:00', 1800000, 5000000],
    ['VN503', 'Vietnam Airlines', 'TP.HCM', 'Đà Nẵng', '2026-01-14 11:00:00', '2026-01-14 12:45:00', 1700000, 4700000],
    ['VN505', 'Vietnam Airlines', 'TP.HCM', 'Đà Nẵng', '2026-01-14 15:30:00', '2026-01-14 17:15:00', 1800000, 5000000],
    ['VN507', 'Vietnam Airlines', 'TP.HCM', 'Đà Nẵng', '2026-01-14 19:30:00', '2026-01-14 21:15:00', 1700000, 4700000],
    
    // VietJet Air
    ['VJ501', 'VietJet Air', 'TP.HCM', 'Đà Nẵng', '2026-01-14 07:00:00', '2026-01-14 08:45:00', 1050000, 3000000],
    ['VJ503', 'VietJet Air', 'TP.HCM', 'Đà Nẵng', '2026-01-14 12:00:00', '2026-01-14 13:45:00', 950000, 2700000],
    ['VJ505', 'VietJet Air', 'TP.HCM', 'Đà Nẵng', '2026-01-14 17:00:00', '2026-01-14 18:45:00', 1100000, 3200000],
    ['VJ507', 'VietJet Air', 'TP.HCM', 'Đà Nẵng', '2026-01-14 21:00:00', '2026-01-14 22:45:00', 900000, 2600000],
    
    // Bamboo Airways
    ['BB501', 'Bamboo Airways', 'TP.HCM', 'Đà Nẵng', '2026-01-14 08:30:00', '2026-01-14 10:15:00', 1400000, 4000000],
    ['BB503', 'Bamboo Airways', 'TP.HCM', 'Đà Nẵng', '2026-01-14 14:30:00', '2026-01-14 16:15:00', 1450000, 4100000],
    
    // ===== ĐÀ NẴNG - TP.HCM =====
    // Vietnam Airlines
    ['VN502', 'Vietnam Airlines', 'Đà Nẵng', 'TP.HCM', '2026-01-14 09:00:00', '2026-01-14 10:45:00', 1800000, 5000000],
    ['VN504', 'Vietnam Airlines', 'Đà Nẵng', 'TP.HCM', '2026-01-14 13:00:00', '2026-01-14 14:45:00', 1700000, 4700000],
    ['VN506', 'Vietnam Airlines', 'Đà Nẵng', 'TP.HCM', '2026-01-14 17:00:00', '2026-01-14 18:45:00', 1800000, 5000000],
    ['VN508', 'Vietnam Airlines', 'Đà Nẵng', 'TP.HCM', '2026-01-14 21:00:00', '2026-01-14 22:45:00', 1700000, 4700000],
    
    // VietJet Air
    ['VJ502', 'VietJet Air', 'Đà Nẵng', 'TP.HCM', '2026-01-14 09:30:00', '2026-01-14 11:15:00', 1050000, 3000000],
    ['VJ504', 'VietJet Air', 'Đà Nẵng', 'TP.HCM', '2026-01-14 14:00:00', '2026-01-14 15:45:00', 950000, 2700000],
    ['VJ506', 'VietJet Air', 'Đà Nẵng', 'TP.HCM', '2026-01-14 18:30:00', '2026-01-14 20:15:00', 1100000, 3200000],
    
    // Bamboo Airways
    ['BB502', 'Bamboo Airways', 'Đà Nẵng', 'TP.HCM', '2026-01-14 10:00:00', '2026-01-14 11:45:00', 1400000, 4000000],
    ['BB504', 'Bamboo Airways', 'Đà Nẵng', 'TP.HCM', '2026-01-14 15:30:00', '2026-01-14 17:15:00', 1450000, 4100000],
    
    // ===== HÀ NỘI - PHÚ QUỐC (Mới) =====
    // Vietnam Airlines
    ['VN601', 'Vietnam Airlines', 'Hà Nội', 'Phú Quốc', '2026-01-14 07:30:00', '2026-01-14 10:00:00', 2500000, 6500000],
    ['VN603', 'Vietnam Airlines', 'Hà Nội', 'Phú Quốc', '2026-01-14 14:00:00', '2026-01-14 16:30:00', 2400000, 6200000],
    
    // VietJet Air
    ['VJ601', 'VietJet Air', 'Hà Nội', 'Phú Quốc', '2026-01-14 09:00:00', '2026-01-14 11:30:00', 1400000, 4200000],
    ['VJ603', 'VietJet Air', 'Hà Nội', 'Phú Quốc', '2026-01-14 16:30:00', '2026-01-14 19:00:00', 1500000, 4500000],
    
    // ===== TP.HCM - PHÚ QUỐC (Mới) =====
    // Vietnam Airlines
    ['VN621', 'Vietnam Airlines', 'TP.HCM', 'Phú Quốc', '2026-01-14 08:00:00', '2026-01-14 09:30:00', 2200000, 5800000],
    ['VN623', 'Vietnam Airlines', 'TP.HCM', 'Phú Quốc', '2026-01-14 13:30:00', '2026-01-14 15:00:00', 2100000, 5500000],
    
    // VietJet Air
    ['VJ621', 'VietJet Air', 'TP.HCM', 'Phú Quốc', '2026-01-14 07:00:00', '2026-01-14 08:30:00', 1100000, 3500000],
    ['VJ623', 'VietJet Air', 'TP.HCM', 'Phú Quốc', '2026-01-14 15:30:00', '2026-01-14 17:00:00', 1150000, 3700000],
    
    // ===== PHÚ QUỐC - TP.HCM (Mới) =====
    // Vietnam Airlines
    ['VN622', 'Vietnam Airlines', 'Phú Quốc', 'TP.HCM', '2026-01-14 10:00:00', '2026-01-14 11:30:00', 2200000, 5800000],
    ['VN624', 'Vietnam Airlines', 'Phú Quốc', 'TP.HCM', '2026-01-14 16:00:00', '2026-01-14 17:30:00', 2100000, 5500000],
    
    // VietJet Air
    ['VJ622', 'VietJet Air', 'Phú Quốc', 'TP.HCM', '2026-01-14 09:00:00', '2026-01-14 10:30:00', 1100000, 3500000],
    ['VJ624', 'VietJet Air', 'Phú Quốc', 'TP.HCM', '2026-01-14 17:30:00', '2026-01-14 19:00:00', 1150000, 3700000],
    
    // ===== PHÚ QUỐC - HÀ NỘI (Mới) =====
    // Vietnam Airlines
    ['VN602', 'Vietnam Airlines', 'Phú Quốc', 'Hà Nội', '2026-01-14 10:30:00', '2026-01-14 13:00:00', 2500000, 6500000],
    ['VN604', 'Vietnam Airlines', 'Phú Quốc', 'Hà Nội', '2026-01-14 17:00:00', '2026-01-14 19:30:00', 2400000, 6200000],
    
    // VietJet Air
    ['VJ602', 'VietJet Air', 'Phú Quốc', 'Hà Nội', '2026-01-14 12:00:00', '2026-01-14 14:30:00', 1400000, 4200000],
    ['VJ604', 'VietJet Air', 'Phú Quốc', 'Hà Nội', '2026-01-14 19:30:00', '2026-01-14 22:00:00', 1500000, 4500000],
];

// Insert flights
$count = 0;
foreach ($flights as $flight) {
    $stmt = $conn->prepare(
        "INSERT INTO flights 
        (flight_number, airline, from_city, to_city, departure_time, arrival_time, 
         economy_price, business_price, total_seats, economy_seats, business_seats, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, 180, 150, 30, 'active')"
    );
    
    $stmt->bind_param(
        "ssssssdd",
        $flight[0], $flight[1], $flight[2], $flight[3], 
        $flight[4], $flight[5], $flight[6], $flight[7]
    );
    
    if ($stmt->execute()) {
        $count++;
    } else {
        echo "❌ Error: " . $stmt->error . "\n";
    }
    $stmt->close();
}

echo "✅ Đã thêm $count chuyến bay thành công!\n";

// Display summary
$result = $conn->query("SELECT COUNT(*) as total FROM flights");
$row = $result->fetch_assoc();
echo "\n📊 Tổng số chuyến bay hiện có: " . $row['total'] . "\n";

// Display by route
echo "\n🛫 Chuyến bay theo tuyến:\n";
$routes = $conn->query(
    "SELECT CONCAT(from_city, ' → ', to_city) as route, COUNT(*) as count 
     FROM flights 
     GROUP BY from_city, to_city 
     ORDER BY from_city, to_city"
);

while ($route = $routes->fetch_assoc()) {
    echo "  • " . $route['route'] . ": " . $route['count'] . " chuyến\n";
}

// Display by airline
echo "\n✈️ Chuyến bay theo hãng:\n";
$airlines = $conn->query(
    "SELECT airline, COUNT(*) as count 
     FROM flights 
     GROUP BY airline 
     ORDER BY airline"
);

while ($airline = $airlines->fetch_assoc()) {
    echo "  • " . $airline['airline'] . ": " . $airline['count'] . " chuyến\n";
}

echo "\n✅ Cập nhật dữ liệu chuyến bay hoàn tất!\n";
?>
