<?php
// ไฟล์ request_appointment.php

require_once 'includes/header.php';
require_once 'includes/db_connect.php';

// --- 1. ตรวจสอบสิทธิ์: ต้อง Login ก่อน ---
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    $_SESSION['message'] = "กรุณาเข้าสู่ระบบก่อนทำการนัดหมาย";
    header("location: login.php");
    exit;
}

// --- 2. ดึงข้อมูลสินค้าที่จะนัด ---
$product = null;
$error = '';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);
    
    $sql = "SELECT id, name, image, user_id AS seller_id FROM products WHERE id = ? AND status = 'approved'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if (!$product) { $error = "ไม่พบสินค้านี้ในระบบ"; }

    if ($product && $product['seller_id'] == $_SESSION['user_id']) {
        $error = "คุณไม่สามารถนัดหมายดูสินค้าของตัวเองได้";
        $product = null;
    }

} else {
    $error = "URL ไม่ถูกต้อง";
}

// --- 3. [เพิ่มใหม่] ดึงข้อมูล "สาขา" ทั้งหมดจากฐานข้อมูล ---
$branches = [];
$sql_branches = "SELECT * FROM branches ORDER BY name ASC";
$result_branches = mysqli_query($conn, $sql_branches);
while ($row = mysqli_fetch_assoc($result_branches)) {
    $branches[] = $row;
}
?>

<title>ขอนัดหมายดูสินค้า - ร้านค้าพระเครื่อง</title>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3 class="text-center">แบบฟอร์มขอนัดหมาย (นัดพบที่ศูนย์รับรอง)</h3>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <a href="index.php" class="btn btn-primary">กลับไปหน้าแรก</a>
                    <?php elseif ($product): ?>
                        
                        <div class="d-flex align-items-center mb-3">
                            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" width="100" class="img-thumbnail me-3">
                            <div>
                                <h4><?php echo htmlspecialchars($product['name']); ?></h4>
                                <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-outline-secondary">กลับไปดูรายละเอียด</a>
                            </div>
                        </div>
                        <hr>
                        
                        <form action="submit_appointment.php" method="POST">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="seller_id" value="<?php echo $product['seller_id']; ?>">

                            <div class="mb-3">
                                <label for="branch_id" class="form-label">เลือกสาขาศูนย์รับรองที่สะดวก</label>
                                <select class="form-select" id="branch_id" name="branch_id" required>
                                    <option value="">-- กรุณาเลือกสาขา --</option>
                                    <?php foreach ($branches as $branch): ?>
                                        <option value="<?php echo $branch['id']; ?>">
                                            <?php echo htmlspecialchars($branch['name']); ?> (<?php echo htmlspecialchars($branch['address']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="requested_date" class="form-label">วันที่ต้องการนัดหมาย</label>
                                    <input type="date" class="form-control" id="requested_date" name="requested_date" min="<?php echo date('Y-m-d'); ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="requested_time" class="form-label">เวลาที่สะดวก</label>
                                    <input type="time" class="form-control" id="requested_time" name="requested_time" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="message" class="form-label">ข้อความถึงผู้ขาย/Admin (ไม่บังคับ)</label>
                                <textarea class="form-control" name="message" id="message" rows="3" placeholder="เช่น เบอร์ติดต่อกลับ"></textarea>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">ส่งคำขอนัดหมาย</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?>