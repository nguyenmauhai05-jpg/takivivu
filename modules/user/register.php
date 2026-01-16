<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Nếu đã đăng nhập, redirect về trang chủ
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = isset($_SESSION['register_error']) ? $_SESSION['register_error'] : '';
unset($_SESSION['register_error']);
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
.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.checkbox-group {
    display: flex;
    align-items: start;
    gap: 8px;
    font-size: 13px;
    color: #64748b;
}
.checkbox-group input {
    width: auto;
    margin-top: 2px;
}
.checkbox-group a {
    color: #ff6a00;
    text-decoration: none;
}
</style>

<div class="auth-container">
    <div class="auth-card">
        <h2>Đăng ký</h2>
        <p>Tạo tài khoản để trải nghiệm đặt chỗ dễ dàng hơn.</p>

        <?php if ($error): ?>
            <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form class="auth-form" method="POST" action="index.php?group=user&page=auth&action=register">
            <div class="form-row">
                <div class="form-group">
                    <label>Họ</label>
                    <input type="text" name="first_name" placeholder="Nguyễn" required />
                </div>
                <div class="form-group">
                    <label>Tên</label>
                    <input type="text" name="last_name" placeholder="Văn A" required />
                </div>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="example@gmail.com" required />
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="tel" name="phone" placeholder="0912345678" required />
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password" placeholder="Tối thiểu 6 ký tự" minlength="6" required />
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required />
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" name="terms" id="terms" required />
                    <label for="terms" style="font-size:13px; font-weight:normal; margin:0;">
                        Tôi đồng ý với <a href="#">Điều khoản dịch vụ</a> và <a href="#">Chính sách bảo mật</a>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-submit">Đăng ký</button>
        </form>

        <div class="auth-footer">
            Đã có tài khoản? <a href="index.php?group=user&page=login">Đăng nhập</a>
        </div>
    </div>
</div>
