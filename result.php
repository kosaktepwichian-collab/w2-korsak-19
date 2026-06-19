<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ผลลัพธ์</title>
</head>
<body>

<?php

$oz = $_POST['oz'];
$gram = $oz * 28.3495;

echo "<h2>ผลการคำนวณ</h2>";
echo "$oz oz = $gram g";

?>

<br><br>

<a href="index.php">กลับหน้าหลัก</a>

</body>
</html>