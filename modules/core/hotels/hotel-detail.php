<?php
// Get hotel ID from URL
$hotel_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Sample hotel data (in real app, query from database)
$hotels = [
    1 => [
        'id' => 1,
        'name' => 'Muong Thanh Grand Hanoi Hotel',
        'type' => 'Hotel',
        'location' => 'Hoang Mai District, Hanoi',
        'rating' => 4,
        'reviews' => 62,
        'description' => 'Khách sạn 4 sao sang trọng ở trung tâm Hà Nội, gần các địa điểm du lịch nổi tiếng',
        'price' => 2500000,
        'image' => 'https://via.placeholder.com/600x400/ddd/fff?text=Muong+Thanh+Hotel',
        'images' => [
            'https://via.placeholder.com/600x400/ddd/fff?text=Muong+Thanh+Hotel',
            'https://via.placeholder.com/600x400/ccc/fff?text=Room+View+1',
            'https://via.placeholder.com/600x400/bbb/fff?text=Room+View+2',
        ],
        'amenities' => ['WiFi', 'Swimming Pool', 'Restaurant', 'Spa', 'Parking', 'Fitness Center'],
        'rooms' => [
            ['name' => 'Standard Room', 'price' => 2500000, 'size' => '25m²', 'guests' => 2],
            ['name' => 'Deluxe Room', 'price' => 3500000, 'size' => '35m²', 'guests' => 2],
            ['name' => 'Suite', 'price' => 5500000, 'size' => '50m²', 'guests' => 4],
        ]
    ],
    2 => [
        'id' => 2,
        'name' => 'Luxury Hotel Hanoi',
        'type' => 'Hotel',
        'location' => 'Ba Dinh District, Hanoi',
        'rating' => 5,
        'reviews' => 128,
        'description' => 'Khách sạn 5 sao hạng sang với dịch vụ đẳng cấp',
        'price' => 4500000,
        'image' => 'https://via.placeholder.com/600x400/aaa/fff?text=Luxury+Hotel',
    ]
];

$hotel = $hotel_id && isset($hotels[$hotel_id]) ? $hotels[$hotel_id] : $hotels[1];

// Add to recently viewed
?>

<style>
.hotel-detail-wrapper {
  background: #f3f4f6;
  min-height: calc(100vh - 200px);
  padding: 20px;
}

.hotel-detail-container {
  max-width: 1240px;
  margin: 0 auto;
  display: grid;
  grid-template-columns: 350px 1fr;
  gap: 20px;
}

/* Left Sidebar */
.hotel-filters {
  background: #fff;
  border-radius: 12px;
  padding: 20px;
  height: fit-content;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.filter-group {
  margin-bottom: 24px;
  padding-bottom: 20px;
  border-bottom: 1px solid #e2e8f0;
}

.filter-group:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

.filter-title {
  font-size: 14px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 6px;
}

.filter-title::before {
  font-size: 16px;
}

.filter-result {
  font-size: 14px;
  color: #0072c6;
  text-decoration: none;
  cursor: pointer;
  margin-bottom: 8px;
  display: flex;
  align-items: center;
  gap: 8px;
}

.filter-result:hover {
  text-decoration: underline;
}

.filter-checkbox {
  width: 18px;
  height: 18px;
  margin-bottom: 8px;
  cursor: pointer;
  margin-right: 8px;
}

.filter-label {
  font-size: 14px;
  color: #0f172a;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 12px;
}

/* Main Content */
.hotel-main {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

/* Hotel Header */
.hotel-header {
  background: #fff;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.hotel-header-content {
  padding: 24px;
  display: grid;
  grid-template-columns: 400px 1fr;
  gap: 24px;
}

.hotel-gallery {
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.hotel-main-image {
  width: 100%;
  height: 300px;
  border-radius: 12px;
  object-fit: cover;
  cursor: pointer;
}

.hotel-thumb-images {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
}

.hotel-thumb {
  width: 100%;
  height: 80px;
  border-radius: 8px;
  object-fit: cover;
  cursor: pointer;
  border: 2px solid transparent;
  transition: all 0.2s;
}

.hotel-thumb:hover,
.hotel-thumb.active {
  border-color: #0072c6;
}

.hotel-info {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.hotel-name {
  font-size: 28px;
  font-weight: 700;
  color: #0f172a;
  margin: 0;
}

.hotel-type {
  display: inline-block;
  background: #e5f3ff;
  color: #0072c6;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  width: fit-content;
}

.hotel-location {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14px;
  color: #64748b;
}

.hotel-rating {
  display: flex;
  align-items: center;
  gap: 12px;
}

.rating-stars {
  font-size: 18px;
  color: #ff9800;
}

.rating-score {
  display: flex;
  align-items: center;
  gap: 4px;
  font-size: 14px;
}

.rating-score strong {
  color: #0072c6;
  font-weight: 700;
}

.rating-reviews {
  color: #64748b;
}

.hotel-amenities {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.amenity-badge {
  background: #f1f5f9;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  color: #0f172a;
}

.hotel-price {
  padding: 16px;
  background: #f9f3f0;
  border-radius: 10px;
  border-left: 4px solid #ff6600;
}

.price-label {
  font-size: 12px;
  color: #64748b;
  margin-bottom: 4px;
}

.price-amount {
  font-size: 28px;
  color: #ff6600;
  font-weight: 700;
}

.price-unit {
  font-size: 14px;
  color: #64748b;
}

.hotel-description {
  font-size: 14px;
  color: #475569;
  line-height: 1.6;
}

/* Room Selection */
.hotel-rooms {
  background: #fff;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
}

.rooms-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 16px;
}

.room-grid {
  display: grid;
  gap: 16px;
}

.room-card {
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 16px;
  display: grid;
  grid-template-columns: 1fr 1fr auto;
  gap: 16px;
  align-items: center;
  transition: all 0.2s;
}

.room-card:hover {
  border-color: #0072c6;
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.15);
}

.room-info {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.room-name {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
}

.room-details {
  font-size: 13px;
  color: #64748b;
  display: flex;
  gap: 16px;
}

.room-details span {
  display: flex;
  align-items: center;
  gap: 4px;
}

.room-price-section {
  text-align: right;
}

.room-price {
  font-size: 24px;
  font-weight: 700;
  color: #ff6600;
}

.room-price-unit {
  font-size: 12px;
  color: #64748b;
}

.btn-book-room {
  padding: 12px 24px;
  background: #ff6600;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s;
}

.btn-book-room:hover {
  background: #ff5500;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(255, 102, 0, 0.3);
}

@media (max-width: 1024px) {
  .hotel-detail-container {
    grid-template-columns: 1fr;
  }
  
  .hotel-header-content {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .room-card {
    grid-template-columns: 1fr;
  }
  
  .room-price-section {
    text-align: left;
  }
}
</style>

<div class="hotel-detail-wrapper">
  <div class="hotel-detail-container">
    
    <!-- Left Sidebar -->
    <div class="hotel-filters">
      <div class="filter-group">
        <div class="filter-title" style="--icon: '🔍';">Lọc kết quả</div>
        <a href="index.php?group=core&page=hotels" class="filter-result">
          <span style="font-size: 16px;">↺</span> Đặt lại
        </a>
      </div>
      
      <div class="filter-group">
        <div class="filter-title" style="--icon: '⭐';">Loại hình lưu trú</div>
        <label class="filter-label">
          <input type="checkbox" checked class="filter-checkbox" /> Khách sạn
        </label>
        <label class="filter-label">
          <input type="checkbox" class="filter-checkbox" /> Khu nghỉ dưỡng
        </label>
        <label class="filter-label">
          <input type="checkbox" class="filter-checkbox" /> Nhà khách
        </label>
      </div>
    </div>
    
    <!-- Main Content -->
    <div class="hotel-main">
      
      <!-- Hotel Header -->
      <div class="hotel-header">
        <div class="hotel-header-content">
          <!-- Gallery -->
          <div class="hotel-gallery">
            <img src="<?php echo $hotel['image']; ?>" alt="<?php echo htmlspecialchars($hotel['name']); ?>" class="hotel-main-image" />
            <?php if(!empty($hotel['images'])): ?>
            <div class="hotel-thumb-images">
              <?php foreach($hotel['images'] as $img): ?>
              <img src="<?php echo $img; ?>" alt="thumbnail" class="hotel-thumb" />
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
          
          <!-- Info -->
          <div class="hotel-info">
            <div>
              <div class="hotel-type"><?php echo $hotel['type']; ?></div>
              <h1 class="hotel-name"><?php echo htmlspecialchars($hotel['name']); ?></h1>
            </div>
            
            <div class="hotel-location">
              📍 <?php echo htmlspecialchars($hotel['location']); ?>
            </div>
            
            <div class="hotel-rating">
              <div class="rating-stars">
                <?php echo str_repeat('⭐', $hotel['rating']); ?>
              </div>
              <div class="rating-score">
                <strong><?php echo $hotel['rating']; ?>.0</strong>
                <span class="rating-reviews">(<?php echo $hotel['reviews']; ?> đánh giá)</span>
              </div>
            </div>
            
            <?php if(!empty($hotel['amenities'])): ?>
            <div>
              <p style="font-size: 12px; color: #64748b; margin: 0 0 8px; font-weight: 600;">TIỆN NGHI</p>
              <div class="hotel-amenities">
                <?php foreach(array_slice($hotel['amenities'], 0, 5) as $amenity): ?>
                <div class="amenity-badge"><?php echo $amenity; ?></div>
                <?php endforeach; ?>
              </div>
            </div>
            <?php endif; ?>
            
            <div class="hotel-price">
              <div class="price-label">Giá bắt đầu từ</div>
              <div class="price-amount">
                <?php echo number_format($hotel['price']); ?>
                <span class="price-unit"> VND</span>
              </div>
              <div class="price-unit">/đêm</div>
            </div>
            
            <?php if(!empty($hotel['description'])): ?>
            <div class="hotel-description">
              <?php echo htmlspecialchars($hotel['description']); ?>
            </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
      
      <!-- Room Selection -->
      <?php if(!empty($hotel['rooms'])): ?>
      <div class="hotel-rooms">
        <h2 class="rooms-title">Chọn phòng</h2>
        <div class="room-grid">
          <?php foreach($hotel['rooms'] as $room): ?>
          <div class="room-card">
            <div class="room-info">
              <div class="room-name"><?php echo htmlspecialchars($room['name']); ?></div>
              <div class="room-details">
                <span>📐 <?php echo $room['size']; ?></span>
                <span>👥 Tối đa <?php echo $room['guests']; ?> khách</span>
              </div>
            </div>
            <div class="room-price-section">
              <div class="room-price"><?php echo number_format($room['price']); ?></div>
              <div class="room-price-unit">VND/đêm</div>
            </div>
            <button class="btn-book-room">Đặt ngay</button>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endif; ?>
      
    </div>
  </div>
</div>

<script>
// Add to recently viewed when page loads
document.addEventListener('DOMContentLoaded', function() {
  const hotel = {
    id: <?php echo $hotel['id']; ?>,
    name: '<?php echo addslashes($hotel['name']); ?>',
    location: '<?php echo addslashes($hotel['location']); ?>',
    image: '<?php echo $hotel['image']; ?>',
    rating: <?php echo $hotel['rating']; ?>
  };
  addRecentlyViewed(hotel.id, hotel.name, hotel.location, hotel.image, hotel.rating);
});

// Gallery interaction
document.querySelectorAll('.hotel-thumb').forEach(thumb => {
  thumb.addEventListener('click', function() {
    document.querySelectorAll('.hotel-thumb').forEach(t => t.classList.remove('active'));
    this.classList.add('active');
    document.querySelector('.hotel-main-image').src = this.src;
  });
});

// Book room
document.querySelectorAll('.btn-book-room').forEach(btn => {
  btn.addEventListener('click', function() {
    alert('Chức năng đặt phòng sẽ được kích hoạt sớm!');
  });
});
</script>
