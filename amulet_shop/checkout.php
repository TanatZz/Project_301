<?php
// ไฟล์ checkout.php

require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// --- การตรวจสอบสิทธิ์เข้าถึง ---

// 1. ตรวจสอบว่า Login แล้วหรือยัง? ถ้ายัง ให้ส่งไปหน้า login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// 2. ตรวจสอบว่ามีสินค้าในตะกร้าหรือไม่? ถ้าไม่มี ให้ส่งไปหน้าตะกร้า
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("location: cart.php");
    exit;
}

// --- ดึงข้อมูลสินค้าในตะกร้าเพื่อแสดงสรุป (เหมือนในหน้า cart.php) ---
$cart_items = array();
$total_price = 0.00;
$product_ids = array_keys($_SESSION['cart']);
$ids_string = implode(',', $product_ids);
$sql_cart = "SELECT id, name, price FROM products WHERE id IN ($ids_string)";
$result_cart = mysqli_query($conn, $sql_cart);
while ($row = mysqli_fetch_assoc($result_cart)) {
    $quantity = $_SESSION['cart'][$row['id']]['quantity'];
    $cart_items[] = array(
        'id' => $row['id'],
        'name' => $row['name'],
        'price' => $row['price'],
        'quantity' => $quantity,
        'subtotal' => $row['price'] * $quantity
    );
    $total_price += $row['price'] * $quantity;
}


// --- ส่วนประมวลผลฟอร์มเมื่อมีการกดยืนยันการสั่งซื้อ ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // รับที่อยู่สำหรับจัดส่ง
    $shipping_address = mysqli_real_escape_string($conn, $_POST['shipping_address']);

    // ตรวจสอบว่ากรอกที่อยู่หรือไม่
    if(!empty($shipping_address)) {
        
        // --- เริ่มต้น Transaction ---
        // Transaction ช่วยให้แน่ใจว่าถ้ามีคำสั่ง SQL ใดผิดพลาดระหว่างทาง
        // คำสั่งทั้งหมดที่ทำไปก่อนหน้าจะถูกยกเลิกทั้งหมด ป้องกันข้อมูลที่ไม่สมบูรณ์
        mysqli_begin_transaction($conn);

        try {
            // 1. บันทึกข้อมูลลงในตาราง `orders`
            $user_id = $_SESSION['user_id'];
            $sql_order = "INSERT INTO orders (user_id, total_amount, shipping_address, order_status) VALUES ('$user_id', '$total_price', '$shipping_address', 'pending')";
            mysqli_query($conn, $sql_order);

            // 2. ดึง ID ของออเดอร์ล่าสุดที่เพิ่งสร้างขึ้นมา
            $order_id = mysqli_insert_id($conn);

            // 3. เตรียมคำสั่งสำหรับบันทึกรายการสินค้าในออเดอร์
            $sql_items = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql_items);

            // 4. วนลูปเพื่อบันทึกสินค้าแต่ละชิ้นในตะกร้าลงใน `order_items`
            foreach($cart_items as $item) {
                mysqli_stmt_bind_param($stmt, "iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
                mysqli_stmt_execute($stmt);

                // 5. อัปเดตสถานะสินค้าในตาราง products ให้เป็น 'sold'
                $sql_update_product = "UPDATE products SET status = 'sold' WHERE id = ?";
                $stmt_update_product = mysqli_prepare($conn, $sql_update_product);
                mysqli_stmt_bind_param($stmt_update_product, "i", $item['id']);
                mysqli_stmt_execute($stmt_update_product);

            }

            

            // --- ถ้าทุกอย่างสำเร็จ ---
            mysqli_commit($conn); // ยืนยันการเปลี่ยนแปลงข้อมูลทั้งหมด

            // 5. ล้างตะกร้าสินค้า
            unset($_SESSION['cart']);

            // 6. สร้างข้อความแจ้งเตือนและส่งผู้ใช้กลับไปหน้าแรก
            $_SESSION['message'] = "สั่งซื้อสินค้าเรียบร้อยแล้ว! ขอบคุณครับ";
            header("location: index.php");
            exit();

        } catch (mysqli_sql_exception $exception) {
            // --- ถ้ามีข้อผิดพลาดเกิดขึ้น ---
            mysqli_rollback($conn); // ยกเลิกการเปลี่ยนแปลงทั้งหมด
            $error = "เกิดข้อผิดพลาดในการบันทึกการสั่งซื้อ กรุณาลองใหม่อีกครั้ง";
        }
    } else {
        $error = "กรุณากรอกที่อยู่สำหรับจัดส่ง";
    }
}
?>

<title>ยืนยันการสั่งซื้อ - ร้านค้าพระเครื่อง</title>

<div class="container mt-5">
    <h1 class="mb-4">ยืนยันการสั่งซื้อ</h1>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">ข้อมูลสำหรับจัดส่ง</h4>
                    <form action="checkout.php" method="POST">
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">ที่อยู่สำหรับจัดส่ง</label>
                            <textarea class="form-control" name="shipping_address" id="shipping_address" rows="5" required></textarea>
                        </div>
                        <p class="text-muted">
                           นี่เป็นระบบจำลองการสั่งซื้อเพื่อการศึกษา จะไม่มีการชำระเงินหรือจัดส่งสินค้าจริง
                        </p>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">ยืนยันการสั่งซื้อ</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">สรุปรายการ</h4>
                    <?php foreach ($cart_items as $item): ?>
                        <div class="d-flex justify-content-between mb-2">
                            <span><?php echo htmlspecialchars($item['name']); ?> (x<?php echo $item['quantity']; ?>)</span>
                            <span><?php echo number_format($item['subtotal']); ?></span>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>ยอดรวมทั้งสิ้น</span>
                        <span><?php echo number_format($total_price); ?> บาท</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php
require_once 'includes/footer.php';
?>