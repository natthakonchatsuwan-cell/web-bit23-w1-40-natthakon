<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>While Loop - สูตรคูณ</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #74ebd5, #ACB6E5);
            margin: 0;
            padding: 20px;
        }

        .container{
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        h1{
            text-align: center;
            color: #e74c3c;
            margin-bottom: 20px;
        }

        a{
            display: inline-block;
            text-decoration: none;
            background: #3498db;
            color: white;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        a:hover{
            background: #2980b9;
        }

        form{
            margin-bottom: 20px;
        }

        label{
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
        }

        input[type="number"]{
            width: 100%;
            padding: 12px;
            margin-bottom: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        input[type="submit"]{
            background: #2ecc71;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover{
            background: #27ae60;
        }

        .result{
            background: #f0f8ff;
            padding: 20px;
            border-radius: 10px;
        }

        .result h2{
            color: #333;
            margin-bottom: 15px;
        }

        .result p{
            margin: 5px 0;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>While Loop - สูตรคูณ</h1>

    <a href="index.php">กลับหน้าแรก</a>

    <form method="get">
        <label>เลขแม่สูตรคูณ</label>
        <input type="number" name="num" required>
        <input type="submit" value="คำนวณ">
    </form>

    <?php
    if(isset($_GET["num"])){
        $num = $_GET["num"];
        echo "<div class='result'>";
        echo "<h2>สูตรคูณแม่ $num</h2>";

        $i = 1;
        while($i <= 12){
            echo "<p>$num × $i = " . ($num * $i) . "</p>";
            $i++;
        }

        echo "</div>";
    }
    ?>

</div>

</body>
</html>