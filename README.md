# 🛒 SokoHub — Multi-Vendor Marketplace (PHP + MySQL)

A complete, production-ready multi-vendor e-commerce platform built for the Kenyan market.

---

## 📁 Project Structure

```
sokohub/
├── config/
│   ├── db.php              ← Database connection + helper functions
│   └── sokohub.sql         ← Complete database schema + seed data
├── includes/
│   ├── header.php          ← Site header & navigation
│   └── footer.php          ← Site footer
├── pages/
│   ├── listing.php         ← Product listing with filters & pagination
│   ├── product.php         ← Product detail page
│   ├── vendor.php          ← Vendor storefront
│   ├── vendors.php         ← All vendors page
│   ├── cart.php            ← Shopping cart
│   ├── cart-action.php     ← Cart AJAX handler (add/remove/update/coupon)
│   ├── checkout.php        ← Checkout + order placement
│   ├── blog.php            ← Blog listing
│   ├── blog-post.php       ← Single blog post
│   ├── login.php           ← Customer login
│   ├── register.php        ← Customer registration
│   ├── logout.php          ← Logout
│   ├── account.php         ← Customer account & orders
│   ├── wishlist.php        ← Wishlist
│   ├── wishlist-action.php ← Wishlist AJAX handler
│   ├── search.php          ← Search results
│   ├── review-action.php   ← Submit product reviews
│   ├── vendor-register.php ← Vendor registration
│   └── track-order.php     ← Order tracking
├── admin/
│   ├── index.php           ← Dashboard (stats, charts, recent orders)
│   ├── includes/
│   │   ├── header.php      ← Admin sidebar + topbar layout
│   │   └── footer.php      ← Admin footer + JS
│   ├── assets/
│   │   └── admin.css       ← Admin panel stylesheet
│   └── pages/
│       ├── products.php    ← Product CRUD (add/edit/delete/search/filter)
│       ├── orders.php      ← Order management + status updates
│       ├── vendors.php     ← Vendor approval/suspend/commission
│       ├── users.php       ← User management
│       ├── categories.php  ← Category management
│       ├── coupons.php     ← Coupon creation & management
│       ├── blog.php        ← Blog post management
│       ├── reviews.php     ← Review moderation
│       └── settings.php    ← Site-wide settings
├── assets/
│   ├── css/
│   │   └── main.css        ← Main frontend stylesheet
│   ├── js/
│   │   └── main.js         ← Frontend JavaScript (cart, toast, tabs...)
│   └── uploads/            ← Uploaded images (products, logos, blog)
└── index.php               ← Homepage
```

---

## ⚙️ Installation

### Requirements
- PHP 8.0+ with PDO extension
- MySQL 5.7+ / MariaDB 10.3+
- Apache or Nginx with mod_rewrite
- XAMPP / WAMP / LAMP / Laragon (for local development)

### Step 1 — Copy Files
```
Place the sokohub/ folder inside your web root:
- XAMPP: C:/xampp/htdocs/sokohub/
- Linux:  /var/www/html/sokohub/
```

### Step 2 — Create Database
```sql
-- Open phpMyAdmin or MySQL CLI and run:
CREATE DATABASE sokohub;
```
Then import the schema:
```
phpMyAdmin → Select database "sokohub" → Import → sokohub.sql
```
Or via CLI:
```bash
mysql -u root -p sokohub < config/sokohub.sql
```

### Step 3 — Configure Database
Edit `config/db.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'sokohub');
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('SITE_URL', 'http://localhost/sokohub');  // Your site URL
```

### Step 4 — Set Permissions
```bash
chmod -R 755 assets/uploads/
```

### Step 5 — Access the Site
| URL | Description |
|-----|-------------|
| `http://localhost/sokohub/` | Customer homepage |
| `http://localhost/sokohub/admin/` | Admin panel |

### Default Login Credentials
| Role | Email | Password |
|------|-------|----------|
| **Admin** | admin@sokohub.co.ke | password |
| **Vendor 1** | techzone@sokohub.co.ke | password |
| **Vendor 2** | laptopworld@sokohub.co.ke | password |
| **Customer** | john@example.com | password |

---

## 🌟 Features

### Customer-Facing
- ✅ Homepage with hero banners, flash sale countdown, categories
- ✅ Product listing with sidebar filters (category, price, rating, vendor, deals)
- ✅ Sorting (newest, popular, price, rating) + pagination
- ✅ Product detail page with image gallery, specifications tabs, reviews
- ✅ Vendor storefront with cover image, stats, product tabs
- ✅ Shopping cart with AJAX add/remove/update + coupon codes
- ✅ Checkout with M-Pesa / Card / Cash on Delivery / Bank Transfer
- ✅ Order success page with order number
- ✅ Blog with categories, tags, views counter
- ✅ User registration & login with session management
- ✅ Cart merging (guest → logged in user)
- ✅ Product reviews with star ratings
- ✅ Wishlist system
- ✅ Real-time flash sale timer

### Admin Panel
- ✅ Dashboard with revenue/order/user/vendor KPIs
- ✅ Revenue bar chart + order status donut chart (Chart.js)
- ✅ Alerts for pending orders, vendors, low stock
- ✅ **Products** — Full CRUD, image upload, attributes, featured toggle
- ✅ **Orders** — List with filters, single order view, status updates, M-Pesa code entry
- ✅ **Vendors** — Approve/suspend, commission rate per vendor
- ✅ **Categories** — Nested categories with parent/child
- ✅ **Coupons** — Percentage & fixed discounts, expiry, usage limits
- ✅ **Blog** — Full post management with images
- ✅ **Reviews** — Approve/reject/delete moderation
- ✅ **Users** — Enable/disable/delete customers
- ✅ **Settings** — Site name, VAT, delivery fees, M-Pesa paybill, maintenance mode

### Technical
- ✅ PDO with prepared statements (SQL injection protection)
- ✅ Password hashing with `password_hash()`
- ✅ XSS protection via `htmlspecialchars()`
- ✅ Session-based authentication with role checks
- ✅ Image upload with type/size validation
- ✅ AJAX cart with JSON responses
- ✅ Mobile-responsive CSS (flexbox + grid)
- ✅ VAT calculation (configurable rate)
- ✅ Commission calculation per vendor per order
- ✅ Automatic vendor payout calculation

---

## 🔒 Security Notes
- Change default passwords immediately after installation
- Move `config/db.php` above web root in production
- Enable HTTPS in production
- Add CSRF tokens to all forms for production use
- Configure proper file upload restrictions in php.ini

---

## 📱 M-Pesa Integration
The checkout page shows M-Pesa Paybill instructions.
For real M-Pesa STK Push, integrate **Safaricom Daraja API**:
1. Register at https://developer.safaricom.co.ke/
2. Get Consumer Key & Secret
3. Implement STK Push in `pages/mpesa.php`
4. Update `pages/checkout.php` to call your STK endpoint

---

## 🚀 Production Deployment
1. Upload files to your hosting (cPanel / VPS)
2. Create MySQL database via cPanel
3. Import `sokohub.sql`
4. Update `config/db.php` with production credentials
5. Set `SITE_URL` to your domain
6. Point domain to the `sokohub/` folder
7. Enable SSL certificate

---

Built with ❤️ for Kenya's digital commerce ecosystem.
