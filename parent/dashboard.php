<?php

session_start();

if(!isset($_SESSION['parent_id'])){
    header("Location: ../parent_login.php");
    exit();
}

$parent_name = $_SESSION['parent_name'];

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Parent Dashboard</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Segoe UI',sans-serif;
}

body{
background:#f4f6f9;
}

.header{

background:linear-gradient(135deg,#2563eb,#1e40af);

padding:30px;

color:white;

border-bottom-left-radius:25px;
border-bottom-right-radius:25px;

}

.header h2{
font-size:28px;
}

.header p{
margin-top:5px;
opacity:.9;
}

.container{
padding:20px;
}

.grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(150px,1fr));

gap:15px;

}

.card{

background:white;

padding:20px;

border-radius:15px;

text-decoration:none;

color:#333;

text-align:center;

box-shadow:0 4px 12px rgba(0,0,0,.08);

transition:.3s;

}

.card:hover{
transform:translateY(-5px);
}

.icon{
font-size:42px;
margin-bottom:10px;
}

.title{
font-weight:bold;
}

.logout{

display:block;

margin-top:20px;

background:#ef4444;

color:white;

padding:15px;

text-align:center;

border-radius:12px;

text-decoration:none;

font-weight:bold;

}

.footer{

margin-top:20px;

text-align:center;

color:#888;

}

</style>

</head>

<body>

<div class="header">

<h2>👨‍👩‍👦 Parent Dashboard</h2>

<p>Welcome, <?php echo $parent_name; ?></p>

</div>

<div class="container">

<div class="grid">

<a href="attendance.php" class="card">
<div class="icon">📅</div>
<div class="title">Attendance</div>
</a>

<a href="results.php" class="card">
<div class="icon">📊</div>
<div class="title">Results</div>
</a>

<a href="fees.php" class="card">
<div class="icon">💰</div>
<div class="title">Fees</div>
</a>

<a href="homework.php" class="card">
<div class="icon">📚</div>
<div class="title">Homework</div>
</a>

<a href="notifications.php" class="card">
<div class="icon">🔔</div>
<div class="title">Notifications</div>
</a>

</div>

<a href="../logout.php" class="logout">
🚪 Logout
</a>

<div class="footer">
School ERP Parent Portal
</div>

</div>

</body>
</html>