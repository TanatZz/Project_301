<?php
// ไฟล์ admin/add_product.php

require_once 'admin_header.php'; 
require_once '../includes/db_connect.php';

// 1. ดึงข้อมูลหมวดหมู่ (Categories) มาเพื่อใช้ใน Dropdown (เหมือนเดิม)
$categories = [];
$sql_categories = "SELECT * FROM categories ORDER BY name ASC";
$result_categories = mysqli_query($conn, $sql_categories);
while ($row = mysqli_fetch_assoc($result_categories)) {
    $categories[] = $row;
}

// 2. ตรวจสอบเมื่อมีการกดปุ่ม Submit ฟอร์ม
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // รับค่าจากฟอร์ม
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id = intval($_POST['category_id']);
    
    // --- [เพิ่มใหม่] รับค่าช่องทางการขาย ---
    $sales_method = mysqli_real_escape_string($conn, $_POST['sales_method']);
    
    // --- ส่วนจัดการรูปภาพ (เหมือนเดิม) ---
    $image_name = 'test_pic.jpg'; 
    if (isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0 && !empty($_FILES['product_image']['tmp_name'])) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $file_type = $_FILES['product_image']['type'];
        if (in_array($file_type, $allowed_types)) {
            $image_extension = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $image_extension; 
            $target_path = '../uploads/' . $image_name;
            if (!move_uploaded_file($_FILES['product_image']['tmp_name'], $target_path)) {
                $error = "เกิดข้อผิดพลาดในการอัปโหลดไฟล์";
                $image_name = 'test_pic.jpg'; 
            }
        } else {
            $error = "อนุญาตเฉพาะไฟล์รูปภาพนามสกุล JPG, PNG, GIF เท่านั้น";
        }
    }

    // 3. ตรวจสอบข้อมูลอื่นๆ
    if (empty($name) || empty($price) || empty($category_id) || empty($sales_method)) { // <-- [เพิ่ม] ตรวจสอบ sales_method
        $error = "กรุณากรอกข้อมูลที่จำเป็นให้ครบ (ชื่อ, ราคา, หมวดหมู่, ช่องทางการขาย)";
    } elseif (!isset($error)) {
        
        $status = ($_SESSION['role'] == 'admin') ? 'approved' : 'pending';
        $user_id = $_SESSION['user_id'];
        
        // --- [แก้ไข] อัปเดตคำสั่ง SQL INSERT ---
        // เพิ่ม `sales_method` เข้าไปในรายการ
        $sql_insert = "INSERT INTO products (name, description, price, image, category_id, user_id, status, sales_method) 
                       VALUES ('$name', '$description', '$price', '$image_name', '$category_id', '$user_id', '$status', '$sales_method')";
        
        if (mysqli_query($conn, $sql_insert)) {
            $_SESSION['message'] = "เพิ่มสินค้าเรียบร้อยแล้ว";
            header("location: manage_products.php");
            exit();
        } else {
            $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . mysqli_error($conn);
        }
    }
}
?>

<title>เพิ่มสินค้าใหม่ - ระบบจัดการร้านค้า</title>
<h1>เพิ่มสินค้าใหม่</h1>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="add_product.php" method="POST" enctype="multipart/form-data">
            
            <div class="mb-3">
                <label for="name" class="form-label">ชื่อพระเครื่อง</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            
            <div class="mb-3">
                <label for="description" class="form-label">รายละเอียด</label>
                <textarea class="form-control" id="description" name="description" rows="5"></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">ราคา</label>
                    <input type="number" step="0.01" class="form-control" id="price" name="price" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category_id" class="form-label">หมวดหมู่</label>
                    <select class="form-select" id="category_id" name="category_id" required>
                        <option value="">-- กรุณาเลือก --</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>">
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="product_image" class="form-label">รูปภาพสินค้า</label>
                    <input class="form-control" type="file" id="product_image" name="product_image">
                </div>

                <div class="col-md-6 mb-3">
                    <label for="sales_method" class="form-label">ช่องทางการขาย</label>
                    <select class="form-select" id="sales_method" name="sales_method" required>
                        <option value="ship_only" selected>จัดส่งเท่านั้น</option>
                        <option value="appoint_only">นัดรับเท่านั้น</option>
                        <option value="ship_and_appoint">ได้ทั้งจัดส่งและนัดรับ</option>
                    </select>
                </div>
            </div>

            <hr>
            <button type="submit" class="btn btn-primary">บันทึกสินค้า</button>
            <a href="manage_products.php" class="btn btn-secondary">ยกเลิก</a>
        </form>
    </div>
</div>

<?php 
require_once 'admin_footer.php'; 
?>