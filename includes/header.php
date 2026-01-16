<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Takivivu Super App</title>
    <link rel="stylesheet" href="assets/css/style.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="topbar">
    <div class="topbar__inner">
        <div class="brand">
            <a href="index.php?group=core&page=home">
                <img src="img/logo.jpg" alt="Takivivu" class="brand__logo" />
            </a>
        </div>
        <div class="topbar__menu">
            <button class="topbar__link">🇻🇳 VND | VI ▼</button>
            <a href="index.php?group=core&page=promotion" class="topbar__link">Khuyến mãi</a>
            <a href="#" class="topbar__link">Hỗ trợ ▼</a>
            <a href="#" class="topbar__link">Hợp tác với chúng tôi</a>
            <a href="#" class="topbar__link">Đặt chỗ của tôi</a>
        </div>
        <div class="topbar__actions">
            <?php if ($is_logged_in): ?>
                <div class="nav-dropdown">
                    <button class="btn ghost">👤 <?php echo htmlspecialchars($user_name); ?> ▼</button>
                    <div class="dropdown-menu" style="right:0; left:auto;">
                        <a href="index.php?group=user&page=profile">👤 Tài khoản của tôi</a>
                        <a href="index.php?group=user&page=bookings">📋 Đặt chỗ của tôi</a>
                        <a href="index.php?group=user&page=points">⭐ Điểm tích lũy</a>
                        <a href="index.php?group=user&page=auth&action=logout">🚪 Đăng xuất</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="index.php?group=user&page=login" class="btn ghost">Đăng nhập</a>
                <a href="index.php?group=user&page=register" class="btn primary">Đăng ký</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<nav class="mainmenu">
    <div class="mainmenu__inner">
        <a href="index.php?group=core&page=hotels">Khách sạn</a>
        <a href="index.php?group=core&page=flights">Vé máy bay</a>
        <a href="index.php?group=core&page=transports">Vé xe khách</a>
        <a href="index.php?group=core&page=transfer">Đưa đón sân bay</a>
        <a href="index.php?group=core&page=rental">Cho thuê xe</a>
        <a href="index.php?group=core&page=xperience">Hoạt động & Vui chơi</a>
        <div class="nav-dropdown">
            <a href="#">More ▼</a>
            <div class="dropdown-menu">
                <a href="index.php?group=core&page=promotion&category=sale">⚡ Chiến Dịch Đặc Biệt</a>
                <a href="index.php?group=core&page=promotion">🎁 Tất cả Khuyến Mãi</a>
                <a href="#">🛡️ Bảo hiểm du lịch</a>
                <a href="#">🎟️ Phiếu quà tặng</a>
            </div>
        </div>
    </div>
</nav>
