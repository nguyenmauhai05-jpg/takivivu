# 📋 CẤU TRÚC NVC - NHÂN VẬT VALIDATION CÔNG NĂNG

## Giới thiệu NVC

**NVC** là mô hình tổ chức code theo ba lớp rõ ràng:

```
N (Nhân vật) → V (Validation) → C (Công năng)
   Config   →   Kiểm tra   →  Functions
   Dữ liệu  →   Validate   →  Xử lý
```

---

## 📂 Cấu trúc Thư mục

### Hotels Module
```
modules/core/hotels/
├── config.php          ← N: Cấu hình, dữ liệu, hằng số
├── validation.php      ← V: Xác thực dữ liệu đầu vào
├── functions.php       ← C: Xử lý logic chính
├── styles.php          ← CSS (Giao diện)
├── index.php           ← Main: Tổng hợp tất cả
└── hotels-old-backup.php ← Backup
```

### Flights Module
```
modules/core/flights/
├── config.php          ← N: Cities, seat classes, limits
├── validation.php      ← V: Validate flights data
├── functions.php       ← C: Flight business logic
└── flights.php         ← Entry point
```

### Transfers Module
```
modules/core/transfers/
├── config.php          ← N: Vehicle types, prices
├── validation.php      ← V: Validate transfer data
├── functions.php       ← C: Transfer calculations
└── transfer.php        ← Entry point
```

---

## 🎯 Vai Trò Của Từng Phần

### N - NHÂN VẬT (Config.php)
**Chứa**: Dữ liệu cơ bản, hằng số, cấu hình

**Hotels:**
```php
$HOTELS_BANNERS = [...]        // Banner data
$HOTELS_LIMITS = [...]         // Validation limits
$HOTELS_CURRENCY = 'VND'       // Currency
$HOTELS_COLORS = [...]         // Design colors
```

**Flights:**
```php
$FLIGHTS_CITIES = [...]        // City list
$FLIGHTS_SEAT_CLASSES = [...]  // Seat types
$FLIGHTS_LIMITS = [...]        // Passenger limits
```

**Transfers:**
```php
$TRANSFERS_VEHICLE_TYPES = [...]  // Vehicles
$TRANSFERS_BASE_PRICE = [...]     // Prices
```

### V - VALIDATION (Validation.php)
**Chứa**: Xác thực, kiểm tra, sanitize dữ liệu

**Hotels:**
```php
hotels_validateGuests($guests)     // Check guest count
hotels_validateNights($nights)     // Check nights
hotels_validateSearch($search)     // Validate search
hotels_html($str)                  // Escape HTML
```

**Flights:**
```php
flights_validateCity($city)        // Check city
flights_validatePassengers(...)    // Check passengers
flights_validateSeatClass($class)  // Check seat class
```

**Transfers:**
```php
transfers_validatePassengers($num)  // Check passengers
transfers_validateDate($date)       // Check date
transfers_validateVehicleType($type)
```

### C - CÔNG NĂNG (Functions.php)
**Chứa**: Logic xử lý, tính toán, queries

**Hotels:**
```php
hotels_search($search, $limit)     // Database search
hotels_getDetail($id)              // Get hotel details
hotels_getRandomPrice()            // Get price
hotels_formatStars($stars)         // Format rating
```

**Flights:**
```php
flights_getCityCode($city)         // Get city code
flights_getTotalPassengers(...)    // Calculate passengers
flights_getDays($dep, $ret)        // Calculate days
```

**Transfers:**
```php
transfers_getVehicleTypes()        // Get vehicles
transfers_calculatePrice($type)    // Calculate price
transfers_formatPrice($price)      // Format price
```

---

## 🔄 Quy Trình Sử Dụng

### 1️⃣ Request Đến
```
User Input → HTTP Request
```

### 2️⃣ Giai Đoạn N (Nhân Vật)
```php
// Load config
require_once 'config.php';

// Data available:
// - $HOTELS_LIMITS
// - $HOTELS_BANNERS
// - $HOTELS_COLORS
```

### 3️⃣ Giai Đoạn V (Validation)
```php
// Load validation
require_once 'validation.php';

// Get params
$params = hotels_getParams();

// Validate
$errors = hotels_validateAll($params);

// Escape for safety
$search = hotels_html($_GET['search']);
```

### 4️⃣ Giai Đoạn C (Công Năng)
```php
// Load functions
require_once 'functions.php';

// Process
$result = hotels_processSearch($params);
$hotels = $result['hotels'];

// Format output
foreach ($hotels as $hotel) {
    $price = hotels_formatPrice($hotel['price']);
    $stars = hotels_formatStars($hotel['rating']);
}
```

### 5️⃣ Render View
```php
// Display results
<h2><?php echo $hotel['name']; ?></h2>
<p>⭐ <?php echo $stars; ?></p>
<p>💰 <?php echo $price; ?> VND</p>
```

---

## ✅ Best Practices

### 1. Tách Biệt Trách Nhiệm
```
✅ ĐÚNG:
- config.php: Chỉ dữ liệu & hằng số
- validation.php: Chỉ kiểm tra & sanitize
- functions.php: Chỉ logic & xử lý

❌ SAI:
- Trộn lẫn dữ liệu & logic
- Có logic trong config
- Có validation trong functions
```

### 2. Đặt Tên Hàm Rõ Ràng
```php
// ✅ ĐÚNG
hotels_validateGuests()
hotels_getRandomPrice()
hotels_formatStars()

// ❌ SAI
validate_g()
get_price()
format_s()
```

### 3. Thêm Namespace/Prefix Module
```php
// ✅ ĐÚNG
hotels_html($str)
flights_escape($str)
transfers_calculatePrice()

// ❌ SAI
html($str)
escape($str)
calculatePrice()
```

### 4. Comment Rõ Ràng
```php
/**
 * Kiểm tra xem số khách có hợp lệ không
 * @param int $guests Số khách
 * @return bool True nếu hợp lệ
 */
function hotels_validateGuests($guests) {
    global $HOTELS_LIMITS;
    return $guests >= $HOTELS_LIMITS['guests_min'] && 
           $guests <= $HOTELS_LIMITS['guests_max'];
}
```

### 5. Sử Dụng Global Có Trách Nhiệm
```php
// ✅ Để lấy cấu hình (chỉ đọc)
global $HOTELS_LIMITS;

// ❌ Tránh dùng global với database
// Thay vào đó: function parameters hoặc dependency injection
```

---

## 🎨 Ví Dụ Thực Tế

### Hotels - Complete Flow

**config.php:**
```php
$HOTELS_LIMITS = [
    'guests_min' => 1,
    'guests_max' => 20,
    'nights_min' => 1,
    'nights_max' => 7
];
```

**validation.php:**
```php
function hotels_validateGuests($guests) {
    global $HOTELS_LIMITS;
    return $guests >= $HOTELS_LIMITS['guests_min'] && 
           $guests <= $HOTELS_LIMITS['guests_max'];
}

function hotels_getParams() {
    return [
        'guests' => isset($_GET['guests']) ? (int)$_GET['guests'] : 2
    ];
}
```

**functions.php:**
```php
function hotels_processSearch($params) {
    $errors = hotels_validateAll($params);
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    $hotels = hotels_search($params['search']);
    return ['success' => true, 'hotels' => $hotels];
}
```

**index.php:**
```php
require 'config.php';
require 'validation.php';
require 'functions.php';

$params = hotels_getParams();
$result = hotels_processSearch($params);

// Display
foreach ($result['hotels'] as $hotel) {
    echo $hotel['name'];
}
```

---

## 📊 Tóm Tắt

| File | Mục Đích | Ví Dụ |
|------|----------|-------|
| **config.php** | Dữ liệu & Hằng số | `$HOTELS_LIMITS`, `$HOTELS_BANNERS` |
| **validation.php** | Kiểm tra & Sanitize | `hotels_validateGuests()`, `hotels_html()` |
| **functions.php** | Logic & Xử lý | `hotels_search()`, `hotels_formatPrice()` |
| **styles.php** | CSS/Giao diện | Inline CSS content |
| **index.php** | Entry point | Load tất cả & render view |

---

## 🚀 Lợi Ích

✅ **Code sạch** - Dễ đọc, dễ bảo trì  
✅ **Bảo mật** - Validation riêng biệt  
✅ **Tái sử dụng** - Hàm có thể dùng ở nhiều nơi  
✅ **Test dễ** - Mỗi phần có trách nhiệm rõ  
✅ **Mở rộng** - Thêm feature không ảnh hưởng cũ  
✅ **Team work** - Rõ ai làm cái gì  

---

## 📞 Support

Nếu có thắc mắc về cấu trúc NVC, hãy tham khảo:
- [Hotels Module](hotels/README.md)
- [Flights Module](flights/README.md)
- [Transfers Module](transfers/README.md)

