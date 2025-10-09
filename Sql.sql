-- สร้างฐานข้อมูลชื่อ amulet_shop หากยังไม่มีอยู่ และกำหนดชุดอักขระเป็น utf8mb4 เพื่อรองรับภาษาไทย
CREATE DATABASE IF NOT EXISTS `amulet_shop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- เลือกใช้ฐานข้อมูล amulet_shop
USE `amulet_shop`;

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `users`
-- ตารางนี้ใช้สำหรับเก็บข้อมูลผู้ใช้งานทั้งหมดในระบบ
--
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,                     -- รหัสผู้ใช้ เป็นตัวเลขที่ไม่ซ้ำกัน และเพิ่มขึ้นอัตโนมัติ
  `username` VARCHAR(50) NOT NULL,                          -- ชื่อผู้ใช้ ต้องไม่ซ้ำกับคนอื่น
  `password` VARCHAR(255) NOT NULL,                         -- รหัสผ่าน จะถูกเข้ารหัสก่อนเก็บลงฐานข้อมูล
  `role` ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer', -- บทบาทของผู้ใช้ มีได้ 3 ค่า เริ่มต้นเป็น 'buyer'
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,  -- วันที่และเวลาที่สมัคร จะถูกใส่ให้โดยอัตโนมัติ
  PRIMARY KEY (`id`),                                       -- กำหนดให้ `id` เป็น Primary Key
  UNIQUE KEY `username` (`username`)                        -- กำหนดให้ `username` ต้องไม่ซ้ำกัน
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- --------------------------------------------------------

--
-- โครงสร้างตาราง `categories`
-- ตารางนี้ใช้สำหรับเก็บหมวดหมู่ของพระเครื่อง
--
CREATE TABLE `categories` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,                             -- ชื่อหมวดหมู่ เช่น พระสมเด็จ, เหรียญ
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `products`
-- ตารางนี้ใช้สำหรับเก็บข้อมูลสินค้า (พระเครื่อง) ทั้งหมด
--
CREATE TABLE `products` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,                             -- ชื่อพระเครื่อง
  `description` TEXT NOT NULL,                              -- รายละเอียดพระเครื่อง
  `price` DECIMAL(10,2) NOT NULL,                           -- ราคา (เก็บเป็นทศนิยม 2 ตำแหน่ง)
  `image` VARCHAR(255) NOT NULL,                            -- ชื่อไฟล์รูปภาพ
  `category_id` INT(11) NOT NULL,                           -- รหัสหมวดหมู่ (เพื่ออ้างอิงไปยังตาราง categories)
  `user_id` INT(11) NOT NULL,                               -- รหัสผู้ขาย (เพื่ออ้างอิงไปยังตาราง users)
  `status` ENUM('pending','approved','sold') NOT NULL DEFAULT 'pending', -- สถานะสินค้า เริ่มต้นเป็น 'pending' (รออนุมัติ)
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`),                        -- สร้าง Index เพื่อให้ค้นหาตาม category_id ได้เร็วขึ้น
  KEY `user_id` (`user_id`)                                 -- สร้าง Index เพื่อให้ค้นหาตาม user_id ได้เร็วขึ้น
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `orders`
-- ตารางนี้ใช้สำหรับเก็บข้อมูลการสั่งซื้อโดยรวม
--
CREATE TABLE `orders` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,                               -- รหัสผู้ที่สั่งซื้อ
  `total_amount` DECIMAL(10,2) NOT NULL,                    -- ยอดรวมของออเดอร์
  `shipping_address` TEXT NOT NULL,                         -- ที่อยู่ในการจัดส่ง
  `order_status` ENUM('pending','paid','shipped') NOT NULL DEFAULT 'pending', -- สถานะการสั่งซื้อ
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- โครงสร้างตาราง `order_items`
-- ตารางนี้ใช้เก็บว่าใน 1 ออเดอร์ มีสินค้าชิ้นไหนบ้าง (เป็นตารางลูกของ orders)
--
CREATE TABLE `order_items` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `order_id` INT(11) NOT NULL,                              -- รหัสออเดอร์ (อ้างอิงไปยังตาราง orders)
  `product_id` INT(11) NOT NULL,                            -- รหัสสินค้า (อ้างอิงไปยังตาราง products)
  `quantity` INT(11) NOT NULL,                              -- จำนวนที่สั่ง
  `price` DECIMAL(10,2) NOT NULL,                           -- ราคาของสินค้า ณ ตอนที่สั่งซื้อ
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- การสร้าง Foreign Key Constraints
-- ส่วนนี้คือการสร้าง "ความสัมพันธ์" ระหว่างตาราง
-- เพื่อให้แน่ใจว่าข้อมูลถูกต้อง เช่น สินค้าต้องมีหมวดหมู่ที่มีอยู่จริง
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`),
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);