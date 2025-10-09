<?php
// ไฟล์ admin/approve_action.php
session_start();
require_once '../includes/db_connect.php';

// --- Security Check: ตรวจสอบว่าเป็น Admin เท่านั้น ---
// นี่คือส่วนที่สำคัญมาก ต้องแน่ใจว่าคนที่จะรันไฟล์นี้ได้ต้องเป็น Admin เท่านั้น
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'admin') {
    // ถ้าไม่ใช่ Admin ให้ส่งกลับไปหน้าแรกทันที
    header("location: ../index.php");
    exit;
}

// ตรวจสอบว่ามีค่า id และ action ส่งมาหรือไม่
if (isset($_GET['id']) && isset($_GET['action'])) {
    $product_id = intval($_GET['id']);
    $action = $_GET['action'];

    $sql = ""; // เตรียมตัวแปรสำหรับเก็บคำสั่ง SQL

    if ($action == 'approve') {
        // ถ้า action คือ 'approve', ให้อัปเดต status เป็น 'approved'
        $sql = "UPDATE products SET status = 'approved' WHERE id = ?";
        $_SESSION['message'] = "อนุมัติสินค้าเรียบร้อยแล้ว";

    } elseif ($action == 'reject') {
        // ถ้า action คือ 'reject', ให้ลบสินค้านั้นออกจากระบบ
        // หมายเหตุ: อีกวิธีคือการสร้าง status 'rejected' แต่การลบจะง่ายกว่าสำหรับโปรเจกต์นี้
        $sql = "DELETE FROM products WHERE id = ?";
        $_SESSION['message'] = "ปฏิเสธ (ลบ) สินค้าเรียบร้อยแล้ว";
    }

    // --- ใช้ Prepared Statements เพื่อความปลอดภัย ---
    if ($sql != "") {
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $product_id); // "i" หมายถึงตัวแปรเป็น Integer
        mysqli_stmt_execute($stmt);
    }
}

// ไม่ว่าผลจะเป็นอย่างไร ให้ส่ง Admin กลับไปที่หน้าอนุมัติสินค้า
header("location: approve_products.php");
exit();
?>