# ✅ Folder Structure - Organized by Feature

## 📁 New Structure in `modules/core/`

Các module **Flights**, **Hotels**, và **Transfers** đã được chia thành các subfolder riêng trong `modules/core/`:

```
modules/core/
│
├── flights/                    ← ✈️ Máy bay
│   ├── flights.php            (Tìm kiếm chuyến bay)
│   ├── flight-results.php     (Danh sách kết quả)
│   ├── flight-booking.php     (Đặt vé)
│   ├── flight-payment.php     (Thanh toán)
│   └── flight-confirmation.php (Xác nhận)
│
├── hotels/                     ← 🏨 Khách sạn
│   ├── hotels.php             (Tìm kiếm khách sạn)
│   └── hotel-detail.php       (Chi tiết khách sạn)
│
├── transfers/                  ← 🚗 Vận chuyển
│   └── transfer.php           (Tìm kiếm vận chuyển)
│
├── home.php                    ← Trang chủ
├── promotion.php               ← Khuyến mãi
├── rental.php                  ← Thuê xe
├── transports.php              ← Vận chuyển (liên kết)
├── xperience.php               ← Trải nghiệm
├── flights-old.php             ← File backup
│
└── (Các file khác)
```

---

## 🔗 URL Examples

Tất cả URL vẫn dùng `group=core`:

```
✅ Tìm kiếm máy bay:
   /index.php?group=core&page=flights

✅ Kết quả máy bay:
   /index.php?group=core&page=flight-results

✅ Đặt vé máy bay:
   /index.php?group=core&page=flight-booking

✅ Thanh toán máy bay:
   /index.php?group=core&page=flight-payment

✅ Xác nhận máy bay:
   /index.php?group=core&page=flight-confirmation

✅ Tìm kiếm khách sạn:
   /index.php?group=core&page=hotels

✅ Chi tiết khách sạn:
   /index.php?group=core&page=hotel-detail&id=123

✅ Tìm kiếm vận chuyển:
   /index.php?group=core&page=transfer
```

---

## ✅ How Routing Works

### Main Router (`index.php`)
```php
$group = $_GET['group'];        // 'core'
$page = $_GET['page'];           // 'flights', 'hotels', etc.

$module_path = "modules/{$group}/{$page}.php";

// Nếu file không tìm thấy ở vị trí chính, 
// thử các subfolder: flights/, hotels/, transfers/
if (!file_exists($module_path) && $group === 'core') {
    $subfolders = ['flights', 'hotels', 'transfers'];
    foreach ($subfolders as $subfolder) {
        $subfolder_path = "modules/core/{$subfolder}/{$page}.php";
        if (file_exists($subfolder_path)) {
            $module_path = $subfolder_path;
            break;
        }
    }
}

if (file_exists($module_path)) {
    include $module_path;
}
```

---

## 📊 File Organization

### ✈️ Flights (5 files)
- ✅ `flights/flights.php` - Trang tìm kiếm
- ✅ `flights/flight-results.php` - Kết quả tìm kiếm
- ✅ `flights/flight-booking.php` - Điền thông tin đặt vé
- ✅ `flights/flight-payment.php` - Trang thanh toán
- ✅ `flights/flight-confirmation.php` - Xác nhận đặt vé thành công

### 🏨 Hotels (2 files)
- ✅ `hotels/hotels.php` - Trang tìm kiếm
- ✅ `hotels/hotel-detail.php` - Chi tiết khách sạn

### 🚗 Transfers (1 file)
- ✅ `transfers/transfer.php` - Trang tìm kiếm

### 📄 Other Pages (5 files)
- ✅ `home.php` - Trang chủ
- ✅ `promotion.php` - Khuyến mãi
- ✅ `rental.php` - Thuê xe
- ✅ `transports.php` - Vận chuyển
- ✅ `xperience.php` - Trải nghiệm

---

## 🎯 Benefits

✅ **Cleaner Organization** - Mỗi feature có folder riêng  
✅ **Easy Navigation** - Dễ tìm kiếm file  
✅ **Grouped Features** - Tất cả file liên quan ở một chỗ  
✅ **Scalability** - Dễ thêm page mới  
✅ **Maintenance** - Dễ quản lý và cập nhật  
✅ **No URL Changes** - Vẫn dùng `group=core&page=xxx`  

---

## 🚀 Adding New Pages

### Thêm page mới vào Flights:
1. Tạo file `modules/core/flights/new-page.php`
2. URL: `/index.php?group=core&page=new-page`
3. Tự động được router load từ subfolder

### Thêm page mới vào Hotels:
1. Tạo file `modules/core/hotels/new-page.php`
2. URL: `/index.php?group=core&page=new-page`
3. Tự động được router load từ subfolder

### Thêm page mới vào Transfers:
1. Tạo file `modules/core/transfers/new-page.php`
2. URL: `/index.php?group=core&page=new-page`
3. Tự động được router load từ subfolder

---

## 📝 Internal Links

Tất cả link trong các file vẫn giữ nguyên:
```php
// ✅ Correct - vẫn dùng group=core
<a href="index.php?group=core&page=flights">...</a>
<a href="index.php?group=core&page=hotels">...</a>
<a href="index.php?group=core&page=transfer">...</a>
```

Router sẽ **tự động** tìm file trong subfolder.

---

## ✅ Backward Compatibility

- ✅ Tất cả URL cũ vẫn hoạt động
- ✅ Không cần thay đổi link
- ✅ Routing được cập nhật để hỗ trợ subfolder
- ✅ Đảm bảo không break bất cứ gì

---

**Status: 🎉 COMPLETE**  
**Date:** January 16, 2026  
**All Systems Go!** 🚀
