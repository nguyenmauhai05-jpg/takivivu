<?php
/**
 * HOTELS MODULE - MAIN ENTRY POINT
 * Tổ chức theo cấu trúc NVC (Nhân vật - Validation - Công năng)
 * 
 * Load tất cả các phần từ thư mục hotels/
 */

// Lấy đường dẫn đến thư mục hotels
$hotels_dir = __DIR__ . '/hotels';

// Kiểm tra nếu là yêu cầu trực tiếp tới file này
if (file_exists($hotels_dir . '/index.php')) {
    // Load từ file index.php trong thư mục hotels
    require_once $hotels_dir . '/index.php';
} else {
    // Fallback nếu file không tồn tại
    echo '<div style="padding: 2rem; text-align: center; color: #e74c3c;">';
    echo '<h2>⚠️ Lỗi</h2>';
    echo '<p>Không tìm thấy file hotels/index.php</p>';
    echo '</div>';
}
?>
