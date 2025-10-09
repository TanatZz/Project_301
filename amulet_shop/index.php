<?php
// ไฟล์ index.php

// เรียกใช้งานส่วนหัวของเว็บ (Navbar, <head>)
require_once 'includes/header.php';
// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require_once 'includes/db_connect.php';

// --- ส่วน PHP: ดึงข้อมูลสินค้าจากฐานข้อมูล ---

// 1. เตรียมคำสั่ง SQL เพื่อเลือกสินค้าที่ได้รับการอนุมัติ (approved) เท่านั้น
//    และเรียงลำดับตามวันที่สร้างล่าสุด (ใหม่สุดขึ้นก่อน)
$sql = "SELECT * FROM products WHERE status = 'approved' ORDER BY created_at DESC";

// 2. รันคำสั่ง SQL
$result = mysqli_query($conn, $sql);

?>

    <title>หน้าแรก - ร้านค้าพระเครื่อง</title>

    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">ยินดีต้อนรับสู่ร้านค้าพระเครื่อง</h1>
                <p class="col-md-8 fs-4">
                    <?php
                    if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
                        echo "คุณได้เข้าสู่ระบบในชื่อ " . htmlspecialchars($_SESSION["username"]) . ".";
                    } else {
                        echo "ศูนย์รวมพระเครื่อง พระบูชา และวัตถุมงคลยอดนิยม";
                    }
                    ?>
                </p>
            </div>
        </div>

        <h2 class="text-center mb-4">รายการพระเครื่องล่าสุด</h2>
        <div class="row">

            <?php // --- ส่วน PHP: วนลูปแสดงผลสินค้า --- ?>

            <?php
            // 3. ตรวจสอบว่ามีสินค้าในฐานข้อมูลหรือไม่
            if (mysqli_num_rows($result) > 0) {
                // ถ้ามีสินค้า ให้วนลูปแสดงผลทีละชิ้น
                // mysqli_fetch_assoc() จะดึงข้อมูลมาทีละแถวในรูปแบบ array
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100">
                        <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>" style="height: 200px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                            <p class="card-text text-danger fw-bold mt-auto">
                                ราคา: <?php echo number_format($row['price']); ?> บาท
                            </p>
                            <a href="product_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-primary w-100">ดูรายละเอียด</a>
                        </div>
                    </div>
                </div>
                <?php
                } // จบ while loop
            } else {
                // ถ้าไม่มีสินค้าในฐานข้อมูล
                echo '<p class="text-center">ยังไม่มีสินค้าในร้านค้า</p>';
            }
            ?>
        </div>
    </div>

<?php
// เรียกใช้งานส่วนท้ายของเว็บ (Footer, JS scripts)
require_once 'includes/footer.php';
?>