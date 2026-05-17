<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สถานะออเดอร์</title>
</head>
<body>
    <h2>สถานะออเดอร์หมายเลข #<?php echo $_GET['id']; ?></h2>
    <h1 id="statusText">กำลังโหลดข้อมูล...</h1>

    <script>
        let orderId = <?php echo (int)$_GET['id']; ?>;
        
        function checkStatus() {
            fetch('get_status.php?id=' + orderId)
            .then(response => response.text())
            .then(data => {
                let statusTh = '';
                if(data === 'pending') statusTh = '🟡 รอคุณแม่รับออเดอร์';
                else if(data === 'cooking') statusTh = '🔥 กำลังปรุง';
                else if(data === 'completed') statusTh = '✅ อาหารเสร็จแล้ว! รอเสิร์ฟได้เลย';

                document.getElementById('statusText').innerText = statusTh;
            });
        }
        
        // ให้ยิง AJAX ไปเช็คหลังบ้านทุกๆ 3 วินาที
        setInterval(checkStatus, 3000);
        checkStatus(); // เรียกทำงานครั้งแรกทันที
    </script>
</body>
</html>