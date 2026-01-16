<?php
// Stub Payment UI: select method + apply coupon
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = $_POST['method'] ?? '';
    $coupon = $_POST['coupon'] ?? '';
    echo "<div>Thanh toán với phương thức: " . htmlspecialchars($method) . "; mã: " . htmlspecialchars($coupon) . " (chưa kết nối gateway).</div>";
}
?>
<div class="card">
  <h3>Thanh toán</h3>
  <form method="post">
    <div>
      <label>Phương thức</label>
      <select name="method" required>
        <option value="card">Thẻ</option>
        <option value="wallet">Ví điện tử</option>
        <option value="bank">Chuyển khoản</option>
      </select>
    </div>
    <div>
      <label>Mã giảm giá</label>
      <input name="coupon" placeholder="Nhập mã" />
    </div>
    <button class="btn primary" type="submit">Thanh toán</button>
  </form>
</div>
