<?php
// Clean any previous output
while (ob_get_level()) {
    ob_end_clean();
}

require_once 'config/db.php';

// Nhận tham số từ URL, ví dụ: index.php?group=core&page=hotels
$group = isset($_GET['group']) ? $_GET['group'] : 'core';
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Check if hotels page - use standalone version (before header)
if ($group === 'core' && $page === 'hotels') {
    // Hotels has its own complete layout, include and exit immediately
    include 'modules/core/hotels/hotels.php';
    exit;
}

// For other pages, include header
include 'includes/header.php';

$wrap_container = !($group === 'core' && $page === 'home');
if ($wrap_container) {
    echo "<div class='container' style='padding: 20px;'>";
}

// Đường dẫn động đến tệp module
// Support cho subfolder structure: modules/core/flights/flights.php
$module_path = "modules/{$group}/{$page}.php";

// Nếu file không tìm thấy ở vị trí chính, thử các subfolder trong core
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
} else {
    // Trang mặc định (Home)
    if ($group == 'core' && $page == 'home') {
        echo "<h1>Chào mừng đến với Takivivu</h1>";
        echo "<p>Khám phá thế giới cùng chúng tôi!</p>";
    } else {
        echo "<h2>404 - Không tìm thấy tính năng này</h2>";
    }
}

if ($wrap_container) {
    echo "</div>";
}

include 'includes/footer.php';
?>