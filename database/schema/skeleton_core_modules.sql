-- Core skeleton for Takivivu platform (users, auth, payment, flights, hotels, ancillary)
USE `takivivu`;

-- Users & Auth
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) UNIQUE,
  phone VARCHAR(30) UNIQUE,
  password_hash VARCHAR(255),
  full_name VARCHAR(120),
  role ENUM('user','partner','admin') DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS user_profiles (
  user_id INT PRIMARY KEY,
  dob DATE NULL,
  nationality VARCHAR(80) NULL,
  gender ENUM('M','F','O') NULL,
  passport_no VARCHAR(60) NULL,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS otp_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  channel ENUM('email','sms') NOT NULL,
  token VARCHAR(10) NOT NULL,
  expires_at DATETIME NOT NULL,
  is_used TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS saved_passengers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  dob DATE NULL,
  nationality VARCHAR(80) NULL,
  passport_no VARCHAR(60) NULL,
  passport_expiry DATE NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Payment & Coupons
CREATE TABLE IF NOT EXISTS payment_methods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  type ENUM('card','wallet','bank','cod') NOT NULL,
  token VARCHAR(200) NOT NULL,
  brand VARCHAR(50) NULL,
  last4 VARCHAR(10) NULL,
  exp_month INT NULL,
  exp_year INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS payments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id VARCHAR(64) NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  currency VARCHAR(10) DEFAULT 'VND',
  status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  method VARCHAR(50) NULL,
  gateway_ref VARCHAR(120) NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coupons (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(40) UNIQUE,
  applies_to ENUM('flight','hotel','ancillary','all') DEFAULT 'all',
  discount_type ENUM('percent','amount') NOT NULL,
  discount_value DECIMAL(10,2) NOT NULL,
  min_spend DECIMAL(10,2) DEFAULT 0,
  starts_at DATE NULL,
  ends_at DATE NULL,
  max_usage INT DEFAULT 0,
  used_count INT DEFAULT 0,
  user_segment ENUM('all','new','loyal') DEFAULT 'all'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS coupon_usages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  coupon_id INT NOT NULL,
  user_id INT NOT NULL,
  order_id VARCHAR(64) NOT NULL,
  used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (coupon_id) REFERENCES coupons(id),
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Notification
CREATE TABLE IF NOT EXISTS notification_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  channel ENUM('email','sms','push') NOT NULL,
  template VARCHAR(80) NOT NULL,
  payload TEXT,
  status ENUM('pending','sent','failed') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Flights
CREATE TABLE IF NOT EXISTS flights_cache (
  id INT AUTO_INCREMENT PRIMARY KEY,
  carrier VARCHAR(20),
  flight_no VARCHAR(20),
  origin INT NOT NULL,
  dest INT NOT NULL,
  depart_at DATETIME NOT NULL,
  arrive_at DATETIME NOT NULL,
  cabin ENUM('Phổ thông','Phổ thông đặc biệt','Thương gia','Hạng nhất') DEFAULT 'Phổ thông',
  stops INT DEFAULT 0,
  fare DECIMAL(12,2) NOT NULL,
  seats_left INT DEFAULT 0,
  baggage_kg INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS flight_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  order_code VARCHAR(64) UNIQUE,
  total_amount DECIMAL(12,2) NOT NULL,
  status ENUM('pending','held','ticketed','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS flight_passengers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  full_name VARCHAR(120) NOT NULL,
  dob DATE NULL,
  nationality VARCHAR(80) NULL,
  ticket_no VARCHAR(80) NULL,
  FOREIGN KEY (order_id) REFERENCES flight_orders(id)
) ENGINE=InnoDB;

-- Hotels
CREATE TABLE IF NOT EXISTS hotels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  city VARCHAR(120) NOT NULL,
  star TINYINT DEFAULT 0,
  address VARCHAR(255) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  hotel_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  base_price DECIMAL(12,2) NOT NULL,
  max_guests INT DEFAULT 2,
  FOREIGN KEY (hotel_id) REFERENCES hotels(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS room_inventory (
  id INT AUTO_INCREMENT PRIMARY KEY,
  room_id INT NOT NULL,
  date DATE NOT NULL,
  price DECIMAL(12,2) NOT NULL,
  available INT NOT NULL,
  FOREIGN KEY (room_id) REFERENCES rooms(id)
) ENGINE=InnoDB;

-- Ancillary (tours/transfer minimal)
CREATE TABLE IF NOT EXISTS tours (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200) NOT NULL,
  city VARCHAR(120),
  price DECIMAL(12,2) NOT NULL,
  slots_per_day INT DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tour_bookings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  tour_id INT NOT NULL,
  date DATE NOT NULL,
  pax INT NOT NULL,
  total DECIMAL(12,2) NOT NULL,
  status ENUM('pending','paid','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (tour_id) REFERENCES tours(id)
) ENGINE=InnoDB;
