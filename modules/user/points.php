<?php
$sql = "SELECT diem_thuong FROM khach_hang WHERE id_khach_hang = 1";
$res = mysqli_fetch_assoc(mysqli_query($conn, $sql));
?>
<h3>💎 Takivivu Points</h3>
<div style="text-align:center; padding:30px; border:2px dashed #0194f3;">
    <p>Số điểm hiện tại của bạn:</p>
    <h1 style="color:#0194f3; font-size:48px;"><?php echo $res['diem_thuong'] ?? 0; ?></h1>
    <p>Sử dụng điểm để đổi mã giảm giá hoặc thanh toán hóa đơn.</p>
    <button style="background:#ff5e1f; color:white; border:none; padding:10px 20px; border-radius:20px;">Đổi quà ngay</button>
</div>