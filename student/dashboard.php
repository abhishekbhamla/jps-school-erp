<?php

include("../includes/config.php");

if($_SESSION['role']!="student"){
header("Location: ../login.php");
exit();
}

$name=$_SESSION['name'];

?>

<!DOCTYPE html>
<html>

<head>

<title>Student Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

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

padding:25px;

color:white;

border-bottom-left-radius:25px;
border-bottom-right-radius:25px;

}

.header h1{
font-size:28px;
}

.header p{
margin-top:8px;
font-size:16px;
}

.container{
padding:20px;
}

.card-grid{

display:grid;

grid-template-columns:repeat(auto-fit,minmax(160px,1fr));

gap:15px;

}

.card{

background:white;

padding:25px;

border-radius:15px;

text-align:center;

text-decoration:none;

color:#333;

box-shadow:0 5px 15px rgba(0,0,0,.1);

transition:.3s;

}

.card:hover{

transform:translateY(-5px);

}

.icon{

font-size:40px;

margin-bottom:10px;

}

.title{

font-weight:bold;

font-size:16px;

}

.logout{

display:block;

margin-top:25px;

text-align:center;

background:red;

color:white;

padding:15px;

border-radius:10px;

text-decoration:none;

}

.footer{

margin-top:20px;

text-align:center;

color:gray;

}

</style>

</head>

<body>

<div class="header">

<h1>Student Dashboard</h1>

<p>Welcome, <?php echo $name; ?></p>

</div>

<div class="container">

<div class="card-grid">
<a href="id_card.php" class="card">
<div class="icon">🪪</div>
<div class="title">ID Card</div>
</a>

<a href="profile.php" class="card">
<div class="icon">👤</div>
<div class="title">My Profile</div>
</a>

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

<a href="logout.php" class="logout">
Logout
</a>

<div class="footer">

School ERP System

</div>

</div>

</body>
</html>