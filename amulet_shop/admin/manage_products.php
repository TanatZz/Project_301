<?php
// ไฟล์ admin/manage_products.php

// เรียกใช้ header ของระบบหลังบ้าน
require_once 'admin_header.php'; 
// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require_once '../includes/db_connect.php';

// --- ส่วน PHP: ดึงข้อมูลสินค้าตามสิทธิ์ผู้ใช้ ---

// เตรียมตัวแปรสำหรับเก็บข้อมูล
$products = [];
$sql_where_condition = ""; // เงื่อนไข SQL

// ตรวจสอบ ROLE ของผู้ใช้ที่ login อยู่
if ($_SESSION['role'] == 'admin') {
    // ถ้าเป็น Admin: ไม่ต้องมีเงื่อนไขเพิ่มเติม (ดึงข้อมูลทั้งหมด)
    $sql_where_condition = ""; 
} else {
    // ถ้าเป็น Seller: ให้ดึงเฉพาะสินค้าของตัวเอง (user_id ตรงกับของที่ login อยู่)
    $current_user_id = $_SESSION['user_id'];
    $sql_where_condition = "WHERE p.user_id = " . $current_user_id;
}

// คำสั่ง SQL หลัก: ดึงข้อมูลสินค้าพร้อมชื่อผู้ขาย (JOIN ตาราง users)
$sql = "SELECT p.*, u.username 
        FROM products AS p 
        JOIN users AS u ON p.user_id = u.id 
        $sql_where_condition
        ORDER BY p.created_at DESC";

$result = mysqli_query($conn, $sql);

// ตรวจสอบว่ามีข้อมูลหรือไม่ แล้วเก็บใน array $products
if (mysqli_num_rows($result) > 0) {
    while($row = mysqli_fetch_assoc($result)) {
        $products[] = $row;
    }
}
?>

<title>จัดการสินค้า - ระบบจัดการร้านค้า</title>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>จัดการสินค้า</h1>
    <a href="add_product.php" class="btn btn-success">
        <i class="bi bi-plus-circle-fill"></i> เพิ่มสินค้าใหม่
    </a>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">รูปภาพ</th>
                        <th scope="col">ชื่อสินค้า</th>
                        <th scope="col">ราคา</th>
                        <th scope="col">สถานะ</th>
                        <?php if ($_SESSION['role'] == 'admin'): ?>
                            <th scope="col">ผู้ขาย</th>
                        <?php endif; ?>
                        <th scope="col" class="text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($products)): ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" alt="" width="60" class="img-thumbnail">
                                </td>
                                <td class="align-middle"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="align-middle"><?php echo number_format($product['price']); ?></td>
                                <td class="align-middle">
                                    <?php 
                                        // แสดงสถานะเป็น Badge สีต่างๆ
                                        $status_class = '';
                                        if ($product['status'] == 'approved') {
                                            $status_class = 'bg-success';
                                        } elseif ($product['status'] == 'pending') {
                                            $status_class = 'bg-warning text-dark';
                                        } else {
                                            $status_class = 'bg-secondary';
                                        }
                                    ?>
                                    <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($product['status']); ?></span>
                                </td>
                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <td class="align-middle"><?php echo htmlspecialchars($product['username']); ?></td>
                                <?php endif; ?>
                                <td class="align-middle text-center">
                                    <a href="../product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-info" title="ดูรายละเอียด" target="_blank"><i class="bi bi-eye-fill"></i></a>
                                    <a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-warning" title="แก้ไข"><i class="bi bi-pencil-fill"></i></a>
                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-danger" title="ลบ" onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบสินค้านี้?')"><i class="bi bi-trash-fill"></i></a>    
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?php echo ($_SESSION['role'] == 'admin') ? '6' : '5'; ?>" class="text-center">ไม่พบข้อมูลสินค้า</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// เรียกใช้ footer ของระบบหลังบ้าน
require_once 'admin_footer.php'; 
?>