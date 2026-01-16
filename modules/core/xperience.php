<?php include_once __DIR__ . '/../../includes/header.php'; ?>

<style>
/* Phần Thống Kê */
.stats-section {
    background: #f5f5f5;
    padding: 40px 0;
}
.stats-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
}
.stat-item {
    display: flex;
    gap: 16px;
    align-items: center;
}
.stat-icon {
    font-size: 2.5em;
}
.stat-content h3 {
    font-size: 1.2em;
    font-weight: 700;
    color: #333;
    margin: 0;
}
.stat-content p {
    font-size: 0.9em;
    color: #888;
    margin: 4px 0 0 0;
}
@media (max-width: 768px) {
    .stats-container {
        grid-template-columns: 1fr;
    }
}

/* Phần Tour Banner */
.tour-banner-section {
    background: linear-gradient(135deg, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.7) 100%), url('https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1200&h=600&fit=crop') center/cover;
    padding: 60px 0;
    color: #fff;
}
.tour-banner-content {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}
.tour-banner-title {
    font-size: 2.5em;
    font-weight: 700;
    margin: 0 0 12px 0;
}
.tour-banner-desc {
    font-size: 1.1em;
    margin: 0 0 30px 0;
    opacity: 0.95;
}
.tour-search-form {
    display: flex;
    gap: 12px;
    align-items: flex-end;
    margin-bottom: 40px;
}
.form-group {
    flex: 1;
}
.form-group label {
    display: block;
    font-size: 0.9em;
    font-weight: 600;
    margin-bottom: 6px;
}
.form-group input,
.form-group select {
    width: 100%;
    padding: 10px 12px;
    border: none;
    border-radius: 6px;
    font-size: 0.95em;
}
.tour-search-btn {
    background: #ff9500;
    color: #fff;
    border: none;
    padding: 10px 30px;
    border-radius: 6px;
    font-size: 1em;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.tour-search-btn:hover {
    background: #e68900;
}
.tour-featured {
    background: rgba(255,255,255,0.95);
    color: #333;
    padding: 20px;
    border-radius: 12px;
    max-width: 400px;
    margin-left: auto;
}
.tour-featured-title {
    font-size: 1.3em;
    font-weight: 700;
    margin: 0 0 12px 0;
    color: #333;
}
.tour-featured-badge {
    display: inline-block;
    background: #ff3b30;
    color: #fff;
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 0.85em;
    font-weight: 600;
    margin-bottom: 12px;
}
.tour-featured-price {
    font-size: 1.8em;
    font-weight: 700;
    color: #ff9500;
    margin: 12px 0;
}
.tour-featured-desc {
    font-size: 0.9em;
    color: #666;
    margin: 0;
}
</style>

<div class="tour-banner-section">
    <div class="tour-banner-content">
        <h1 class="tour-banner-title">Hơn 1000+ Tour, Khám Phá Ngày</h1>
        <p class="tour-banner-desc">Giá tốt - hỗ trợ 24/7 - khập nối</p>
        
        <div class="tour-search-form">
            <div class="form-group">
                <label>Bạn muốn đi đâu?</label>
                <input type="text" placeholder="Chọn điểm đến">
            </div>
            <div class="form-group">
                <label>Ngày khởi hành</label>
                <input type="date">
            </div>
            <div class="form-group">
                <label>Khởi hành từ</label>
                <input type="text" placeholder="Tất cả">
            </div>
            <button class="tour-search-btn">Tìm</button>
        </div>
        
        <div class="tour-featured">
            <div class="tour-featured-badge">⚡ 42 khách đặt trong 24h</div>
            <div class="tour-featured-title">TOUR TRUNG QUỐC 5N4Đ</div>
            <div style="font-size: 0.9em; color: #666; margin: 8px 0;">HCM - Trung Khánh Freeday - No Shopping</div>
            <div class="tour-featured-price">12.950.000đ/khách</div>
            <p class="tour-featured-desc">Giá chỉ từ</p>
        </div>
    </div>
</div>

<div class="stats-section" style="margin-top: 60px;">
    <div class="stats-container">
        <div class="stat-item">
            <div class="stat-icon">🎯</div>
            <div class="stat-content">
                <h3>1.000+ tours</h3>
                <p>Chất lượng trong và ngoài nước</p>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon">⭐</div>
            <div class="stat-content">
                <h3>10K+ đánh giá 5 sao</h3>
                <p>Từ những khách hàng đã đặt tour</p>
            </div>
        </div>
        <div class="stat-item">
            <div class="stat-icon">💰</div>
            <div class="stat-content">
                <h3>100+ ưu đãi mỗi ngày</h3>
                <p>Cho khách đặt sớm, theo nhóm, phút chót</p>
            </div>
        </div>
    </div>
</div>

<style>
/* Tour Listing */
.tour-listing-section {
    max-width: 1200px;
    margin: 60px auto;
    padding: 0 20px;
}
.tour-listing-title {
    font-size: 1.5em;
    font-weight: 700;
    margin-bottom: 20px;
}
.tour-card {
    border: 1px solid #e6e6e6;
    border-radius: 10px;
    padding: 16px;
    background: #fff;
    margin-bottom: 14px;
    transition: box-shadow 0.3s;
}
.tour-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.tour-title {
    font-weight: 700;
    margin: 0 0 8px;
    font-size: 1.05em;
}
.tour-meta {
    color: #666;
    font-size: 0.9em;
    margin-bottom: 8px;
}
.tour-price {
    color: #ff5e1f;
    font-weight: 700;
    font-size: 1.1em;
    margin: 10px 0;
}
.tour-detail-btn {
    width: 100%;
    border: none;
    background: #0194f3;
    color: #fff;
    padding: 10px;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
}
.tour-detail-btn:hover {
    background: #0178d4;
}
</style>

<div class="tour-listing-section">
    <h3 class="tour-listing-title">🎡 Xperience - Vé vui chơi & Tour</h3>
    <div>
        <?php
        // Hiển thị danh sách tour
        $sql = "SELECT t.*, d.ten_dia_diem 
                FROM tour t 
                LEFT JOIN dia_diem d ON t.id_dia_diem_khoi_hanh = d.id_dia_diem 
                ORDER BY t.ten_tour ASC";
        $result = mysqli_query($conn, $sql);
        
        if (!$result) {
            die("Lỗi query: " . mysqli_error($conn));
        }
        ?>
        <?php if ($result && mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="tour-card">
                    <div class="tour-title"><?php echo htmlspecialchars($row['ten_tour']); ?></div>
                    <div class="tour-meta">
                        Khởi hành từ: <?php echo htmlspecialchars($row['ten_dia_diem'] ?? 'Đang cập nhật'); ?>
                        <?php if (!empty($row['lich_trinh'])): ?>
                         · Lịch trình: <?php echo htmlspecialchars(substr($row['lich_trinh'], 0, 80)) . '...'; ?>
                        <?php endif; ?>
                    </div>
                    <div class="tour-price">Liên hệ để biết giá</div>
                    <button class="tour-detail-btn">Xem chi tiết</button>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="tour-card" style="text-align: center; color: #999;">
                Chưa có tour phù hợp. Vui lòng quay lại sau.
            </div>
        <?php endif; ?>
    </div>
</div>