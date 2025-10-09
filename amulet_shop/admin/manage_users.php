<?php
// ไฟล์ admin/manage_users.php
require_once 'admin_header.php';
require_once '../includes/db_connect.php';

// Security Check: Admin เท่านั้น
if ($_SESSION['role'] !== 'admin') {
    echo "<div class='alert alert-danger'>คุณไม่มีสิทธิ์เข้าถึงหน้านี้</div>";
    require_once 'admin_footer.php';
    exit();
}

// --- ส่วนประมวลผลฟอร์ม: เมื่อ Admin กดอัปเดต Role ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_role'])) {
    $user_id_to_update = intval($_POST['user_id']);
    $new_role = mysqli_real_escape_string($conn, $_POST['role']);
    $current_admin_id = $_SESSION['user_id'];

    // --- Security Feature: ป้องกัน Admin ลดสิทธิ์ตัวเอง ---
    if ($user_id_to_update == $current_admin_id) {
        $_SESSION['error'] = "ไม่สามารถเปลี่ยนสิทธิ์ของบัญชีตัวเองได้";
    } else {
        $sql_update = "UPDATE users SET role = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql_update);
        mysqli_stmt_bind_param($stmt, "si", $new_role, $user_id_to_update);
        
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['message'] = "อัปเดตสิทธิ์ผู้ใช้เรียบร้อยแล้ว";
        } else {
            $_SESSION['error'] = "เกิดข้อผิดพลาดในการอัปเดตสิทธิ์";
        }
    }
    // ใช้ header redirect เพื่อป้องกันการ submit form ซ้ำเมื่อกด refresh
    header("Location: manage_users.php");
    exit();
}


// --- ส่วนแสดงผล: ดึงข้อมูลผู้ใช้ทั้งหมด ---
$sql_users = "SELECT id, username, role, created_at FROM users ORDER BY created_at DESC";
$result_users = mysqli_query($conn, $sql_users);
$users = mysqli_fetch_all($result_users, MYSQLI_ASSOC);
?>

<title>จัดการผู้ใช้ - ระบบจัดการร้านค้า</title>

<h1>จัดการผู้ใช้</h1>

<?php if (!empty($_SESSION['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>วันที่สมัคร</th>
                        <th>Role ปัจจุบัน</th>
                        <th style="width: 250px;">เปลี่ยน Role</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td class="align-middle"><?php echo $user['id']; ?></td>
                        <td class="align-middle"><?php echo htmlspecialchars($user['username']); ?></td>
                        <td class="align-middle"><?php echo date("d/m/Y", strtotime($user['created_at'])); ?></td>
                        <td class="align-middle">
                            <span class="badge 
                                <?php 
                                    if ($user['role'] == 'admin') echo 'bg-danger';
                                    elseif ($user['role'] == 'seller') echo 'bg-warning text-dark';
                                    else echo 'bg-secondary'; 
                                ?>
                            "><?php echo ucfirst($user['role']); ?></span>
                        </td>
                        <td class="align-middle">
                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                <small class="text-muted">บัญชีของคุณ</small>
                            <?php else: ?>
                                <form action="manage_users.php" method="POST" class="d-flex">
                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                    <select name="role" class="form-select form-select-sm me-2">
                                        <option value="buyer" <?php if($user['role'] == 'buyer') echo 'selected'; ?>>Buyer</option>
                                        <option value="seller" <?php if($user['role'] == 'seller') echo 'selected'; ?>>Seller</option>
                                        <option value="admin" <?php if($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                    </select>
                                    <button type="submit" name="update_role" class="btn btn-sm btn-primary">บันทึก</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
require_once 'admin_footer.php'; 
?>