<?php
// ไฟล์ admin/dashboard.php

// เรียกใช้ header ของระบบหลังบ้าน
// header จะทำหน้าที่ตรวจสอบสิทธิ์และแสดงเมนูไปในตัว
require_once 'admin_header.php'; 
?>

<title>Dashboard - ระบบจัดการร้านค้า</title>

<h1 class="mb-4">Dashboard</h1>
<p>ยินดีต้อนรับสู่ระบบจัดการร้านค้า, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>!</p>
<p>บทบาทของคุณคือ: <span class="badge bg-success"><?php echo ucfirst($_SESSION["role"]); ?></span></p>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">จัดการสินค้า</h5>
                <p class="card-text">เพิ่ม, แก้ไข, หรือลบรายการสินค้าของคุณ</p>
                <a href="#" class="btn btn-primary">ไปที่หน้าจัดการสินค้า</a>
            </div>
        </div>
    </div>
    
    <?php // การ์ดนี้จะแสดงให้ Admin เห็นเท่านั้น ?>
    <?php if ($_SESSION['role'] == 'admin'): ?>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">อนุมัติสินค้าที่รออยู่</h5>
                <p class="card-text">ตรวจสอบและอนุมัติสินค้าที่ผู้ขายรายอื่นลงไว้</p>
                <a href="#" class="btn btn-warning">ไปที่หน้าอนุมัติสินค้า</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php 
// เรียกใช้ footer ของระบบหลังบ้าน
require_once 'admin_footer.php'; 
?>