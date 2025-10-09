<?php
// ไฟล์ cart_action.php
// ไฟล์นี้จะไม่มีส่วนแสดงผล HTML แต่จะทำการจัดการ Session ของตะกร้าสินค้า
// แล้วย้ายผู้ใช้กลับไปยังหน้าที่เหมาะสม

session_start();
require_once 'includes/db_connect.php';

// 1. ตรวจสอบว่ามีการส่ง action มาหรือไม่
if (isset($_POST['action']) && !empty($_POST['action'])) {

    // --- กรณี: เพิ่มสินค้าลงตะกร้า (add) ---
    if ($_POST['action'] == 'add' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
        if ($quantity < 1) $quantity = 1;

        // ตรวจสอบว่ามีสินค้าชิ้นนี้ในตะกร้าอยู่แล้วหรือไม่
        // สำหรับร้านพระเครื่อง เราจะไม่อนุญาตให้เพิ่มซ้ำ
        if(isset($_SESSION['cart'][$product_id])) {
            // อาจจะแจ้งเตือนว่ามีสินค้าในตะกร้าแล้ว
             $_SESSION['message'] = "คุณมีพระเครื่ององค์นี้ในตะกร้าแล้ว";
        } else {
             // ถ้ายังไม่มี ให้เพิ่มเข้าไปใหม่
            $_SESSION['cart'][$product_id] = array('quantity' => $quantity);
             $_SESSION['message'] = "เพิ่มสินค้าลงในตะกร้าเรียบร้อยแล้ว";
        }

        // ส่งผู้ใช้กลับไปยังหน้ารายละเอียดสินค้าเดิม
        header('Location: product_detail.php?id=' . $product_id);
        exit();
    }

    // --- กรณี: อัปเดตจำนวนสินค้า (update) ---
    if ($_POST['action'] == 'update' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        $quantity = intval($_POST['quantity']);

        // ถ้าจำนวนน้อยกว่า 1 ให้ลบออกจากตะกร้า
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id]['quantity'] = $quantity;
        } else {
            unset($_SESSION['cart'][$product_id]); // unset() คือการลบตัวแปร
        }

        // ส่งผู้ใช้กลับไปที่หน้าตะกร้า
        header('Location: cart.php');
        exit();
    }

    // --- กรณี: ลบสินค้าออกจากตะกร้า (remove) ---
    if ($_POST['action'] == 'remove' && isset($_POST['product_id'])) {
        $product_id = intval($_POST['product_id']);
        unset($_SESSION['cart'][$product_id]);
        $_SESSION['message'] = "ลบสินค้าออกจากตะกร้าแล้ว";
        // ส่งผู้ใช้กลับไปที่หน้าตะกร้า
        header('Location: cart.php');
        exit();
    }
}

// ถ้าไม่มี action อะไรเลย ให้ส่งกลับไปหน้าแรก
header('Location: index.php');
exit();