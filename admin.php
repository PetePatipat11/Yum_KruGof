<?php
include 'db.php';

// เมื่อมีการกดปุ่มอัปเดตสถานะ
if(isset($_GET['update_id']) && isset($_GET['new_status'])) {
    $update_id = (int)$_GET['update_id'];
    $new_status = $_GET['new_status'];
    $conn->query("UPDATE orders SET status='$new_status' WHERE id='$update_id'");
    header("Location: admin.php");
    exit;
}

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการออเดอร์ (หลังร้าน)</title>
    <!-- รีเฟรชหน้าอัตโนมัติทุก 5 วินาทีเพื่อดูออเดอร์ใหม่ -->
    <meta http-equiv="refresh" content="5"> 
</head>
<body>
    <h2>รายการสั่งอาหาร (อัปเดตอัตโนมัติ)</h2>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ออเดอร์ #</th><th>โต๊ะ</th><th>เมนู</th><th>จำนวน</th><th>สถานะปัจจุบัน</th><th>จัดการ</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['table_number'] ?></td>
            <td><?= $row['menu_name'] ?></td>
            <td><?= $row['qty'] ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <?php if($row['status'] == 'pending'): ?>
                    <a href="admin.php?update_id=<?= $row['id'] ?>&new_status=cooking">
                        <button>รับออเดอร์ (เริ่มทำ)</button>
                    </a>
                <?php elseif($row['status'] == 'cooking'): ?>
                    <a href="admin.php?update_id=<?= $row['id'] ?>&new_status=completed">
                        <button>ทำเสร็จแล้ว</button>
                    </a>
                <?php else: ?>
                    จัดเสิร์ฟเรียบร้อย
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>