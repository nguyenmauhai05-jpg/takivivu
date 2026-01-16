# 📁 TAKIVIVU - FOLDER STRUCTURE

## 🏢 Cấu Trúc Dự Án

```
takivivu/
├── 📄 index.php                 ← MAIN ENTRY POINT
├── 📄 config/
│   └── db.php                   ← Database configuration
│
├── 📂 modules/                  ← APPLICATION MODULES
│   ├── core/                    ← Core travel modules
│   │   ├── home.php             ← Homepage
│   │   ├── promotion.php        ← Promotions page
│   │   ├── rental.php           ← Car rental
│   │   ├── xperience.php        ← Experiences
│   │   │
│   │   ├── 🏨 hotels/           ← HOTEL MODULE (NVC Structure)
│   │   │   ├── config.php       ← N: Configuration & data
│   │   │   ├── validation.php   ← V: Input validation
│   │   │   ├── functions.php    ← C: Business logic
│   │   │   ├── styles.php       ← CSS styling
│   │   │   ├── index.php        ← NVC integration point
│   │   │   ├── hotels.php       ← Main entry point
│   │   │   ├── hotel-detail.php ← Detail page
│   │   │   └── hotels-old-backup.php
│   │   │
│   │   ├── ✈️ flights/          ← FLIGHT MODULE (NVC Structure)
│   │   │   ├── config.php       ← N: Cities, seat classes
│   │   │   ├── validation.php   ← V: Flight validation
│   │   │   ├── functions.php    ← C: Flight logic
│   │   │   ├── flights.php      ← Main entry point
│   │   │   ├── flight-results.php
│   │   │   ├── flight-booking.php
│   │   │   ├── flight-confirmation.php
│   │   │   ├── flight-payment.php
│   │   │   └── flights-old.php
│   │   │
│   │   └── 🚕 transfers/        ← TRANSFER MODULE (NVC Structure)
│   │       ├── config.php       ← N: Vehicle types, prices
│   │       ├── validation.php   ← V: Transfer validation
│   │       ├── functions.php    ← C: Transfer logic
│   │       ├── transfer.php     ← Main entry point
│   │       └── transports.php   ← Transports page
│   │
│   ├── user/                    ← USER MODULE
│   │   ├── auth.php             ← Authentication
│   │   ├── login.php            ← Login page
│   │   ├── register.php         ← Registration
│   │   ├── profile.php          ← User profile
│   │   ├── bookings.php         ← User bookings
│   │   └── points.php           ← Loyalty points
│   │
│   ├── payment/                 ← PAYMENT MODULE
│   │   └── payment_stub.php     ← Payment processing
│   │
│   ├── transaction/             ← TRANSACTION MODULE
│   │   ├── bookings.php         ← Booking transactions
│   │   ├── payment.php          ← Payment transactions
│   │   └── insurance.ini        ← Insurance config
│   │
│   └── marketing/               ← MARKETING MODULE
│       └── promotions.php       ← Marketing promotions
│
├── 📂 assets/                   ← STATIC ASSETS
│   └── css/
│       └── style.css            ← Global styles
│
├── 📂 includes/                 ← SHARED COMPONENTS
│   ├── header.php               ← Header component
│   └── footer.php               ← Footer component
│
├── 📂 admin/                    ← ADMIN SECTION
│   ├── dashboard.txt            ← Dashboard
│   └── partner_extranet.php     ← Partner portal
│
├── 📂 api/                      ← API ENDPOINTS
│   ├── cancel-flight-booking.php    ← Cancel booking API
│   └── process-flight-booking.php   ← Process booking API
│
├── 📂 database/                 ← DATABASE FILES
│   ├── 📂 schema/               ← Database schemas
│   │   ├── create_database.sql
│   │   ├── create_dia_diem_table.sql
│   │   ├── create_missing_tables.sql
│   │   ├── flights_booking_schema.sql
│   │   └── skeleton_core_modules.sql
│   │
│   └── 📂 migrations/           ← Database migrations
│       ├── migrations_20260111.sql
│       ├── migrations_20260111_fixed.sql
│       └── check_tables.sql
│
├── 📂 setup/                    ← SETUP & INSTALLATION
│   ├── setup_all_tables.php     ← Setup all tables
│   ├── setup_flights.php        ← Setup flights
│   ├── setup_dia_diem.php       ← Setup locations
│   ├── setup_tables.php         ← Setup tables
│   ├── setup_update_flights.php ← Update flights
│   ├── create_db.php            ← Create database
│   ├── check_tour_schema.php    ← Check schema
│   └── clear_cache.php          ← Clear cache
│
├── 📂 docs/                     ← DOCUMENTATION
│   ├── 🏨 HOTELS-*.md           ← Hotel module docs
│   ├── ✈️ NVC-*.md              ← NVC structure docs
│   ├── REFACTOR-*.md            ← Refactoring docs
│   ├── MIGRATION-SUMMARY.md     ← Migration info
│   └── ... (other docs)
│
├── 📂 img/                      ← IMAGES
│
├── 📂 takivivu/                 ← LEGACY CODE
│   ├── check_database.php
│   ├── setup_all_tables.php
│   └── database/
│       └── create_dia_diem_table.sql
│
└── README.md                    ← THIS FILE
```

---

## 🎯 Key Locations

| Item | Location |
|------|----------|
| **Main Entry** | `index.php` |
| **Database Config** | `config/db.php` |
| **Hotels Module** | `modules/core/hotels/` |
| **Flights Module** | `modules/core/flights/` |
| **Transfers Module** | `modules/core/transfers/` |
| **User System** | `modules/user/` |
| **Payment** | `modules/payment/` |
| **Database Schema** | `database/schema/` |
| **Database Migrations** | `database/migrations/` |
| **Setup Scripts** | `setup/` |
| **Documentation** | `docs/` |
| **Static Assets** | `assets/` |

---

## 📦 Modules Overview

### 🏨 Hotels Module
**Location:** `modules/core/hotels/`

**Structure (NVC):**
- `config.php` - Banners, limits, colors
- `validation.php` - Validate guests, nights, search
- `functions.php` - Search, format, process
- `styles.php` - CSS styling
- `index.php` - NVC integration
- `hotels.php` - Entry point

**Access:**
```
http://localhost/takivivu/index.php?group=core&page=hotels
```

### ✈️ Flights Module
**Location:** `modules/core/flights/`

**Structure (NVC Ready):**
- `config.php` - Cities, seat classes, limits
- `validation.php` - Flight validation
- `functions.php` - Flight logic
- `flights.php` - Main entry point

**Files:**
- `flight-results.php` - Results page
- `flight-booking.php` - Booking page
- `flight-confirmation.php` - Confirmation
- `flight-payment.php` - Payment

**Access:**
```
http://localhost/takivivu/index.php?group=core&page=flights
```

### 🚕 Transfers Module
**Location:** `modules/core/transfers/`

**Structure (NVC Ready):**
- `config.php` - Vehicle types, prices
- `validation.php` - Transfer validation
- `functions.php` - Transfer logic
- `transfer.php` - Main entry point
- `transports.php` - Transport options

**Access:**
```
http://localhost/takivivu/index.php?group=core&page=transfer
```

### 👤 User Module
**Location:** `modules/user/`

**Features:**
- Authentication & Login
- User Registration
- Profile Management
- Booking History
- Loyalty Points

### 💳 Payment Module
**Location:** `modules/payment/`

**Features:**
- Payment Processing
- Transaction Handling

### 📊 Transaction Module
**Location:** `modules/transaction/`

**Features:**
- Booking Transactions
- Payment Records
- Insurance Management

---

## 🗄️ Database Structure

### Schema Files (`database/schema/`)
```
├── create_database.sql           ← Main database structure
├── create_dia_diem_table.sql    ← Locations table
├── create_missing_tables.sql    ← Missing tables
├── flights_booking_schema.sql   ← Flight booking structure
└── skeleton_core_modules.sql    ← Core modules skeleton
```

### Migration Files (`database/migrations/`)
```
├── migrations_20260111.sql      ← Migration 2026-01-11
├── migrations_20260111_fixed.sql ← Fixed version
└── check_tables.sql             ← Table verification
```

---

## ⚙️ Setup & Installation

**Location:** `setup/`

**Scripts:**
- `setup_all_tables.php` - Create all tables
- `setup_flights.php` - Setup flights data
- `setup_dia_diem.php` - Setup locations
- `setup_tables.php` - Initialize tables
- `setup_update_flights.php` - Update flight data
- `create_db.php` - Create database
- `check_tour_schema.php` - Verify schema
- `clear_cache.php` - Clear cache

**Usage:**
```php
// Run setup scripts
http://localhost/takivivu/setup/setup_all_tables.php
```

---

## 📚 Documentation

**Location:** `docs/`

**Available Docs:**
- `NVC-STRUCTURE.md` - NVC architecture guide
- `NVC-ARCHITECTURE.md` - Architecture diagrams
- `REFACTOR-COMPLETE.md` - Refactoring summary
- `REFACTOR-SUMMARY.md` - Quick summary
- `HOTELS-*.md` - Hotel module documentation
- `FLIGHT_BOOKING_README.md` - Flight booking guide
- `MIGRATION-SUMMARY.md` - Migration information

---

## 🚀 Quick Start

### 1. Access Hotels
```
http://localhost/takivivu/index.php?group=core&page=hotels
```

### 2. Access Flights
```
http://localhost/takivivu/index.php?group=core&page=flights
```

### 3. Access Transfers
```
http://localhost/takivivu/index.php?group=core&page=transfer
```

### 4. User Login
```
http://localhost/takivivu/modules/user/login.php
```

### 5. Admin Dashboard
```
http://localhost/takivivu/admin/dashboard.txt
```

---

## 📝 NVC Structure

All core modules follow **NVC (Nhân vật - Validation - Công năng)** architecture:

```
N (Nhân vật)  → Config.php  → Data & Constants
V (Validation) → Validation.php → Input Checking
C (Công năng) → Functions.php → Business Logic
```

**Benefits:**
- ✅ Clean code organization
- ✅ Easy to maintain
- ✅ Reusable functions
- ✅ Consistent validation
- ✅ Security focused

---

## 🔧 Configuration

**Database:** `config/db.php`
```php
// Database connection
$conn = mysqli_connect(...);
```

**Static Assets:** `assets/css/style.css`
```css
/* Global styles */
```

**Templates:** `includes/`
```php
header.php  // Page header
footer.php  // Page footer
```

---

## 📊 File Statistics

| Category | Count | Location |
|----------|-------|----------|
| Modules | 5 | `modules/core/` |
| Sub-modules | 15+ | `modules/core/*/` |
| Database Files | 11 | `database/` |
| Setup Scripts | 8 | `setup/` |
| Documentation | 12+ | `docs/` |
| Config Files | 2 | `config/`, `modules/` |

---

## 🎯 Organization Benefits

✅ **Clear Structure** - Easy to find files  
✅ **Logical Grouping** - Related files together  
✅ **Scalability** - Easy to add new modules  
✅ **Maintainability** - Clear responsibilities  
✅ **Documentation** - Comprehensive guides  
✅ **Security** - Organized access control  
✅ **Performance** - Optimized loading  

---

## 📍 File Navigation

### To Add New Feature
1. Check if module exists in `modules/core/`
2. If not, follow the NVC structure
3. Add config, validation, functions
4. Create entry point file
5. Update main index.php routing

### To Find Code
1. Check `modules/` for feature modules
2. Check `modules/*/config.php` for constants
3. Check `modules/*/validation.php` for checks
4. Check `modules/*/functions.php` for logic

### To Update Database
1. Create SQL in `database/schema/` or `database/migrations/`
2. Run from setup scripts
3. Verify with `check_tour_schema.php`

---

## 🔐 Security Notes

- Database config in `config/db.php` (add to .gitignore)
- User auth in `modules/user/auth.php`
- API endpoints in `api/` with proper validation
- Admin section in `admin/` (restrict access)

---

## 📞 Support

For questions about:
- **NVC Architecture** → `docs/NVC-STRUCTURE.md`
- **Hotels Module** → `docs/HOTELS-*.md`
- **Database Setup** → `docs/MIGRATION-SUMMARY.md`
- **Module Refactoring** → `docs/REFACTOR-*.md`

---

## ✨ Status

✅ Folder structure reorganized  
✅ Documentation centralized  
✅ Database files organized  
✅ Setup scripts organized  
✅ Modules properly structured  
✅ NVC architecture implemented  

**Status: 🚀 READY TO USE**

