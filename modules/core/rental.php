<?php
// Tham số tìm kiếm
$pickup_location = isset($_GET['pickup_location']) ? trim($_GET['pickup_location']) : '';
$dropoff_location = isset($_GET['dropoff_location']) ? trim($_GET['dropoff_location']) : '';
$pickup_date = isset($_GET['pickup_date']) ? $_GET['pickup_date'] : '';
$pickup_time = isset($_GET['pickup_time']) ? $_GET['pickup_time'] : '';
$dropoff_date = isset($_GET['dropoff_date']) ? $_GET['dropoff_date'] : '';
$dropoff_time = isset($_GET['dropoff_time']) ? $_GET['dropoff_time'] : '';
$driver_type = isset($_GET['driver_type']) ? $_GET['driver_type'] : 'self'; // 'self' hoặc 'with-driver'
?>

<style>
.hero-rental { 
  background: linear-gradient(180deg, rgba(26,94,143,0.7) 0%, rgba(26,94,143,0.8) 100%), url('https://images.unsplash.com/photo-1552820728-8ac41f1ce891?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat; 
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
.toggle-group { display: flex; gap: 10px; margin-bottom: 12px; }
.toggle-btn { flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 10px; background: #f8fafc; cursor: pointer; font-size: 14px; font-weight: 600; text-align: center; transition: all 0.2s; }
.toggle-btn.active { background: #ff6a00; color: #fff; border-color: #ff6a00; }
.tlk-ctl { display: flex; align-items: flex-end; gap: 12px; }
.btn.search { background: #ff6a00; color: #fff; padding: 10px 18px; font-size: 14px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; }
.banner-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px; margin: 20px 0; }
.promo-card { border-radius: 12px; overflow: hidden; cursor: pointer; transition: transform .2s; background: #fff; border: 1px solid #e6e6e6; }
.promo-card:hover { transform: scale(1.02); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
.promo-card img { width: 100%; height: 140px; object-fit: cover; }
.promo-card-text { padding: 10px; }
.section-title { font-size: 18px; font-weight: 700; margin: 20px 0 12px; color: #0f172a; }
.rental-item { border: 1px solid #e6e6e6; border-radius: 10px; padding: 14px; background: #fff; display: grid; grid-template-columns: 120px 1fr auto; gap: 12px; align-items: center; }
.rental-item img { width: 120px; height: 80px; border-radius: 8px; object-fit: cover; }
.rental-info h4 { margin: 0; color: #0f172a; font-size: 14px; }
.rental-info p { margin: 4px 0 0; font-size: 12px; color: #666; }
.rental-price { color: #d93025; font-weight: 700; font-size: 16px; }
</style>

<section class="hero-rental">
  <div class="hero__container">
    <div class="hero__content">
      <div class="hero__text">
        <h2>Cho thuê xe giá rẻ</h2>
        <p>Hàng ngàn lựa chọn xe từ các hãng cho thuê hàng đầu với giá tốt nhất.</p>
      </div>
      <div class="hero__banner">
        <img src="https://via.placeholder.com/400x150/ff6a00/ffffff?text=Car+Rental" alt="banner" style="width:100%; height:150px; object-fit:cover;" />
      </div>
    </div>

    <div class="tlk-search">
      <form method="get" action="index.php">
        <input type="hidden" name="group" value="core" />
        <input type="hidden" name="page" value="rental" />
        
        <div style="margin-bottom:12px;">
          <label style="font-size:12px; color:#475569; font-weight:600; display:block; margin-bottom:8px;">Loại tài xế</label>
          <div class="toggle-group">
            <button type="button" class="toggle-btn <?php echo ($driver_type === 'self' ? 'active' : ''); ?>" 
                    onclick="document.querySelector('input[name=driver_type]').value='self'; this.classList.add('active'); document.querySelector('.toggle-group .toggle-btn:not(.active)').classList.remove('active');">
              🚗 Tự lái
            </button>
            <button type="button" class="toggle-btn <?php echo ($driver_type === 'with-driver' ? 'active' : ''); ?>" 
                    onclick="document.querySelector('input[name=driver_type]').value='with-driver'; this.classList.add('active'); document.querySelector('.toggle-group .toggle-btn.active:not(this)').classList.remove('active');">
              👨‍💼 Có tài xế
            </button>
          </div>
          <input type="hidden" name="driver_type" value="<?php echo htmlspecialchars($driver_type); ?>" />
        </div>

        <div class="tlk-row">
          <div class="field" style="flex: 1.5;">
            <label>Nhận xe tại</label>
            <input type="text" name="pickup_location" placeholder="Thành phố, sân bay, ga..." value="<?php echo htmlspecialchars($pickup_location); ?>" required />
          </div>
          <div class="field" style="flex: 1.5;">
            <label>Trả xe tại</label>
            <input type="text" name="dropoff_location" placeholder="Thành phố, sân bay, ga..." value="<?php echo htmlspecialchars($dropoff_location); ?>" />
          </div>
        </div>

        <div class="tlk-row">
          <div class="field">
            <label>Ngày nhận</label>
            <input type="date" name="pickup_date" value="<?php echo htmlspecialchars($pickup_date); ?>" required />
          </div>
          <div class="field">
            <label>Giờ nhận</label>
            <input type="time" name="pickup_time" value="<?php echo htmlspecialchars($pickup_time); ?>" required />
          </div>
          <div class="field">
            <label>Ngày trả</label>
            <input type="date" name="dropoff_date" value="<?php echo htmlspecialchars($dropoff_date); ?>" required />
          </div>
          <div class="field">
            <label>Giờ trả</label>
            <input type="time" name="dropoff_time" value="<?php echo htmlspecialchars($dropoff_time); ?>" required />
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
        <p style="margin:4px 0 0; font-size:12px; color:#666;">Giảm đến 45%</p>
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
        <p style="margin:4px 0 0; font-size:12px; color:#666;">Từ 299.000 VND/ngày</p>
      </div>
    </div>
  </div>

  <?php if ($pickup_location && $pickup_date): ?>
    <div class="section-title">🚙 Xe có sẵn</div>
    <div style="display:grid; gap:10px;">
      <div class="rental-item">
        <img src="https://via.placeholder.com/120x80/ccc/fff?text=Economy" alt="car" />
        <div class="rental-info">
          <h4>Hyundai i10 hoặc tương đương</h4>
          <p><?php echo ($driver_type === 'self' ? 'Tự lái' : 'Có tài xế'); ?> • 4 ghế • Điều hòa</p>
          <p>✅ Đầy đủ bảo hiểm • Không giới hạn km</p>
        </div>
        <div style="text-align:right;">
          <div class="rental-price"><?php echo ($driver_type === 'self' ? '299.000' : '650.000'); ?> VND/ngày</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>

      <div class="rental-item">
        <img src="https://via.placeholder.com/120x80/ccc/fff?text=Comfort" alt="car" />
        <div class="rental-info">
          <h4>Toyota Camry hoặc tương đương</h4>
          <p><?php echo ($driver_type === 'self' ? 'Tự lái' : 'Có tài xế'); ?> • 5 ghế • Điều hòa tự động</p>
          <p>✅ Đầy đủ bảo hiểm • Không giới hạn km</p>
        </div>
        <div style="text-align:right;">
          <div class="rental-price"><?php echo ($driver_type === 'self' ? '599.000' : '1.050.000'); ?> VND/ngày</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>

      <div class="rental-item">
        <img src="https://via.placeholder.com/120x80/ccc/fff?text=Premium" alt="car" />
        <div class="rental-info">
          <h4>Toyota Vios hoặc tương đương</h4>
          <p><?php echo ($driver_type === 'self' ? 'Tự lái' : 'Có tài xế'); ?> • 7 ghế • Điều hòa tự động</p>
          <p>✅ Đầy đủ bảo hiểm • Không giới hạn km</p>
        </div>
        <div style="text-align:right;">
          <div class="rental-price"><?php echo ($driver_type === 'self' ? '799.000' : '1.450.000'); ?> VND/ngày</div>
          <button class="btn search" style="margin-top:8px;">Chọn</button>
        </div>
      </div>
    </div>
  <?php else: ?>
    <div style="background:#f5f5f5; padding:30px; border-radius:12px; text-align:center; margin-top:20px;">
      <h3 style="margin:0 0 10px;">Hãy tìm xe cho mình</h3>
      <p style="margin:0; color:#666;">Chọn địa điểm nhận xe, ngày, giờ và loại tài xế để xem danh sách xe</p>
    </div>
  <?php endif; ?>
</div>
