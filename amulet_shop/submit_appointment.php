<?php
// ไฟล์ submit_appointment.php
session_start();
require_once 'includes/db_connect.php';

// --- 1. ตรวจสอบสิทธิ์ (ต้อง Login และ ส่งแบบ POST) ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- 2. ดึงข้อมูลจากฟอร์ม ---
    $product_id = intval($_POST['product_id']);
    $seller_id = intval($_POST['seller_id']);
    $buyer_id = $_SESSION['user_id'];
    
    // --- [เพิ่มใหม่] รับค่า branch_id ---
    $branch_id = intval($_POST['branch_id']);
    
    $requested_date = $_POST['requested_date'];
    $requested_time = $_POST['requested_time'];
    $message = trim($_POST['message']); 

    // --- 3. ตรวจสอบเงื่อนไข ---
    if ($buyer_id == $seller_id) {
        header("Location: product_detail.php?id=" . $product_id);
        exit;
    }
    if (empty($branch_id)) { // ตรวจสอบว่าเลือกสาขามา
        $_SESSION['message'] = "เกิดข้อผิดพลาด: คุณไม่ได้เลือกสาขา";
        header("Location: request_appointment.php?id=" . $product_id);
        exit;
    }

    $requested_datetime = $requested_date . ' ' . $requested_time . ':00';

    // --- 4. [แก้ไข] บันทึกข้อมูลลงฐานข้อมูล (เพิ่ม branch_id) ---
    $sql = "INSERT INTO appointments (product_id, buyer_id, seller_id, branch_id, requested_date, message, status) 
            VALUES (?, ?, ?, ?, ?, ?, 'pending')";

    $stmt = mysqli_prepare($conn, $sql);
    
    // "iiisss" คือประเภทของตัวแปร:
    // i = product_id
    // i = buyer_id
    // i = seller_id
    // i = branch_id (ใหม่)
    // s = requested_datetime
    // s = message
    mysqli_stmt_bind_param($stmt, "iiiiss", $product_id, $buyer_id, $seller_id, $branch_id, $requested_datetime, $message);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['message'] = "ส่งคำขอนัดหมายเรียบร้อยแล้ว! Admin จะตรวจสอบและยืนยันนัดหมายเร็วๆ นี้";
    } else {
        $_SESSION['message'] = "เกิดข้อผิดพลาดในการส่งคำขอ กรุณาลองใหม่อีกครั้ง";
    }

    header("Location: product_detail.php?id=" . $product_id);
    exit();

} else {
    header("location: index.php");
    exit();
}
?>