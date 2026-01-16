<?php
// Tạm thời giả định khách hàng #1 (sau này lấy từ session)
$id_khach_hang = 1; 
$sql = "SELECT * FROM don_hang WHERE id_khach_hang = $id_khach_hang ORDER BY ngay_dat DESC";
$result = mysqli_query($conn, $sql);

echo "<h3>Đơn hàng của tôi (My Booking)</h3>";
if($result && mysqli_num_rows($result) > 0) {
    echo "<table border='1' width='100%' cellpadding='8' style='border-collapse:collapse;'>
            <tr><th>Mã đơn</th><th>Ngày đặt</th><th>Loại</th><th>Số lượng</th><th>Tổng tiền</th><th>Trạng thái</th><th>Thanh toán</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>#" . (int)$row['id_don_hang'] . "</td>
                <td>" . date('d/m/Y H:i', strtotime($row['ngay_dat'])) . "</td>
                <td>" . htmlspecialchars($row['loai_don_hang']) . "</td>
                <td>" . (int)$row['so_luong'] . "</td>
                <td>" . number_format((float)$row['tong_tien']) . " đ</td>
                <td>" . htmlspecialchars($row['trang_thai']) . "</td>
                <td>" . htmlspecialchars($row['phuong_thuc_thanh_toan'] ?? '—') . "</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Bạn chưa có đơn đặt chỗ nào.";
}
?>