<?php
include 'db.php';
$id = (int)$_GET['id'];
$sql = "SELECT status FROM orders WHERE id = '$id'";
$res = $conn->query($sql);
if($row = $res->fetch_assoc()) {
    echo $row['status'];
}
?>