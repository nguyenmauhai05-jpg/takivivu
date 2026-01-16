<?php
// Giả định đang lấy thông tin id_khach_hang = 1
$sql = "SELECT * FROM khach_hang WHERE id_khach_hang = 1";
$res = mysqli_fetch_assoc(mysqli_query($conn, $sql));
?>
<h3>👤 Hồ sơ của tôi</h3>
<div style="line-height:2">
    <b>Họ tên:</b> <?php echo $res['ho_ten'] ?? 'Chưa cập nhật'; ?><br>
    <b>Số điện thoại:</b> <?php echo $res['so_dien_thoai'] ?? 'Chưa cập nhật'; ?><br>
    <b>Điểm thưởng:</b> <span style="color:blue"><?php echo $res['diem_thuong'] ?? 0; ?> điểm</span>
</div>