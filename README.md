# DAR SALES COMPANY PVT. LTD. — Wholesale Grocery Website

A professional, mobile-responsive, **database-driven** wholesale grocery website
with a secure single-admin panel, WhatsApp bulk ordering, and secure server-side
Razorpay payment verification.

- **Business:** Wholesale Grocery Supplier & Distributor
- **Owner:** Amir Dar · **Since:** 2018 · **GSTIN:** 01AAMCD9081H1ZK
- **Branches:** Bhaderwah, Kishtwar, Doda, Sungli, Jammu
- **Phone/WhatsApp:** +91 9622253436 · **Email:** amir@darsales.in
- **Tagline:** Quality Products • Best Wholesale Prices • Trusted Service

> The website is **fully database-driven**. The admin can add/edit products,
> change prices, GST, HSN, SKU, stock, images, categories, brands, gallery,
> banners, FAQ, branches and company info **while the site is live** — no HTML
> editing required.

---

## Tech stack

HTML5 · CSS3 · JavaScript (ES6+) · **PHP 8+** · **MySQL 8+ / MariaDB 10.4+**

Security: PDO prepared statements, bcrypt password hashing, per-session CSRF
tokens, output escaping (XSS), secure session cookies, MIME-validated uploads,
and **server-side** Razorpay signature verification (secret keys never reach the
browser).

---

## Project structure

```
index.php  about.php  products.php  gallery.php
bulk-order.php  faq.php  contact.php  404.php     ← public pages
config/          config.php + config.sample.php   ← DB & keys (env-driven)
includes/        db.php, functions.php, header/footer, product_card
assets/          css/style.css, js/main.js, images/ (svg placeholders)
admin/           login, dashboard, products, categories, brands, orders,
                 messages, gallery, banners, faq, branches, company, password
api/             log-order.php + payment/{create-order,verify,webhook}.php
sql/             schema.sql  (tables + base content)
                 seed_data.sql (202 products, 14 categories, 36 brands)
uploads/         products/ gallery/ banners/  (writable, PHP execution denied)
.htaccess  robots.txt  sitemap.xml
```

`index.html` (an unrelated legacy personal page) is preserved untouched; the
`.htaccess` `DirectoryIndex` serves `index.php` (this grocery site) first.

---

## Local / server setup

1. **Requirements:** PHP 8.1+ (with `pdo_mysql`, `curl`, `fileinfo`) and MySQL/MariaDB.

2. **Create the database and import:**
   ```sql
   CREATE DATABASE darsales CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```
   ```bash
   mysql -u root -p darsales < sql/schema.sql
   mysql -u root -p darsales < sql/seed_data.sql
   ```

3. **Configure credentials.** Prefer environment variables (see
   `config/config.sample.php`). For local dev you can export:
   ```bash
   export DB_HOST=127.0.0.1 DB_NAME=darsales DB_USER=root DB_PASS=secret
   export SITE_URL=https://darsales.shop SITE_ENV=production
   ```
   Never commit real secrets. `config/config.php` reads env vars with safe empty
   fallbacks.

4. **Make uploads writable:**
   ```bash
   chmod -R 755 uploads
   ```

5. **Run** on Apache/Nginx with PHP, or locally:
   ```bash
   php -S localhost:8000
   ```
   Open <http://localhost:8000/index.php>.

---

## Admin panel

- URL: `/admin/login.php`
- **Default login:** `admin` / `DarSales@2018`
- **⚠️ Change the password immediately** at *Admin → Change Password*.

The admin can manage: Products (CRUD, images, price, GST/HSN/SKU, stock),
Categories, Brands, Orders (status + payment), Messages, Gallery, Banners, FAQ,
Branches, and all Company/Site settings.

To reset the admin password from the CLI:
```bash
php -r 'echo password_hash("YourNewPassword", PASSWORD_BCRYPT), "\n";'
# then: UPDATE admins SET password_hash='<hash>' WHERE username='admin';
```

---

## WhatsApp bulk ordering

The **Bulk Order** page lets a customer build a cart (search + add + quantities),
enter Name, Mobile and Address, and tap **Send on WhatsApp**. The generated
message:

- opens a chat to **+91 9622253436**,
- begins with an automatic **Good Morning / Afternoon / Evening** greeting based
  on the current **IST** time,
- lists every product with unit, quantity, line total, **SKU, HSN and GST%**,
- shows Subtotal, GST and Grand Total, followed by the customer's details.

Each submission is also logged to the admin **Orders** list (totals recomputed
server-side from the database).

---

## Payments (Razorpay) — secure by design

Online payment is **off by default**. To enable:

1. Set keys via environment variables (never in committed code):
   ```bash
   export RAZORPAY_KEY_ID=rzp_live_xxx
   export RAZORPAY_KEY_SECRET=xxxxxxxx          # server-only, never sent to browser
   export RAZORPAY_WEBHOOK_SECRET=xxxxxxxx      # for /api/payment/webhook.php
   ```
2. In *Admin → Company Info*, set **Enable Online Payments** to `1`.

Flow: `api/payment/create-order.php` **recomputes the amount from the database**
(client amounts are ignored) and creates a Razorpay order server-side. After
checkout, `api/payment/verify.php` validates the `HMAC-SHA256` signature with the
secret key (`hash_equals`) before marking the order **paid** and decrementing
stock. An optional signed webhook reconciles status independently.

> GST rates always come from each product's stored `gst_rate` — never invented at
> runtime.

---

## SEO

Per-page titles & meta descriptions, canonical URLs, Open Graph + Twitter cards,
JSON-LD schema (`GroceryStore` site-wide, `FAQPage` on FAQ), descriptive image
alt text, `robots.txt` and `sitemap.xml`.

## Features

Green/white/gold theme · optional dark mode · product search + category/brand
filters + sorting · 202-product catalogue with image/price/GST/HSN/SKU/stock ·
Call/WhatsApp/Email buttons · Google Maps · contact form · responsive across
mobile/tablet/desktop · fast (no external JS/CSS frameworks).
