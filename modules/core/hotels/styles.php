<?php
/**
 * HOTELS MODULE - STYLES (Giao diện)
 * Tách CSS ra file riêng
 */

// Được tải từ đây - không xây dựng nội dung trong hàm
function hotels_getCSSFile() {
    return __DIR__ . '/styles.css';
}

function hotels_getInlineCSS() {
    return file_exists(hotels_getCSSFile()) ? file_get_contents(hotels_getCSSFile()) : '';
}

// Return CSS inline để dễ dùng
return <<<'CSS'
/* ================================================================
   ENHANCED HOTELS PAGE - React Hotel Landing Applied
   ================================================================ */

/* ========================================
   GLOBAL STYLES
   ======================================== */
* {
  box-sizing: border-box;
}

html, body {
  margin: 0;
  padding: 0;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
}

/* ========================================
   HERO SECTION - TRAVELOKA BLUE
   ======================================== */
.hero-hotels {
  background: linear-gradient(135deg, #0072c6 0%, #005a9e 100%);
  color: #fff;
  padding: 2.5rem 0 3rem;
  position: relative;
  overflow: hidden;
}

.hero-hotels::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -10%;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  z-index: 0;
}

.hero__container {
  max-width: 1240px;
  margin: 0 auto;
  padding: 0 1.25rem;
  position: relative;
  z-index: 1;
}

/* ========================================
   CAROUSEL BANNER - SCROLLABLE
   ======================================== */
.banner-carousel-wrapper {
  margin-bottom: 2.5rem;
}

.banner-carousel {
  display: flex;
  gap: 1rem;
  margin-bottom: 1rem;
  overflow-x: auto;
  scroll-behavior: smooth;
  scrollbar-width: none;
  -ms-overflow-style: none;
  padding: 0.5rem 0;
}

.banner-carousel::-webkit-scrollbar {
  display: none;
}

.banner-card {
  flex: 0 0 280px;
  border-radius: 12px;
  overflow: hidden;
  height: 140px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-weight: 700;
  text-align: center;
  cursor: pointer;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  padding: 1.25rem;
  position: relative;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
  flex-direction: column;
  gap: 0.5rem;
  background: linear-gradient(135deg, #ff6b35 0%, #ff8c42 100%);
}

.banner-card:hover {
  transform: translateY(-8px) scale(1.02);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.2);
}

.banner-card.salefest {
  background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
}

.banner-card.promotion {
  background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
}

.banner-card.special {
  background: linear-gradient(135deg, #06b6d4 0%, #22d3ee 100%);
}

.banner-card.featured {
  background: linear-gradient(135deg, #ec4899 0%, #f43f5e 100%);
}

.banner-card.discount {
  background: linear-gradient(135deg, #f97316 0%, #fb923c 100%);
}

.banner-card-text {
  z-index: 2;
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
}

.banner-card-title {
  font-size: 20px;
  margin: 0;
  font-weight: 700;
  line-height: 1.3;
}

.banner-card-subtitle {
  font-size: 13px;
  opacity: 0.95;
  margin: 0;
  font-weight: 500;
}

/* Carousel Controls */
.carousel-controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
  padding: 1rem;
  flex-wrap: wrap;
}

.carousel-nav-btn {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  border: none;
  background: rgba(255, 255, 255, 0.25);
  color: #fff;
  font-size: 18px;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  font-weight: 600;
}

.carousel-nav-btn:hover:not(:disabled) {
  background: rgba(255, 255, 255, 0.4);
  transform: scale(1.1);
}

.carousel-nav-btn:disabled {
  opacity: 0.3;
  cursor: not-allowed;
}

.carousel-dots-wrapper {
  display: flex;
  gap: 0.5rem;
  justify-content: center;
  flex: 1;
  min-width: 100px;
}

.carousel-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.4);
  cursor: pointer;
  transition: all 0.3s ease;
  border: none;
  padding: 0;
}

.carousel-dot.active {
  background: #fff;
  width: 24px;
  border-radius: 4px;
  transform: scaleY(1.2);
}

.carousel-dot:hover {
  background: rgba(255, 255, 255, 0.7);
}

.carousel-link {
  color: #fff;
  font-size: 14px;
  font-weight: 600;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.2s ease;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  white-space: nowrap;
}

.carousel-link:hover {
  opacity: 0.85;
  transform: translateX(2px);
}

.carousel-link::after {
  content: '→';
}

/* ========================================
   SEARCH CARD - TRAVELOKA STYLE
   ======================================== */
.tlk-search {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
  padding: 2rem;
  max-width: 1100px;
  margin: 0 auto;
  animation: slideDown 0.5s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .tlk-search {
    padding: 1.5rem;
    border-radius: 12px;
  }
}

@media (max-width: 480px) {
  .tlk-search {
    padding: 1rem;
  }
}

.search-title {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  margin-bottom: 1.5rem;
  font-size: 18px;
  font-weight: 700;
  color: #0072c6;
  cursor: pointer;
  user-select: none;
  transition: all 0.2s ease;
}

.search-title:hover {
  opacity: 0.8;
  transform: translateX(2px);
}

.search-title::before {
  content: '👀';
  font-size: 20px;
  animation: blink 2s infinite;
}

@keyframes blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.search-form-label {
  display: block;
  font-size: 14px;
  color: #1e293b;
  font-weight: 600;
  margin-bottom: 0.625rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.location-field {
  background: #f8fafc;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  padding: 0.875rem 1rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  transition: all 0.3s ease;
  margin-bottom: 1.25rem;
}

.location-field:focus-within {
  border-color: #0072c6;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.location-field::before {
  content: '📍';
  font-size: 20px;
  flex-shrink: 0;
}

.location-field input {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  font-size: 14px;
  color: #0f172a;
  font-weight: 500;
}

.location-field input::placeholder {
  color: #94a3b8;
}

/* Responsive Grid */
.tlk-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 1.25rem;
}

@media (max-width: 1024px) {
  .tlk-row {
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  }
}

@media (max-width: 768px) {
  .tlk-row {
    grid-template-columns: repeat(2, 1fr);
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .tlk-row {
    grid-template-columns: 1fr;
  }
}

.tlk-field {
  background: #f8fafc;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  padding: 0.75rem 1rem;
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  transition: all 0.3s ease;
  cursor: pointer;
}

.tlk-field:hover {
  border-color: #cbd5e1;
  background: #f1f5f9;
}

.tlk-field:focus-within {
  border-color: #0072c6;
  background: #fff;
  box-shadow: 0 0 0 3px rgba(0, 114, 198, 0.1);
}

.tlk-field-label {
  font-size: 12px;
  color: #64748b;
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 0.375rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.tlk-field-value {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
}

.tlk-field input,
.tlk-field select {
  border: none;
  background: transparent;
  width: 100%;
  outline: none;
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
  cursor: pointer;
}

.guests-rooms-field {
  display: flex;
  flex-direction: column;
  gap: 0.375rem;
  cursor: pointer;
}

.guests-rooms-value {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
}

/* ========================================
   GUEST MODAL
   ======================================== */
.guest-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  animation: fadeIn 0.2s ease-in;
}

.guest-modal.show {
  display: flex;
  align-items: center;
  justify-content: center;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideUp {
  from { transform: translateY(30px); opacity: 0; }
  to { transform: translateY(0); opacity: 1; }
}

.guest-modal-content {
  background: #fff;
  border-radius: 16px;
  padding: 1.5rem;
  width: 90%;
  max-width: 400px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUp 0.3s ease-out;
}

.guest-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
  padding-bottom: 1rem;
  border-bottom: 1px solid #e2e8f0;
}

.guest-modal-title {
  font-size: 18px;
  font-weight: 700;
  color: #0f172a;
}

.guest-modal-close {
  background: none;
  border: none;
  font-size: 24px;
  color: #64748b;
  cursor: pointer;
  padding: 0;
  width: 32px;
  height: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  border-radius: 6px;
}

.guest-modal-close:hover {
  color: #0f172a;
  background: #f1f5f9;
}

.guest-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 0;
  border-bottom: 1px solid #f1f5f9;
}

.guest-row:last-of-type {
  border-bottom: none;
}

.guest-label {
  font-size: 16px;
  font-weight: 600;
  color: #0f172a;
}

.guest-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.guest-btn {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 2px solid #0072c6;
  background: #fff;
  color: #0072c6;
  font-size: 18px;
  font-weight: 700;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
}

.guest-btn:hover:not(:disabled) {
  background: #0072c6;
  color: #fff;
  transform: scale(1.05);
}

.guest-btn:disabled {
  border-color: #cbd5e1;
  color: #cbd5e1;
  cursor: not-allowed;
}

.guest-count-display {
  font-size: 18px;
  font-weight: 600;
  color: #0f172a;
  min-width: 30px;
  text-align: center;
}

.guest-modal-footer {
  margin-top: 1.5rem;
  display: flex;
  justify-content: flex-end;
}

.guest-done-btn {
  padding: 0.75rem 2rem;
  background: #0072c6;
  color: #fff;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.2s ease;
}

.guest-done-btn:hover {
  background: #005a9e;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.3);
}

/* ========================================
   SEARCH ACTION ROW
   ======================================== */
.search-action-row {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  align-items: stretch;
  gap: 1rem;
  padding-top: 1rem;
  border-top: 1px solid #e2e8f0;
}

@media (min-width: 768px) {
  .search-action-row {
    flex-direction: row;
    align-items: center;
  }
}

.pay-at-hotel {
  display: flex;
  align-items: center;
  gap: 0.625rem;
  cursor: pointer;
  user-select: none;
}

.pay-at-hotel input[type="checkbox"] {
  width: 18px;
  height: 18px;
  cursor: pointer;
  accent-color: #0072c6;
}

.pay-at-hotel label {
  font-size: 14px;
  color: #0f172a;
  font-weight: 600;
  cursor: pointer;
  margin: 0;
}

.pay-at-hotel label::before {
  content: '💳 ';
  font-size: 16px;
}

.btn-search {
  padding: 1rem 3rem;
  background: linear-gradient(135deg, #ff6600 0%, #ff5500 100%);
  color: #fff;
  border: none;
  border-radius: 10px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all 0.3s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.625rem;
  box-shadow: 0 4px 16px rgba(255, 102, 0, 0.3);
  white-space: nowrap;
}

.btn-search:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(255, 102, 0, 0.4);
}

.btn-search:active {
  transform: translateY(0);
}

.btn-search::before {
  content: '🔍 ';
}

@media (max-width: 480px) {
  .btn-search {
    width: 100%;
    padding: 0.875rem 1.5rem;
  }
}

/* ========================================
   RECENTLY VIEWED MODAL
   ======================================== */
.recently-viewed-modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.5);
  align-items: center;
  justify-content: center;
  animation: fadeIn 0.2s ease-in;
}

.recently-viewed-modal.show {
  display: flex;
}

.recently-viewed-content {
  background: #fff;
  border-radius: 16px;
  width: 90%;
  max-width: 600px;
  max-height: 80vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideUp 0.3s ease-out;
}

.recently-viewed-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1.5rem;
  border-bottom: 1px solid #e2e8f0;
  position: sticky;
  top: 0;
  background: #fff;
  z-index: 10;
}

.recently-viewed-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
}

.recently-viewed-close {
  background: none;
  border: none;
  font-size: 28px;
  color: #64748b;
  cursor: pointer;
  padding: 0;
  width: 40px;
  height: 40px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  border-radius: 6px;
}

.recently-viewed-close:hover {
  color: #0f172a;
  background: #f1f5f9;
}

.recently-viewed-body {
  padding: 1.5rem;
}

.recently-viewed-item {
  display: flex;
  gap: 1rem;
  padding: 1rem;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  margin-bottom: 0.75rem;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
  color: inherit;
}

.recently-viewed-item:last-child {
  margin-bottom: 0;
}

.recently-viewed-item:hover {
  border-color: #0072c6;
  box-shadow: 0 4px 12px rgba(0, 114, 198, 0.15);
  transform: translateX(4px);
  background: #f8fafc;
}

.recently-viewed-img {
  width: 100px;
  height: 100px;
  border-radius: 8px;
  object-fit: cover;
  background: #f0f0f0;
  flex-shrink: 0;
}

.recently-viewed-info {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.recently-viewed-name {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 0.375rem;
}

.recently-viewed-location {
  font-size: 13px;
  color: #64748b;
  margin-bottom: 0.5rem;
}

.recently-viewed-rating {
  font-size: 13px;
  color: #ff9800;
  font-weight: 600;
}

.recently-viewed-empty {
  text-align: center;
  padding: 2.5rem 1.25rem;
  color: #64748b;
}

.recently-viewed-empty p {
  margin: 0;
  font-size: 16px;
}

/* ========================================
   RESULTS SECTION
   ======================================== */
.section-wrapper {
  max-width: 1240px;
  margin: 0 auto;
  padding: 2rem 1.25rem;
}

@media (max-width: 768px) {
  .section-wrapper {
    padding: 1.5rem 1rem;
  }
}

.section-title {
  font-size: 24px;
  font-weight: 700;
  margin: 0 0 0.5rem;
  color: #0f172a;
}

.section-subtitle {
  color: #64748b;
  margin: 0 0 1.25rem;
  font-size: 14px;
  line-height: 1.5;
}

.hotel-grid {
  display: grid;
  gap: 1rem;
  grid-auto-flow: row;
}

.hotel-item {
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 1rem;
  background: #fff;
  display: grid;
  grid-template-columns: 130px 1fr auto;
  gap: 1rem;
  align-items: start;
  transition: all 0.3s ease;
  cursor: pointer;
}

@media (max-width: 768px) {
  .hotel-item {
    grid-template-columns: 100px 1fr;
    gap: 0.75rem;
  }
}

@media (max-width: 480px) {
  .hotel-item {
    grid-template-columns: 1fr;
    padding: 0.75rem;
  }
}

.hotel-item:hover {
  border-color: #0089d1;
  box-shadow: 0 6px 20px rgba(0, 137, 209, 0.15);
  transform: translateY(-2px);
}

.hotel-img {
  width: 130px;
  height: 130px;
  border-radius: 8px;
  object-fit: cover;
  background: #f0f0f0;
}

@media (max-width: 768px) {
  .hotel-img {
    width: 100px;
    height: 100px;
  }
}

@media (max-width: 480px) {
  .hotel-img {
    width: 100%;
    height: 200px;
    order: -1;
  }
}

.hotel-info h4 {
  margin: 0 0 0.375rem;
  color: #0f172a;
  font-size: 16px;
  font-weight: 700;
  line-height: 1.4;
}

.hotel-info p {
  margin: 0.25rem 0;
  font-size: 13px;
  color: #64748b;
  line-height: 1.5;
}

.hotel-info p:last-child {
  margin-bottom: 0;
}

.hotel-stars {
  color: #ff9800;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.hotel-price-right {
  text-align: right;
  min-width: 120px;
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 0.5rem;
}

@media (max-width: 768px) {
  .hotel-price-right {
    min-width: 100px;
  }
}

@media (max-width: 480px) {
  .hotel-price-right {
    text-align: left;
    align-items: flex-start;
    width: 100%;
    padding-top: 0.5rem;
    border-top: 1px solid #e2e8f0;
  }
}

.hotel-price {
  color: #ff6b35;
  font-weight: 700;
  font-size: 18px;
  line-height: 1.2;
}

.hotel-price-small {
  font-size: 12px;
  color: #64748b;
  font-weight: 400;
}

.hotel-btn {
  padding: 0.5rem 0.875rem;
  background: linear-gradient(135deg, #ff6b35 0%, #ff5520 100%);
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: nowrap;
  text-decoration: none;
  display: inline-block;
  box-shadow: 0 2px 8px rgba(255, 107, 53, 0.1);
}

.hotel-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(255, 107, 53, 0.2);
}

.hotel-btn:active {
  transform: translateY(0);
}

@media (max-width: 480px) {
  .hotel-btn {
    width: 100%;
    padding: 0.625rem;
  }
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 1.25rem;
}

.empty-state h3 {
  margin: 0 0 0.625rem;
  font-size: 24px;
  color: #0f172a;
  font-weight: 700;
}

.empty-state p {
  margin: 0;
  color: #64748b;
  font-size: 16px;
}
CSS;
?>
