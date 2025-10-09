<?php
// ไฟล์ cart.php

require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// สร้างตัวแปรสำหรับเก็บข้อมูลสินค้าในตะกร้าและยอดรวม
$cart_items = array();
$total_price = 0.00;

// ตรวจสอบว่ามีตะกร้าสินค้าใน session หรือไม่
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    // ดึง product_id ทั้งหมดออกมาจาก session cart
    $product_ids = array_keys($_SESSION['cart']);

    // แปลง array ของ ID เป็น string แบบ '1,2,3' เพื่อใช้ในคำสั่ง SQL IN (...)
    $ids_string = implode(',', $product_ids);

    // ดึงข้อมูลสินค้าทั้งหมดที่มี id ตรงกับในตะกร้า จากฐานข้อมูล
    $sql = "SELECT id, name, price, image FROM products WHERE id IN ($ids_string)";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $product_id = $row['id'];
        $quantity = $_SESSION['cart'][$product_id]['quantity'];
        
        // เก็บข้อมูลสินค้าพร้อมจำนวนลงใน array
        $cart_items[] = array(
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image' => $row['image'],
            'quantity' => $quantity,
            'subtotal' => $row['price'] * $quantity
        );
        
        // คำนวณยอดรวม
        $total_price += $row['price'] * $quantity;
    }
}
?>

<title>ตะกร้าสินค้า - ร้านค้าพระเครื่อง</title>

<div class="container mt-5">
    <h1 class="mb-4">ตะกร้าสินค้าของคุณ</h1>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-success">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']); // แสดงข้อความแล้วลบทิ้ง จะได้ไม่แสดงซ้ำ
            ?>
        </div>
    <?php endif; ?>


    <?php if (!empty($cart_items)): ?>
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="row mb-3 align-items-center">
                                <div class="col-2">
                                    <img src="uploads/<?php echo htmlspecialchars($item['image']); ?>" class="img-fluid rounded">
                                </div>
                                <div class="col-4">
                                    <?php echo htmlspecialchars($item['name']); ?><br>
                                    <small class="text-muted">ราคา: <?php echo number_format($item['price']); ?> บาท</small>
                                </div>
                                <div class="col-3">
                                    <form action="cart_action.php" method="POST" class="d-flex">
                                        <input type="hidden" name="action" value="update">
                                        <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                        <input type="number" class="form-control form-control-sm" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="1" readonly>
                                        </form>
                                </div>
                                <div class="col-2 text-end">
                                    <strong><?php echo number_format($item['subtotal']); ?></strong>
                                </div>
                                <div class="col-1 text-end">
                                    <form action="cart_action.php" method="POST">
                                         <input type="hidden" name="action" value="remove">
                                         <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                         <button type="submit" class="btn btn-sm btn-outline-danger">&times;</button>
                                    </form>
                                </div>
                            </div>
                            <hr>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">สรุปยอดสั่งซื้อ</h4>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>ยอดรวม</span>
                                <strong><?php echo number_format($total_price); ?> บาท</strong>
                            </li>
                        </ul>
                        <div class="d-grid mt-3">
                            <a href="checkout.php" class="btn btn-primary btn-lg">ดำเนินการสั่งซื้อ</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="text-center">
            <p>ตะกร้าสินค้าของคุณว่างเปล่า</p>
            <a href="index.php" class="btn btn-primary">กลับไปเลือกซื้อสินค้า</a>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>