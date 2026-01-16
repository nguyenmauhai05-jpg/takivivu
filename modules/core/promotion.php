<?php
// Lấy category từ URL
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// Danh sách promotions (stub - sau implement lấy từ DB)
$promotions = [
    'all' => [
        [
            'id' => 1,
            'title' => 'SaleFest 2026',
            'subtitle' => 'Một cham, Tết đi vận đầm',
            'time' => '7 Tháng 1 - 1 Tháng 3 2026',
            'image' => 'https://via.placeholder.com/300x200/ff1744/ffffff?text=SaleFest+2026',
            'category' => 'sale'
        ],
        [
            'id' => 2,
            'title' => 'Marathon Cùng bắt phá Vượt giới hạn',
            'subtitle' => 'Traveloka ưu dãi đến 200K khi dùng lần đầu tiên',
            'time' => '1 Tháng 1 - 11 Tháng 1 2026',
            'image' => 'https://via.placeholder.com/300x200/00b4d8/ffffff?text=Marathon',
            'category' => 'flight'
        ],
        [
            'id' => 3,
            'title' => 'Phú Thọc Vào Sâm Phẩm Đi Chill Cuối Tuần',
            'subtitle' => 'Ưu dãi đến 30%',
            'time' => 'All time',
            'image' => 'https://via.placeholder.com/300x200/00c853/ffffff?text=Chill+Weekend',
            'category' => 'hotel'
        ],
    ],
    'sale' => [
        [
            'id' => 1,
            'title' => 'SaleFest 2026',
            'subtitle' => 'Một cham, Tết đi vận đầm',
            'time' => '7 Tháng 1 - 1 Tháng 3 2026',
            'image' => 'https://via.placeholder.com/300x200/ff1744/ffffff?text=SaleFest+2026',
            'category' => 'sale'
        ],
    ],
    'flight' => [
        [
            'id' => 2,
            'title' => 'Marathon Cùng bắt phá Vượt giới hạn',
            'subtitle' => 'Traveloka ưu dãi đến 200K khi dùng lần đầu tiên',
            'time' => '1 Tháng 1 - 11 Tháng 1 2026',
            'image' => 'https://via.placeholder.com/300x200/00b4d8/ffffff?text=Marathon',
            'category' => 'flight'
        ],
        [
            'id' => 5,
            'title' => 'Vé Máy Bay Khuyến Mãi',
            'subtitle' => 'Giảm tới 40%',
            'time' => '1 Tháng 1 - 28 Tháng 2 2026',
            'image' => 'https://via.placeholder.com/300x200/2196f3/ffffff?text=Flight+Promo',
            'category' => 'flight'
        ],
    ],
    'hotel' => [
        [
            'id' => 3,
            'title' => 'Phú Thọc Vào Sâm Phẩm Đi Chill Cuối Tuần',
            'subtitle' => 'Ưu dãi đến 30%',
            'time' => 'All time',
            'image' => 'https://via.placeholder.com/300x200/00c853/ffffff?text=Chill+Weekend',
            'category' => 'hotel'
        ],
        [
            'id' => 6,
            'title' => 'Khách Sạn Giảm Giá Mạnh',
            'subtitle' => 'Flash Sale 50%',
            'time' => '12h & 18h hàng ngày',
            'image' => 'https://via.placeholder.com/300x200/ff9800/ffffff?text=Hotel+Flash',
            'category' => 'hotel'
        ],
    ],
    'experience' => [
        [
            'id' => 4,
            'title' => 'Vui Chơi & Tour Khuyến Mãi',
            'subtitle' => 'Ưu dãi đến 50%',
            'time' => '1 Tháng 1 - 28 Tháng 2 2026',
            'image' => 'https://via.placeholder.com/300x200/9c27b0/ffffff?text=Tour+Promo',
            'category' => 'experience'
        ],
    ],
    'transport' => [
        [
            'id' => 7,
            'title' => 'Vé Xe Khách Khuyến Mãi',
            'subtitle' => 'Giảm đến 25%',
            'time' => '1 Tháng 1 - 28 Tháng 2 2026',
            'image' => 'https://via.placeholder.com/300x200/ff5722/ffffff?text=Bus+Promo',
            'category' => 'transport'
        ],
    ],
];

// Lấy danh sách promotions cho category hiện tại
$current_promos = $promotions[$category] ?? $promotions['all'];
?>

<style>
.promo-hero {
    background: linear-gradient(135deg, #0089d1 0%, #0066b3 100%);
    color: #fff;
    padding: 40px 0;
    position: relative;
    overflow: hidden;
}
.promo-hero::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -10%;
    width: 600px;
    height: 600px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}
.promo-hero::after {
    content: '';
    position: absolute;
    bottom: -30%;
    left: -5%;
    width: 400px;
    height: 400px;
    background: rgba(255,255,255,0.03);
    border-radius: 50%;
}

.promo-container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 1;
}

.promo-header {
    text-align: center;
    margin-bottom: 30px;
}
.promo-header h1 {
    margin: 0 0 10px;
    font-size: 36px;
    font-weight: 700;
}
.promo-header p {
    margin: 0;
    font-size: 16px;
    opacity: 0.95;
}

.promo-search {
    background: #fff;
    border-radius: 50px;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    max-width: 400px;
    margin: 0 auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.promo-search input {
    flex: 1;
    border: none;
    outline: none;
    font-size: 14px;
    background: transparent;
}
.promo-search button {
    background: #ff6b35;
    color: #fff;
    border: none;
    border-radius: 50%;
    width: 32px;
    height: 32px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Category Tabs */
.category-tabs {
    max-width: 1240px;
    margin: 40px auto 0;
    padding: 0 20px;
    display: flex;
    gap: 0;
    overflow-x: auto;
    border-bottom: 2px solid #e2e8f0;
    position: relative;
}
.category-tabs::-webkit-scrollbar {
    height: 4px;
}
.category-tabs::-webkit-scrollbar-track {
    background: transparent;
}
.category-tabs::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 2px;
}

.category-tab {
    padding: 16px 20px;
    border: none;
    background: transparent;
    cursor: pointer;
    font-size: 14px;
    font-weight: 600;
    color: #64748b;
    white-space: nowrap;
    transition: all 0.2s;
    border-bottom: 3px solid transparent;
    margin-bottom: -2px;
}
.category-tab:hover {
    color: #0089d1;
}
.category-tab.active {
    color: #0089d1;
    border-bottom-color: #0089d1;
}

.category-tab-icon {
    font-size: 16px;
    margin-right: 6px;
}

/* Promotions Grid */
.promotions-section {
    max-width: 1240px;
    margin: 40px auto;
    padding: 0 20px;
}

.promotions-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
}
.promotions-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 700;
    color: #0f172a;
}
.promotions-header a {
    color: #0089d1;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
}
.promotions-header a:hover {
    text-decoration: underline;
}

.promotions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

.promo-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    transition: all 0.3s;
    cursor: pointer;
}
.promo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.12);
}

.promo-card-image {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background: #f0f0f0;
}

.promo-card-content {
    padding: 16px;
}

.promo-card-title {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    margin: 0 0 8px;
    line-height: 1.4;
}

.promo-card-subtitle {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 8px;
}

.promo-card-time {
    font-size: 12px;
    color: #94a3b8;
    margin-bottom: 12px;
}

.promo-card-button {
    width: 100%;
    padding: 10px;
    background: #0089d1;
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.promo-card-button:hover {
    background: #0066b3;
    transform: translateY(-1px);
}

.empty-promos {
    text-align: center;
    padding: 60px 20px;
    color: #64748b;
}
.empty-promos h3 {
    margin: 0 0 10px;
    color: #0f172a;
}
</style>

<section class="promo-hero">
    <div class="promo-container">
        <div class="promo-header">
            <h1>Mã giảm giá Traveloka ở gần đây chủ đầu xa!</h1>
            <p>Áp mã liền tay, đặt về du lịch ngay!</p>
        </div>
        <div class="promo-search">
            <input type="text" placeholder="Nhập khuyến mãi mã bạn muốn (ví dụ giảm giá chuyến bay)" />
            <button type="button">🔍</button>
        </div>
    </div>
</section>

<!-- Category Tabs -->
<div class="category-tabs">
    <button class="category-tab <?php echo ($category === 'all' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=all'">
        <span class="category-tab-icon">🎁</span>Tất cả
    </button>
    <button class="category-tab <?php echo ($category === 'sale' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=sale'">
        <span class="category-tab-icon">⚡</span>Chiến Dịch Đặc Biệt
    </button>
    <button class="category-tab <?php echo ($category === 'flight' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=flight'">
        <span class="category-tab-icon">✈️</span>Vé máy bay
    </button>
    <button class="category-tab <?php echo ($category === 'hotel' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=hotel'">
        <span class="category-tab-icon">🏨</span>Khách sạn
    </button>
    <button class="category-tab <?php echo ($category === 'experience' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=experience'">
        <span class="category-tab-icon">🎢</span>Vé vui chơi & Tour
    </button>
    <button class="category-tab <?php echo ($category === 'transport' ? 'active' : ''); ?>" onclick="window.location.href='index.php?group=core&page=promotion&category=transport'">
        <span class="category-tab-icon">🚌</span>Du lịch
    </button>
    <button class="category-tab" onclick="window.location.href='index.php?group=core&page=promotion&category=transport'">
        <span class="category-tab-icon">🚗</span>Di chuyển
    </button>
    <button class="category-tab" onclick="window.location.href='index.php?group=core&page=promotion&category=transport'">
        <span class="category-tab-icon">💳</span>Thanh toán & Trả sau
    </button>
    <button class="category-tab" onclick="window.location.href='index.php?group=core&page=promotion&category=transport'">
        <span class="category-tab-icon">🤝</span>Từ đối tác
    </button>
    <button class="category-tab" onclick="window.location.href='index.php?group=core&page=promotion&category=transport'">
        <span class="category-tab-icon">🎟️</span>Phiếu giảm giá
    </button>
</div>

<!-- Promotions Content -->
<div class="promotions-section">
    <div class="promotions-header">
        <h2>✨ Chiến Dịch Đặc Biệt</h2>
        <a href="#">Xem thêm →</a>
    </div>

    <?php if (!empty($current_promos)): ?>
        <div class="promotions-grid">
            <?php foreach ($current_promos as $promo): ?>
                <div class="promo-card">
                    <img src="<?php echo htmlspecialchars($promo['image']); ?>" alt="<?php echo htmlspecialchars($promo['title']); ?>" class="promo-card-image" />
                    <div class="promo-card-content">
                        <h3 class="promo-card-title"><?php echo htmlspecialchars($promo['title']); ?></h3>
                        <p class="promo-card-subtitle"><?php echo htmlspecialchars($promo['subtitle']); ?></p>
                        <p class="promo-card-time"><?php echo htmlspecialchars($promo['time']); ?></p>
                        <button class="promo-card-button">Xem Khuyến Mãi</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-promos">
            <h3>Chưa có khuyến mãi</h3>
            <p>Hãy quay lại sau để xem các khuyến mãi mới nhất</p>
        </div>
    <?php endif; ?>
</div>
