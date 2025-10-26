<?php
// ไฟล์ submit_appointment.php
// ไฟล์นี้ไม่มีส่วนแสดงผล HTML จะทำงานเบื้องหลังเท่านั้น

// เริ่ม session เพื่อเข้าถึงข้อมูลผู้ซื้อ
session_start();
require_once 'includes/db_connect.php';

// --- 1. ตรวจสอบสิทธิ์ (ต้อง Login แล้วเท่านั้น) ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// --- 2. ตรวจสอบว่าข้อมูลถูกส่งมาแบบ POST เท่านั้น ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 3. ดึงข้อมูลจากฟอร์ม ---
    $product_id = intval($_POST['product_id']);
    $seller_id = intval($_POST['seller_id']);
    $requested_date = $_POST['requested_date']; // ค่าที่ได้จะเป็น 'Y-m-d'
    $requested_time = $_POST['requested_time']; // ค่าที่ได้จะเป็น 'H:i'
    
    // กรองข้อความ (ใช้ prepared statement จึงปลอดภัยระดับหนึ่ง)
    $message = trim($_POST['message']); 
    
    // --- 4. ดึง ID ผู้ซื้อจาก Session ---
    $buyer_id = $_SESSION['user_id'];

    // --- 5. ตรวจสอบซ้ำ (กันการปลอมแปลง): ห้ามนัดสินค้าตัวเอง ---
    if ($buyer_id == $seller_id) {
        // ถ้าเป็นเจ้าของสินค้า พยายามส่งฟอร์มมา ให้ดีดกลับไป
        header("Location: product_detail.php?id=" . $product_id);
        exit;
    }

    // --- 6. รวมวันที่และเวลาให้เป็น DATETIME format ที่ SQL ยอมรับ ---
    // (Y-m-d H:i:s)
    $requested_datetime = $requested_date . ' ' . $requested_time . ':00';

    // --- 7. บันทึกข้อมูลลงฐานข้อมูล (ตาราง appointments) ---
    $sql = "INSERT INTO appointments (product_id, buyer_id, seller_id, requested_date, message, status) 
            VALUES (?, ?, ?, ?, ?, 'pending')";

    $stmt = mysqli_prepare($conn, $sql);
    
    // "iiiss" คือประเภทของตัวแปร:
    // i = integer (product_id)
    // i = integer (buyer_id)
    // i = integer (seller_id)
    // s = string (requested_datetime)
    // s = string (message)
    mysqli_stmt_bind_param($stmt, "iiiss", $product_id, $buyer_id, $seller_id, $requested_datetime, $message);

    // 8. รันคำสั่ง
    if (mysqli_stmt_execute($stmt)) {
        // ถ้าสำเร็จ: สร้างข้อความแจ้งเตือน
        $_SESSION['message'] = "ส่งคำขอนัดหมายเรียบร้อยแล้ว! ผู้ขายจะตรวจสอบและติดต่อกลับไป";
    } else {
        // ถ้าไม่สำเร็จ: สร้างข้อความ Error
        $_SESSION['message'] = "เกิดข้อผิดพลาดในการส่งคำขอ กรุณาลองใหม่อีกครั้ง";
    }

    // 9. ส่งผู้ใช้กลับไปที่หน้ารายละเอียดสินค้าเดิม
    header("Location: product_detail.php?id=" . $product_id);
    exit();

} else {
    // ถ้าไม่ได้เข้ามาแบบ POST (เช่น พิมพ์ URL ตรงๆ) ให้ส่งกลับหน้าแรก
    header("location: index.php");
    exit();
}
?>