<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>แปลงออนซ์เป็นกรัม</title>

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

p{
    color:#666;
    margin-bottom:20px;
}

input[type="number"]{
    width:100%;
    padding:12px;
    border:2px solid #bde0fe;
    border-radius:10px;
    font-size:16px;
    margin-bottom:15px;
}

input[type="number"]:focus{
    outline:none;
    border-color:#0077b6;
}

input[type="submit"]{
    background:#0096c7;
    color:white;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

input[type="submit"]:hover{
    background:#0077b6;
}

input[type="reset"]{
    background:#caf0f8;
    color:#0077b6;
    border:none;
    padding:12px 25px;
    border-radius:10px;
    cursor:pointer;
    font-size:16px;
}

input[type="reset"]:hover{
    background:#ade8f4;
}
</style>

</head>
<body>

<div class="container">

    <h2>แปลงออนซ์เป็นกรัม</h2>

    <p>1 oz = 28.3495 g</p>

    <form action="result.php" method="post">

        <input type="number" name="oz" step="0.01" placeholder="กรอกค่าออนซ์ (oz)" required>

        <br>

        <input type="submit" value="คำนวณ">
        <input type="reset" value="ล้างข้อมูล">

    </form>

</div>

</body>
</html>