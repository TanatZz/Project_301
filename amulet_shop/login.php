<?php
// ไฟล์ login.php

// --- ส่วน PHP: จัดการการเข้าสู่ระบบ ---

// เริ่มต้น session เสมอเมื่อต้องการใช้งาน session
// session จะเป็นตัวแปรที่เก็บค่าไว้ได้หลายๆ หน้า ทำให้เรารู้ว่า user คนไหนกำลัง login อยู่
session_start();

// ตรวจสอบว่าถ้า user login อยู่แล้ว ให้ redirect ไปหน้า index.php ทันที
// ป้องกันไม่ให้ user ที่ login แล้ว กลับมาที่หน้า login ได้อีก
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit; // จบการทำงานของสคริปต์ทันที
}


// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
require_once 'includes/db_connect.php';

// สร้างตัวแปรสำหรับเก็บข้อความแจ้งเตือน
$error = '';

// ตรวจสอบว่ามีการส่งข้อมูลมาจากฟอร์มด้วยเมธอด POST หรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- รับข้อมูลจากฟอร์มและตรวจสอบเบื้องต้น ---
    if (empty(trim($_POST["username"])) || empty(trim($_POST["password"]))) {
        $error = 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน';
    } else {
        $username = mysqli_real_escape_string($conn, trim($_POST['username']));
        $password = trim($_POST['password']);
    }

    // --- ถ้าไม่มี error จากการตรวจสอบเบื้องต้น ---
    if (empty($error)) {
        // 1. เตรียมคำสั่ง SQL เพื่อดึงข้อมูล user จาก username ที่กรอกเข้ามา
        $sql = "SELECT id, username, password, role FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $sql);

        // 2. ตรวจสอบว่าเจอ username นี้ในระบบหรือไม่ (ควรเจอแค่ 1 record)
        if (mysqli_num_rows($result) == 1) {
            // ดึงข้อมูลแถวนั้นออกมาเป็น array
            $user_row = mysqli_fetch_assoc($result);

            // 3. ตรวจสอบรหัสผ่าน
            // ใช้ฟังก์ชัน password_verify() เพื่อเปรียบเทียบรหัสผ่านที่กรอกเข้ามา กับรหัสผ่านที่เข้ารหัสไว้ในฐานข้อมูล
            // นี่เป็นวิธีที่ปลอดภัยที่สุด เพราะเราไม่ต้องถอดรหัสอะไรเลย
            if (password_verify($password, $user_row['password'])) {

                // --- ถ้ารหัสผ่านถูกต้อง: เริ่มต้น Session และเก็บข้อมูล user ---
                $_SESSION["loggedin"] = true;
                $_SESSION["user_id"] = $user_row['id'];
                $_SESSION["username"] = $user_row['username'];
                $_SESSION["role"] = $user_row['role'];

                // 4. ส่งผู้ใช้ไปยังหน้าที่เหมาะสมตาม role
                if ($_SESSION["role"] == 'admin') {
                    // ถ้าเป็น admin ให้ไปหน้า dashboard ของ admin
                    header("location: admin/dashboard.php");
                } else {
                    // ถ้าเป็น buyer หรือ seller ให้ไปหน้าแรก
                    header("location: index.php");
                }
                exit; // จบการทำงานของสคริปต์

            } else {
                // กรณีรหัสผ่านไม่ถูกต้อง
                $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
            }
        } else {
            // กรณีไม่พบชื่อผู้ใช้นี้ในระบบ
            $error = 'ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง';
        }
    }
} // สิ้นสุดการทำงานของ if ($_SERVER["REQUEST_METHOD"] == "POST")

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เข้าสู่ระบบ - ร้านค้าพระเครื่อง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index.php">ร้านค้าพระเครื่อง</a>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">เข้าสู่ระบบ</h3>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>

                        <form action="login.php" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">ชื่อผู้ใช้ (Username)</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">รหัสผ่าน</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">เข้าสู่ระบบ</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิกที่นี่</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>