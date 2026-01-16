# 📊 NVC ARCHITECTURE DIAGRAM

## 🏗️ System Architecture

```
┌────────────────────────────────────────────────────────────────┐
│                     USER / BROWSER                              │
│                  Enters URL or Form                             │
└────────────────┬───────────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────────┐
│           index.php (Main Router)                               │
│           ?group=core&page=hotels                               │
└────────────────┬───────────────────────────────────────────────┘
                 │
                 ▼
┌────────────────────────────────────────────────────────────────┐
│      modules/core/hotels.php (Entry Point)                      │
│      require hotels/index.php                                   │
└────────────────┬───────────────────────────────────────────────┘
                 │
        ┌────────┴────────┐
        │                 │
        ▼                 ▼
    ┌─────────────┐   ┌──────────────────┐
    │ N: Config   │   │ V: Validation    │
    │             │   │                  │
    │ • Banners   │───│ • GetParams()    │
    │ • Limits    │   │ • ValidateAll()  │
    │ • Colors    │   │ • Escape/Html()  │
    │ • Currency  │   │                  │
    └──────┬──────┘   └─────────┬────────┘
           │                     │
           └──────────┬──────────┘
                      │
                      ▼
            ┌──────────────────────┐
            │ C: Functions         │
            │                      │
            │ • search()           │
            │ • formatPrice()      │
            │ • processSearch()    │
            │ • calculateDates()   │
            │ • getDetail()        │
            └──────────┬───────────┘
                       │
                       ▼
            ┌──────────────────────┐
            │    INDEX.PHP         │
            │  (Integration Point) │
            │                      │
            │  1. Load N           │
            │  2. Load V           │
            │  3. Load C           │
            │  4. Get params       │
            │  5. Process logic    │
            │  6. Render HTML      │
            └──────────┬───────────┘
                       │
                       ▼
            ┌──────────────────────┐
            │    HTML OUTPUT       │
            │                      │
            │ • Hero section       │
            │ • Search form        │
            │ • Results grid       │
            │ • Modals             │
            │ • JavaScript         │
            └──────────┬───────────┘
                       │
                       ▼
            ┌──────────────────────┐
            │   BROWSER RENDER     │
            │                      │
            │ Complete page        │
            │ with styles & js     │
            └──────────────────────┘
```

---

## 📦 Module Organization

```
HOTELS MODULE
═════════════════════════════════════════════════════════════

1️⃣  CONFIG (Nhân vật / Data)
    ├─ $HOTELS_BANNERS     → 5 promotional banners
    ├─ $HOTELS_LIMITS      → guests: 1-20, nights: 1-7, rooms: 1-10
    ├─ $HOTELS_CURRENCY    → 'VND'
    └─ $HOTELS_COLORS      → #0072c6, #ff6b35, etc

2️⃣  VALIDATION (Kiểm tra)
    ├─ hotels_getParams()         → Get GET/POST data
    ├─ hotels_validateGuests()    → Check 1-20 guests
    ├─ hotels_validateNights()    → Check 1-7 nights
    ├─ hotels_validateSearch()    → Check search keyword
    ├─ hotels_validateAll()       → Validate all params
    ├─ hotels_html()              → Safe HTML output
    └─ hotels_escape()            → Safe SQL queries

3️⃣  FUNCTIONS (Công năng / Logic)
    ├─ hotels_search()            → Query database
    ├─ hotels_getDetail()         → Get single hotel
    ├─ hotels_getRandomPrice()    → Get room price
    ├─ hotels_formatPrice()       → Format as VND
    ├─ hotels_formatStars()       → Format rating
    ├─ hotels_processSearch()     → Combine validation + search
    ├─ hotels_calculateCheckout() → Calculate checkout date
    └─ hotels_getBanners()        → Get banner data

4️⃣  INTEGRATION (index.php)
    ├─ require config.php
    ├─ require validation.php
    ├─ require functions.php
    ├─ $params = hotels_getParams()
    ├─ $result = hotels_processSearch($params)
    └─ Render HTML/CSS/JS

═════════════════════════════════════════════════════════════

FLIGHTS MODULE (Similar structure)
═════════════════════════════════════════════════════════════

1️⃣  CONFIG
    ├─ $FLIGHTS_CITIES       → HAN, SGN, DAD, PQC
    ├─ $FLIGHTS_SEAT_CLASSES → Economy, Premium, Business
    └─ $FLIGHTS_LIMITS       → Passengers: 1-9

2️⃣  VALIDATION
    ├─ flights_validateCity()
    ├─ flights_validatePassengers()
    ├─ flights_validateSeatClass()
    └─ flights_validateAll()

3️⃣  FUNCTIONS
    ├─ flights_getCityCode()
    ├─ flights_getTotalPassengers()
    ├─ flights_getSeatClassName()
    └─ flights_getDays()

═════════════════════════════════════════════════════════════

TRANSFERS MODULE (Similar structure)
═════════════════════════════════════════════════════════════

1️⃣  CONFIG
    ├─ $TRANSFERS_VEHICLE_TYPES → Sedan, Van, Bus
    └─ $TRANSFERS_BASE_PRICE    → Prices

2️⃣  VALIDATION
    ├─ transfers_validatePassengers()
    ├─ transfers_validateVehicleType()
    └─ transfers_validateDate()

3️⃣  FUNCTIONS
    ├─ transfers_getVehicleTypes()
    ├─ transfers_calculatePrice()
    └─ transfers_formatPrice()
```

---

## 🔄 Data Flow

```
USER REQUEST
     │
     ▼
┌─────────────────────────┐
│ hotels_getParams()      │ ← Get from GET/POST
│ $_GET['search']         │
│ $_GET['checkin']        │
│ $_GET['guests']         │
└────────────┬────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ hotels_validateAll()                │ ← Check validity
│ • guest count: 1-20 ✓               │
│ • nights: 1-7 ✓                     │
│ • search: 2-100 chars ✓             │
│ • checkin date: >= today ✓          │
└────────────┬────────────────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ hotels_processSearch()              │ ← Process
│ if errors → return errors           │
│ if search → query database          │
│ hotels_search($search)              │
└────────────┬────────────────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ Format output                       │ ← Format
│ for each hotel:                     │
│  • hotels_formatStars()             │
│  • hotels_formatPrice()             │
│  • hotels_html(name)                │
└────────────┬────────────────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ Render HTML                         │ ← Render
│ <h2>Results</h2>                    │
│ <div class="hotel-item">            │
│  <h4><?php echo $name; ?></h4>      │
│  <p><?php echo $price; ?> VND</p>   │
│  <p><?php echo $stars; ?></p>       │
│ </div>                              │
└────────────┬────────────────────────┘
             │
             ▼
┌─────────────────────────────────────┐
│ Send to browser                     │
│ • HTML (structure)                  │
│ • CSS (styles)                      │
│ • JavaScript (interaction)          │
└─────────────────────────────────────┘
```

---

## 🔐 Security Flow

```
USER INPUT
    │
    ▼
hotels_escape()      ← Prevent SQL Injection
    │
    ▼
Database Query
    │
    ▼
Result Set
    │
    ▼
hotels_html()        ← Prevent XSS Attack
    │
    ▼
Browser Output
```

---

## 📝 File Organization Tree

```
📦 modules/core/
│
├── 🏨 hotels/
│   ├── config.php           (Data & Constants)
│   ├── validation.php       (Input Validation)
│   ├── functions.php        (Business Logic)
│   ├── styles.php           (CSS Content)
│   ├── index.php            (NVC Integration)
│   ├── hotels.php           (loads index.php)
│   ├── hotel-detail.php     (Detail page)
│   └── hotels-old-backup.php
│
├── ✈️  flights/
│   ├── config.php           (Cities, Classes)
│   ├── validation.php       (Flight Validation)
│   ├── functions.php        (Flight Logic)
│   ├── flights.php          (Main entry)
│   ├── flight-results.php   (Results)
│   ├── flight-booking.php   (Booking)
│   └── ... (other files)
│
├── 🚕 transfers/
│   ├── config.php           (Vehicles, Prices)
│   ├── validation.php       (Transfer Validation)
│   ├── functions.php        (Transfer Logic)
│   ├── transfer.php         (Main entry)
│   └── transports.php
│
└── 📄 home.php, promotion.php, ...
```

---

## 💻 Code Example Flow

```php
// ============================================
// STEP 1: LOAD CONFIGURATION (N)
// ============================================
require_once 'config.php';

// Now available:
// $HOTELS_BANNERS - 5 promo banners
// $HOTELS_LIMITS  - guests: 1-20, nights: 1-7
// $HOTELS_COLORS  - Traveloka blue (#0072c6)

// ============================================
// STEP 2: LOAD VALIDATION (V)
// ============================================
require_once 'validation.php';

// Get parameters from request
$params = hotels_getParams();
// Returns:
// [
//   'search' => 'Hà Nội',
//   'checkin' => '2026-01-17',
//   'guests' => 2,
//   'rooms' => 1,
//   ...
// ]

// Validate all parameters
$errors = hotels_validateAll($params);
// Returns:
// [] (if valid) or
// ['Số khách không hợp lệ', 'Ngày không hợp lệ']

// ============================================
// STEP 3: LOAD FUNCTIONS (C)
// ============================================
require_once 'functions.php';

if (!empty($errors)) {
    // Show errors
    foreach ($errors as $error) {
        echo '<p class="error">' . $error . '</p>';
    }
} else {
    // Process search
    $result = hotels_processSearch($params);
    
    // $result contains:
    // [
    //   'success' => true,
    //   'hotels' => [
    //     ['id' => 1, 'name' => 'Hotel A', ...],
    //     ['id' => 2, 'name' => 'Hotel B', ...],
    //   ],
    //   'count' => 2
    // ]
    
    // Format and display
    foreach ($result['hotels'] as $hotel) {
        $name = hotels_html($hotel['name']);      // Escape HTML
        $price = hotels_formatPrice($hotel['price']); // Format: "150,000"
        $stars = hotels_formatStars($hotel['rating']); // Format: "⭐⭐⭐⭐⭐"
        
        echo "<div class='hotel-item'>";
        echo "<h3>$name</h3>";
        echo "<p>$price VND</p>";
        echo "<p>$stars</p>";
        echo "</div>";
    }
}
```

---

## 🎯 Key Principles

| Principle | Implementation | Benefit |
|-----------|---|---|
| **Separation** | N, V, C in different files | Easy to maintain |
| **Validation** | Centralized in validation.php | Consistent checking |
| **Reuse** | Functions prefixed (hotels_) | Use anywhere |
| **Security** | html() & escape() in validation | Safe output & queries |
| **Clarity** | Descriptive names & comments | Self-documenting |
| **Testability** | Each function has one job | Easy to unit test |

---

## ✨ Benefits Achieved

```
BEFORE                          AFTER
─────────────────────────────────────────────
1 file (1481 lines)            4 files (180+ lines each)
├─ Config                      ├─ config.php
├─ HTML                        ├─ validation.php
├─ CSS                         ├─ functions.php
├─ JavaScript                  └─ styles.php
└─ Logic mixed together

Finding code: Hard            Finding code: Easy
├─ Search 1481 lines          ├─ Check config.php
└─ Multiple results           └─ Check validation.php

Adding feature: Risky         Adding feature: Safe
├─ May break other code       ├─ Modify one file
└─ Hard to test               └─ Easy to test

Reusing functions: Difficult  Reusing functions: Simple
├─ Copy-paste code            ├─ require + call
└─ Risk duplication           └─ Single source of truth
```

---

## 🚀 Ready to Use!

All modules are now organized with **NVC structure**:
- ✅ Hotels: Fully refactored
- ✅ Flights: Structure ready, functions available
- ✅ Transfers: Structure ready, functions available

All original functionality preserved, fully backward compatible!

