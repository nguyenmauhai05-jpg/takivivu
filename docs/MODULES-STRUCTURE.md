# 📁 Takivivu Modules - New Structure

## Folder Organization

```
modules/
├── core/                    ← Các trang khác (home, promotion, etc.)
│   ├── home.php
│   ├── promotion.php
│   ├── rental.php
│   ├── transports.php
│   ├── xperience.php
│   └── ...
│
├── flights/                 ← ✈️ Module máy bay
│   ├── index.php           (Router)
│   ├── flights.php         (Trang tìm kiếm)
│   ├── flight-results.php  (Danh sách kết quả)
│   ├── flight-booking.php  (Đặt vé)
│   ├── flight-payment.php  (Thanh toán)
│   └── flight-confirmation.php (Xác nhận)
│
├── hotels/                  ← 🏨 Module khách sạn
│   ├── index.php           (Router)
│   ├── hotels.php          (Trang tìm kiếm)
│   └── hotel-detail.php    (Chi tiết khách sạn)
│
├── transfers/               ← 🚗 Module vận chuyển
│   ├── index.php           (Router)
│   └── transfer.php        (Trang tìm kiếm)
│
├── marketing/               ← Quản lý khuyến mãi
├── payment/                 ← Xử lý thanh toán
├── transaction/             ← Quản lý giao dịch
└── user/                    ← Quản lý người dùng
```

## URL Routing Examples

### Flights
```
/index.php?group=flights&page=flights                    → Tìm kiếm chuyến bay
/index.php?group=flights&page=flight-results            → Danh sách kết quả
/index.php?group=flights&page=flight-booking            → Đặt vé
/index.php?group=flights&page=flight-payment            → Thanh toán
/index.php?group=flights&page=flight-confirmation       → Xác nhận
```

### Hotels
```
/index.php?group=hotels&page=hotels                     → Tìm kiếm khách sạn
/index.php?group=hotels&page=hotel-detail&id=123       → Chi tiết khách sạn
```

### Transfers
```
/index.php?group=transfers&page=transfer                → Tìm kiếm vận chuyển
```

## How It Works

### Main Router (index.php)
```php
$group = $_GET['group'];        // 'flights', 'hotels', 'transfers', etc.
$page = $_GET['page'];           // 'flights', 'flight-results', etc.

$module_path = "modules/{$group}/{$page}.php";
include $module_path;
```

### Module Router (modules/{group}/index.php)
Mỗi module folder có `index.php` để:
1. Xác định trang được yêu cầu
2. Xác thực trang có trong danh sách được phép
3. Load file tương ứng

## Benefits of New Structure

✅ **Cleaner organization** - Mỗi feature có folder riêng  
✅ **Easier maintenance** - Sắp xếp code dễ tìm  
✅ **Scalability** - Dễ thêm feature mới  
✅ **Modularity** - Có thể phát triển độc lập  
✅ **Better SEO** - URL cấu trúc rõ ràng  

## Migration Notes

- ✅ Files được sao chép từ `modules/core/` sang folder tương ứng
- ✅ Cấu trúc routing vẫn giữ nguyên (backward compatible)
- ⚠️ Nếu có link trong file cũ, cập nhật `group` parameter:
  - `group=core&page=hotels` → `group=hotels&page=hotels`
  - `group=core&page=flights` → `group=flights&page=flights`
  - `group=core&page=transfer` → `group=transfers&page=transfer`

## How to Add New Pages

### Thêm page mới vào Flights
1. Tạo file `modules/flights/new-page.php`
2. URL: `/index.php?group=flights&page=new-page`
3. Thêm 'new-page' vào `$allowed_pages` trong `modules/flights/index.php`

### Thêm page mới vào Hotels
1. Tạo file `modules/hotels/new-page.php`
2. URL: `/index.php?group=hotels&page=new-page`
3. Thêm 'new-page' vào `$allowed_pages` trong `modules/hotels/index.php`

### Thêm page mới vào Transfers
1. Tạo file `modules/transfers/new-page.php`
2. URL: `/index.php?group=transfers&page=new-page`
3. Thêm 'new-page' vào `$allowed_pages` trong `modules/transfers/index.php`
