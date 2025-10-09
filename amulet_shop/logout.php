<?php
// ไฟล์ logout.php

// เริ่มต้น session
session_start();

// ทำลายข้อมูล session ทั้งหมด
$_SESSION = array(); // ทำให้ session array เป็นค่าว่าง
session_destroy(); // ทำลาย session file บน server

// ส่งผู้ใช้กลับไปยังหน้า login
header("location: login.php");
exit;
?>