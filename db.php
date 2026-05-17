<?php
$host = 'localhost';
$user = 'Patipat';
$pass = '11112546'; // เปลี่ยนให้ตรงกับรหัสผ่าน MySQL ของคุณ
$dbname = 'food_order_db';

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8");
?>