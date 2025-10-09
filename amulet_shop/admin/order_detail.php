<?php
// ไฟล์ admin/order_detail.php
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Security Check: Admin เท่านั้น
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</div>";
    require_once 'admin_footer.php';
    exit();
}

// ตรวจสอบว่ามี id ส่งมาหรือไม่
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: view_orders.php");
    exit();
}
$order_id = intval($_GET['id']);

// --- ดึงข้อมูลหลักของ Order ---
$sql_order = "SELECT o.*, u.username FROM orders AS o JOIN users AS u ON o.user_id = u.id WHERE o.id = ?";
$stmt_order = mysqli_prepare($conn, $sql_order);
mysqli_stmt_bind_param($stmt_order, "i", $order_id);
mysqli_stmt_execute($stmt_order);
$result_order = mysqli_stmt_get_result($stmt_order);
$order = mysqli_fetch_assoc($result_order);

// --- ดึงรายการสินค้าใน Order นั้นๆ ---
$sql_items = "SELECT oi.*, p.name, p.image 
              FROM order_items AS oi 
              JOIN products AS p ON oi.product_id = p.id 
              WHERE oi.order_id = ?";
$stmt_items = mysqli_prepare($conn, $sql_items);
mysqli_stmt_bind_param($stmt_items, "i", $order_id);
mysqli_stmt_execute($stmt_items);
$result_items = mysqli_stmt_get_result($stmt_items);
$order_items = mysqli_fetch_all($result_items, MYSQLI_ASSOC);

?>
<title>รายละเอียด Order #<?php echo $order['id']; ?></title>

<a href="view_orders.php" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> กลับไปหน้ารายการ</a>
<h1>รายละเอียด Order #<?php echo $order['id']; ?></h1>

<?php if ($order): ?>
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">รายการสินค้า</div>
            <div class="card-body">
                <?php foreach ($order_items as $item): ?>
                    <div class="d-flex align-items-center mb-3">
                        <img src="../uploads/<?php echo htmlspecialchars($item['image']); ?>" width="80" class="img-thumbnail me-3">
                        <div>
                            <strong><?php echo htmlspecialchars($item['name']); ?></strong><br>
                            จำนวน: <?php echo $item['quantity']; ?> x <?php echo number_format($item['price']); ?> บาท
                        </div>
                        <div class="ms-auto fw-bold">
                            <?php echo number_format($item['quantity'] * $item['price']); ?> บาท
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">ข้อมูลการสั่งซื้อ</div>
            <div class="card-body">
                <p><strong>ลูกค้า:</strong> <?php echo htmlspecialchars($order['username']); ?></p>
                <p><strong>วันที่สั่ง:</strong> <?php echo date("d/m/Y H:i", strtotime($order['created_at'])); ?></p>
                <p><strong>สถานะ:</strong> <span class="badge bg-info text-dark"><?php echo ucfirst($order['order_status']); ?></span></p>
                <hr>
                <p><strong>ที่อยู่สำหรับจัดส่ง:</strong></p>
                <p><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></p>
                <hr>
                <div class="d-flex justify-content-between fs-5 fw-bold">
                    <span>ยอดรวม:</span>
                    <span><?php echo number_format($order['total_amount']); ?> บาท</span>
                </div>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <div class="alert alert-danger">ไม่พบข้อมูลการสั่งซื้อ</div>
<?php endif; ?>

<?php 
require_once 'admin_footer.php'; 
?>