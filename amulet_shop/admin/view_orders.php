<?php
// ไฟล์ admin/view_orders.php

require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Security Check: หน้านี้สำหรับ Admin เท่านั้น
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</div>";
    require_once 'admin_footer.php';
    exit();
}

// ดึงข้อมูล orders ทั้งหมด JOIN กับตาราง users เพื่อเอาชื่อผู้ซื้อ
$sql = "SELECT o.*, u.username 
        FROM orders AS o
        JOIN users AS u ON o.user_id = u.id
        ORDER BY o.created_at DESC";

$result = mysqli_query($conn, $sql);
$orders = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<title>รายการสั่งซื้อ - ระบบจัดการร้านค้า</title>

<h1>รายการสั่งซื้อทั้งหมด</h1>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Order ID</th>
                        <th>ลูกค้า</th>
                        <th>วันที่สั่งซื้อ</th>
                        <th>ยอดรวม</th>
                        <th>สถานะ</th>
                        <th class="text-center">รายละเอียด</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($orders)): ?>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="align-middle">#<?php echo $order['id']; ?></td>
                                <td class="align-middle"><?php echo htmlspecialchars($order['username']); ?></td>
                                <td class="align-middle"><?php echo date("d/m/Y H:i", strtotime($order['created_at'])); ?></td>
                                <td class="align-middle"><?php echo number_format($order['total_amount']); ?> บาท</td>
                                <td class="align-middle"><span class="badge bg-info text-dark"><?php echo ucfirst($order['order_status']); ?></span></td>
                                <td class="align-middle text-center">
                                    <a href="order_detail.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-search"></i> ดูรายละเอียด
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">ยังไม่มีรายการสั่งซื้อ</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
require_once 'admin_footer.php'; 
?>