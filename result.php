<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ผลการคำนวณ</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#eaf6ff,#cfefff);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

.container{
    width:450px;
    background:#ffffff;
    padding:35px;
    border-radius:20px;
    text-align:center;
    box-shadow:0 8px 25px rgba(0,119,182,0.15);
}

h2{
    color:#0077b6;
    margin-bottom:20px;
}

.result{
    font-size:28px;
    font-weight:bold;
    color:#0096c7;
    margin:25px 0;
}

.info{
    color:#666;
    margin-bottom:15px;
}

a{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    background:#0096c7;
    color:white;
    padding:12px 25px;
    border-radius:10px;
}

a:hover{
    background:#0077b6;
}
</style>

</head>
<body>

<div class="container">

<?php
$oz = $_POST['oz'];
$gram = $oz * 28.3495;
?>

<h2>ผลการคำนวณ</h2>

<div class="info">
    ค่าที่คุณป้อน
</div>

<div class="result">
    <?php echo $oz; ?> oz = <?php echo number_format($gram,4); ?> g
</div>

<a href="index.php">กลับหน้าหลัก</a>

</div>

</body>
</html>