<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Nếu đã đăng nhập, redirect về trang chủ
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);
?>

<style>
.auth-container {
    max-width: 450px;
    margin: 60px auto;
    padding: 0 20px;
}
.auth-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    padding: 40px;
}
.auth-card h2 {
    margin: 0 0 10px;
    font-size: 28px;
    color: #0f172a;
    text-align: center;
}
.auth-card p {
    margin: 0 0 30px;
    font-size: 14px;
    color: #64748b;
    text-align: center;
}
.auth-form .form-group {
    margin-bottom: 20px;
}
.auth-form label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 8px;
}
.auth-form input {
    width: 100%;
    padding: 12px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 14px;
    background: #f8fafc;
    outline: none;
    transition: all 0.2s;
}
.auth-form input:focus {
    border-color: #ff6a00;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(255, 106, 0, 0.1);
}
.auth-form .error-msg {
    background: #fee;
    color: #c00;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    margin-bottom: 20px;
    border: 1px solid #fcc;
}
.auth-form .btn-submit {
    width: 100%;
    padding: 14px;
    background: #ff6a00;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}
.auth-form .btn-submit:hover {
    background: #e55e00;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(255, 106, 0, 0.3);
}
.auth-footer {
    margin-top: 20px;
    text-align: center;
    font-size: 14px;
    color: #64748b;
}
.auth-footer a {
    color: #ff6a00;
    font-weight: 600;
    text-decoration: none;
}
.auth-footer a:hover {
    text-decoration: underline;
}
.divider {
    display: flex;
    align-items: center;
    margin: 25px 0;
    color: #94a3b8;
    font-size: 13px;
}
.divider::before,
.divider::after {
    content: '';
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}
.divider::before {
    margin-right: 10px;
}
.divider::after {
    margin-left: 10px;
}
.social-login {
    display: grid;
    gap: 10px;
}
.btn-social {
    padding: 12px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.btn-social:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
}
</style>

<div class="auth-container">
    <div class="auth-card">
        <h2>Đăng nhập</h2>
        <p>Chào mừng trở lại! Đăng nhập để tiếp tục đặt chỗ.</p>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="auth-form" method="POST" action="index.php?group=user&page=auth&action=login">
            <div class="form-group">
                <label>Email hoặc số điện thoại</label>
                <input type="text" name="username" placeholder="example@gmail.com" required />
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="Nhập mật khẩu" required />
            </div>

            <button type="submit" class="btn-submit">Đăng nhập</button>
        </form>

        <div class="divider">Hoặc đăng nhập với</div>

        <div class="social-login">
            <button class="btn-social" onclick="alert('Tính năng đang phát triển')">
                <svg width="20" height="20" viewBox="0 0 20 20"><path fill="#4285F4" d="M19.6 10.2c0-.7-.1-1.4-.2-2H10v3.8h5.4c-.2 1.2-1 2.2-2 2.9v2.5h3.2c1.9-1.7 3-4.3 3-7.2z"/><path fill="#34A853" d="M10 20c2.7 0 4.9-.9 6.6-2.4l-3.2-2.5c-.9.6-2 1-3.4 1-2.6 0-4.8-1.8-5.6-4.1H1.1v2.6C2.8 17.9 6.1 20 10 20z"/><path fill="#FBBC04" d="M4.4 12c-.2-.6-.3-1.3-.3-2s.1-1.4.3-2V5.4H1.1C.4 6.8 0 8.4 0 10s.4 3.2 1.1 4.6l3.3-2.6z"/><path fill="#EA4335" d="M10 4c1.5 0 2.8.5 3.8 1.5l2.9-2.9C15 1.1 12.7 0 10 0 6.1 0 2.8 2.1 1.1 5.4l3.3 2.6C5.2 5.8 7.4 4 10 4z"/></svg>
                Google
            </button>
            <button class="btn-social" onclick="alert('Tính năng đang phát triển')">
                <svg width="20" height="20" viewBox="0 0 20 20"><path fill="#1877F2" d="M20 10c0-5.5-4.5-10-10-10S0 4.5 0 10c0 5 3.7 9.1 8.4 9.9v-7H5.9V10h2.5V7.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V10h2.8l-.4 2.9h-2.3v7C16.3 19.1 20 15 20 10z"/></svg>
                Facebook
            </button>
        </div>

        <div class="auth-footer">
            Chưa có tài khoản? <a href="index.php?group=user&page=register">Đăng ký ngay</a>
        </div>
    </div>
</div>
