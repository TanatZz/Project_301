<?php
// ไฟล์ admin/record_verification.php
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// --- 1. Security Check: ต้องเป็น Admin เท่านั้น ---
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</div>";
    require_once 'admin_footer.php';
    exit();
}

// --- 2. ดึงข้อมูลนัดหมายที่เกี่ยวข้อง ---
$appointment = null;
$error = '';
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $appointment_id = intval($_GET['id']);
    
    // ดึงข้อมูลนัดหมาย และ ID สินค้าที่เกี่ยวข้อง
    $sql_app = "SELECT * FROM appointments WHERE id = ? AND status = 'confirmed'";
    $stmt_app = mysqli_prepare($conn, $sql_app);
    mysqli_stmt_bind_param($stmt_app, "i", $appointment_id);
    mysqli_stmt_execute($stmt_app);
    $result_app = mysqli_stmt_get_result($stmt_app);
    $appointment = mysqli_fetch_assoc($result_app);

    if (!$appointment) {
        $error = "ไม่พบรายการนัดหมายที่ 'ยืนยัน' แล้ว หรือนัดหมายนี้ถูก xử lý ไปแล้ว";
    }
} else {
    $error = "URL ไม่ถูกต้อง";
}

// --- 3. ประมวลผลฟอร์มเมื่อ Admin กดบันทึก ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && $appointment) {
    
    $appointment_id = $appointment['id'];
    $product_id = $appointment['product_id'];
    
    $verification_status = mysqli_real_escape_string($conn, $_POST['verification_status']); // 'completed_verified' or 'completed_fake'
    $product_status = mysqli_real_escape_string($conn, $_POST['product_status']); // 'approved' or 'sold'
    $admin_notes = mysqli_real_escape_string($conn, $_POST['admin_notes']);

    // --- เริ่ม Transaction ---
    mysqli_begin_transaction($conn);
    try {
        // 1. อัปเดตตาราง appointments
        $sql1 = "UPDATE appointments SET status = ?, admin_notes = ? WHERE id = ?";
        $stmt1 = mysqli_prepare($conn, $sql1);
        mysqli_stmt_bind_param($stmt1, "ssi", $verification_status, $admin_notes, $appointment_id);
        mysqli_stmt_execute($stmt1);

        // 2. อัปเดตตาราง products
        $sql2 = "UPDATE products SET status = ? WHERE id = ?";
        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "si", $product_status, $product_id);
        mysqli_stmt_execute($stmt2);

        // 3. ยืนยันการเปลี่ยนแปลง
        mysqli_commit($conn);
        
        $_SESSION['message'] = "บันทึกผลการตรวจสอบเรียบร้อยแล้ว";
        header("location: view_appointments.php");
        exit();

    } catch (mysqli_sql_exception $exception) {
        mysqli_rollback($conn);
        $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $exception->getMessage();
    }
}

?>

<title>บันทึกผลการตรวจสอบ</title>
<h1>บันทึกผลการตรวจสอบนัดหมาย</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?php echo $error; ?></div>
    <a href="view_appointments.php" class="btn btn-secondary">กลับไปหน้าจัดการนัดหมาย</a>
<?php elseif ($appointment): ?>
    <div class="card">
        <div class="card-header">นัดหมาย ID: #<?php echo $appointment['id']; ?></div>
        <div class="card-body">
            <p><strong>กำลังตรวจสอบสินค้า ID:</strong> #<?php echo $appointment['product_id']; ?></p>
            
            <form action="record_verification.php?id=<?php echo $appointment['id']; ?>" method="POST">
                
                <div class="mb-3">
                    <label class="form-label">ผลการตรวจสอบ (Verification Result)</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="verification_status" id="verified" value="completed_verified" required>
                        <label class="form-check-label" for="verified">
                            พระแท้ (Verified)
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="verification_status" id="fake" value="completed_fake">
                        <label class="form-check-label" for="fake">
                            พระไม่แท้ (Fake)
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">สถานะสินค้าหลังจากนี้ (Product Status)</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="product_status" id="approved" value="approved" required>
                        <label class="form-check-label" for="approved">
                            นำกลับไปขายหน้าเว็บต่อ (Set to 'Approved')
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="product_status" id="sold" value="sold">
                        <label class="form-check-label" for="sold">
                            มาร์กว่าขายแล้ว (Set to 'Sold') (เช่น กรณีตกลงซื้อขายกันที่สาขา)
                        </label>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="admin_notes" class="form-label">บันทึกจาก Admin (Admin Notes)</label>
                    <textarea class="form-control" name="admin_notes" id="admin_notes" rows="3" placeholder="เช่น ผู้ซื้อตกลงซื้อ, พระมีรอยบิ่นมุมขวา, ผู้ซื้อขอกลับไปตัดสินใจ"></textarea>
                </div>
                
                <hr>
                <button type="submit" class="btn btn-primary">บันทึกผล</button>
                <a href="view_appointments.php" class="btn btn-secondary">ยกเลิก</a>
            </form>

        </div>
    </div>
<?php endif; ?>

<?php 
require_once 'admin_footer.php';
?>