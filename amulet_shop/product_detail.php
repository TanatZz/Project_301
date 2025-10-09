<?php
// ไฟล์ product_detail.php

// เรียกใช้งานส่วนหัวของเว็บ (Navbar, <head>)
require_once 'includes/header.php';
// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require_once 'includes/db_connect.php';

// --- ส่วน PHP: ดึงข้อมูลสินค้าจาก ID ที่ส่งมา ---

// 1. ตรวจสอบว่ามี id ถูกส่งมาใน URL หรือไม่ และต้องเป็นตัวเลขเท่านั้น
//    isset() คือการเช็คว่ามีตัวแปรนี้อยู่ไหม
//    is_numeric() คือการเช็คว่าเป็นตัวเลขหรือไม่ (เพื่อความปลอดภัยเบื้องต้น)
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    // 2. รับค่า id และป้องกัน SQL Injection ด้วย intval() ซึ่งจะแปลงค่าให้เป็นเลขจำนวนเต็ม
    $product_id = intval($_GET['id']);

    // 3. เตรียมคำสั่ง SQL ที่ซับซ้อนขึ้น
    //    เราจะดึงข้อมูลจาก 3 ตารางพร้อมกัน โดยใช้ JOIN
    //    - products (p): ตารางหลัก
    //    - categories (c): เพื่อเอา "ชื่อ" หมวดหมู่
    //    - users (u): เพื่อเอา "ชื่อ" ผู้ขาย
    $sql = "SELECT p.*, c.name AS category_name, u.username AS seller_name
            FROM products AS p
            JOIN categories AS c ON p.category_id = c.id
            JOIN users AS u ON p.user_id = u.id
            WHERE p.id = $product_id AND p.status = 'approved'";

    // 4. รันคำสั่ง SQL
    $result = mysqli_query($conn, $sql);

    // 5. ตรวจสอบว่าเจอข้อมูลสินค้าหรือไม่
    if (mysqli_num_rows($result) == 1) {
        // ถ้าเจอ ให้ดึงข้อมูลออกมาเก็บในตัวแปร $product
        $product = mysqli_fetch_assoc($result);
    } else {
        // ถ้าไม่เจอสินค้า (อาจเพราะ id ไม่มีอยู่จริง หรือยังไม่ approved)
        // ให้เก็บข้อความ error ไว้
        $error = "ไม่พบสินค้านี้ในระบบ";
    }
} else {
    // ถ้าไม่มี id ส่งมาใน URL หรือ id ไม่ใช่ตัวเลข
    $error = "URL ไม่ถูกต้อง";
}

?>

<title><?php echo isset($product) ? htmlspecialchars($product['name']) : 'ไม่พบสินค้า'; ?> - ร้านค้าพระเครื่อง</title>

<div class="container mt-5">
    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
                echo $_SESSION['message']; 
                unset($_SESSION['message']); // แสดงข้อความแล้วลบทิ้ง จะได้ไม่แสดงซ้ำ
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (isset($error)): ?>
        <div class="alert alert-danger text-center">
            <h1><i class="bi bi-exclamation-triangle-fill"></i></h1>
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
                
                <form action="cart_action.php" method="POST" class="mt-4">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="action" value="add">

                    <div class="row g-2">
                        <div class="col-md-4">
                            <input type="number" name="quantity" class="form-control form-control-lg text-center" value="1" min="1" max="1">
                            <small class="form-text text-muted">พระเครื่องมีเพียง 1 องค์เท่านั้น</small>
                        </div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                เพิ่มลงตะกร้า
                            </button>
                        </div>
                    </div>
                </form>


                
            </div>
        </div>
    <?php endif; ?>

</div>

<?php
// เรียกใช้งานส่วนท้ายของเว็บ (Footer, JS scripts)
require_once 'includes/footer.php';
?>