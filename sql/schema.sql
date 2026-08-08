-- ============================================================
--  DAR SALES COMPANY PVT. LTD. — Wholesale Grocery Website
--  Database schema (MySQL 8+ / MariaDB 10.4+)
--  Import order:  1) schema.sql   2) seed_data.sql
-- ============================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------- Admin (single-admin, extensible) ----------
CREATE TABLE IF NOT EXISTS admins (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(60)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  last_login    DATETIME NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Categories ----------
CREATE TABLE IF NOT EXISTS categories (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(120) NOT NULL,
  slug        VARCHAR(140) NOT NULL UNIQUE,
  description VARCHAR(255) NULL,
  icon        VARCHAR(16)  NULL,
  sort_order  INT NOT NULL DEFAULT 0,
  active      TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Brands ----------
CREATE TABLE IF NOT EXISTS brands (
  id     INT AUTO_INCREMENT PRIMARY KEY,
  name   VARCHAR(120) NOT NULL,
  slug   VARCHAR(140) NOT NULL UNIQUE,
  active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Products ----------
CREATE TABLE IF NOT EXISTS products (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  name         VARCHAR(200) NOT NULL,
  slug         VARCHAR(220) NOT NULL UNIQUE,
  category_id  INT NULL,
  brand_id     INT NULL,
  sku          VARCHAR(40)  NOT NULL UNIQUE,
  hsn          VARCHAR(12)  NULL,
  gst_rate     DECIMAL(5,2) NOT NULL DEFAULT 0,   -- actual product GST %, never invented at runtime
  price        DECIMAL(10,2) NOT NULL,            -- wholesale price (ex-GST base)
  mrp          DECIMAL(10,2) NULL,
  unit         VARCHAR(40)  NOT NULL DEFAULT '1 kg',
  stock        INT NOT NULL DEFAULT 0,
  availability VARCHAR(30)  NOT NULL DEFAULT 'In Stock',
  image        VARCHAR(255) NULL,
  description  TEXT NULL,
  featured     TINYINT(1) NOT NULL DEFAULT 0,
  active       TINYINT(1) NOT NULL DEFAULT 1,
  created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_cat (category_id),
  INDEX idx_brand (brand_id),
  INDEX idx_active (active),
  FULLTEXT KEY ft_search (name, description),
  CONSTRAINT fk_prod_cat   FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_prod_brand FOREIGN KEY (brand_id)    REFERENCES brands(id)     ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Gallery ----------
CREATE TABLE IF NOT EXISTS gallery (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(150) NULL,
  image      VARCHAR(255) NOT NULL,
  caption    VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Banners ----------
CREATE TABLE IF NOT EXISTS banners (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  title      VARCHAR(150) NULL,
  subtitle   VARCHAR(255) NULL,
  image      VARCHAR(255) NULL,
  link       VARCHAR(255) NULL,
  sort_order INT NOT NULL DEFAULT 0,
  active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- FAQ ----------
CREATE TABLE IF NOT EXISTS faqs (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  question   VARCHAR(255) NOT NULL,
  answer     TEXT NOT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Branches ----------
CREATE TABLE IF NOT EXISTS branches (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  address    VARCHAR(255) NULL,
  phone      VARCHAR(40)  NULL,
  map_embed  TEXT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  active     TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Settings (company info / banners text / config) ----------
CREATE TABLE IF NOT EXISTS settings (
  skey  VARCHAR(80) PRIMARY KEY,
  sval  TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Orders ----------
CREATE TABLE IF NOT EXISTS orders (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  order_number      VARCHAR(30) NOT NULL UNIQUE,
  customer_name     VARCHAR(120) NOT NULL,
  mobile            VARCHAR(20)  NOT NULL,
  email             VARCHAR(120) NULL,
  address           VARCHAR(400) NULL,
  items             JSON NOT NULL,               -- [{product_id,name,sku,qty,price,gst_rate}]
  subtotal          DECIMAL(12,2) NOT NULL DEFAULT 0,
  gst_total         DECIMAL(12,2) NOT NULL DEFAULT 0,
  total             DECIMAL(12,2) NOT NULL DEFAULT 0,
  channel           VARCHAR(20)  NOT NULL DEFAULT 'whatsapp', -- whatsapp | online
  status            VARCHAR(20)  NOT NULL DEFAULT 'new',      -- new|confirmed|packed|dispatched|delivered|cancelled
  payment_status    VARCHAR(20)  NOT NULL DEFAULT 'unpaid',   -- unpaid|paid|failed|refunded
  razorpay_order_id VARCHAR(60)  NULL,
  payment_id        VARCHAR(60)  NULL,
  created_at        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_status (status),
  INDEX idx_pay (payment_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------- Contact messages ----------
CREATE TABLE IF NOT EXISTS contact_messages (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(120) NOT NULL,
  email      VARCHAR(120) NULL,
  phone      VARCHAR(20)  NULL,
  subject    VARCHAR(160) NULL,
  message    TEXT NOT NULL,
  is_read    TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
--  Base content seed (company info, branches, FAQ, banners, gallery)
--  Product / category / brand data lives in seed_data.sql
-- ============================================================

-- Default admin.  Username: admin   Password: DarSales@2018
-- IMPORTANT: change immediately after first login (Admin > Change Password).
INSERT INTO admins (username,email,password_hash) VALUES
('admin','amir@darsales.in','$2y$12$5pgQW8tT0ZG9G3scXqk3z.TgaJAEuUTufMX4gPtuTZlOjsxDKKq/K')
ON DUPLICATE KEY UPDATE username=username;

-- Company / site settings (editable from Admin > Company Info)
INSERT INTO settings (skey,sval) VALUES
('company_name','DAR SALES COMPANY PVT. LTD.'),
('tagline','Quality Products • Best Wholesale Prices • Trusted Service'),
('owner','Amir Dar'),
('address','Bhaderwah, District Doda, Jammu & Kashmir, India'),
('phone','+91 9622253436'),
('whatsapp','919622253436'),
('email','amir@darsales.in'),
('website','https://darsales.shop'),
('gstin','01AAMCD9081H1ZK'),
('since','2018'),
('about_short','DAR SALES COMPANY PVT. LTD. is a trusted wholesale grocery supplier & distributor serving Bhaderwah, Kishtwar, Doda, Sungli and Jammu since 2018.'),
('about_long','Established in 2018 and led by Mr. Amir Dar, DAR SALES COMPANY PVT. LTD. has grown into one of the most trusted wholesale grocery and FMCG distributors across the Chenab Valley and Jammu region. We supply 190+ everyday essentials — rice, atta, pulses, oils, ghee, tea, spices, dry fruits, biscuits, household and personal-care products — to retailers, kirana stores, hotels, canteens and institutions at genuine wholesale prices. With five branches at Bhaderwah, Kishtwar, Doda, Sungli and Jammu, GST-compliant billing and reliable delivery, we make bulk buying simple and dependable.'),
('map_embed','https://www.google.com/maps?q=Bhaderwah,Jammu+and+Kashmir&output=embed'),
('facebook',''),
('instagram',''),
('business_hours','Mon–Sat: 9:00 AM – 8:00 PM'),
('razorpay_enabled','0'),
('currency','INR')
ON DUPLICATE KEY UPDATE sval=VALUES(sval);

-- Branches
INSERT INTO branches (name,address,phone,map_embed,sort_order,active) VALUES
('Bhaderwah (Head Office)','Main Market, Bhaderwah, District Doda, J&K 182222','+91 9622253436','https://www.google.com/maps?q=Bhaderwah,Jammu+and+Kashmir&output=embed',1,1),
('Kishtwar','Chowgan Road, Kishtwar, J&K 182204','+91 9622253436','https://www.google.com/maps?q=Kishtwar,Jammu+and+Kashmir&output=embed',2,1),
('Doda','Bus Stand Road, Doda, J&K 182202','+91 9622253436','https://www.google.com/maps?q=Doda,Jammu+and+Kashmir&output=embed',3,1),
('Sungli','Sungli, Bhaderwah, District Doda, J&K','+91 9622253436','https://www.google.com/maps?q=Sungli,Bhaderwah,Jammu+and+Kashmir&output=embed',4,1),
('Jammu','Transport Nagar, Jammu, J&K 180010','+91 9622253436','https://www.google.com/maps?q=Transport+Nagar,Jammu&output=embed',5,1);

-- FAQ
INSERT INTO faqs (question,answer,sort_order,active) VALUES
('What is the minimum order quantity?','We are a wholesale supplier, so most items are sold in bulk (cartons, sacks or multi-kg packs). There is no fixed minimum on the total order — you can mix products. Share your list on WhatsApp for a quick quotation.',1,1),
('Which areas do you deliver to?','We supply across Bhaderwah, Kishtwar, Doda, Sungli, Jammu and nearby areas of the Chenab Valley through our five branches. Delivery timelines and charges depend on location and order size.',2,1),
('How do I place a bulk order?','Use the Bulk Order page — add products, enter quantity, your name, mobile and address, then tap "Send on WhatsApp". Your complete order is sent instantly to +91 9622253436. You can also call or email us.',3,1),
('Do you provide GST invoices?','Yes. We are GST registered (GSTIN 01AAMCD9081H1ZK) and provide proper GST tax invoices with HSN codes for every order.',4,1),
('What payment methods do you accept?','We accept cash, bank transfer, UPI and — for online orders — secure payments via UPI, Debit/Credit Cards and Net Banking. Credit terms are available for regular retail partners.',5,1),
('Are prices negotiable for large quantities?','Yes. Prices shown are indicative wholesale rates. For large or repeat orders we offer better slab pricing — contact us for a custom quote.',6,1),
('Can I become a regular retail partner?','Absolutely. Many kirana stores, hotels and institutions across the region source from us monthly. Call +91 9622253436 to discuss partnership and credit terms.',7,1),
('Are the products fresh and genuine?','Yes. We deal only in genuine, branded and quality-checked stock with proper batch and expiry management. Loose items are sourced fresh and stored hygienically.',8,1);

-- Banners (text overlays; images can be set later from Admin > Banners)
INSERT INTO banners (title,subtitle,image,link,sort_order,active) VALUES
('Wholesale Grocery, Delivered Right','190+ everyday essentials at genuine wholesale prices across J&K','','products.php',1,1),
('Bulk Orders on WhatsApp','Build your list and send it in one tap — we handle the rest','','bulk-order.php',2,1),
('Trusted Since 2018','Serving Bhaderwah, Kishtwar, Doda, Sungli & Jammu','','about.php',3,1);
