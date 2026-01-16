# Hệ thống Đặt vé Máy bay Takivivu

## ✈️ Tính năng chính

### 1. **Tìm kiếm chuyến bay**
- Tìm kiếm chuyến bay theo điểm đi, điểm đến, ngày bay
- Chọn số lượng hành khách (1-9 người)
- Chọn hạng ghế (Phổ thông / Thương gia)
- Đảo chiều tìm kiếm nhanh
- Hiển thị ưu đãi đặc biệt

**URL:** `index.php?group=core&page=flights`

### 2. **Xem kết quả tìm kiếm**
- Hiển thị danh sách chuyến bay phù hợp
- Thông tin chi tiết: Giờ khởi hành, đến, thời gian bay
- Giá vé theo hạng ghế
- Số ghế còn trống
- Sắp xếp theo giá hoặc giờ bay

**URL:** `index.php?group=core&page=flight-results`

### 3. **Đặt vé máy bay**
- Điền thông tin liên hệ
- Nhập thông tin từng hành khách:
  - Danh xưng, họ tên (viết hoa tự động)
  - Ngày sinh
  - Thêm hành lý ký gửi 20kg (+200,000 ₫)
  - Đặt suất ăn đặc biệt (+150,000 ₫)
- Tóm tắt giá chi tiết
- Xem trước tổng chi phí

**URL:** `index.php?group=core&page=flight-booking`

### 4. **Thanh toán**
- 3 phương thức thanh toán:
  - 💳 Thẻ tín dụng/ghi nợ
  - 🏦 Chuyển khoản ngân hàng
  - 📱 Ví điện tử
- Bảo mật SSL 256-bit
- Xác nhận điều khoản & điều kiện
- Tóm tắt đầy đủ đơn hàng

**URL:** `index.php?group=core&page=flight-payment`

### 5. **Xác nhận đặt vé**
- Hiển thị mã đặt chỗ
- Chi tiết chuyến bay đầy đủ
- Danh sách hành khách
- Thông tin thanh toán
- Mã giao dịch
- Tải vé PDF / In vé
- Lưu ý quan trọng cho hành trình

**URL:** `index.php?group=core&page=flight-confirmation&ref=BOOKING_REF`

### 6. **Quản lý đặt vé**
- Xem tất cả đặt chỗ
- Trạng thái: Đang xử lý / Đã xác nhận / Đã hủy / Hoàn thành
- Chi tiết từng đặt chỗ
- Hủy đặt chỗ (nếu chưa bay)
- Hoàn tiền tự động

**URL:** `index.php?group=user&page=bookings`

## 🗄️ Cấu trúc Database

### Bảng `flights` - Chuyến bay
- `id` - ID chuyến bay
- `flight_number` - Số hiệu chuyến bay
- `airline` - Hãng hàng không
- `from_city`, `to_city` - Điểm đi, đến
- `departure_time`, `arrival_time` - Giờ khởi hành, đến
- `economy_price`, `business_price` - Giá vé
- `economy_seats_available`, `business_seats_available` - Số ghế còn trống
- `status` - Trạng thái (active/cancelled)

### Bảng `flight_bookings` - Đặt vé
- `id` - ID đặt vé
- `user_id` - ID người dùng (nullable)
- `flight_id` - ID chuyến bay
- `booking_reference` - Mã đặt chỗ (VD: TB12345678)
- `passengers_count` - Số hành khách
- `seat_class` - Hạng ghế
- **Thông tin liên hệ:**
  - `contact_first_name`, `contact_last_name`
  - `contact_email`, `contact_phone`
- **Chi tiết giá:**
  - `subtotal` - Giá vé gốc
  - `vat` - Thuế VAT 10%
  - `service_fee` - Phí dịch vụ (50,000 ₫)
  - `insurance` - Bảo hiểm (20,000 ₫/người)
  - `baggage_fee` - Phí hành lý
  - `meal_fee` - Phí suất ăn
  - `total_price` - Tổng cộng
- `payment_method`, `payment_status`, `booking_status`
- `booking_date` - Ngày đặt

### Bảng `flight_passengers` - Hành khách
- `id` - ID hành khách
- `booking_id` - ID đặt vé
- `title` - Danh xưng (Mr/Mrs/Ms)
- `first_name`, `last_name` - Họ tên
- `date_of_birth` - Ngày sinh
- `has_baggage` - Có hành lý ký gửi
- `has_meal` - Có suất ăn
- `seat_number` - Số ghế (nullable)

### Bảng `flight_payments` - Thanh toán
- `id` - ID thanh toán
- `booking_id` - ID đặt vé
- `transaction_id` - Mã giao dịch (VD: TXN123456789012)
- `payment_method` - Phương thức (card/bank_transfer/e_wallet)
- `amount` - Số tiền
- `payment_status` - Trạng thái (pending/completed/failed/refunded)
- `payment_date` - Ngày thanh toán

## 📁 Cấu trúc Files

```
modules/core/
├── flights.php              # Trang tìm kiếm chuyến bay
├── flight-results.php       # Kết quả tìm kiếm
├── flight-booking.php       # Form đặt vé
├── flight-payment.php       # Trang thanh toán
└── flight-confirmation.php  # Xác nhận đặt vé

api/
├── process-flight-booking.php    # Xử lý đặt vé
└── cancel-flight-booking.php     # Hủy đặt vé

database/
└── flights_booking_schema.sql    # Schema database

modules/user/
└── bookings.php             # Quản lý đặt vé
```

## 🚀 Cài đặt & Sử dụng

### 1. Tạo database
```bash
php setup_flights.php
```

Hoặc import trực tiếp:
```bash
mysql -u root -p123456 takivivu < database/flights_booking_schema.sql
```

### 2. Cấu hình database
File `config/db.php`:
```php
$host = 'localhost';
$user = 'root';
$pass = '123456';
$dbname = 'takivivu';
```

### 3. Truy cập website
```
http://localhost/takivivu/index.php?group=core&page=flights
```

## 💡 Flow người dùng

1. **Tìm kiếm** → Chọn điểm đi, đến, ngày, số người, hạng ghế
2. **Xem kết quả** → Duyệt danh sách chuyến bay, so sánh giá
3. **Chọn chuyến bay** → Click "Chọn chuyến bay"
4. **Điền thông tin** → Liên hệ + Hành khách + Dịch vụ thêm
5. **Thanh toán** → Chọn phương thức thanh toán
6. **Xác nhận** → Nhận mã đặt chỗ + Email xác nhận
7. **Quản lý** → Xem/Hủy đặt chỗ trong "Đặt chỗ của tôi"

## 🎨 Tính năng nổi bật

✅ **Giao diện đẹp, hiện đại** - Thiết kế chuẩn Traveloka
✅ **Responsive** - Tối ưu trên mọi thiết bị
✅ **Validation đầy đủ** - Kiểm tra input client & server
✅ **Transaction an toàn** - Sử dụng MySQL transaction
✅ **Real-time cập nhật ghế** - Giảm ghế khi đặt, tăng khi hủy
✅ **Tính giá tự động** - VAT, phí dịch vụ, bảo hiểm, extras
✅ **Email thông báo** - Gửi xác nhận đặt vé (sẵn sàng tích hợp)
✅ **In vé/Tải PDF** - Xuất vé điện tử
✅ **Hủy & hoàn tiền** - Hủy đặt chỗ với refund

## 📊 Dữ liệu mẫu

Hệ thống có sẵn:
- **6 tuyến bay** phổ biến
- **10 chuyến bay** mẫu với các hãng:
  - Vietnam Airlines (VN)
  - VietJet Air (VJ)
  - Bamboo Airways (BB)
- Giá từ **900,000 ₫** đến **6,500,000 ₫**

## 🔧 Tùy chỉnh

### Thêm thành phố
File `modules/core/flights.php`:
```php
$cities = [
    'Hà Nội' => 'HAN',
    'TP.HCM' => 'SGN',
    'Đà Nẵng' => 'DAD',
    'Phú Quốc' => 'PQC',  // Thêm mới
];
```

### Thay đổi phí
File `modules/core/flight-booking.php`:
```php
$vat_rate = 0.10;        // 10% VAT
$service_fee = 50000;    // 50,000 ₫
$insurance_fee = 20000;  // 20,000 ₫/người
```

### Thêm hãng bay
Chèn vào table `flights`:
```sql
INSERT INTO flights (...) VALUES (...);
```

## 🐛 Xử lý lỗi

- **MySQL shutdown**: Xem hướng dẫn ở đầu chat (port 3306 conflict)
- **Session error**: Kiểm tra `session_start()` chỉ gọi 1 lần
- **Database connection**: Kiểm tra `config/db.php`
- **Booking not found**: Xóa session cũ và thử lại

## 📞 Hỗ trợ

Nếu gặp vấn đề, kiểm tra:
1. MySQL đang chạy: `netstat -ano | findstr :3306`
2. Database tồn tại: `SHOW DATABASES;`
3. Tables đã tạo: `SHOW TABLES;`
4. PHP errors: Bật `error_reporting(E_ALL)`

---

**Phát triển bởi:** Takivivu Team  
**Phiên bản:** 1.0.0  
**Ngày:** 14/01/2026
