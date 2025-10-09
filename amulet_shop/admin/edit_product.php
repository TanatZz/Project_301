<?php
// ไฟล์ admin/edit_product.php

require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// 1. ตรวจสอบว่ามี id ส่งมาใน URL หรือไม่
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("location: manage_products.php");
    exit();
}
$product_id = intval($_GET['id']);

// 2. ดึงข้อมูลสินค้าเดิมจาก ID ที่ได้รับ
$sql_product = "SELECT * FROM products WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql_product);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);
$result_product = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result_product);

// ถ้าไม่พบสินค้า ให้ส่งกลับไปหน้าจัดการ
if (!$product) {
    header("location: manage_products.php");
    exit();
}

// --- Security Check: ตรวจสอบสิทธิ์การแก้ไข ---
// Admin แก้ไขได้ทุกชิ้น, Seller แก้ไขได้เฉพาะของตัวเอง
if ($_SESSION['role'] !== 'admin' && $product['user_id'] != $_SESSION['user_id']) {
    $_SESSION['error'] = "คุณไม่มีสิทธิ์แก้ไขสินค้านี้";
    header("location: manage_products.php");
    exit();
}


// 3. ดึงข้อมูลหมวดหมู่มาสำหรับ dropdown (เหมือนหน้า add_product)
$categories = [];
$sql_categories = "SELECT * FROM categories ORDER BY name ASC";
$result_categories = mysqli_query($conn, $sql_categories);
while ($row = mysqli_fetch_assoc($result_categories)) {
    $categories[] = $row;
}


// 4. ตรวจสอบเมื่อมีการกดปุ่ม Submit ฟอร์ม
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // รับค่าจากฟอร์ม
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id = intval($_POST['category_id']);
    $current_image = $product['image']; // เก็บชื่อรูปภาพปัจจุบันไว้

    // --- ส่วนจัดการการอัปโหลดไฟล์รูปภาพใหม่ (ถ้ามี) ---
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0) {
        // (โค้ดส่วนนี้เหมือนกับใน add_product.php)
        // ... (ลบรูปเก่า, อัปโหลดรูปใหม่, ได้ $image_name ใหม่) ...
        $image_name = time() . '_' . uniqid() . '.' . pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $target_path = '../uploads/' . $image_name;
        if (move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
            // ถ้าอัปโหลดรูปใหม่สำเร็จ ให้ลบรูปเก่าทิ้ง
            if (!empty($current_image) && file_exists('../uploads/' . $current_image)) {
                unlink('../uploads/' . $current_image);
            }
        }
    } else {
        // ถ้าไม่มีการอัปโหลดรูปใหม่ ให้ใช้ชื่อรูปเดิม
        $image_name = $current_image;
    }

    // 5. อัปเดตข้อมูลลงฐานข้อมูล
    $sql_update = "UPDATE products SET name=?, description=?, price=?, category_id=?, image=? WHERE id=?";
    $stmt_update = mysqli_prepare($conn, $sql_update);
    mysqli_stmt_bind_param($stmt_update, "ssdisi", $name, $description, $price, $category_id, $image_name, $product_id);

    if (mysqli_stmt_execute($stmt_update)) {
        $_SESSION['message'] = "แก้ไขข้อมูลสินค้าเรียบร้อยแล้ว";
        header("location: manage_products.php");
        exit();
    } else {
        $error = "เกิดข้อผิดพลาดในการอัปเดตข้อมูล";
    }
}
?>

<title>แก้ไขสินค้า: <?php echo htmlspecialchars($product['name']); ?></title>

<h1>แก้ไขสินค้า</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="edit_product.php?id=<?php echo $product_id; ?>" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="name" class="form-label">ชื่อพระเครื่อง</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">รายละเอียด</label>
                <textarea class="form-control" id="description" name="description" rows="5"><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">ราคา</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" value="<?php echo $product['price']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">หมวดหมู่</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php if($product['category_id'] == $category['id']) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">รูปภาพปัจจุบัน</label><br>
                <img src="../uploads/<?php echo htmlspecialchars($product['image']); ?>" width="150" class="img-thumbnail mb-2">
                <br>
                <label for="product_image" class="form-label">เปลี่ยนรูปภาพ (ไม่ต้องเลือกถ้าไม่ต้องการเปลี่ยน)</label>
                <input class="form-control" type="file" id="product_image" name="product_image">
            </div>

            <hr>

            <button type="submit" class="btn btn-primary">บันทึกการเปลี่ยนแปลง</button>
            <a href="manage_products.php" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>


<?php 
require_once 'admin_footer.php'; 
?>