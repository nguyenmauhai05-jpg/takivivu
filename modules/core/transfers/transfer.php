<?php
// Lấy danh sách sân bay
$airports = [];
$apq = mysqli_query($conn, "SELECT id_dia_diem, ten_dia_diem FROM dia_diem WHERE loai_dia_diem = 'SAN_BAY' ORDER BY ten_dia_diem");
if ($apq) {
    while ($row = mysqli_fetch_assoc($apq)) {
        $airports[] = $row;
    }
}

// Tham số tìm kiếm
$from_airport = isset($_GET['from_airport']) ? (int)$_GET['from_airport'] : null;
$to_address = isset($_GET['to_address']) ? trim($_GET['to_address']) : '';
$pickup_date = isset($_GET['pickup_date']) ? $_GET['pickup_date'] : '';
$pickup_time = isset($_GET['pickup_time']) ? $_GET['pickup_time'] : '';
$passengers = isset($_GET['passengers']) ? (int)$_GET['passengers'] : 1;
$transfer_type = isset($_GET['transfer_type']) ? $_GET['transfer_type'] : 'one-way';
?>

<style>
.hero-transfer { 
  background: linear-gradient(180deg, rgba(26,94,143,0.7) 0%, rgba(26,94,143,0.8) 100%), url('https://images.unsplash.com/photo-1461896836934-ffe607ba8211?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; 
  color: #fff; 
  padding: 40px 0 60px; 
}
.hero__container { max-width: 1240px; margin: 0 auto; padding: 0 20px; }
.hero__content { display: grid; grid-template-columns: 1fr 2fr; gap: 20px; margin-bottom: 20px; }
.hero__text { color: #fff; }
.hero__text h2 { margin: 0 0 10px; font-size: 28px; }
.hero__text p { margin: 0; color: #e5e7eb; font-size: 14px; }
.hero__banner { background: #fff; border-radius: 12px; overflow: hidden; }
.tlk-search { background: #fff; border-radius: 14px; box-shadow: 0 18px 40px rgba(0,0,0,0.18); padding: 20px; }
.tlk-row { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 12px; }
.field { flex: 1; min-width: 160px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 12px; display: flex; flex-direction: column; gap: 6px; }
.field label { font-size: 12px; color: #475569; font-weight: 600; }
.field input, .field select { border: none; background: transparent; width: 100%; outline: none; font-size: 14px; color: #0f172a; }
.field.half { flex: 0.5; }
.tlk-ctl { display: flex; align-items: flex-end; gap: 12px; }
.btn.search { background: #ff6a00; color: #fff; padding: 10px 18px; font-size: 14px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; }
.banner-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px; margin: 20px 0; }
.promo-card { border-radius: 12px; overflow: hidden; cursor: pointer; transition: transform .2s; background: #fff; border: 1px solid #e6e6e6; }
.promo-card:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.promo-card img { width: 100%; height: 140px; object-fit: cover; }
.promo-card-text { padding: 10px; }
.section-title { font-size: 18px; font-weight: 700; margin: 20px 0 12px; color: #0f172a; }
.transfer-item { border: 1px solid #e6e6e6; border-radius: 10px; padding: 14px; background: #fff; display: grid; grid-template-columns: 100px 1fr auto; gap: 12px; align-items: center; }
.transfer-item img { width: 100px; height: 70px; border-radius: 8px; object-fit: cover; }
.transfer-info h4 { margin: 0; color: #0f172a; font-size: 14px; }
.transfer-info p { margin: 4px 0 0; font-size: 12px; color: #666; }
.transfer-price { color: #d93025; font-weight: 700; font-size: 16px; }
</style>

<section class="hero-transfer">
  <div class="hero__container">
    <div class="hero__content">
      <div class="hero__text">
        <h2>Đặt dịch vụ đưa đón sân bay</h2>
        <p>Xe riêng, an toàn và giá rõ ràng. Không tính phí quanh co hay thêm khoảng cách.</p>
      </div>
      <div class="hero__banner">
        <img src="https://via.placeholder.com/400x150/ff6a00/ffffff?text=Airport+Transfer" alt="banner" style="width:100%; height:150px; object-fit:cover;" />
      </div>
    </div>

    <div class="tlk-search">
      <form method="get" action="index.php">
        <input type="hidden" name="group" value="core" />
        <input type="hidden" name="page" value="transfer" />
        
        <div class="tlk-row">
          <div class="field" style="flex: 2;">
            <label>Từ sân bay</label>
            <select name="from_airport" required>
              <option value="">Chọn sân bay</option>
              <?php foreach ($airports as $ap): ?>
                <option value="<?php echo $ap['id_dia_diem']; ?>" <?php echo ($from_airport==$ap['id_dia_diem']?'selected':''); ?>>
                  <?php echo htmlspecialchars($ap['ten_dia_diem']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="field" style="flex: 2;">
            <label>Đến địa chỉ</label>
            <input type="text" name="to_address" placeholder="Địa chỉ khách sạn, nhà riêng..." value="<?php echo htmlspecialchars($to_address); ?>" />
          </div>
        </div>

        <div class="tlk-row">
          <div class="field">
            <label>Ngày đón</label>
            <input type="date" name="pickup_date" value="<?php echo htmlspecialchars($pickup_date); ?>" required />
          </div>
          <div class="field">
            <label>Giờ đón</label>
            <input type="time" name="pickup_time" value="<?php echo htmlspecialchars($pickup_time); ?>" required />
          </div>
          <div class="field">
            <label>Số hành khách</label>
            <input type="number" min="1" name="passengers" value="<?php echo $passengers; ?>" />
          </div>
          <div class="tlk-ctl">
            <button class="btn search" type="submit">Tìm xe</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</section>

<div style="max-width:1240px; margin:0 auto; padding:0 20px;">
  <div class="section-title">🏆 Ưu đãi hôm nay</div>
  
  <div class="banner-row">
    <div class="promo-card">
      <img src="https://via.placeholder.com/300x150/ff6a00/ffffff?text=SaleFest+2026" alt="SaleFest" />
      <div class="promo-card-text">
        <strong>SaleFest 2026</strong>
        <p style="margin:4px 0 0; font-size:12px; color:#666;">Giảm đến 40%</p>
      </div>
    </div>
    <div class="promo-card">
      <img src="https://via.placeholder.com/300x150/ff6a00/ffffff?text=Flash+Sale" alt="Flash" />
      <div class="promo-card-text">
        <strong>Flash Sale</strong>
        <p style="margin:4px 0 0; font-size:12px; color:#666;">Lúc 12h & 18h</p>
      </div>
    </div>
    <div class="promo-card">
      <img src="https://via.placeholder.com/300x150/ff6a00/ffffff?text=Uu+dai" alt="Offer" />
      <div class="promo-card-text">
        <strong>Ưu đãi hôm nay</strong>
        <p style="margin:4px 0 0; font-size:12px; color:#666;">Từ 199.000 VND</p>
      </div>
    </div>
  </div>

  <?php if ($from_airport && $to_address && $pickup_date): ?>
    <div class="section-title">🚗 Xe khả dụng</div>
    <div style="display:grid; gap:10px;">
      <div class="transfer-item">
        <img src="https://via.placeholder.com/100x70/ccc/fff?text=Sedan" alt="car" />
        <div class="transfer-info">
          <h4>Sedan tiêu chuẩn</h4>
          <p>Tối đa 3 hành khách, 2 vali</p>
          <p>⏱️ Đón trong 10-15 phút</p>
        </div>
        <div style="text-align:right;">
          <div class="transfer-price">245.000 VND</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>

      <div class="transfer-item">
        <img src="https://via.placeholder.com/100x70/ccc/fff?text=SUV" alt="car" />
        <div class="transfer-info">
          <h4>SUV cao cấp</h4>
          <p>Tối đa 5 hành khách, 3 vali</p>
          <p>⏱️ Đón trong 10-15 phút</p>
        </div>
        <div style="text-align:right;">
          <div class="transfer-price">395.000 VND</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>

      <div class="transfer-item">
        <img src="https://via.placeholder.com/100x70/ccc/fff?text=Van" alt="car" />
        <div class="transfer-info">
          <h4>Van 7 chỗ</h4>
          <p>Tối đa 7 hành khách, 5 vali</p>
          <p>⏱️ Đón trong 15-20 phút</p>
        </div>
        <div style="text-align:right;">
          <div class="transfer-price">545.000 VND</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div style="background:#f5f5f5; padding:30px; border-radius:12px; text-align:center; margin-top:20px;">
      <h3 style="margin:0 0 10px;">Hãy điền thông tin để tìm xe</h3>
      <p style="margin:0; color:#666;">Chọn sân bay, địa chỉ đến, ngày và giờ để xem danh sách xe có sẵn</p>
    </div>
  <?php endif; ?>
</div>
