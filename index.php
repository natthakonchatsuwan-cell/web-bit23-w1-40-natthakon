<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        background: linear-gradient(135deg, #74ebd5, #9face6);
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        padding:20px;
    }

    .container{
        background:white;
        width:100%;
        max-width:600px;
        padding:30px;
        border-radius:20px;
        box-shadow:0 10px 25px rgba(0,0,0,0.2);
    }

    h1{
        text-align:center;
        color:#e74c3c;
        margin-bottom:20px;
    }

    .link{
        display:inline-block;
        margin-bottom:20px;
        text-decoration:none;
        background:#3498db;
        color:white;
        padding:10px 15px;
        border-radius:8px;
    }

    .link:hover{
        background:#2980b9;
    }

    form{
        margin-bottom:20px;
    }

    label{
        font-weight:bold;
        display:block;
        margin-bottom:8px;
    }

    input[type="number"]{
        width:100%;
        padding:12px;
        border:1px solid #ccc;
        border-radius:8px;
        margin-bottom:10px;
    }

    input[type="submit"]{
        background:#2ecc71;
        color:white;
        border:none;
        padding:12px 20px;
        border-radius:8px;
        cursor:pointer;
        font-size:16px;
    }

    input[type="submit"]:hover{
        background:#27ae60;
    }

    table{
        width:100%;
        border-collapse:collapse;
        margin-top:15px;
    }

    table th,
    table td{
        border:1px solid #ddd;
        padding:10px;
        text-align:center;
    }

    table th{
        background:#3498db;
        color:white;
    }

    tr:nth-child(even){
        background:#f8f9fa;
    }

    h2{
        margin-top:15px;
        color:#333;
    }
</style>
<?php
    echo "<h1>W1 - Natthakon Chatsuwan BIT2/3 No.40</h1>";
?>

<a class="link" href="while.php">While Loop</a>

<form method="get">
    <label>เลขแม่สูตรคูณ</label>
    <input type="number" name="num" required>
    <input type="submit" value="คำนวณ">
</form>

<?php
if(isset($_GET["num"])){

    $num = $_GET["num"];

    echo "<h2>สูตรคูณแม่ $num</h2>";

    echo "<table>";
    echo "<tr><th>โจทย์</th><th>คำตอบ</th></tr>";

    for($i = 1; $i <= 12; $i++){
        echo "<tr>";
        echo "<td>$num × $i</td>";
        echo "<td>" . ($num * $i) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
}
?>