<?php
// ไฟล์ admin/appointment_action.php
session_start();
require_once '../includes/db_connect.php';

// --- Security Check: ต้อง Login และเป็น Admin หรือ Seller ---
if (!isset($_SESSION["loggedin"]) || !in_array($_SESSION['role'], ['admin', 'seller'])) {
    header("location: ../login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['action']) && isset($_GET['product_id'])) {
    $appointment_id = intval($_GET['id']);
    $action = $_GET['action'];
    $product_id = intval($_GET['product_id']); // รับ product_id มาด้วย
    
    // --- เริ่ม Transaction เพื่อให้แน่ใจว่าทำงาน 2 อย่างพร้อมกัน ---
    mysqli_begin_transaction($conn);
    try {
        if ($action == 'confirm') {
            // 1. อัปเดตตารางนัดหมาย
            $sql1 = "UPDATE appointments SET status = 'confirmed' WHERE id = ?";
            
            // 2. อัปเดตตารางสินค้า (สำคัญ!)
            // เปลี่ยนสถานะเป็น 'pending' (รอตรวจสอบ) เพื่อซ่อนจากหน้าเว็บ
            // ป้องกันคนอื่นมาซื้อตัดหน้า
            $sql2 = "UPDATE products SET status = 'pending' WHERE id = ?";
            $_SESSION['message'] = "ยืนยันนัดหมายเรียบร้อยแล้ว (สินค้าถูกซ่อนจากหน้าเว็บชั่วคราว)";

        } elseif ($action == 'cancel') {
            // 1. อัปเดตตารางนัดหมาย
            $sql1 = "UPDATE appointments SET status = 'cancelled' WHERE id = ?";
            
            // 2. อัปเดตตารางสินค้า (สำคัญ!)
            // เปลี่ยนสถานะกลับเป็น 'approved' เพื่อให้กลับไปขายหน้าเว็บได้
            $sql2 = "UPDATE products SET status = 'approved' WHERE id = ?";
            $_SESSION['message'] = "ยกเลิกนัดหมายเรียบร้อยแล้ว (สินค้ากลับสู่การขาย)";
        }

        // รันคำสั่งที่ 1
        $stmt1 = mysqli_prepare($conn, $sql1);
        mysqli_stmt_bind_param($stmt1, "i", $appointment_id);
        mysqli_stmt_execute($stmt1);

        // รันคำสั่งที่ 2
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "i", $product_id);
        mysqli_stmt_execute($stmt2);

        // ถ้าสำเร็จทั้ง 2 คำสั่ง
        mysqli_commit($conn);

    } catch (mysqli_sql_exception $exception) {
        mysqli_rollback($conn); // ถ้ามีอะไรพลาด ให้ยกเลิกทั้งหมด
        $_SESSION['message'] = "เกิดข้อผิดพลาด: " . $exception->getMessage();
    }
}

// ส่งกลับไปหน้าจัดการนัดหมาย
header("location: view_appointments.php");
exit();
?>