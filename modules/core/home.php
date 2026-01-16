<section class="hero">
  <div class="hero__inner">
    <h1 class="hero-title">App du lịch hàng đầu, một chạm đi bất cứ đâu</h1>
    
    <div class="hero__tabs">
      <a href="#" class="tab-pill" data-service="hotels">🏨 Khách sạn</a>
      <a href="#" class="tab-pill active" data-service="flights">✈︎ Vé máy bay</a>
      <a href="#" class="tab-pill" data-service="transports">🚌 Vé xe khách</a>
      <a href="#" class="tab-pill" data-service="transfer">🚕 Đưa đón sân bay</a>
      <a href="#" class="tab-pill" data-service="rental">🚗 Cho thuê xe</a>
      <a href="#" class="tab-pill" data-service="xperience">☸︎ Hoạt động & Vui chơi</a>
      <a href="#" class="tab-pill" id="moreTab">☰ Khác</a>
    </div>
    
    <form action="index.php" method="GET" id="searchForm" class="search-card">
      <input type="hidden" name="group" value="core" />
      <input type="hidden" name="page" id="servicePage" value="flights" />
      
      <div id="dynamicForm">
        <!-- Form sẽ được cập nhật bằng JavaScript -->
      </div>
    </form>
  </div>
</section>

<!-- Modal Sản phẩm khác -->
<div id="moreModal" class="more-modal">
  <div class="more-modal-content">
    <div class="more-modal-header">
      <h2>Sản phẩm khác</h2>
      <button class="close-modal" onclick="closeMoreModal()">&times;</button>
    </div>
    <div class="more-modal-body">
      <!-- Bảo hiểm du lịch -->
      <div class="more-section">
        <a href="index.php?group=core&page=insurance" class="more-single-item">
          <span class="more-icon">🛡️</span>
          <span class="more-text">bảo hiểm du lịch</span>
        </a>
      </div>
      
      <!-- Các hoạt động để thử -->
      <div class="more-section">
        <h3 class="more-section-title">Các hoạt động để thử</h3>
        <div class="more-grid">
          <a href="index.php?group=core&page=xperience&category=spa" class="more-grid-item">
            <span class="more-icon">💆</span>
            <span class="more-text">Làm đẹp & Spa</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=playground" class="more-grid-item">
            <span class="more-icon">🎪</span>
            <span class="more-text">Sân chơi</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=education" class="more-grid-item">
            <span class="more-icon">🎓</span>
            <span class="more-text">Lớp học & Hội thả</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=events" class="more-grid-item">
            <span class="more-icon">🎫</span>
            <span class="more-text">Events</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=attraction" class="more-grid-item">
            <span class="more-icon">🏛️</span>
            <span class="more-text">Điểm tham quan</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=tour" class="more-grid-item">
            <span class="more-icon">🗺️</span>
            <span class="more-text">Tour</span>
          </a>
          <a href="index.php?group=core&page=xperience&category=cruise" class="more-grid-item">
            <span class="more-icon">🚢</span>
            <span class="more-text">Du thuyền</span>
          </a>
        </div>
      </div>
      
      <!-- Khác -->
      <div class="more-section">
        <h3 class="more-section-title">Khác</h3>
        <div class="more-grid" style="grid-template-columns: repeat(2, 1fr);">
          <a href="index.php?group=core&page=giftcard" class="more-grid-item">
            <span class="more-icon">🎁</span>
            <span class="more-text">Phiếu quà tặng</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const tabs = document.querySelectorAll('.tab-pill');
  const servicePage = document.getElementById('servicePage');
  const dynamicForm = document.getElementById('dynamicForm');
  const moreTab = document.getElementById('moreTab');
  const moreModal = document.getElementById('moreModal');
  
  // Load initial form
  updateFormFields('flights');
  
  // Handle More tab separately
  moreTab.addEventListener('click', function(e) {
    e.preventDefault();
    moreModal.classList.add('show');
  });
  
  tabs.forEach(tab => {
    // Skip moreTab as it's handled separately
    if (tab.id === 'moreTab') return;
    
    tab.addEventListener('click', function(e) {
      e.preventDefault();
      tabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      
      const service = this.getAttribute('data-service');
      servicePage.value = service;
      updateFormFields(service);
    });
  });
  
  function updateFormFields(service) {
    if (service === 'hotels') {
      dynamicForm.innerHTML = `
        <div class="sub-tabs">
          <button type="button" class="sub-tab active">Tất cả</button>
          <button type="button" class="sub-tab">🏨 Khách sạn</button>
          <button type="button" class="sub-tab">🏡 Biệt thự</button>
          <button type="button" class="sub-tab">🏢 Căn hộ</button>
        </div>
        <div style="margin-bottom: 12px;">
          <label style="color: #bbcadf; font-size: 13px; font-weight: 600; display: block; margin-bottom: 8px;">Thành phố, địa điểm hoặc tên khách sạn:</label>
        </div>
        <div class="search-row">
          <div class="field" style="flex:2;">
            <span style="font-size: 20px; margin-right: 8px;">📍</span>
            <input type="text" name="search" placeholder="Thành phố, khách sạn, điểm đến" required />
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày nhận phòng và trả phòng</label>
              <input type="text" name="dates" placeholder="12 thg 1 2026 - 13 thg 1 2026" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">👥</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Khách và Phòng</label>
              <input type="text" name="guests" placeholder="2 người lớn, 0 Trẻ em, 1 phòng" required />
            </div>
          </div>
          <div class="search-actions">
            <button class="btn search" type="submit">🔍</button>
          </div>
        </div>
      `;
    } else if (service === 'flights') {
      dynamicForm.innerHTML = `
        <div class="form-header">
          <button type="button" class="form-option active" data-trip="oneway">Một chiều / Khứ hồi</button>
          <button type="button" class="form-option" data-trip="multi">Nhiều thành phố</button>
        </div>
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
          <label style="color: #475569; font-size: 13px; font-weight: 600;">Từ</label>
          <span style="flex: 1;"></span>
          <label style="color: #475569; font-size: 13px; font-weight: 600;">Đến</label>
        </div>
        <div class="search-row" style="align-items: stretch;">
          <div class="field" style="flex: 1;">
            <span style="font-size: 20px; margin-right: 8px;">✈️</span>
            <input type="text" name="from" placeholder="TP HCM (SGN)" required />
          </div>
          <button type="button" class="swap-btn" style="align-self: center;">🔄</button>
          <div class="field" style="flex: 1;">
            <span style="font-size: 20px; margin-right: 8px;">🛬</span>
            <input type="text" name="to" placeholder="Bangkok (BKKA)" required />
          </div>
          <div class="field" style="flex: 1;">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày khởi hành</label>
              <input type="date" name="depart" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
            </div>
          </div>
          <div class="field" style="flex: 1;">
            <label style="display: flex; align-items: center; gap: 6px; font-size: 13px;">
              <input type="checkbox" name="roundtrip" value="1" checked /> Khứ hồi
            </label>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b; display: block;">Ngày về</label>
              <input type="date" name="return" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">👤</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Hành khách</label>
              <input type="text" name="passengers" placeholder="1 Người lớn, 0 Trẻ em, 0 Em bé" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">💺</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Hạng ghế</label>
              <select name="cabin" required>
                <option value="economy">Phổ thông</option>
                <option value="business">Thương gia</option>
                <option value="first">Hạng nhất</option>
              </select>
            </div>
          </div>
          <div class="search-actions">
            <button class="btn search" type="submit">🔍</button>
          </div>
        </div>
        <div class="search-options">
          <button type="button" class="search-option-btn">🔍 Khám phá ý tưởng chuyến bay</button>
          <button type="button" class="search-option-btn">🔔 Cảnh báo giá</button>
        </div>
      `;
    } else if (service === 'transports') {
      dynamicForm.innerHTML = `
        <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
          <label style="color: #475569; font-size: 13px; font-weight: 600;">Từ</label>
          <span style="flex: 1;"></span>
          <label style="color: #475569; font-size: 13px; font-weight: 600;">Đến</label>
        </div>
        <div class="search-row">
          <div class="field" style="flex: 1;">
            <span style="font-size: 20px; margin-right: 8px;">🚌</span>
            <input type="text" name="from" placeholder="Ho Chi Minh City" required />
          </div>
          <button type="button" class="swap-btn">🔄</button>
          <div class="field" style="flex: 1;">
            <span style="font-size: 20px; margin-right: 8px;">📍</span>
            <input type="text" name="to" placeholder="Da Lat" required />
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày khởi hành</label>
              <input type="date" name="depart" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
            </div>
          </div>
          <div class="field" style="max-width: 180px;">
            <label style="display: flex; align-items: center; gap: 6px; font-size: 13px;">
              <input type="checkbox" name="roundtrip" value="1" /> Khứ hồi
            </label>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày về</label>
              <input type="date" name="return" />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">🪑</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Số ghế</label>
              <input type="number" name="seats" value="1" min="1" required />
            </div>
          </div>
          <div class="search-actions">
            <button class="btn search" type="submit">🔍</button>
          </div>
        </div>
      `;
    } else if (service === 'transfer') {
      dynamicForm.innerHTML = `
        <div style="margin-bottom: 12px;">
          <label style="color: #475569; font-size: 13px; font-weight: 600; display: block;">Từ sân bay</label>
        </div>
        <div class="search-row">
          <div class="field" style="flex: 2;">
            <span style="font-size: 20px; margin-right: 8px;">✈️</span>
            <input type="text" name="airport" placeholder="Ví dụ Sân bay quốc tế Narita" required />
          </div>
          <button type="button" class="swap-btn">🔄</button>
          <div class="field" style="flex: 2;">
            <span style="font-size: 20px; margin-right: 8px;">📍</span>
            <input type="text" name="location" placeholder="Ví dụ Trung tâm mua sắm AEON Narita" required />
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày đón</label>
              <input type="date" name="pickup_date" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">🕐</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Giờ đón</label>
              <input type="time" name="pickup_time" value="05:05" required />
            </div>
          </div>
          <div class="search-actions">
            <button class="btn search" type="submit">🔍</button>
          </div>
        </div>
      `;
    } else if (service === 'rental') {
      dynamicForm.innerHTML = `
        <div class="form-header">
          <button type="button" class="form-option active">🚗 Tự lái</button>
          <button type="button" class="form-option">👨‍✈️ Có tài xế</button>
        </div>
        <div style="margin-bottom: 12px;">
          <label style="color: #475569; font-size: 13px; font-weight: 600; display: block;">Địa điểm thuê xe của bạn</label>
        </div>
        <div class="search-row">
          <div class="field" style="flex: 2;">
            <span style="font-size: 20px; margin-right: 8px;">📍</span>
            <input type="text" name="location" placeholder="Điền thành phố, sân bay" required />
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày bắt đầu</label>
              <input type="date" name="start_date" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">🕐</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Giờ bắt đầu</label>
              <input type="time" name="start_time" value="09:00" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">📅</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Ngày kết thúc</label>
              <input type="date" name="end_date" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required />
            </div>
          </div>
          <div class="field">
            <span style="font-size: 20px; margin-right: 8px;">🕐</span>
            <div style="flex: 1;">
              <label style="font-size: 12px; color: #64748b;">Giờ kết thúc</label>
              <input type="time" name="end_time" value="09:00" required />
            </div>
          </div>
          <div class="search-actions">
            <button class="btn search" type="submit">🔍</button>
          </div>
        </div>
      `;
    } else if (service === 'xperience') {
      dynamicForm.innerHTML = `
        <div style="text-align: center; margin-bottom: 16px; position: relative;">
          <input type="text" name="search" placeholder="Bạn có ý tưởng gì cho chuyến đi tiếp theo không?" 
                 style="width: 100%; padding: 14px 50px 14px 16px; border-radius: 10px; border: 1px solid #e2e8f0; font-size: 15px; color: #0f172a;" />
          <button class="btn search" type="submit" style="position: absolute; right: 4px; top: 50%; transform: translateY(-50%); padding: 10px 20px;">🔍</button>
        </div>
        <p class="search-subtitle">Hoặc chọn một danh mục để mở khóa trải nghiệm tiếp theo của bạn</p>
        <div class="category-grid">
          <button type="button" class="category-btn" onclick="searchCategory('attraction')">🏛️ Điểm tham quan</button>
          <button type="button" class="category-btn" onclick="searchCategory('spa')">🧖 Spa & Thư giãn</button>
          <button type="button" class="category-btn" onclick="searchCategory('tour')">🗺️ Tour</button>
          <button type="button" class="category-btn" onclick="searchCategory('sport')">⚽ Thể thao giải trí</button>
          <button type="button" class="category-btn" onclick="searchCategory('entertainment')">🎭 Trò chơi & Hoạt động</button>
          <button type="button" class="category-btn" onclick="searchCategory('transport')">🚌 Phương tiện di chuyển</button>
          <button type="button" class="category-btn" onclick="searchCategory('essentials')">🎒 Cần thiết cho du lịch</button>
          <button type="button" class="category-btn" onclick="searchCategory('culinary')">🍜 Trải nghiệm ẩm thực</button>
        </div>
        <div style="text-align: center; margin-top: 16px;">
          <button type="button" class="search-option-btn" style="background: rgba(255,255,255,0.2); color: #fff; padding: 10px 20px; border-radius: 20px;">
            📍 Tôi vẫn chưa biết đi đâu →
          </button>
        </div>
      `;
    }
    
    // Add event listeners for sub-options
    const formOptions = dynamicForm.querySelectorAll('.form-option');
    formOptions.forEach(opt => {
      opt.addEventListener('click', function() {
        formOptions.forEach(o => o.classList.remove('active'));
        this.classList.add('active');
      });
    });
    
    const subTabs = dynamicForm.querySelectorAll('.sub-tab');
    subTabs.forEach(tab => {
      tab.addEventListener('click', function() {
        subTabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');
      });
    });
  }
  
  window.searchCategory = function(category) {
    window.location.href = 'index.php?group=core&page=xperience&category=' + category;
  };
  
  window.closeMoreModal = function() {
    document.getElementById('moreModal').classList.remove('show');
  };
  
  // Close modal when clicking outside
  window.onclick = function(event) {
    const modal = document.getElementById('moreModal');
    if (event.target === modal) {
      modal.classList.remove('show');
    }
  };
});
</script>
          </div>
        </div>
        <div class="field">
          <div>
            <label>Loại hoạt động</label>
            <select name="category">
              <option value="">-- Tất cả --</option>
              <option value="adventure">Phiêu lưu</option>
              <option value="culture">Văn hóa</option>
              <option value="food">Ẩm thực</option>
              <option value="nature">Thiên nhiên</option>
            </select>
          </div>
        </div>
        <div class="search-actions">
          <button class="btn search" type="submit">Tìm kiếm</button>
        </div>
   
 
</script>

<section class="section">
  <h3>Gợi ý nổi bật</h3>
  <div class="grid">
    <div class="card">Deal khách sạn hấp dẫn</div>
    <div class="card">Vé máy bay giá tốt</div>
    <div class="card">Xperience cuối tuần</div>
    <div class="card">Đưa đón sân bay tiện lợi</div>
  </div>
</section>
