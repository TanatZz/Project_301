<?php
// ไฟล์ register.php

// --- ส่วน PHP: จัดการการสมัครสมาชิก ---

// เริ่มต้น session เพื่อใช้ในการเก็บข้อความแจ้งเตือน (alert messages)
session_start();

// เรียกใช้ไฟล์เชื่อมต่อฐานข้อมูล
// require_once จะตรวจสอบว่าไฟล์เคยถูกเรียกใช้ไปแล้วหรือยัง ถ้าเคยแล้วจะไม่เรียกซ้ำ
require_once 'includes/db_connect.php';

// สร้างตัวแปรสำหรับเก็บข้อความแจ้งเตือน
$message = '';
$error = '';

// ตรวจสอบว่ามีการส่งข้อมูลมาจากฟอร์มด้วยเมธอด POST หรือไม่
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // --- รับข้อมูลจากฟอร์ม ---
    // mysqli_real_escape_string() ใช้เพื่อป้องกันการโจมตีแบบ SQL Injection
    // trim() ใช้เพื่อตัดช่องว่างหน้า-หลังข้อความ
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = mysqli_real_escape_string($conn, trim($_POST['password']));
    $confirm_password = mysqli_real_escape_string($conn, trim($_POST['confirm_password']));
    $role = mysqli_real_escape_string($conn, trim($_POST['role']));

    // --- ตรวจสอบความถูกต้องของข้อมูล (Validation) ---

    // 1. ตรวจสอบว่ามีช่องว่างหรือไม่
    if (empty($username) || empty($password) || empty($confirm_password) || empty($role)) {
        $error = "กรุณากรอกข้อมูลให้ครบทุกช่อง";
    }
    // 2. ตรวจสอบว่ารหัสผ่านตรงกันหรือไม่
    elseif ($password != $confirm_password) {
        $error = "รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน";
    }
    // 3. ตรวจสอบว่า username นี้มีคนใช้แล้วหรือยัง
    else {
        $sql_check = "SELECT id FROM users WHERE username = '$username' LIMIT 1";
        $result_check = mysqli_query($conn, $sql_check);

        if (mysqli_num_rows($result_check) > 0) {
            $error = "ชื่อผู้ใช้นี้มีคนใช้แล้ว กรุณาใช้ชื่ออื่น";
        }
    }

    // --- ถ้าข้อมูลถูกต้องทั้งหมด (ไม่ติด error) ---
    if (empty($error)) {
        // 4. เข้ารหัสผ่านเพื่อความปลอดภัย
        // ใช้ฟังก์ชัน password_hash() ซึ่งเป็นวิธีที่ทันสมัยและปลอดภัยที่สุด
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // 5. เตรียมคำสั่ง SQL สำหรับเพิ่มข้อมูลลงในตาราง users
        $sql_insert = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', '$role')";

        // 6. รันคำสั่ง SQL และตรวจสอบผลลัพธ์
        if (mysqli_query($conn, $sql_insert)) {
            // หากสำเร็จ ให้แสดงข้อความและอาจจะ redirect ไปหน้า login
            $message = "สมัครสมาชิกสำเร็จ! คุณสามารถเข้าสู่ระบบได้เลย";
            // ในอนาคต เราสามารถใช้ header() เพื่อย้ายไปหน้า login อัตโนมัติ
            // header("location: login.php");
        } else {
            // หากไม่สำเร็จ ให้แสดงข้อผิดพลาดจากฐานข้อมูล
            $error = "เกิดข้อผิดพลาดในการสมัครสมาชิก: " . mysqli_error($conn);
        }
    }
} // สิ้นสุดการทำงานของ if ($_SERVER["REQUEST_METHOD"] == "POST")

?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สมัครสมาชิก - ร้านค้าพระเครื่อง</title>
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
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">สมัครสมาชิก</h3>
                    </div>
                    <div class="card-body">

                        <?php if (!empty($message)): ?>
                            <div class="alert alert-success" role="alert">
                                <?php echo $message; ?>
                                <a href="login.php" class="alert-link">ไปที่หน้าเข้าสู่ระบบ</a>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?php echo $error; ?>
                            </div>
                        <?php endif; ?>


                        <form action="register.php" method="POST">
                            <div class="mb-3">
                                <label for="username" class="form-label">ชื่อผู้ใช้ (Username)</label>
                                <input type="text" class="form-control" id="username" name="username" required>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">รหัสผ่าน</label>
                                <input type="password" class="form-control" id="password" name="password" required>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">ยืนยันรหัสผ่าน</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>

                            <div class="mb-3">
                                <label for="role" class="form-label">คุณต้องการสมัครเป็น:</label>
                                <select class="form-select" id="role" name="role" required>
                                    <option value="buyer" selected>ผู้ซื้อ</option>
                                    <option value="seller">ผู้ขาย</option>
                                </select>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">สมัครสมาชิก</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบที่นี่</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>