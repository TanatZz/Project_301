<?php
// ไฟล์ product_detail.php

require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// --- ส่วน PHP: ดึงข้อมูลสินค้าจาก ID ที่ส่งมา ---

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // 3. เตรียมคำสั่ง SQL
    // p.* (products.*) จะดึงคอลัมน์ใหม่ `sales_method` มาให้เราโดยอัตโนมัติ
    $sql = "SELECT p.*, c.name AS category_name, u.username AS seller_name
            FROM products AS p
            JOIN categories AS c ON p.category_id = c.id
            JOIN users AS u ON p.user_id = u.id
            WHERE p.id = $product_id AND p.status = 'approved'"; // <-- ยังคงดึงเฉพาะสินค้าที่ 'approved' เท่านั้น

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $product = mysqli_fetch_assoc($result);
    } else {
        // ถ้าไม่เจอสินค้า (อาจเพราะ id ไม่มี, ยังไม่ approved, หรือถูกขายไปแล้ว)
        $error = "ไม่พบสินค้านี้ในระบบ หรือสินค้าถูกขายไปแล้ว";
    }
} else {
    $error = "URL ไม่ถูกต้อง";
}

?>

<title><?php echo isset($product) ? htmlspecialchars($product['name']) : 'ไม่พบสินค้า'; ?> - ร้านค้าพระเครื่อง</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<div class="container mt-5">
    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']); 
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center">
            <p><?php echo $error; ?></p>
            <a href="index.php" class="btn btn-primary">กลับไปหน้าแรก</a>
        </div>
    <?php elseif (isset($product)): ?>
        <div class="row">
            <div class="col-md-6">
                <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid rounded shadow" alt="<?php echo htmlspecialchars($product['name']); ?>">
            </div>
            <div class="col-md-6">
                <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars($product['category_name']); ?></span>
                
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                
                <h2 class="text-danger my-3"><?php echo number_format($product['price']); ?> บาท</h2>
                
                <p class="lead"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                
                <hr>

                <p><strong>ผู้ลงขาย:</strong> <?php echo htmlspecialchars($product['seller_name']); ?></p>
                <p><strong>วันที่ลง:</strong> <?php echo date("d/m/Y", strtotime($product['created_at'])); ?></p>
                
                <div class="mt-4">
                    
                    <?php if ($product['sales_method'] == 'ship_only' || $product['sales_method'] == 'ship_and_appoint'): ?>
                        <form action="cart_action.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="action" value="add">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <input type="number" name="quantity" class="form-control form-control-lg text-center" value="1" min="1" max="1" readonly>
                                    <small class="form-text text-muted">พระเครื่องมีเพียง 1 องค์</small>
                                </div>
                                <div class="col-md-8">
                                    <button type="submit" class="btn btn-success btn-lg w-100">
                                        <i class="bi bi-cart-plus"></i> เพิ่มลงตะกร้า (จัดส่ง)
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>
                    
                    <?php if ($product['sales_method'] == 'appoint_only' || $product['sales_method'] == 'ship_and_appoint'): ?>
                        <div class="d-grid <?php if ($product['sales_method'] == 'ship_and_appoint') echo 'mt-2'; // เพิ่มช่องว่างถ้ามี 2 ปุ่ม ?>">
                            <a href="request_appointment.php?id=<?php echo $product['id']; ?>" class="btn btn-info btn-lg w-100 text-dark">
                                <i class="bi bi-calendar-check"></i> ขอนัดหมายเพื่อดูองค์จริง
                            </a>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php
require_once 'includes/footer.php';
?>