<?php
// ไฟล์ admin/approve_products.php

require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// ตรวจสอบซ้ำอีกครั้งว่าใช่ Admin หรือไม่ (เพื่อความปลอดภัยสูงสุด)
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</div>";
    require_once 'admin_footer.php';
    exit();
}

// ดึงข้อมูลสินค้าทั้งหมดที่สถานะเป็น 'pending' เท่านั้น
$sql = "SELECT p.*, u.username 
        FROM products AS p
        JOIN users AS u ON p.user_id = u.id
        WHERE p.status = 'pending'
        ORDER BY p.created_at ASC";

$result = mysqli_query($conn, $sql);
$pending_products = mysqli_fetch_all($result, MYSQLI_ASSOC);

?>

<title>อนุมัติสินค้า - ระบบจัดการร้านค้า</title>

<h1>รายการสินค้าที่รอการอนุมัติ</h1>

<?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>รูปภาพ</th>
                        <th>ชื่อสินค้า</th>
                        <th>ราคา</th>
                        <th>ผู้ขาย</th>
                        <th class="text-center">การกระทำ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pending_products)): ?>
                        <?php foreach ($pending_products as $product): ?>
                            <tr>
                                <td><img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" width="60" class="img-thumbnail"></td>
                                <td class="align-middle"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="align-middle"><?php echo number_format($product['price']); ?></td>
                                <td class="align-middle"><?php echo htmlspecialchars($product['username']); ?></td>
                                <td class="align-middle text-center">
                                    <a href="approve_action.php?id=<?php echo $product['id']; ?>&action=approve" class="btn btn-sm btn-success">
                                        <i class="bi bi-check-circle-fill"></i> อนุมัติ
                                    </a>
                                    <a href="approve_action.php?id=<?php echo $product['id']; ?>&action=reject" class="btn btn-sm btn-danger" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะปฏิเสธ (ลบ) สินค้านี้?')">
                                        <i class="bi bi-x-circle-fill"></i> ปฏิเสธ
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">ไม่มีสินค้าที่รอการอนุมัติในขณะนี้</td>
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