<?php
// ไฟล์ admin/admin_header.php

// เริ่ม session เพื่อเข้าถึงข้อมูล session
session_start();

// --- Security Gatekeeper ---
// 1. ตรวจสอบว่า Login แล้วหรือยัง
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: ../login.php"); // ถ้ายังไม่ได้ login ให้กลับไปหน้า login
    exit;
}

// 2. ตรวจสอบว่ามีสิทธิ์เป็น admin หรือ seller หรือไม่
if ($_SESSION["role"] !== 'admin' && $_SESSION["role"] !== 'seller') {
    // ถ้าเป็น buyer หรือสิทธิ์อื่นๆ ให้ดีดกลับไปหน้าแรก
    header("location: ../index.php");
    exit;
}

// ตอนนี้เรารู้แล้วว่าผู้ใช้ที่เข้ามาเป็น admin หรือ seller แน่นอน
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="../css/style.css" rel="stylesheet">
    <link rel="icon" href="../uploads/favicon.png" type="image/png">
    <style>
        
        /* CSS สำหรับ Sidebar */
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        .main-container {
            display: flex;
            flex: 1;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            min-height: 100vh;
        }
        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 1rem;
        }
        .sidebar a:hover, .sidebar a.active {
            color: white;
            background-color: #495057;
        }
        .content {
            flex: 1;
            padding: 2rem;
        }
    </style>
</head>
<body>
<div class="main-container">
    <div class="sidebar p-3">
        <h4 class="text-white mb-4">ระบบจัดการ</h4>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="dashboard.php"><i class="bi bi-house-door-fill"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="manage_products.php"><i class="bi bi-box-seam-fill"></i> จัดการสินค้า</a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="view_appointments.php"><i class="bi bi-calendar-check-fill"></i> จัดการนัดหมาย</a>
            </li>

            <?php // --- เมนูเฉพาะ Admin --- ?>
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="approve_products.php"><i class="bi bi-patch-check-fill"></i> อนุมัติสินค้า</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="manage_users.php"><i class="bi bi-people-fill"></i> จัดการผู้ใช้</a>
                </li>
                 <li class="nav-item">
                    <a class="nav-link" href="view_orders.php"><i class="bi bi-receipt"></i> ดูรายการสั่งซื้อ</a>
                </li>
            <?php endif; ?>

            <hr class="text-white-50">

            <li class="nav-item">
                 <a class="nav-link" href="../index.php" target="_blank"><i class="bi bi-window-fullscreen"></i> ดูหน้าเว็บ</a>
            </li>
             <li class="nav-item">
                <a class="nav-link" href="../logout.php"><i class="bi bi-box-arrow-right"></i> ออกจากระบบ</a>
            </li>
        </ul>
    </div>

    <div class="content">