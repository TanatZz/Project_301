<?php
// ไฟล์ admin/delete_product.php
session_start();
require_once '../includes/db_connect.php';

// --- Security Check: ตรวจสอบว่าเป็น Admin หรือ Seller เท่านั้น ---
if (!isset($_SESSION["loggedin"]) || !isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'seller'])) {
    header("location: ../login.php");
    exit;
}

// 1. ตรวจสอบว่ามี id ส่งมาใน URL หรือไม่
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // 2. ดึงข้อมูลสินค้าที่จะลบ เพื่อตรวจสอบสิทธิ์และชื่อไฟล์รูปภาพ
    $sql_select = "SELECT user_id, image FROM products WHERE id = ?";
    $stmt_select = mysqli_prepare($conn, $sql_select);
    mysqli_stmt_bind_param($stmt_select, "i", $product_id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        // --- Security Check: ตรวจสอบสิทธิ์การลบ ---
        if ($_SESSION['role'] == 'admin' || $product['user_id'] == $_SESSION['user_id']) {
            
            // 3. ลบไฟล์รูปภาพออกจากเซิร์ฟเวอร์
            $image_path = '../uploads/' . $product['image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
            
            // 4. ลบข้อมูลออกจากฐานข้อมูล
            $sql_delete = "DELETE FROM products WHERE id = ?";
            $stmt_delete = mysqli_prepare($conn, $sql_delete);
            mysqli_stmt_bind_param($stmt_delete, "i", $product_id);
            if (mysqli_stmt_execute($stmt_delete)) {
                 $_SESSION['message'] = "ลบสินค้าเรียบร้อยแล้ว";
            } else {
                 $_SESSION['error'] = "เกิดข้อผิดพลาดในการลบข้อมูล";
            }

        } else {
             $_SESSION['error'] = "คุณไม่มีสิทธิ์ลบสินค้านี้";
        }
    } else {
        $_SESSION['error'] = "ไม่พบสินค้าที่ต้องการลบ";
    }
}

// ส่งผู้ใช้กลับไปหน้าจัดการสินค้า
header("location: manage_products.php");
exit();
?>