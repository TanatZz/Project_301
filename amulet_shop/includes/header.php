<?php
// ไฟล์ includes/header.php

// เริ่มต้น session ในทุกหน้าที่เรียกใช้ header นี้
// เพื่อให้เราสามารถเข้าถึงข้อมูล session ของผู้ใช้ได้
session_start();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/amulet_shop/css/style.css" rel="stylesheet">
    <link rel="icon" href="./uploads/favicon.png" type="image/png">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <strong>ร้านพระเครื่องมงคล</strong>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    
                    <?php // --- ส่วนตรวจสอบการ Login เพื่อเปลี่ยนเมนู --- ?>

                    <?php if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="#">สวัสดี, <?php echo htmlspecialchars($_SESSION["username"]); ?></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="cart.php">ตะกร้าสินค้า</a>
                        </li>

                        <?php // ตรวจสอบว่า role เป็น admin หรือ seller หรือไม่
                            if (isset($_SESSION['role']) && ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'seller')): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="admin/dashboard.php">ระบบจัดการ</a>
                                </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link" href="logout.php">ออกจากระบบ</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="login.php">เข้าสู่ระบบ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="register.php">สมัครสมาชิก</a>
                        </li>
                    <?php endif; ?>

                </ul>
            </div>
        </div>
    </nav>