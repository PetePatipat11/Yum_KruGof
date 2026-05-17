<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $table = $_POST['table_number'];
    $menu = $_POST['menu_name'];
    $qty = $_POST['qty'];

    $sql = "INSERT INTO orders (table_number, menu_name, qty) VALUES ('$table', '$menu', '$qty')";
    if($conn->query($sql)) {
        $order_id = $conn->insert_id;
        // ส่งออเดอร์เสร็จ ให้เด้งไปหน้าเช็คสถานะ
        header("Location: status.php?id=$order_id");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head><meta charset="UTF-8"><title>สั่งอาหาร</title></head>
<body>
    <h2>เมนูสั่งอาหาร</h2>
    <form method="POST">
        โต๊ะที่: <input type="number" name="table_number" value="1" required><br><br>
        เมนู:
        <select name="menu_name">
            <option value="ข้าวกะเพราหมูสับ">ข้าวกะเพราหมูสับ</option>
            <option value="ข้าวผัดหมู">ข้าวผัดหมู</option>
            <option value="ต้มยำกุ้งน้ำข้น">ต้มยำกุ้งน้ำข้น</option>
        </select><br><br>
        จำนวน: <input type="number" name="qty" value="1" required><br><br>
        <button type="submit">ยืนยันสั่งอาหาร</button>
    </form>
</body>
</html>