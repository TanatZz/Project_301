<?php
// ไฟล์ admin/view_appointments.php
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// --- ส่วน PHP: ดึงข้อมูลนัดหมายตามสิทธิ์ ---
$sql_where = "";
if ($_SESSION['role'] == 'seller') {
    $seller_id = $_SESSION['user_id'];
    $sql_where = "WHERE app.seller_id = $seller_id";
}
// ถ้าเป็น Admin: $sql_where จะเป็นค่าว่าง (เห็นทั้งหมด)

// ดึงข้อมูลนัดหมาย (JOIN 4 ตาราง: appointments, products, users, branches)
$sql = "SELECT 
            app.id, app.requested_date, app.status, app.message, app.admin_notes,
            p.id AS product_id, p.name AS product_name, p.image AS product_image,
            u.username AS buyer_name,
            b.name AS branch_name
        FROM appointments AS app
        JOIN products AS p ON app.product_id = p.id
        JOIN users AS u ON app.buyer_id = u.id
        LEFT JOIN branches AS b ON app.branch_id = b.id
        $sql_where
        ORDER BY app.created_at DESC";

$result = mysqli_query($conn, $sql);
$appointments = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<title>จัดการนัดหมาย - ระบบจัดการร้านค้า</title>
<h1>จัดการนัดหมาย</h1>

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
                        <th>สินค้าที่นัด</th>
                        <th>ผู้ซื้อ</th>
                        <th>สาขาที่นัด</th>
                        <th>วันที่ขอนัด</th>
                        <th>สถานะนัด</th>
                        <th class="text-center">การกระทำ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($appointments)): ?>
                        <?php foreach ($appointments as $app): ?>
                            <tr>
                                <td class="align-middle">
                                    <img src="../uploads/<?php echo htmlspecialchars($app['product_image']); ?>" width="50" class="img-thumbnail me-2">
                                    <?php echo htmlspecialchars($app['product_name']); ?>
                                </td>
                                <td class="align-middle"><?php echo htmlspecialchars($app['buyer_name']); ?></td>
                                <td class="align-middle"><?php echo htmlspecialchars($app['branch_name']); ?></td>
                                <td class="align-middle"><?php echo date("d/m/Y H:i", strtotime($app['requested_date'])); ?></td>
                                <td class="align-middle">
                                    <?php 
                                        $status = $app['status'];
                                        $class = '';
                                        if ($status == 'pending') $class = 'bg-warning text-dark';
                                        elseif ($status == 'confirmed') $class = 'bg-info text-dark';
                                        elseif ($status == 'cancelled') $class = 'bg-secondary';
                                        elseif ($status == 'completed_verified') $class = 'bg-success';
                                        elseif ($status == 'completed_fake') $class = 'bg-danger';
                                    ?>
                                    <span class="badge <?php echo $class; ?>"><?php echo ucfirst($status); ?></span>
                                </td>
                                <td class="align-middle text-center">
                                    <?php if ($status == 'pending'): ?>
                                        <a href="appointment_action.php?id=<?php echo $app['id']; ?>&product_id=<?php echo $app['product_id']; ?>&action=confirm" class="btn btn-sm btn-success">ยืนยัน</a>
                                        <a href="appointment_action.php?id=<?php echo $app['id']; ?>&product_id=<?php echo $app['product_id']; ?>&action=cancel" class="btn btn-sm btn-danger" onclick="return confirm('ยืนยันการยกเลิกนัดหมายนี้?')">ยกเลิก</a>
                                    
                                    <?php elseif ($status == 'confirmed' && $_SESSION['role'] == 'admin'): ?>
                                        <a href="record_verification.php?id=<?php echo $app['id']; ?>" class="btn btn-sm btn-primary">บันทึกผลการตรวจ</a>
                                    
                                    <?php elseif (in_array($status, ['completed_verified', 'completed_fake'])): ?>
                                        <small class="text-muted">ตรวจสอบแล้ว</small><br>
                                        <?php if(!empty($app['admin_notes'])) echo '<small><i>"'.htmlspecialchars($app['admin_notes']).'"</i></small>'; ?>
                                    <?php else: ?>
                                        <small class="text-muted">ดำเนินการแล้ว</small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">ยังไม่มีรายการนัดหมาย</td>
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