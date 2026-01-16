<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Xử lý đăng nhập
if ($action === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($password)) {
        $_SESSION['login_error'] = 'Vui lòng điền đầy đủ thông tin';
        header('Location: index.php?group=user&page=login');
        exit;
    }
    
    // Tìm user theo email hoặc phone
    $stmt = mysqli_prepare($conn, "SELECT id_user, email, phone, mat_khau, ho_ten FROM users WHERE email = ? OR phone = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $username);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        // Kiểm tra mật khẩu
        if (password_verify($password, $row['mat_khau'])) {
            // Đăng nhập thành công
            $_SESSION['user_id'] = $row['id_user'];
            $_SESSION['user_email'] = $row['email'];
            $_SESSION['user_name'] = $row['ho_ten'];
            
            // Cập nhật last_login
            mysqli_query($conn, "UPDATE users SET updated_at = NOW() WHERE id_user = " . $row['id_user']);
            
            header('Location: index.php');
            exit;
        } else {
            $_SESSION['login_error'] = 'Mật khẩu không chính xác';
        }
    } else {
        $_SESSION['login_error'] = 'Tài khoản không tồn tại';
    }
    
    header('Location: index.php?group=user&page=login');
    exit;
}

// Xử lý đăng ký
if ($action === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate
    if (empty($first_name) || empty($last_name) || empty($email) || empty($phone) || empty($password)) {
        $_SESSION['register_error'] = 'Vui lòng điền đầy đủ thông tin';
        header('Location: index.php?group=user&page=register');
        exit;
    }
    
    if ($password !== $confirm_password) {
        $_SESSION['register_error'] = 'Mật khẩu xác nhận không khớp';
        header('Location: index.php?group=user&page=register');
        exit;
    }
    
    if (strlen($password) < 6) {
        $_SESSION['register_error'] = 'Mật khẩu phải có ít nhất 6 ký tự';
        header('Location: index.php?group=user&page=register');
        exit;
    }
    
    // Kiểm tra email đã tồn tại
    $check = mysqli_query($conn, "SELECT id_user FROM users WHERE email = '" . mysqli_real_escape_string($conn, $email) . "'");
    if (mysqli_num_rows($check) > 0) {
        $_SESSION['register_error'] = 'Email đã được sử dụng';
        header('Location: index.php?group=user&page=register');
        exit;
    }
    
    // Kiểm tra phone đã tồn tại
    $check2 = mysqli_query($conn, "SELECT id_user FROM users WHERE phone = '" . mysqli_real_escape_string($conn, $phone) . "'");
    if (mysqli_num_rows($check2) > 0) {
        $_SESSION['register_error'] = 'Số điện thoại đã được sử dụng';
        header('Location: index.php?group=user&page=register');
        exit;
    }
    
    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $full_name = $first_name . ' ' . $last_name;
    
    // Insert user
    $stmt = mysqli_prepare($conn, "INSERT INTO users (email, phone, mat_khau, ho_ten, trang_thai, created_at) VALUES (?, ?, ?, ?, 'active', NOW())");
    mysqli_stmt_bind_param($stmt, "ssss", $email, $phone, $hashed_password, $full_name);
    
    if (mysqli_stmt_execute($stmt)) {
        $user_id = mysqli_insert_id($conn);
        
        // Tự động đăng nhập
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $full_name;
        
        header('Location: index.php');
        exit;
    } else {
        $_SESSION['register_error'] = 'Đăng ký thất bại. Vui lòng thử lại';
        header('Location: index.php?group=user&page=register');
        exit;
    }
}

// Xử lý đăng xuất
if ($action === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Redirect về trang chủ nếu không có action
header('Location: index.php');
exit;
?>
