<?php include_once __DIR__ . '/../../includes/header.php'; ?>

<style>
.bus-booking-banner {
    background: linear-gradient(135deg, #1e90ff 0%, #00bfff 100%);
    padding: 40px 0 80px 0;
    position: relative;
}
.promo-banners {
    display: flex;
    justify-content: flex-start;
    align-items: flex-start;
    margin-bottom: 0;
    gap: 0;
}
.promo-banners img {
    height: 180px;
    width: 400px;
    object-fit: cover;
    border-radius: 0;
    box-shadow: none;
    margin-right: 8px;
    background: #eaf6ff;
}
.booking-form {
    background: #fff;
    border-radius: 16px;
    max-width: 900px;
    margin: 0 auto;
    padding: 32px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
    position: relative;
    top: -60px;
    z-index: 2;
}
.booking-form h2 {
    margin-bottom: 24px;
    font-size: 1.5em;
    color: #1e90ff;
}
.form-row {
    display: flex;
    gap: 16px;
    margin-bottom: 18px;
    align-items: center;
}
.form-row label {
    min-width: 100px;
    color: #333;
}
.form-row input[type="text"], .form-row input[type="date"], .form-row input[type="number"] {
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    flex: 1;
}
.search-btn {
    background: #ff6600;
    color: #fff;
    border: none;
    padding: 12px 32px;
    border-radius: 8px;
    font-size: 1.1em;
    cursor: pointer;
    margin-top: 12px;
    transition: background 0.2s;
}
.search-btn:hover {
    background: #e65c00;
}
/* Phần Mã Ưu Đãi */
.promo-codes-section {
    margin: 60px auto;
    max-width: 1200px;
    padding: 0 20px;
}
.promo-codes-title {
    font-size: 2em;
    font-weight: 700;
    color: #1e90ff;
    margin-bottom: 32px;
}
.promo-codes-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 24px;
    margin-bottom: 24px;
}
.promo-card {
    background: #fff;
    border: 1px solid #e6e6e6;
    border-radius: 12px;
    padding: 24px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    transition: box-shadow 0.2s;
}
.promo-card:hover {
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
}
.promo-card-icon {
    font-size: 2em;
    margin-bottom: 12px;
}
.promo-card h3 {
    font-size: 1.15em;
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
    line-height: 1.4;
}
.promo-card p {
    font-size: 0.95em;
    color: #888;
    margin-bottom: 20px;
    line-height: 1.5;
}
.promo-card-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.promo-code {
    font-size: 0.95em;
    color: #333;
    font-weight: 500;
}
.copy-btn {
    background: #5dade2;
    color: #fff;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 0.9em;
    font-weight: 500;
    cursor: pointer;
    transition: background 0.2s;
}
.copy-btn:hover {
    background: #3498db;
}
.promo-nav-right {
    text-align: right;
}
.promo-arrow-right {
    color: #1e90ff;
    font-size: 2.5em;
    font-weight: 700;
    cursor: pointer;
    user-select: none;
}
/* Thanh Tab điều hướng */
.tabs-container {
    background: #fff;
    border-bottom: 1px solid #ddd;
    margin: 40px 0 0 0;
}
.tabs-wrapper {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    max-width: 1200px;
    margin: 0 auto;
    padding-bottom: 0;
}
.tab-item {
    font-size: 1.25em;
    font-weight: 600;
    color: #757575;
    margin: 0 48px;
    padding-bottom: 16px;
    cursor: pointer;
    position: relative;
    transition: color 0.2s;
}
.tab-item:hover {
    color: #1e90ff;
}
.tab-item.active {
    color: #1e90ff;
}
.tab-item.active::after {
    content: '';
    display: block;
    height: 4px;
    width: 100%;
    background: #b6ff00;
    border-radius: 2px;
    position: absolute;
    left: 0;
    bottom: -1px;
}
/* Phần Tuyến Xe Khách Phổ Biến */
.routes-section {
    margin: 60px auto;
    max-width: 1200px;
    padding: 0 20px;
}
.routes-title {
    font-size: 2em;
    font-weight: 700;
    color: #1e90ff;
    margin-bottom: 40px;
    text-align: center;
}
.routes-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 24px;
}
.route-card {
    background-size: cover !important;
    background-position: center !important;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    position: relative;
    min-height: 450px;
    display: flex;
    flex-direction: column;
}
.route-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.3) 0%, rgba(0,0,0,0.7) 100%);
    z-index: 1;
}
.route-header {
    color: #fff;
    padding: 24px;
    position: relative;
    z-index: 2;
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
}
.route-label {
    font-size: 0.9em;
    font-weight: 500;
    margin: 0;
    opacity: 0.9;
}
.route-city {
    font-size: 2em;
    font-weight: 700;
    margin: 8px 0;
    color: #fff;
}
.route-price {
    font-size: 0.95em;
    margin: 0;
    opacity: 0.9;
}
.route-price span {
    font-weight: 600;
}
.route-destinations {
    background: #fff;
    padding: 20px;
    position: relative;
    z-index: 2;
    margin-top: auto;
}
.destination-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}
.destination-item:last-child {
    border-bottom: none;
}
.destination-link {
    color: #0074d9;
    text-decoration: none;
    font-weight: 600;
    font-size: 1em;
    transition: color 0.2s;
}
.destination-link:hover {
    color: #1e90ff;
}
.destination-price {
    color: #888;
    font-size: 0.95em;
}
/* Phần Các Điểm Đến Phổ Biến */
.destinations-section {
    margin: 60px auto;
    max-width: 1200px;
    padding: 0 20px;
}
.destinations-title {
    font-size: 2em;
    font-weight: 700;
    color: #333;
    margin-bottom: 40px;
    text-align: center;
}
.destinations-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-bottom: 40px;
}
.destination-card {
    background-size: cover !important;
    background-position: center !important;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    position: relative;
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.destination-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
}
.destination-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(0,0,0,0.25) 0%, rgba(0,0,0,0.45) 100%);
    z-index: 1;
}
.destination-card h3 {
    color: #fff;
    font-size: 1.35em;
    font-weight: 600;
    margin: 0;
    position: relative;
    z-index: 2;
    text-align: center;
    padding: 0 20px;
    letter-spacing: 0.5px;
}
/* Phần Hãng Xe Khách Yêu Thích */
.bus-companies-section {
    margin: 80px auto;
    max-width: 1200px;
    padding: 0 20px;
}
.companies-title {
    font-size: 1.8em;
    font-weight: 700;
    color: #333;
    margin-bottom: 40px;
}
.companies-content {
    display: flex;
    gap: 50px;
    align-items: flex-start;
}
.companies-desc {
    flex: 0 0 280px;
}
.companies-desc p {
    font-size: 1em;
    line-height: 1.6;
    color: #666;
    margin: 0;
}
.companies-grid {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 24px 16px;
}
.company-logo {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f5f5f5;
    border-radius: 8px;
    padding: 12px;
    transition: all 0.2s;
    cursor: pointer;
}
.company-logo:hover {
    background: #efefef;
    transform: scale(1.08);
}
.company-logo img {
    max-width: 100%;
    max-height: 70px;
    object-fit: contain;
}
@media (max-width: 1024px) {
    .companies-content {
        flex-direction: column;
        gap: 30px;
    }
    .companies-grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
@media (max-width: 768px) {
    .companies-grid {
        grid-template-columns: repeat(3, 1fr);
    }
}
@media (max-width: 600px) {
    .companies-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
/* Phần Tại sao nên mua vé tại Traveloka */
.why-traveloka-section {
    margin: 80px auto;
    max-width: 1100px;
    padding: 0 20px;
}
.why-title {
    font-size: 2.2em;
    font-weight: 700;
    color: #333;
    margin-bottom: 60px;
    text-align: center;
}
.why-item {
    display: flex;
    gap: 60px;
    align-items: center;
    margin-bottom: 80px;
}
.why-item-reverse {
    flex-direction: row-reverse;
}
.why-icon {
    flex: 0 0 200px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.why-icon img {
    width: 120px;
    height: 120px;
    object-fit: contain;
}
.why-content {
    flex: 1;
}
.why-content h3 {
    font-size: 1.5em;
    font-weight: 700;
    color: #333;
    margin: 0 0 12px 0;
}
.why-content p {
    font-size: 1.05em;
    line-height: 1.7;
    color: #666;
    margin: 0;
}
@media (max-width: 1024px) {
    .why-item {
        flex-direction: column !important;
        gap: 30px;
        text-align: center;
    }
    .why-icon {
        flex: 1;
    }
}
@media (max-width: 600px) {
    .why-title {
        font-size: 1.6em;
        margin-bottom: 40px;
    }
    .why-item {
        margin-bottom: 50px;
    }
    .why-content h3 {
        font-size: 1.2em;
    }
    .why-content p {
        font-size: 0.95em;
    }
}
@media (max-width: 992px) {
    .destinations-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 600px) {
    .destinations-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function copyCode(code) {
    navigator.clipboard.writeText(code).then(function() {
        alert('Đã copy mã: ' + code);
    }).catch(function(err) {
        console.error('Lỗi copy:', err);
    });
}

function switchTab(element, index) {
    // Xóa active từ tất cả tab
    const tabs = document.querySelectorAll('.tab-item');
    tabs.forEach(tab => tab.classList.remove('active'));
    // Thêm active vào tab hiện tại
    element.classList.add('active');
}

function scrollToSection(sectionId) {
    const section = document.getElementById(sectionId);
    if (section) {
        const offsetTop = section.getBoundingClientRect().top + window.scrollY - 150;
        window.scrollTo({ top: offsetTop, behavior: 'smooth' });
    }
}
</script>

<div class="bus-booking-banner">
    <div class="promo-banners">
        <img src="/takivivu/img/banner_xekhach1.jpg" alt="Sale Tết 2026">
        <img src="/takivivu/img/banner_xekhach2.jpg" alt="Đi chill cuối tuần">
        <img src="/takivivu/img/banner_xekhach3.jpg" alt="Tặng voucher Đà Nẵng">
        <img src="/takivivu/img/banner_xekhach4.jpg" alt="Vé Xe Khách">
    </div>
</div>

<div class="booking-form">
    <h2>Xe buýt & Xe đưa đón</h2>
    <form>
        <div class="form-row">
            <label>Điểm đi</label>
            <input type="text" placeholder="Nhập thành phố, nhà ga hoặc các điểm khác">
            <label>Điểm đến</label>
            <input type="text" placeholder="Nhập thành phố, nhà ga hoặc các điểm khác">
        </div>
        <div class="form-row">
            <label>Ngày khởi hành</label>
            <input type="date" value="2026-01-12">
            <label><input type="checkbox"> Khứ hồi</label>
            <label>Số ghế</label>
            <input type="number" min="1" value="1">
        </div>
        <button type="submit" class="search-btn">Tìm kiếm</button>
    </form>
</div>

<div class="promo-codes-section">
    <h2 class="promo-codes-title">🎁 Mã Ưu Đãi Tặng Bạn Mới</h2>
    <div class="promo-codes-container">
        <div class="promo-card">
            <div class="promo-card-icon">✈️</div>
            <h3>Giảm đến 75,000 cho lần đặt vé máy bay đầu tiên.</h3>
            <p>Áp dụng cho lần đặt đầu tiên trên ứng dụng dùng Traveloka.</p>
            <div class="promo-card-footer">
                <span class="promo-code">📋 TVLKBANMOI</span>
                <button class="copy-btn" onclick="copyCode('TVLKBANMOI')">Copy</button>
            </div>
        </div>
        <div class="promo-card">
            <div class="promo-card-icon">🏨</div>
            <h3>Giảm giá tối 250.000 cho lần đặt phòng khách sạn đầu tiên.</h3>
            <p>Áp dụng cho lần đặt đầu tiên trên ứng dụng dùng Traveloka.</p>
            <div class="promo-card-footer">
                <span class="promo-code">📋 TVLKBANMOI</span>
                <button class="copy-btn" onclick="copyCode('TVLKBANMOI')">Copy</button>
            </div>
        </div>
        <div class="promo-card">
            <div class="promo-card-icon">❌</div>
            <h3>Giảm đến 10% cho lần đặt vé tham quan/hoạt động đầu tiên.</h3>
            <p>Áp dụng cho lần đặt đầu tiên trên ứng dụng dùng Traveloka.</p>
            <div class="promo-card-footer">
                <span class="promo-code">📋 TVLKBANMOI</span>
                <button class="copy-btn" onclick="copyCode('TVLKBANMOI')">Copy</button>
            </div>
        </div>
    </div>
    <div class="promo-nav-right">
        <span class="promo-arrow-right">›</span>
    </div>
</div>
<div class="destinations-section">
    <h2 class="destinations-title">Các Điểm Đến Phổ Biến</h2>
    <div class="destinations-grid">
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Vũng Tàu</h3>
        </div>
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1501426614169-0dca89df54d7?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Đà Lạt</h3>
        </div>
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Nha Trang</h3>
        </div>
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1507371341519-b42a95267c5e?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Phan Thiết</h3>
        </div>
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Sài Gòn</h3>
        </div>
        <div class="destination-card" style="background: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&h=300&fit=crop') center/cover;">
            <h3>Về Xe Đi Đà Nẵng</h3>
        </div>
    </div>
</div>


<div class="tabs-container">
    <div class="tabs-wrapper">
        <div class="tab-item active" onclick="scrollToSection('companies-section'); switchTab(this, 0)">Đối Tác Xe Khách</div>
        <div class="tab-item" onclick="scrollToSection('routes-section'); switchTab(this, 1)">Tuyến Xe Khách Phổ Biến</div>
        <div class="tab-item" onclick="scrollToSection('why-section'); switchTab(this, 2)">Tại sao bạn nên chọn đặt vé tại Traveloka</div>
    </div>
</div>

<div class="routes-section" id="routes-section">
    <h2 class="routes-title">Tuyến Xe Khách Phổ Biến</h2>
    <div class="routes-container">
        <div class="route-card" style="background: url('/takivivu/img/banner_xekhach1.jpg') center/cover;">
            <div class="route-header">
                <p class="route-label">Về xe khách từ</p>
                <h3 class="route-city">Hà Nội</h3>
                <p class="route-price">Giá từ: <span>50.000</span></p>
            </div>
            <div class="route-destinations">
                <div class="destination-item">
                    <a href="#" class="destination-link">Sài Gòn</a>
                    <span class="destination-price">1.058.000 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Hải Phòng</a>
                    <span class="destination-price">115.000 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Huế</a>
                    <span class="destination-price">402.500 VND</span>
                </div>
            </div>
        </div>

        <div class="route-card" style="background: url('/takivivu/img/banner_xekhach2.jpg') center/cover;">
            <div class="route-header">
                <p class="route-label">Về xe khách từ</p>
                <h3 class="route-city">Sài Gòn</h3>
                <p class="route-price">Giá từ: <span>115.000</span></p>
            </div>
            <div class="route-destinations">
                <div class="destination-item">
                    <a href="#" class="destination-link">Đà Nẵng</a>
                    <span class="destination-price">517.500 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Hà Nội</a>
                    <span class="destination-price">1.058.000 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Đà Lạt</a>
                    <span class="destination-price">207.000 VND</span>
                </div>
            </div>
        </div>

        <div class="route-card" style="background: url('/takivivu/img/banner_xekhach3.jpg') center/cover;">
            <div class="route-header">
                <p class="route-label">Về xe khách từ</p>
                <h3 class="route-city">Đà Nẵng</h3>
                <p class="route-price">Giá từ: <span>287.500</span></p>
            </div>
            <div class="route-destinations">
                <div class="destination-item">
                    <a href="#" class="destination-link">Sài Gòn</a>
                    <span class="destination-price">517.500 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Quảng Ngãi</a>
                    <span class="destination-price">287.500 VND</span>
                </div>
                <div class="destination-item">
                    <a href="#" class="destination-link">Gia Lai</a>
                    <span class="destination-price">284.400 VND</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="bus-companies-section" id="companies-section">
    <h2 class="companies-title">Hãng xe khách yêu thích của bạn</h2>
    <div class="companies-content">
        <div class="companies-desc">
            <p>Cho dù đó là kỳ nghỉ hay chỉ đơn giản là trở về nhà với gia đình, việc đặt vé xe khách yêu thích của bạn giờ đây dễ dàng hơn với chúng tôi.</p>
        </div>
        <div class="companies-grid">
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=Sunaco" alt="Sunaco">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=LienHung" alt="Liên Hưng">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=SaoViet" alt="Sao Việt">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=Kangaroo" alt="Kangaroo">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=HPTours" alt="HP Tours">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=XanhDa" alt="Xanh Đà">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=Xanhda2" alt="Xanh Đà 2">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=QuanTrang" alt="Quân Trang">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=Lachung" alt="Lạc Hùng">
            </div>
            <div class="company-logo">
                <img src="https://via.placeholder.com/120x80?text=Lachung2" alt="Lạc Hùng 2">
            </div>
        </div>
    </div>
</div>

<div class="why-traveloka-section" id="why-section">
    <h2 class="why-title">Tạo sao bạn nên mua vé xe khách trực tuyến tại Traveloka?</h2>
    
    <div class="why-item">
        <div class="why-icon">
            <img src="https://via.placeholder.com/120x120?text=TienLoi" alt="Tiện lợi">
        </div>
        <div class="why-content">
            <h3>Tiện lợi</h3>
            <p>Mua vé xe khách mọi lúc, mọi nơi với Traveloka mà không cần tốn nhiều thời gian đến nhà ga hoặc văn phòng đại lý. Giờ đây bạn có thể mua vé thoải mái như ở nhà.</p>
        </div>
    </div>

    <div class="why-item">
        <div class="why-content">
            <h3>Chăm sóc khách hàng 24/7</h3>
            <p>Chúng tôi cung cấp dịch vụ chăm sóc khách hàng 24 giờ. Bất cứ khi nào bạn gặp vấn đề hoặc thắc mắc, hãy gọi điện, trò chuyện hoặc gửi tin nhắn cho chúng tôi từ Ứng dụng Traveloka. Chúng tôi sẵn lòng ở đó.</p>
        </div>
        <div class="why-icon">
            <img src="https://via.placeholder.com/120x120?text=Support24" alt="Hỗ trợ 24/7">
        </div>
    </div>

    <div class="why-item">
        <div class="why-icon">
            <img src="https://via.placeholder.com/120x120?text=ThongTin" alt="Thông tin đầy đủ">
        </div>
        <div class="why-content">
            <h3>Thông tin đầy đủ</h3>
            <p>Từ lịch trình xe, tuyến đường, điểm đón và trả khách, giá vé, đến hình ảnh và co sở vật chất xe, bạn có thể tìm thấy tất cả trên Traveloka. Chúng tôi cung cấp thông tin đầy đủ để giúp bạn quyết định chuyến đi tốt nhất.</p>
        </div>
    </div>

    <div class="why-item">
        <div class="why-content">
            <h3>Thanh toán dễ dàng</h3>
            <p>Cho dù bạn muốn thanh toán bằng chuyển khoản ngân hàng, thẻ tín dụng hay bằng tiền mặt, chúng tôi đều có thể hỗ trợ bạn.</p>
        </div>
        <div class="why-icon">
            <img src="https://via.placeholder.com/120x120?text=Payment" alt="Thanh toán dễ dàng">
        </div>
    </div>
</div>

<?php
// Sử dụng trực tiếp bảng nha_xe (phpMyAdmin đang hiển thị)
$cols = [];
$colCheck = mysqli_query($conn, "SHOW COLUMNS FROM nha_xe");
if ($colCheck) { while($c = mysqli_fetch_assoc($colCheck)) { $cols[$c['Field']] = true; } }

// Các cột khả dụng (tùy schema): ten_nha_xe, loai_xe, diem_di, diem_den, gio_khoi_hanh, gia_ve, so_cho_trong, tong_so_cho, trang_thai, ma_tuyen, bien_so_xe
$select = [];
foreach (['id_nha_xe','ten_nha_xe','loai_xe','diem_di','diem_den','gio_khoi_hanh','gio_den_du_kien','gia_ve','so_cho_trong','tong_so_cho','trang_thai','ma_tuyen','bien_so_xe'] as $f) {
    if (!empty($cols[$f])) $select[] = $f;
}
$selectList = $select ? implode(',', $select) : '*';

$orderBy = !empty($cols['gio_khoi_hanh']) ? 'ORDER BY gio_khoi_hanh IS NULL, gio_khoi_hanh ASC' : '';
$sql = "SELECT $selectList FROM nha_xe $orderBy";
$result = mysqli_query($conn, $sql);
?>

